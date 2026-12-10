<?php

namespace App\Controllers\reportes;

require APPPATH . "Controllers/mike42/autoload.php";

use App\Controllers\BaseController;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Libraries\PedidosBorrados;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class Ventas extends BaseController
{

    public $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }


    public function ventas()
    {

        $id_apertura = $this->request->getPost('id_apertura');
        //$id_apertura = 11;
        //$movimientos = model('pagosModel')->where('id_apertura', $id_apertura)->orderBy('id', 'desc')->findAll();
        $movimientos = model('pagosModel')
            ->select('pagos.*, cliente.nitcliente, cliente.nombrescliente')
            ->join('cliente', 'cliente.nitcliente = pagos.nit_cliente')
            ->where('pagos.id_apertura', $id_apertura)
            ->orderBy('pagos.id', 'desc')
            ->findAll();



        $ventas_pos = model('pagosModel')->set_ventas_pos($id_apertura);

        $ventas_electronicas = model('pagosModel')->set_ventas_electronicas($id_apertura);
        //dd($ventas_electronicas);
        $propinas = model('pagosModel')->selectSum('propina')->where('id_apertura', $id_apertura)->findAll();
        //$efectivo = model('pagosModel')->selectSum('recibido_efectivo')->where('id_apertura', $id_apertura)->findAll();
        $efectivo = model('pagosModel')->selectSum('efectivo')->where('id_apertura', $id_apertura)->findAll();
        $transferencia = model('pagosModel')->selectSum('transferencia')->where('id_apertura', $id_apertura)->findAll();
        $cambio = model('pagosModel')->selectSum('cambio')->where('id_apertura', $id_apertura)->findAll();


        $valor = model('pagosModel')->selectSum('valor')->where('id_apertura', $id_apertura)->findAll();

        $total_documento = model('pagosModel')->selectSum('total_documento')->where('id_apertura', $id_apertura)->findAll();

        $cortesias = model('pagosModel')
            ->selectSum('total_documento', 'total')
            ->where('id_apertura', $id_apertura)
            ->where('id_estado', 6)
            ->first()['total'] ?? 0;

        $ventas_credito = model('pagosModel')
            ->selectSum('total_documento', 'total')
            ->where('id_apertura', $id_apertura)
            ->where('forma_pago', 2)
            ->first()['total'] ?? 0;

        $ventas_contado = model('pagosModel')
            ->selectSum('total_documento', 'total')
            ->where('id_apertura', $id_apertura)
            ->where('forma_pago', 1)
            ->first()['total'] ?? 0;

        //$abonos = model('facturaFormaPagoModel')->where('id_apertura', $id_apertura)->findAll();

        $abonos = model('facturaFormaPagoModel')
            ->select("
        factura_forma_pago.*,
        CASE
            WHEN factura_forma_pago.id_clase_pago = 0 THEN 'Efectivo'
            ELSE clase_pago.nombre
        END AS nombre_clase_pago
    ")
            ->join(
                'clase_pago',
                'clase_pago.id = factura_forma_pago.id_clase_pago',
                'left'
            )
            ->where('factura_forma_pago.id_apertura', $id_apertura)
            ->findAll();

        //dd($abonos);

        $total_abonos = model('facturaFormaPagoModel')
            ->selectSum('valor_pago', 'total_abonos')
            ->where('id_apertura', $id_apertura)
            ->first();

        $total_abonos = $total_abonos['total_abonos'] ?? 0;







        $returnData = array(
            "movimientos" => view('reportes/ventas', [
                'movimientos' => $movimientos,
                "id_apertura" => $id_apertura,
                "abonos" => $abonos
            ]),
            "resultado" => 1,
            "ventas_pos" => number_format($ventas_pos[0]['valor'], 0, ",", "."),
            "ventas_electronicas" => "$" . number_format($ventas_electronicas[0]['valor'], 0, ",", "."),
            "propinas" => number_format($propinas[0]['propina'], 0, ",", "."),
            "efectivo" => number_format($efectivo[0]['efectivo'], 0, ",", "."),
            "transferencia" => number_format($transferencia[0]['transferencia'], 0, ",", "."),
            "total_ingresos" => number_format(($transferencia[0]['transferencia'] + $efectivo[0]['efectivo']) + $total_abonos, 0, ",", "."),
            "valor" => number_format($valor[0]['valor'], 0, ",", "."),
            "total_documento" => number_format($total_documento[0]['total_documento'], 0, ",", "."),
            //"total_documento" => "$" . number_format($ventas_pos[0]['valor'] + $ventas_electronicas[0]['valor'], 0, ",", "."),
            "cambio" => number_format($cambio[0]['cambio'], 0, ",", "."),
            "total_abonos" => number_format($total_abonos, 0, ",", "."),
            "cortesias" => number_format($cortesias, 0, ",", "."),
            "ventas_credito" => number_format($ventas_credito, 0, ",", "."),
            "ventas_contado" => number_format($ventas_contado, 0, ",", "."),
            "total_ventas" => number_format($ventas_contado + $ventas_credito, 0, ",", "."),


        );
        echo  json_encode($returnData);
    }


    public function exportar_excel()
    {
        $id_apertura = $this->request->getPost('id_apertura');


        $fechaApertura = model('aperturaModel')
            ->select('fecha')
            ->where('id', $id_apertura)
            ->first();

        $fechaCierre = model('cierreModel')
            ->select('fecha')
            ->where('idapertura', $id_apertura)
            ->first();



        $movimientos = model('pagosModel')
            ->select('pagos.*, cliente.nitcliente, cliente.nombrescliente')
            ->join('cliente', 'cliente.nitcliente = pagos.nit_cliente')
            ->where('pagos.id_apertura', $id_apertura)
            ->orderBy('pagos.id', 'desc')
            ->findAll();

        $cierre = !empty($fechaCierre)
            ? $fechaCierre['fecha']
            : 'No se ha cerrado caja';


        $abonos = model('facturaFormaPagoModel')
            ->select("
        factura_forma_pago.*,
        CASE
            WHEN factura_forma_pago.id_clase_pago = 0 THEN 'Efectivo'
            ELSE clase_pago.nombre
        END AS nombre_clase_pago
    ")
            ->join(
                'clase_pago',
                'clase_pago.id = factura_forma_pago.id_clase_pago',
                'left'
            )
            ->where('factura_forma_pago.id_apertura', $id_apertura)
            ->findAll();

        $datos_empresa = model('empresaModel')->datosEmpresa();

        $file_name = 'Movimiento_Caja.xlsx';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', $datos_empresa[0]['nombrejuridicoempresa']);

        // Combina las celdas de A1 a J1
        $sheet->mergeCells('A1:O1');

        // Centra el texto en el rango combinado
        $sheet->getStyle('A1:O1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:O1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('A2', $datos_empresa[0]['nombrecomercialempresa']);

        // Combina las celdas de A1 a J1
        $sheet->mergeCells('A2:O2');

        // Centra el texto en el rango combinado
        $sheet->getStyle('A2:O2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2:O2')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);


        $sheet->setCellValue('A3', 'NIT: ' . $datos_empresa[0]['nitempresa']);
        $sheet->mergeCells('A3:O3');

        // Centra el texto en el rango combinado
        $sheet->getStyle('A3:O3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A3:O3')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);


        $sheet->setCellValue(
            'A4',
            'Dirección: ' . $datos_empresa[0]['direccionempresa'] . " " . $datos_empresa[0]['nombreciudad'] . " " . $datos_empresa[0]['nombredepartamento']
        );

        $sheet->mergeCells('A4:O4');

        // Centra el texto en el rango combinado
        $sheet->getStyle('A4:O4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4:O4')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('A5', 'REPORTE MOVIMIENTO DE CAJA   ');
        $sheet->mergeCells('A5:O5');

        $sheet->setCellValue('A6', 'Fecha apertura:');
        $sheet->setCellValue('B6', $fechaApertura['fecha']);

        $sheet->setCellValue('D6', 'Fecha cierre:');
        $sheet->setCellValue('E6', $cierre);

        $sheet->setCellValue('G6', 'Fecha generacion:');
        $sheet->setCellValue('H6', date('Y-m-d'));



        $movimientosCaja = [];

        foreach ($movimientos as $movimiento) {

            $movimientosCaja[] = [

                'tipo' => (
                    $movimiento['forma_pago'] == 1
                    ? 'CONTADO'
                    : 'CRÉDITO'
                ),

                'fecha' => $movimiento['fecha'],
                'hora' => $movimiento['hora'],

                'documento' => (
                    $movimiento['id_estado'] == 8
                    ? model('facturaElectronicaModel')
                        ->select('numero')
                        ->where('id', $movimiento['id_factura'])
                        ->first()['numero']
                    : $movimiento['documento']
                ),

                'venta' => $movimiento['valor'],
                'propina' => $movimiento['propina'],
                'total' => $movimiento['total_documento'],

                'efectivo' => $movimiento['efectivo'],
                'transferencia' => $movimiento['transferencia'],
                'total_pago' => $movimiento['total_pago'],

                'usuario' => $movimiento['id_usuario_facturacion'],

                'forma_pago' => (
                    $movimiento['forma_pago'] == 1
                    ? 'Contado'
                    : 'Crédito'
                ),

                'clase_pago' => (
                    !empty($movimiento['id_clase_pago'])
                    ? (
                        model('clasePagoModel')
                            ->select('nombre')
                            ->where('id', $movimiento['id_clase_pago'])
                            ->first()['nombre'] ?? 'Efectivo'
                    )
                    : 'Efectivo'
                ),

                'id' => $movimiento['id'],
                'nit_cliente' => $movimiento['nit_cliente'],
                'nombre_cliente' => $movimiento['nombrescliente'],
                'descuentos' => $movimiento['descuentos']
            ];
        }


        //dd($abonos);
        if (!empty($abonos)) {

            foreach ($abonos as $abono) {

                $movimientosCaja[] = [

                    'tipo' => 'ABONO',

                    'fecha' => $abono['fechafactura_forma_pago'],
                    'hora' => $abono['hora'],

                    'documento' => $abono['numerofactura_venta'],

                    'venta' => $abono['valor_pago'],
                    'propina' => 0,
                    'total' => $abono['valor_pago'],

                    'efectivo' => $abono['efectivo'],
                    'transferencia' => $abono['electronico'],
                    'total_pago' => $abono['valor_pago'],

                    'usuario' => $abono['idusuario'],

                    'forma_pago' => 'Crédito',
                    'clase_pago' => $abono['nombre_clase_pago'],

                    'id' => $abono['idfactura_forma_pago'],
                    'nit_cliente' => null,
                    'nombre_cliente' => null
                ];
            }
        }




        usort($movimientosCaja, function ($a, $b) {

            $fechaA = strtotime($a['fecha'] . ' ' . $a['hora']);
            $fechaB = strtotime($b['fecha'] . ' ' . $b['hora']);

            return $fechaB <=> $fechaA;
        });

        $sheet->getStyle('A8:Q8')->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => [
                    'rgb' => 'FFFFFF' // Blanco
                ],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => '000000' // Negro
                ],
            ],
        ]);

        $sheet->setCellValue('A8', 'Tipo');
        $sheet->setCellValue('B8', 'Fecha');
        $sheet->setCellValue('C8', 'Hora');
        $sheet->setCellValue('D8', 'Documento');
        $sheet->setCellValue('E8', 'Nit');
        $sheet->setCellValue('F8', 'Cliente');
        $sheet->setCellValue('G8', 'Valor venta');
        $sheet->setCellValue('H8', 'Propina');
        $sheet->setCellValue('I8', 'Venta + propina');
        $sheet->setCellValue('J8', 'Efectivo');
        $sheet->setCellValue('K8', 'Transferencia');
        $sheet->setCellValue('L8', 'Descuentos');
        $sheet->setCellValue('M8', 'Ventas - descuento');
        $sheet->setCellValue('N8', 'Total medio pago');
        $sheet->setCellValue('O8', 'Clase pago');
        $sheet->setCellValue('P8', 'Forma pago');
        $sheet->setCellValue('Q8', 'Usuario');
        // Estilo encabezado





        $row = 9;


        //dd($movimientosCaja);

        foreach ($movimientosCaja as $valor) {


            $sheet->setCellValue('A' . $row, $valor['tipo']);
            $sheet->setCellValue('B' . $row, $valor['fecha']);
            $sheet->setCellValue(
                'C' . $row,
                date('h:i:s A', strtotime($valor['hora']))
            );
            $sheet->setCellValue('D' . $row, $valor['documento']);

            //$sheet->setCellValue('E' . $row, $valor['nit_cliente']);

            $sheet->setCellValueExplicit(
                'E' . $row,
                $valor['nit_cliente'],
                DataType::TYPE_STRING
            );



            $sheet->setCellValue('F' . $row, $valor['nombre_cliente']);
            $sheet->setCellValue('G' . $row, $valor['venta']);
            $sheet->setCellValue('H' . $row, $valor['propina']);
            $sheet->setCellValue('I' . $row, $valor['total']);
            $sheet->setCellValue('J' . $row, $valor['efectivo']);
            $sheet->setCellValue('K' . $row, $valor['transferencia']);
            $sheet->setCellValue('L' . $row, $valor['descuentos'] ?? 0);
            $sheet->setCellValue('M' . $row, $valor['venta'] - ($valor['descuentos'] ?? 0));
            $sheet->setCellValue('N' . $row, $valor['total_pago']);
            $sheet->setCellValue('O' . $row, $valor['clase_pago']);
            $sheet->setCellValue('P' . $row, $valor['forma_pago']);

            $nombreUsuario = model('usuariosModel')
                ->select('nombresusuario_sistema')
                ->where('idusuario_sistema', $valor['usuario'])
                ->first();

            $sheet->setCellValue(
                'Q' . $row,
                $nombreUsuario['nombresusuario_sistema'] ?? ''
            );
            $row++;
        }


        $ventas_electronicas = model('pagosModel')
            ->set_ventas_electronicas($id_apertura);

        $propinas = model('pagosModel')
            ->selectSum('propina')
            ->where('id_apertura', $id_apertura)
            ->first();

        $transferencia = model('pagosModel')
            ->selectSum('transferencia')
            ->where('id_apertura', $id_apertura)
            ->first();

        $efectivo = model('pagosModel')
            ->selectSum('efectivo')
            ->where('id_apertura', $id_apertura)
            ->first();

        $row += 2;

        $sheet->setCellValue('A' . $row, 'Ventas');
        $sheet->setCellValue(
            'B' . $row,
            $ventas_electronicas[0]['valor'] ?? 0
        );

        $row++;

        $sheet->setCellValue('A' . $row, 'Propinas');
        $sheet->setCellValue(
            'B' . $row,
            $propinas['propina'] ?? 0
        );



        /* $pago = model('pagosModel')
            ->id_forma_pago($id_apertura);

        if (!empty($pago)) {

            foreach ($pago as $keyPago) {

                $nombre_comercial = model('clasePagoModel')
                    ->select('nombre')
                    ->where('id', $keyPago['id_clase_pago'])
                    ->first();

                $total = model('pagosModel')
                    ->selectSum('transferencia')
                    ->where('id_clase_pago !=', 0)
                    ->where(
                        'id_clase_pago',
                        $keyPago['id_clase_pago']
                    )
                    ->where('id_apertura', $id_apertura)
                    ->first();

                $nombre = $nombre_comercial['nombre']
                    ?? 'Sin nombre';

                $monto = $total['transferencia'] ?? 0;

                $row++;

                $sheet->setCellValue('A' . $row, $nombre);
                $sheet->setCellValue('B' . $row, $monto);
            }
        } */



        $pago = model('pagosModel')->id_forma_pago($id_apertura);

        if (!empty($pago)) {

            foreach ($pago as $keyPago) {

                $nombre_comercial = model('clasePagoModel')
                    ->select('nombre')
                    ->where('id', $keyPago['id_clase_pago'])
                    ->first();
                $monto = "";
                if ($keyPago['tabla_origen'] == 'pagos') {

                    $total = model('pagosModel')
                        ->selectSum('transferencia')
                        ->where('id_clase_pago !=', 0)
                        ->where('id_clase_pago', $keyPago['id_clase_pago'])
                        ->where('id_apertura', $id_apertura)
                        ->first();

                    $monto = $total['transferencia'] ?? 0;
                } elseif ($keyPago['tabla_origen'] == 'factura_forma_pago') {

                    $total = model('facturaFormaPagoModel')
                        ->selectSum('electronico')
                        ->where('id_clase_pago !=', 0)
                        ->where('id_clase_pago', $keyPago['id_clase_pago'])
                        ->where('id_apertura', $id_apertura)
                        ->first();

                    $monto = $total['transferencia'] ?? 0;
                } else {
                    continue;
                }

                $nombre = $nombre_comercial['nombre'] ?? 'Sin nombre';

                $row++;

                $sheet->setCellValue('A' . $row, $nombre);
                $sheet->setCellValue('B' . $row, $monto);
            }
        }


        $total_efectivo = model('pagosModel')
            ->selectSum('efectivo')
            ->where('id_apertura', $id_apertura)
            ->first();

        $abonos_efectivo = model('facturaFormaPagoModel')->selectSum('efectivo')
            ->where('id_apertura', $id_apertura)
            ->where('tipo_movimiento', 2)
            ->first();
        $row++;

        $sheet->setCellValue('A' . $row, 'EFECTIVO');

        $sheet->setCellValue(
            'B' . $row,
            $total_efectivo['efectivo'] + $abonos_efectivo['efectivo'] ?? 0
        );









        $row++;

        $sheet->setCellValue('A' . $row, 'DESCUENTOS');

        $decuentos = model('pagosModel')->selectSum('descuentos')->where('id_apertura', $id_apertura)->first();

        $sheet->setCellValue(
            'B' . $row,
            $decuentos['descuentos']
        );



        $row++;

        $sheet->setCellValue('A' . $row, 'Total ingresos');

        /*   $sheet->setCellValue(
            'B' . $row,
            (($transferencia['transferencia'] ?? 0)
                + ($efectivo['efectivo'] ?? 0))
                + ($decuentos['descuentos'] ?? 0)
        ); */

        $sheet->setCellValue(
            'B' . $row,
            (($transferencia['transferencia'] ?? 0)
                + ($efectivo['efectivo'] ?? 0)
                + $abonos_efectivo['efectivo']
            )
        );


        foreach (range('A', 'L') as $columna) {

            $sheet->getColumnDimension($columna)
                ->setAutoSize(true);
        }



        $writer = new Xlsx($spreadsheet);

        $writer->save($file_name);

        header(
            'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );

        header(
            'Content-Disposition: attachment; filename="' .
                basename($file_name) .
                '"'
        );

        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');

        header(
            'Content-Length: ' . filesize($file_name)
        );

        flush();

        readfile($file_name);

        unlink($file_name);

        exit;
    }



    function consolidado_ventas()
    {

        $id_apertura = $this->request->getPost('id_apertura');

        $ventas_electronicas = model('pagosModel')->set_ventas_electronicas($id_apertura);
        $ventas_pos = model('pagosModel')->set_ventas_pos($id_apertura);


        $returnData = array(
            "resultado" => 1,
            "ventas_electronicas" => "$" . number_format($ventas_electronicas[0]['valor'], 0, ",", "."),
            "ventas_pos" => "$" . number_format($ventas_pos[0]['valor'], 0, ",", "."),
            "total" => " $" . number_format($ventas_pos[0]['valor'] + $ventas_electronicas[0]['valor'], 0, ",", ".")
        );
        echo  json_encode($returnData);
    }


    function retiros()
    {
        $id_apertura = $this->request->getPost('id_apertura');


        $retiros = model('retiroFormaPagoModel')->where('id_apertura', $id_apertura)->findAll();
        $total_retiros = model('retiroFormaPagoModel')->selectSum('valor')->where('id_apertura', $id_apertura)->findAll();

        $returnData = array(
            "resultado" => 1,
            "retiros" => view('consultas/retiros', [
                'retiros' => $retiros,
                'total_retiros' => $total_retiros[0]['valor']
            ])

        );
        echo  json_encode($returnData);
    }
    function devoluciones()
    {
        $id_apertura = $this->request->getPost('id_apertura');


        //$devoluciones = model('detalleDevolucionVentaModel')->where('id_apertura', $id_apertura)->findAll();

        $devoluciones = model('detalleDevolucionVentaModel')->getDevoluciones($id_apertura);

        $total_devoluciones = model('detalleDevolucionVentaModel')->selectSum('valor_total_producto')->where('id_apertura', $id_apertura)->findAll();

        $returnData = array(
            "resultado" => 1,
            "devoluciones" => view('consultas/devoluciones', [
                'devoluciones' => $devoluciones,
                "total_devoluciones" => $total_devoluciones[0]['valor_total_producto']
            ]),


        );
        echo  json_encode($returnData);
    }

    function productos_borrados()
    {

        $productos = model('productosBorradosModel')->getProductosBorrados(date('Y-m-d'), date('Y-m-d'));

        return view('consultas/productos_borrados', [
            'productos' => $productos
        ]);
    }
    function datos_productos_borrados()
    {

        $fecha_inicial = $this->request->getPost('fecha_inicial');
        $fecha_final = $this->request->getPost('fecha_final');
        $opcion = $this->request->getPost('periodo');


        /*  $fecha_inicial = '2025-09-24';
        $fecha_final = date('Y-m-d');
        $opcion = 2; */


        if ($opcion == 1) {
            $temp_fecha_inicial = model('productosBorradosModel')->get_fecha_inicial();
            $fecha_inicial = $temp_fecha_inicial[0]['fecha_inicial'];

            $temp_fecha_final = model('productosBorradosModel')->get_fecha_final();
            $fecha_final = $temp_fecha_final[0]['fecha_final'];
        }
        if ($opcion == 2) {

            //$fecha_inicial = $this->request->getPost('fecha_inicial');
            //$fecha_final = $this->request->getPost('fecha_final');

            $fecha_inicial = $fecha_inicial;
            $fecha_final = $fecha_final;
        }



        if ($opcion == 3) {

            $fecha_inicial = $this->request->getPost('fecha_inicial');
            $fecha_final = $this->request->getPost('fecha_final');
        }



        $productos = model('productosBorradosModel')->getProductosBorrados($fecha_inicial, $fecha_final);

        //dd($productos);


        $returnData = [
            'resultado' => 1, //No hay resultados
            'productos' => view('consultas/get_productos_borrados', [
                'productos' => $productos
            ])

        ];
        echo json_encode($returnData);
    }

    function reporte_costo()
    {
        return view('configuracion/costo');
    }

    function reporte_ventas()
    {
        return view('configuracion/ventas');
    }

    function datos_reporte_costo()
    {

        $fecha_inicial = $this->request->getGet('fecha_inicial');
        //$fecha_inicial = '2024-01-01';
        $fecha_final = $this->request->getGet('fecha_final');



        if (empty($fecha_inicial) and empty($fecha_final)) {

            $id_inicial = model('pagosModel')->selectMin('id')->first();
            $id_final = model('pagosModel')->selectMax('id')->first();

            $temp_fecha_inicial = model('pagosModel')->select('fecha')->where('id', $id_inicial['id'])->first();
            $temp_fecha_final = model('pagosModel')->select('fecha')->where('id', $id_final['id'])->first();

            $fecha_inicial = $temp_fecha_inicial['fecha'];
            $fecha_final = $temp_fecha_final['fecha'];
        }
        if (empty($fecha_final)) {
            /* 
            $id_final = model('pagosModel')->selectMax('id')->first();
            $temp_fecha_final = model('pagosModel')->select('fecha')->where('id', $id_final['id'])->first();
            $fecha_final = $temp_fecha_final['fecha']; */
            $fecha_final = $fecha_inicial;
        }


        //$fecha_final = '2024-03-13';
        $sql_count = '';
        $sql_data = '';

        $table_map = [
            0 => 'id',
            1 => 'fecha',
            2 => 'nit_cliente',
            3 => 'nombrescliente',
            4 => 'documento',
            5 => 'total_documento',

        ];



        $sql_count = "SELECT 
                            COUNT(pagos.id) AS total
                    FROM
                    pagos where fecha between '$fecha_inicial' and '$fecha_final'";

        $sql_data = "SELECT
                    id,
                    fecha,
                    documento,
                    total_documento,
                    id_factura,
                    id_estado,
                    nit_cliente,
                    id_estado,
                    id_factura
                FROM
                    pagos where fecha between '$fecha_inicial' and '$fecha_final'";

        $condition = "";

        if (!empty($valor_buscado)) {
            $condition .= " AND cliente.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR descripcionestado ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR cliente.nombrescliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR factura_venta.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR numerofactura_venta ILIKE '%" . $valor_buscado . "%'";
        }

        $sql_count .= $condition;
        $sql_data .= $condition;

        $total_count = $this->db->query($sql_count)->getRow();

        $sql_data .= " ORDER BY " . $table_map[$_GET['order'][0]['column']] . " " . $_GET['order'][0]['dir'] . " " . "LIMIT " . $_GET['length'] . " OFFSET " . $_GET['start'];

        $datos = $this->db->query($sql_data)->getResultArray();
        $data = [];

        foreach ($datos as $detalle) {
            $sub_array = array();

            $costo = model('kardexModel')->selectSum('costo')->where('id_factura', $detalle['id_factura'])->findAll();
            $iva = model('kardexModel')->selectSum('iva')->where('id_factura', $detalle['id_factura'])->findAll();
            $inc = model('kardexModel')->selectSum('ico')->where('id_factura', $detalle['id_factura'])->findAll();

            if ($detalle['id_factura'] == 8) {
                $temp_documento = model('facturaElectronicaModel')->select('numero')->where('id', $detalle['id_factura'])->first();
                $documento = $temp_documento['numero'];
            }

            if ($detalle['id_factura'] != 8) {
                $documento = $detalle['documento'];
            }

            $nombre_cliente = model('clientesModel')->select('nombrescliente')->where('nitcliente', $detalle['nit_cliente'])->first();
            $sub_array[] = $detalle['fecha'];
            $sub_array[] = $detalle['nit_cliente'];
            $sub_array[] =  $nombre_cliente['nombrescliente'];
            //$sub_array[] = $detalle['documento'];
            //$sub_array[] = $documento['numero'];


            if ($detalle['id_estado'] == 8) {
                $documento = model('facturaElectronicaModel')->select('numero')->where('id', $detalle['id_factura'])->first();
                $sub_array[] = $documento['numero'];
                //var_dump($documento);
            } else if ($detalle['id_estado'] != 8) {
                $sub_array[] = $detalle['documento'];
            }

            $sub_array[] = number_format($detalle['total_documento'], 0, ",", ".");
            $tipo_documento = model('estadoModel')->select('descripcionestado')->where('idestado', $detalle['id_estado'])->first();

            $sub_array[] = $tipo_documento['descripcionestado'];
            $sub_array[] = number_format($costo[0]['costo'], 0, ",", ".");
            $sub_array[] = number_format($detalle['total_documento'] - ($iva[0]['iva'] + $inc[0]['ico']), 0, ",", ".");
            $sub_array[] = number_format($iva[0]['iva'], 0, ",", ".");
            $sub_array[] = number_format($inc[0]['ico'], 0, ",", ".");


            $data[] = $sub_array;
        }


        $total_venta = model('pagosModel')->total_venta_costo($fecha_inicial, $fecha_final);
        $total_venta_iva_5 = model('kardexModel')->total_venta_iva_5_costo($fecha_inicial, $fecha_final);  //Total de la venta con impuestos 
        $venta_iva_5 = model('kardexModel')->venta_iva_5_costo($fecha_inicial, $fecha_final);  // Total del valor del iva 5 % 


        $total_venta_iva_19 = model('kardexModel')->total_venta_iva_19_costo($fecha_inicial, $fecha_final);  //Total de la venta con impuestos 
        $venta_iva_19 = model('kardexModel')->venta_iva_19_costo($fecha_inicial, $fecha_final);  // Total del valor del iva 5 % 

        $total_venta_inc = model('kardexModel')->total_venta_inc_costo($fecha_inicial, $fecha_final);  //Total de la venta con impuestos 
        $venta_inc = model('kardexModel')->venta_inc_costo($fecha_inicial, $fecha_final);  // Total del valor del iva 5 % 



        if (empty($base_iva_19[0]['iva'])) {
            $base_iva_019 = 0;
            $iva_19 = 0;
        }


        if (empty($base_iva_5[0]['iva'])) {
            $base_iva_5 = 0;
            $iva_5 = 0;
        }
        if (!empty($base_iva_5[0]['iva'])) {
            //$base_iva_5 = $total_venta_iva_5[0]['total'] - $base_iva_5[0]['iva'];
            $base_iva_5 = $total_venta_iva_5[0]['total'] - $venta_iva_5[0]['iva'];
            $iva_5 = $venta_iva_5[0]['iva'];
        }

        $costo = model('pagosModel')->costo($fecha_inicial, $fecha_final);


        $json_data = [
            'draw' => intval($this->request->getGEt(index: 'draw')),
            'recordsTotal' => $total_count->total,
            'recordsFiltered' => $total_count->total,
            'data' => $data,
            'total_venta' => number_format($total_venta[0]['total'], 0, ",", "."),
            'base_iva_19' => number_format($base_iva_019, 0, ",", "."),
            'iva_19' => 0,
            'base_iva_5' => number_format($base_iva_5, 0, ",", "."),
            'iva_5' => number_format($iva_5, 0, ",", "."),
            'inc' => number_format($venta_inc[0]['inc'], 0, ",", "."),
            'base_inc' => number_format($total_venta_inc[0]['total'] - $venta_inc[0]['inc'], 0, ",", "."),
            'fecha_inicial' => $fecha_inicial,
            'fecha_final' => $fecha_final,
            'costo' => number_format($costo[0]['costo'], 0, ",", ".")
        ];
        echo  json_encode($json_data);
    }

    /*  function datos_reporte_ventas()
    {
        $fecha_inicial = $this->request->getPost('fecha_inicial');
        //$fecha_inicial = '2023-11-30';
        $fecha_final = $this->request->getPost('fecha_final');
        //$fecha_final = '2023-11-30';



        //$id_facturas_pos = model('pagosModel')->get_id_pos($fecha_inicial, $fecha_final);
        $id_facturas = model('pagosModel')->get_id($fecha_inicial, $fecha_final);
        //$id_facturas_electronicas = model('pagosModel')->get_id_electronicas($fecha_inicial, $fecha_final);

        $total_costo = model('pagosModel')->get_costo_total($fecha_inicial, $fecha_final);
        $total_ico = model('pagosModel')->get_ico_total($fecha_inicial, $fecha_final);
        $total_iva = model('pagosModel')->get_iva_total($fecha_inicial, $fecha_final);
        $total_venta = model('pagosModel')->get_venta_total($fecha_inicial, $fecha_final);


        $base_iva = model('pagosModel')->get_base_iva($fecha_inicial, $fecha_final);
        $base_ico = model('pagosModel')->get_base_ico($fecha_inicial, $fecha_final);



        if (!empty($id_facturas)) {
            $returnData = [
                'resultado' => 1, //No hay resultados
                'datos' => view('consultas/tabla_ventas', [
                    'id_facturas' => $id_facturas,
                    'total_costo' => $total_costo[0]['total_costo'],
                    'total_ico' => $total_ico[0]['total_ico'],
                    'total_iva' => $total_iva[0]['total_iva'],
                    'total_venta' => $total_venta[0]['total_venta'],
                    "base_ico" => number_format($base_ico[0]['base_ico'], 0, ",", "."),
                    "base_iva" => number_format($base_iva[0]['base_iva'], 0, ",", "."),
                ]),
                'fecha_inicial' => $fecha_inicial,
                'fecha_final' => $fecha_final
            ];
            echo json_encode($returnData);
        }
        if (empty($id_facturas)) {
            $returnData = [
                'resultado' => 0, //No hay resultados

            ];
            echo json_encode($returnData);
        }
    } */


    public function datos_reporte_ventas()
    {
        //$valor_buscado = $_GET['search']['value'];
        $id_apertura = model('aperturaModel')->selectMax('id')->findAll();
        $apertura = $id_apertura[0]['id'];

        $sql_count = '';
        $sql_data = '';

        $table_map = [
            0 => 'id',
            1 => 'fecha',
            2 => 'nit_cliente',
            3 => 'nombrescliente',
            4 => 'documento',
            5 => 'total_documento',

        ];

        $sql_count = "SELECT 
                            COUNT(pagos.id) AS total
                    FROM
                    pagos where id_apertura=$apertura";

        $sql_data = "SELECT
                    id,
                    fecha,
                    documento,
                    total_documento,
                    id_factura,
                    id_estado,
                    nit_cliente,
                    id_estado,
                    id_factura
                FROM
                    pagos where id_apertura=$apertura";

        $condition = "";

        if (!empty($valor_buscado)) {
            $condition .= " AND cliente.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR descripcionestado ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR cliente.nombrescliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR factura_venta.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR numerofactura_venta ILIKE '%" . $valor_buscado . "%'";
        }

        $sql_count .= $condition;
        $sql_data .= $condition;

        $total_count = $this->db->query($sql_count)->getRow();

        $sql_data .= " ORDER BY " . $table_map[$_GET['order'][0]['column']] . " " . $_GET['order'][0]['dir'] . " " . "LIMIT " . $_GET['length'] . " OFFSET " . $_GET['start'];

        $datos = $this->db->query($sql_data)->getResultArray();
        $data = [];

        foreach ($datos as $detalle) {
            $sub_array = array();

            $costo = model('kardexModel')->selectSum('costo')->where('id_factura', $detalle['id_factura'])->findAll();
            $iva = model('kardexModel')->selectSum('iva')->where('id_factura', $detalle['id_factura'])->findAll();
            $inc = model('kardexModel')->selectSum('ico')->where('id_factura', $detalle['id_factura'])->findAll();

            if ($detalle['id_factura'] == 8) {
                $temp_documento = model('facturaElectronicaModel')->select('numero')->where('id', $detalle['id_factura'])->first();
                $documento = $temp_documento['numero'];
            }

            if ($detalle['id_factura'] != 8) {
                $documento = $detalle['documento'];
            }

            $nombre_cliente = model('clientesModel')->select('nombrescliente')->where('nitcliente', $detalle['nit_cliente'])->first();
            $sub_array[] = $detalle['fecha'];
            $sub_array[] = $detalle['nit_cliente'];
            $sub_array[] =  $nombre_cliente['nombrescliente'];
            // $sub_array[] = $detalle['documento'];
            $sub_array[] = $documento;
            $tipo_documento = model('estadoModel')->select('descripcionestado')->where('idestado', $detalle['id_estado'])->first();

            $sub_array[] = $tipo_documento['descripcionestado'];
            $sub_array[] = number_format($detalle['total_documento'] - ($iva[0]['iva'] + $inc[0]['ico']), 0, ",", ".");
            $sub_array[] = "$ " . number_format($iva[0]['iva'], 0, ",", ".");
            // $sub_array[] = number_format($detalle['total_documento'] - ($iva[0]['iva'] + $inc[0]['ico']), 0, ",", ".");
            //$sub_array[] = number_format($iva[0]['iva'], 0, ",", ".");
            $sub_array[] = number_format($inc[0]['ico'], 0, ",", ".");
            $sub_array[] = number_format($detalle['total_documento'], 0, ",", ".");


            $data[] = $sub_array;
        }
        $total_venta = model('pagosModel')->selectSum('valor')->where('id_apertura', $apertura)->findAll();


        $iva = model('kardexModel')->get_iva_reportes($apertura);
        $inc = model('kardexModel')->get_inc_reportes($apertura);



        $costo = model('pagosModel')->total_costo($apertura);
        $json_data = [
            'draw' => intval($this->request->getGEt(index: 'draw')),
            'recordsTotal' => $total_count->total,
            'recordsFiltered' => $total_count->total,
            'data' => $data,
            'total_venta' => "$ " . number_format($total_venta[0]['valor'], 0, ",", "."),
            'impuestos' => view('impuestos/impuestos', [
                'iva' => $iva,
                'inc' => $inc,
                'apertura' => $apertura
            ])

        ];

        echo  json_encode($json_data);
    }


    public function exportar_reporte_costo()
    {
        $dompdf = new Dompdf();

        // Configuración de opciones
        $options = $dompdf->getOptions();
        $options->set('isHtml5ParserEnabled', true);
        $dompdf->setOptions($options);

        // Obtener datos de la empresa
        $datos_empresa = model('empresaModel')->find();
        $id_regimen = $datos_empresa[0]['idregimen'];
        $regimen = model('regimenModel')->select('nombreregimen')->where('idregimen', $id_regimen)->first();
        $nombre_ciudad = model('ciudadModel')->select('nombreciudad')->where('idciudad', $datos_empresa[0]['idciudad'])->first();
        $nombre_departamento = model('departamentoModel')->select('nombredepartamento')->where('iddepartamento', $datos_empresa[0]['iddepartamento'])->first();

        // Fecha inicial y final (puedes obtenerlas del formulario)
        $fecha_inicial = $this->request->getPost('inicial');
        $fecha_final = $this->request->getPost('final');

        if (empty($fecha_inicial) or empty($fecha_final)) {
            $session = session();
            $session->setFlashdata('iconoMensaje', 'warning');
            return redirect()->to(base_url('reportes/reporte_costo'))->with('mensaje', 'No hay datos para el rango de fechas  ');
        }

        if (!empty($fecha_inicial) and !empty($fecha_final)) {
            // Obtener datos para el informe
            $id_facturas = model('pagosModel')->get_id($fecha_inicial, $fecha_final);
            $total_costo = model('pagosModel')->get_costo_total($fecha_inicial, $fecha_final);
            $total_ico = model('pagosModel')->get_ico_total($fecha_inicial, $fecha_final);
            $total_iva = model('pagosModel')->get_iva_total($fecha_inicial, $fecha_final);
            //$total_venta = model('pagosModel')->get_venta_total($fecha_inicial, $fecha_final);
            $total_venta = model('pagosModel')->get_venta_total($fecha_inicial, $fecha_final);
            $base_iva = model('pagosModel')->get_base_iva($fecha_inicial, $fecha_final);
            $base_ico = model('pagosModel')->get_base_ico($fecha_inicial, $fecha_final);

            // Cargar vista para el informe
            $html = view('consultas/pdf_costos', [
                'id_facturas' => $id_facturas,
                'total_costo' => number_format($total_costo[0]['total_costo'], 0, ",", "."),
                'total_ico' =>  number_format($total_ico[0]['total_ico'], 0, ",", "."),
                'total_iva' => number_format($total_iva[0]['total_iva'], 0, ",", "."),
                'total_venta' => number_format($total_venta[0]['total_venta'], 0, ",", "."),
                "nombre_comercial" => $datos_empresa[0]['nombrecomercialempresa'],
                "nombre_juridico" => $datos_empresa[0]['nombrejuridicoempresa'],
                "nit" => $datos_empresa[0]['nitempresa'],
                "nombre_regimen" => $regimen['nombreregimen'],
                "direccion" => $datos_empresa[0]['direccionempresa'],
                "nombre_ciudad" => $nombre_ciudad['nombreciudad'],
                "nombre_departamento" => $nombre_departamento['nombredepartamento'],
                "total_base" => number_format($total_venta[0]['total_venta'] - ($total_ico[0]['total_ico'] + $total_iva[0]['total_iva']), 0, ",", "."),
                "fecha_inicial" => $fecha_inicial,
                "fecha_final" => $fecha_final,
                //"base_ico" => number_format($total_venta[0]['total_venta'] - ($total_ico[0]['total_ico']), 0, ",", "."),
                //"base_iva" => number_format($total_venta[0]['total_venta'] - ($total_iva[0]['total_iva']), 0, ",", "."),
                "base_ico" => number_format($base_ico[0]['base_ico'], 0, ",", "."),
                "base_iva" => number_format($base_iva[0]['base_iva'], 0, ",", "."),
                "total_impuesto" => number_format(($total_ico[0]['total_ico'] + $total_iva[0]['total_iva']), 0, ",", ".")
            ]);

            // Cargar el HTML en Dompdf
            $dompdf->loadHtml($html);

            // Establecer el tamaño del papel a 'letter'
            $dompdf->setPaper('letter', 'portrait');

            // Renderizar el PDF
            $dompdf->render();

            // Descargar el PDF
            $dompdf->stream("Reporte_de_costos.pdf", array("Attachment" => true));
        }
    }
    public function exportar_reporte_costo_excel()
    {



        // Obtener datos de la empresa
        $datos_empresa = model('empresaModel')->find();
        $id_regimen = $datos_empresa[0]['idregimen'];
        $regimen = model('regimenModel')->select('nombreregimen')->where('idregimen', $id_regimen)->first();
        $nombre_ciudad = model('ciudadModel')->select('nombreciudad')->where('idciudad', $datos_empresa[0]['idciudad'])->first();
        $nombre_departamento = model('departamentoModel')->select('nombredepartamento')->where('iddepartamento', $datos_empresa[0]['iddepartamento'])->first();

        // Fecha inicial y final (puedes obtenerlas del formulario)
        $fecha_inicial = $this->request->getPost('inicial');
        $fecha_final = $this->request->getPost('final');

        if (empty($fecha_inicial) or empty($fecha_final)) {
            $session = session();
            $session->setFlashdata('iconoMensaje', 'warning');
            return redirect()->to(base_url('reportes/reporte_costo'))->with('mensaje', 'No hay datos para el rango de fechas  ');
        }

        if (!empty($fecha_inicial) and !empty($fecha_final)) {
            // Obtener datos para el informe
            $id_facturas = model('pagosModel')->get_id($fecha_inicial, $fecha_final);
            $total_costo = model('pagosModel')->get_costo_total($fecha_inicial, $fecha_final);
            $total_ico = model('pagosModel')->get_ico_total($fecha_inicial, $fecha_final);
            $total_iva = model('pagosModel')->get_iva_total($fecha_inicial, $fecha_final);
            //$total_venta = model('pagosModel')->get_venta_total($fecha_inicial, $fecha_final);
            $total_venta = model('pagosModel')->get_venta_total($fecha_inicial, $fecha_final);
            $base_iva = model('pagosModel')->get_base_iva($fecha_inicial, $fecha_final);
            $base_ico = model('pagosModel')->get_base_ico($fecha_inicial, $fecha_final);

            // Cargar vista para el informe
            return view('consultas/excel_costos', [
                'id_facturas' => $id_facturas,
                'total_costo' => number_format($total_costo[0]['total_costo'], 0, ",", "."),
                'total_ico' =>  number_format($total_ico[0]['total_ico'], 0, ",", "."),
                'total_iva' => number_format($total_iva[0]['total_iva'], 0, ",", "."),
                'total_venta' => number_format($total_venta[0]['total_venta'], 0, ",", "."),
                "nombre_comercial" => $datos_empresa[0]['nombrecomercialempresa'],
                "nombre_juridico" => $datos_empresa[0]['nombrejuridicoempresa'],
                "nit" => $datos_empresa[0]['nitempresa'],
                "nombre_regimen" => $regimen['nombreregimen'],
                "direccion" => $datos_empresa[0]['direccionempresa'],
                "nombre_ciudad" => $nombre_ciudad['nombreciudad'],
                "nombre_departamento" => $nombre_departamento['nombredepartamento'],
                "total_base" => number_format($total_venta[0]['total_venta'] - ($total_ico[0]['total_ico'] + $total_iva[0]['total_iva']), 0, ",", "."),
                "fecha_inicial" => $fecha_inicial,
                "fecha_final" => $fecha_final,
                //"base_ico" => number_format($total_venta[0]['total_venta'] - ($total_ico[0]['total_ico']), 0, ",", "."),
                //"base_iva" => number_format($total_venta[0]['total_venta'] - ($total_iva[0]['total_iva']), 0, ",", "."),
                "base_ico" => number_format($base_ico[0]['base_ico'], 0, ",", "."),
                "base_iva" => number_format($base_iva[0]['base_iva'], 0, ",", "."),
                "total_impuesto" => number_format(($total_ico[0]['total_ico'] + $total_iva[0]['total_iva']), 0, ",", ".")
            ]);

            // Cargar el HTML en Dompdf

        }
    }
    public function exportar_reporte_ventas()
    {
        $dompdf = new Dompdf();

        // Configuración de opciones
        $options = $dompdf->getOptions();
        $options->set('isHtml5ParserEnabled', true);
        $dompdf->setOptions($options);

        // Obtener datos de la empresa
        $datos_empresa = model('empresaModel')->find();
        $id_regimen = $datos_empresa[0]['idregimen'];
        $regimen = model('regimenModel')->select('nombreregimen')->where('idregimen', $id_regimen)->first();
        $nombre_ciudad = model('ciudadModel')->select('nombreciudad')->where('idciudad', $datos_empresa[0]['idciudad'])->first();
        $nombre_departamento = model('departamentoModel')->select('nombredepartamento')->where('iddepartamento', $datos_empresa[0]['iddepartamento'])->first();

        // Fecha inicial y final (puedes obtenerlas del formulario)
        $fecha_inicial = $this->request->getPost('inicial');
        $fecha_final = $this->request->getPost('final');

        if (empty($fecha_inicial) or empty($fecha_final)) {
            $session = session();
            $session->setFlashdata('iconoMensaje', 'warning');
            return redirect()->to(base_url('reportes/reportes_ventas'))->with('mensaje', 'No hay datos para el rango de fechas  ');
        }

        if (!empty($fecha_inicial) and !empty($fecha_final)) {
            // Obtener datos para el informe
            $id_facturas = model('pagosModel')->get_id($fecha_inicial, $fecha_final);
            $total_costo = model('pagosModel')->get_costo_total($fecha_inicial, $fecha_final);
            $total_ico = model('pagosModel')->get_ico_total($fecha_inicial, $fecha_final);
            $total_iva = model('pagosModel')->get_iva_total($fecha_inicial, $fecha_final);
            //$total_venta = model('pagosModel')->get_venta_total($fecha_inicial, $fecha_final);
            $total_venta = model('pagosModel')->get_venta_total($fecha_inicial, $fecha_final);

            // Cargar vista para el informe
            $html = view('consultas/pdf_ventas', [
                'id_facturas' => $id_facturas,
                'total_costo' => "$ " . number_format($total_costo[0]['total_costo'], 0, ",", "."),
                'total_ico' => "$ " . number_format($total_ico[0]['total_ico'], 0, ",", "."),
                'total_iva' => "$ " . number_format($total_iva[0]['total_iva'], 0, ",", "."),
                'total_venta' => "$ " . number_format($total_venta[0]['total_venta'], 0, ",", "."),
                "nombre_comercial" => $datos_empresa[0]['nombrecomercialempresa'],
                "nombre_juridico" => $datos_empresa[0]['nombrejuridicoempresa'],
                "nit" => $datos_empresa[0]['nitempresa'],
                "nombre_regimen" => $regimen['nombreregimen'],
                "direccion" => $datos_empresa[0]['direccionempresa'],
                "nombre_ciudad" => $nombre_ciudad['nombreciudad'],
                "nombre_departamento" => $nombre_departamento['nombredepartamento'],
                "total_base" => "$ " . number_format($total_venta[0]['total_venta'] - ($total_ico[0]['total_ico'] - $total_iva[0]['total_iva']), 0, ",", "."),
                "fecha_inicial" => $fecha_inicial,
                "fecha_final" => $fecha_final,
                "base_ico" => "$ " . number_format($total_venta[0]['total_venta'] - ($total_ico[0]['total_ico']), 0, ",", "."),
                "base_iva" => "$ " . number_format($total_venta[0]['total_venta'] - ($total_iva[0]['total_iva']), 0, ",", "."),
                "total_impuesto" => "$ " . number_format(($total_ico[0]['total_ico'] + $total_iva[0]['total_iva']), 0, ",", ".")
            ]);

            // Cargar el HTML en Dompdf
            $dompdf->loadHtml($html);

            // Establecer el tamaño del papel a 'letter'
            $dompdf->setPaper('letter', 'portrait');

            // Renderizar el PDF
            $dompdf->render();

            // Descargar el PDF
            $dompdf->stream("Reporte_de_ventas.pdf", array("Attachment" => true));
        }
    }
    public function exportar_reporte_ventas_excel()
    {




        // Obtener datos de la empresa
        $datos_empresa = model('empresaModel')->find();
        $id_regimen = $datos_empresa[0]['idregimen'];
        $regimen = model('regimenModel')->select('nombreregimen')->where('idregimen', $id_regimen)->first();
        $nombre_ciudad = model('ciudadModel')->select('nombreciudad')->where('idciudad', $datos_empresa[0]['idciudad'])->first();
        $nombre_departamento = model('departamentoModel')->select('nombredepartamento')->where('iddepartamento', $datos_empresa[0]['iddepartamento'])->first();

        // Fecha inicial y final (puedes obtenerlas del formulario)
        $fecha_inicial = $this->request->getPost('inicial');
        $fecha_final = $this->request->getPost('final');

        if (empty($fecha_inicial) or empty($fecha_final)) {
            $session = session();
            $session->setFlashdata('iconoMensaje', 'warning');
            return redirect()->to(base_url('reportes/reportes_ventas'))->with('mensaje', 'No hay datos para el rango de fechas  ');
        }

        if (!empty($fecha_inicial) and !empty($fecha_final)) {
            // Obtener datos para el informe
            $id_facturas = model('pagosModel')->get_id($fecha_inicial, $fecha_final);
            $total_costo = model('pagosModel')->get_costo_total($fecha_inicial, $fecha_final);
            $total_ico = model('pagosModel')->get_ico_total($fecha_inicial, $fecha_final);
            $total_iva = model('pagosModel')->get_iva_total($fecha_inicial, $fecha_final);
            //$total_venta = model('pagosModel')->get_venta_total($fecha_inicial, $fecha_final);
            $total_venta = model('pagosModel')->get_venta_total($fecha_inicial, $fecha_final);

            // Cargar vista para el informe
            return view('consultas/excel_ventas', [
                'id_facturas' => $id_facturas,
                'total_costo' => "$ " . number_format($total_costo[0]['total_costo'], 0, ",", "."),
                'total_ico' => "$ " . number_format($total_ico[0]['total_ico'], 0, ",", "."),
                'total_iva' => "$ " . number_format($total_iva[0]['total_iva'], 0, ",", "."),
                'total_venta' => "$ " . number_format($total_venta[0]['total_venta'], 0, ",", "."),
                "nombre_comercial" => $datos_empresa[0]['nombrecomercialempresa'],
                "nombre_juridico" => $datos_empresa[0]['nombrejuridicoempresa'],
                "nit" => $datos_empresa[0]['nitempresa'],
                "nombre_regimen" => $regimen['nombreregimen'],
                "direccion" => $datos_empresa[0]['direccionempresa'],
                "nombre_ciudad" => $nombre_ciudad['nombreciudad'],
                "nombre_departamento" => $nombre_departamento['nombredepartamento'],
                "total_base" => "$ " . number_format($total_venta[0]['total_venta'] - ($total_ico[0]['total_ico'] - $total_iva[0]['total_iva']), 0, ",", "."),
                "fecha_inicial" => $fecha_inicial,
                "fecha_final" => $fecha_final,
                "base_ico" => "$ " . number_format($total_venta[0]['total_venta'] - ($total_ico[0]['total_ico']), 0, ",", "."),
                "base_iva" => "$ " . number_format($total_venta[0]['total_venta'] - ($total_iva[0]['total_iva']), 0, ",", "."),
                "total_impuesto" => "$ " . number_format(($total_ico[0]['total_ico'] + $total_iva[0]['total_iva']), 0, ",", ".")
            ]);
        }
    }

    function editar_apertura()
    {

        $id_apertura = $this->request->getPost('id_apertura');
        $valor_apertura = model('aperturaModel')->select('valor')->where('id', $id_apertura)->first();
        $returnData = [
            'resultado' => 1,
            'valor' => number_format($valor_apertura['valor'], 0, ',', '.'),
            'id_apertura' => $id_apertura

        ];
        echo json_encode($returnData);
    }

    function cambiar_valor_apertura()
    {

        $id_apertura = $this->request->getPost('id_de_apertura');

        $data = [
            'valor' => str_replace(".", "", $this->request->getPost('nuevoValor'))
        ];

        $model = model('aperturaModel');
        $actualizar = $model->set($data);
        $actualizar = $model->where('id', $id_apertura);
        $actualizar = $model->update();


        /*   $session = session();
        $session->setFlashdata('iconoMensaje', 'success');
        return redirect()->to(base_url('consultas_y_reportes/datos_consultas_caja_por_fecha'))->with('mensaje', 'Edicion de apertura correcto  '); */

        $ultimo_apertura = model('aperturaModel')->selectMax('id')->first();
        $ultimo_id = $ultimo_apertura['id'];

        $estado = "";
        $movimientos = "";
        $fecha_cierre = "";
        $ingresos_efectivo = "";
        $ingresos_transaccion = "";
        $efectivo_cierre = "";
        $transaccion_cierre = "";
        $devoluciones = "";
        $retiros = "";
        $saldo = "";
        $propinas = "";

        $tiene_cierre = model('cierreModel')->select('fecha')->where('idapertura', $ultimo_id)->first();
        $fecha_apertura = model('aperturaModel')->select('fecha')->where('id', $ultimo_id)->first();
        $valor_apertura = model('aperturaModel')->select('valor')->where('id', $ultimo_id)->first();
        $fecha_y_hora_apertura = model('aperturaModel')->select('fecha_y_hora_apertura')->where('id', $ultimo_id)->first();

        $aperturas = model('aperturaModel')->findAll();

        if (!empty($aperturas)) {

            if (empty($tiene_cierre)) {
                $estado = "ABIERTA";
                $cierre = 'Sin cierre';

                $ingresos = model('pagosModel')->selectSum('efectivo')->where('id_apertura', $ultimo_apertura['id'])->findAll();
                $ingresos_efectivo = $ingresos[0]['efectivo'];

                $temp_propinas = model('pagosModel')->selectSum('propina')->where('id_apertura', $ultimo_apertura['id'])->findAll();
                $propinas = $temp_propinas[0]['propina'];


                $transaccion = model('pagosModel')->selectSum('transferencia')->where('id_apertura', $ultimo_apertura['id'])->findAll();
                $ingresos_transaccion = $transaccion[0]['transferencia'];


                $valor_cierre = 0;
                $devolucion_venta = model('detalleDevolucionVentaModel')->selectSum('valor_total_producto')->where('id_apertura', $ultimo_apertura['id'])->findAll();

                if (empty($devolucion_venta)) {
                    $devoluciones = 0;
                } else if (!empty($devolucion_venta)) {
                    $devoluciones = $devolucion_venta[0]['valor_total_producto'];
                }
                //$total_retiros = model('retiroFormaPagoModel')->total_retiros($fecha_y_hora_apertura['fecha_y_hora_apertura'], date('Y-m-d H:i:s'));
                $total_retiros = model('retiroFormaPagoModel')->selectSum('valor')->where('id_apertura', $ultimo_apertura['id'])->findAll();


                if (empty($total_retiros[0]['valor'])) {
                    $retiros = 0;
                }
                if (!empty($total_retiros[0]['valor'])) {
                    $retiros = $total_retiros[0]['valor'];
                }

                $efectivo_cierre = 0;
                $transaccion_cierre = 0;
                $saldo = 0;

                //$diferencia = ($efectivo_cierre + $transaccion_cierre) - (($ingresos_transaccion + $ingresos_efectivo + $valor_apertura['valor']) - ($retiros + $devoluciones));
                $diferencia =  (($ingresos_transaccion + $ingresos_efectivo + $valor_apertura['valor']) - ($retiros + $devoluciones)) - ($efectivo_cierre + $transaccion_cierre);
            }
            if (!empty($tiene_cierre)) {

                $estado = 'CERRADA';
                $fecha_cierre = model('cierreModel')->select('fecha')->where('idapertura', $ultimo_id)->first();
                $cierre = $fecha_cierre['fecha'];

                $fecha_y_hora_cierre = model('cierreModel')->select('fecha_y_hora_cierre')->where('idapertura', $ultimo_id)->first();
                $efectivo = model('pagosModel')->selectSum('efectivo')->where('id_apertura', $ultimo_id)->findAll();
                if (empty($efectivo)) {
                    $ingresos_efectivo = 0;
                } else if (!empty($efectivo)) {
                    $ingresos_efectivo = $efectivo[0]['efectivo'];
                }

                $transaccion = model('pagosModel')->selectSum('transferencia')->where('id_apertura', $ultimo_id)->findAll();
                if (empty($transaccion)) {
                    $ingresos_transaccion = 0;
                } else if (!empty($transaccion)) {
                    $ingresos_transaccion = $transaccion[0]['transferencia'];
                }
                $valor_cierre = 0;
                $devolucion_venta = model('devolucionModel')->sumar_devoluciones($fecha_y_hora_apertura['fecha_y_hora_apertura'], $fecha_y_hora_cierre['fecha_y_hora_cierre']);


                if (empty($devolucion_venta)) {
                    $devoluciones = 0;
                } else if (!empty($devolucion_venta)) {
                    $devoluciones = $devolucion_venta[0]['total_devoluciones'];
                }
                $id_cierre = model('cierreModel')->select('id')->where('idapertura', $ultimo_id)->first();
                $efectivo = model('cierreFormaPagoModel')->cierre_efectivo($id_cierre['id']);
                $transaccion = model('cierreFormaPagoModel')->cierre_transaccion($id_cierre['id']);

                if (!empty($efectivo)) {
                    $efectivo_cierre = $efectivo[0]['valor'];
                }
                if (empty($efectivo)) {
                    $efectivo_cierre = 0;
                }
                if (empty($transaccion)) {
                    $transaccion_cierre = 0;
                }
                if (!empty($transaccion)) {
                    $transaccion_cierre = $transaccion[0]['valor'];
                }

                $total_retiros = model('retiroFormaPagoModel')->total_retiros($fecha_y_hora_apertura['fecha_y_hora_apertura'], $fecha_y_hora_cierre['fecha_y_hora_cierre']);

                if (empty($total_retiros[0]['total_retiros'])) {
                    $retiros = 0;
                }
                if (!empty($total_retiros[0]['total_retiros'])) {
                    $retiros = $total_retiros[0]['total_retiros'];
                }


                $temp_propinas = model('pagosModel')->selectSum('propina')->where('id_apertura', $ultimo_id)->findAll();
                $propinas = $temp_propinas[0]['propina'];
                $diferencia =  (($ingresos_transaccion + $ingresos_efectivo + $valor_apertura['valor']) - ($retiros + $devoluciones)) - ($efectivo_cierre + $transaccion_cierre);
            }



            return view('consultas_y_reportes/datos_consultas_caja', [
                'estado' => $estado,
                'fecha_apertura' => $fecha_apertura['fecha'],
                'fecha_cierre' => $cierre,
                'valor_apertura' => "$" . number_format($valor_apertura['valor'], 0, ",", "."),
                'ingresos_efectivo' =>  "$" . number_format(($ingresos_efectivo + $ingresos_transaccion) - $propinas, 0, ",", "."),
                'ingresos_transaccion' =>  "$" . number_format($ingresos_transaccion, 0, ",", "."),
                'total_ingresos' =>  "$" . number_format(($ingresos_transaccion + $ingresos_efectivo) + $valor_apertura['valor'], 0, ",", "."),
                'efectivo_cierre' => "$" . number_format($efectivo_cierre, 0, ",", "."),
                'transaccion_cierre' => "$" . number_format($transaccion_cierre, 0, ",", "."),
                'total_cierre' => "$" . number_format($efectivo_cierre + $transaccion_cierre, 0, ",", "."),
                'devoluciones' => "$" . number_format($devoluciones, 0, ",", "."),
                'retiros' => "$" . number_format($retiros, 0, ",", "."),
                'propinas' => "$" . number_format($propinas, 0, ",", "."),
                'retirosmasdevoluciones' => "$" . number_format($retiros + $devoluciones, 0, ",", "."),
                'saldo_caja' => "$" . number_format(($valor_apertura['valor'] + $ingresos_efectivo + $ingresos_transaccion) - ($retiros + $devoluciones), 0, ",", "."),
                'diferencia' => "$" . number_format($diferencia, 0, ",", "."),
                'id_apertura' => $ultimo_id,
                'estado' => 1
            ]);
        }
    }
    function editar_cierre_efectivo()
    {

        $id_apertura = $this->request->getPost('id_apertura');
        $id_cierre = model('cierreModel')->select('id')->where('idapertura', $id_apertura)->first();

        if (!empty($id_cierre)) {


            /*          $valor_cierre = model('cierreFormaPagoModel')->select('valor')->where('idcierre', $id_cierre['id'])->first();
            $valor_cierre = model('cierreFormaPagoModel')->select('valor')->where('idpago', 1)->first(); */


            $valor_cierre = model('cierreFormaPagoModel')->cierre_efectivo($id_cierre['id']);


            $returnData = [
                'resultado' => 1,
                'id_cierre' => $id_cierre['id'],
                'valor_cierre' =>  number_format($valor_cierre[0]['valor'], 0, ",", "."),
                'id_forma_pago' => 1,
                'titulo' => 'Editar cierre efectivo '
            ];
            echo json_encode($returnData);
        }
        if (empty($id_cierre)) {

            $returnData = [
                'resultado' => 0,

            ];
            echo json_encode($returnData);
        }
    }
    function editar_cierre_transaccion()
    {

        $id_apertura = $this->request->getPost('id_apertura');
        $id_cierre = model('cierreModel')->select('id')->where('idapertura', $id_apertura)->first();

        if (!empty($id_cierre)) {

            /* $valor_cierre = model('cierreFormaPagoModel')->select('valor')->where('idcierre', $id_cierre['id'])->first();
            $valor_cierre = model('cierreFormaPagoModel')->select('valor')->where('idpago', 4)->first(); */

            $valor_cierre = model('cierreFormaPagoModel')->cierre_transaccion($id_cierre['id']);

            $returnData = [
                'resultado' => 1,
                'id_cierre' => $id_cierre['id'],
                'valor_cierre' =>  number_format($valor_cierre[0]['valor'], 0, ",", "."),
                'id_forma_pago' => 4,
                'titulo' => 'Editar cierre efectivo '
            ];
            echo json_encode($returnData);
        }
        if (empty($id_cierre)) {

            $returnData = [
                'resultado' => 0,

            ];
            echo json_encode($returnData);
        }
    }

    function cambiar_valor_cierre_efectivo()
    {

        $valor_cierre = $this->request->getPost('nuevoCierre');
        $id_cierre = $this->request->getPost('id_cierre');
        $id_apertura = model('cierreModel')->select('idapertura')->where('id', $id_cierre)->first();

        $id_forma_pago = $this->request->getPost('id_forma_pago');

        $fecha_apertura = model('aperturaModel')->select('fecha')->where('id', $id_apertura['idapertura'])->first();
        $valor_apertura = model('aperturaModel')->select('valor')->where('id', $id_apertura['idapertura'])->first();
        $fecha_y_hora_apertura = model('aperturaModel')->select('fecha_y_hora_apertura')->where('id', $id_apertura['idapertura'])->first();

        /*  $data = [
            'valor' => str_replace(".", "", $valor_cierre)
        ]; */

        $data = [
            'valor' => str_replace([".", ","], "", $valor_cierre)
        ];

        $model = model('cierreFormaPagoModel');
        $actualizar = $model->set($data);
        $actualizar = $model->where('idcierre', $id_cierre);
        $actualizar = $model->where('idpago', $id_forma_pago);
        $actualizar = $model->update();



        $estado = 'CERRADA';
        $fecha_cierre = model('cierreModel')->select('fecha')->where('idapertura', $id_apertura['idapertura'])->first();
        $cierre = $fecha_cierre['fecha'];

        $fecha_y_hora_cierre = model('cierreModel')->select('fecha_y_hora_cierre')->where('idapertura', $id_apertura['idapertura'])->first();
        $efectivo = model('pagosModel')->selectSum('efectivo')->where('id_apertura', $id_apertura['idapertura'])->findAll();
        if (empty($efectivo)) {
            $ingresos_efectivo = 0;
        } else if (!empty($efectivo)) {
            $ingresos_efectivo = $efectivo[0]['efectivo'];
        }

        $transaccion = model('pagosModel')->selectSum('transferencia')->where('id_apertura', $id_apertura['idapertura'])->findAll();
        if (empty($transaccion)) {
            $ingresos_transaccion = 0;
        } else if (!empty($transaccion)) {
            $ingresos_transaccion = $transaccion[0]['transferencia'];
        }
        $valor_cierre = 0;
        $devolucion_venta = model('devolucionModel')->sumar_devoluciones($fecha_y_hora_apertura['fecha_y_hora_apertura'], $fecha_y_hora_cierre['fecha_y_hora_cierre']);


        if (empty($devolucion_venta)) {
            $devoluciones = 0;
        } else if (!empty($devolucion_venta)) {
            $devoluciones = $devolucion_venta[0]['total_devoluciones'];
        }
        $id_cierre = model('cierreModel')->select('id')->where('idapertura', $id_apertura['idapertura'])->first();
        $efectivo = model('cierreFormaPagoModel')->cierre_efectivo($id_cierre['id']);
        $transaccion = model('cierreFormaPagoModel')->cierre_transaccion($id_cierre['id']);

        if (!empty($efectivo)) {
            $efectivo_cierre = $efectivo[0]['valor'];
        }
        if (empty($efectivo)) {
            $efectivo_cierre = 0;
        }
        if (empty($transaccion)) {
            $transaccion_cierre = 0;
        }
        if (!empty($transaccion)) {
            $transaccion_cierre = $transaccion[0]['valor'];
        }

        $total_retiros = model('retiroFormaPagoModel')->total_retiros($fecha_y_hora_apertura['fecha_y_hora_apertura'], $fecha_y_hora_cierre['fecha_y_hora_cierre']);

        if (empty($total_retiros[0]['total_retiros'])) {
            $retiros = 0;
        }
        if (!empty($total_retiros[0]['total_retiros'])) {
            $retiros = $total_retiros[0]['total_retiros'];
        }


        $temp_propinas = model('pagosModel')->selectSum('propina')->where('id_apertura', $id_apertura['idapertura'])->findAll();
        $propinas = $temp_propinas[0]['propina'];
        //$diferencia =  (($ingresos_transaccion + $ingresos_efectivo + $valor_apertura['valor']) - ($retiros + $devoluciones)) - ($efectivo_cierre + $transaccion_cierre);

        $efectivo_esperado = (
            $ingresos_transaccion +
            $ingresos_efectivo +
            $valor_apertura['valor']
        ) - (
            $retiros +
            $devoluciones
        );

        $total_cierre = $efectivo_cierre + $transaccion_cierre;

        $diferencia = $total_cierre - $efectivo_esperado;




        return view('consultas_y_reportes/datos_consultas_caja', [
            'estado' => $estado,
            'fecha_apertura' => $fecha_apertura['fecha'],
            'fecha_cierre' => $cierre,
            'valor_apertura' => "$" . number_format($valor_apertura['valor'], 0, ",", "."),
            'ingresos_efectivo' =>  "$" . number_format(($ingresos_efectivo + $ingresos_transaccion) - $propinas, 0, ",", "."),
            'ingresos_transaccion' =>  "$" . number_format($ingresos_transaccion, 0, ",", "."),
            'total_ingresos' =>  "$" . number_format(($ingresos_transaccion + $ingresos_efectivo) + $valor_apertura['valor'], 0, ",", "."),
            'efectivo_cierre' => "$" . number_format($efectivo_cierre, 0, ",", "."),
            'transaccion_cierre' => "$" . number_format($transaccion_cierre, 0, ",", "."),
            'total_cierre' => "$" . number_format($efectivo_cierre + $transaccion_cierre, 0, ",", "."),
            'devoluciones' => "$" . number_format($devoluciones, 0, ",", "."),
            'retiros' => "$" . number_format($retiros, 0, ",", "."),
            'propinas' => "$" . number_format($propinas, 0, ",", "."),
            'retirosmasdevoluciones' => "$" . number_format($retiros + $devoluciones, 0, ",", "."),
            'saldo_caja' => "$" . number_format(($valor_apertura['valor'] + $ingresos_efectivo + $ingresos_transaccion) - ($retiros + $devoluciones), 0, ",", "."),
            'diferencia' => "$" . number_format($diferencia, 0, ",", "."),
            'id_apertura' => $id_apertura['idapertura'],
            'estado' => 1
        ]);
    }



    public function data_table_reporte_costo()
    {
        //$valor_buscado = $_GET['search']['value'];
        $fecha_inicial = $this->request->getGet('fecha_inicial');
        $fecha_final = $this->request->getGet('fecha_final');
        //$fecha_inicial = '2024-10-15';
        //$fecha_final = date('Y-m-d');




        $sql_count = '';
        $sql_data = '';

        $table_map = [
            0 => 'id',
            1 => 'fecha',
            2 => 'nit_cliente',
            3 => 'nombrescliente',
            4 => 'documento',
            5 => 'total_documento',

        ];

        $sql_count = "SELECT 
                            COUNT(pagos.id) AS total
                    FROM
                    pagos where fecha BETWEEN '$fecha_inicial' and '$fecha_final'";

        $sql_data = "SELECT
                    id,
                    fecha,
                    documento,
                    total_documento,
                    id_factura,
                    id_estado,
                    nit_cliente,
                    id_estado,
                    id_factura
                FROM
                    pagos where fecha BETWEEN '$fecha_inicial' and '$fecha_final'";

        $condition = "";

        if (!empty($valor_buscado)) {
            $condition .= " AND cliente.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR descripcionestado ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR cliente.nombrescliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR factura_venta.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR numerofactura_venta ILIKE '%" . $valor_buscado . "%'";
        }

        $sql_count .= $condition;
        $sql_data .= $condition;



        $total_count = $this->db->query($sql_count)->getRow();

        $sql_data .= " ORDER BY " . $table_map[$_GET['order'][0]['column']] . " " . $_GET['order'][0]['dir'] . " " . "LIMIT " . $_GET['length'] . " OFFSET " . $_GET['start'];


        $datos = $this->db->query($sql_data)->getResultArray();
        $data = [];




        foreach ($datos as $detalle) {
            $sub_array = array();

            $costo = model('kardexModel')->selectSum('costo')->where('id_factura', $detalle['id_factura'])->findAll();


            $iva = model('kardexModel')->selectSum('iva')->where('id_factura', $detalle['id_factura'])->findAll();
            $inc = model('kardexModel')->selectSum('ico')->where('id_factura', $detalle['id_factura'])->findAll();

            $nombre_cliente = model('clientesModel')->select('nombrescliente')->where('nitcliente', $detalle['nit_cliente'])->first();
            $sub_array[] = $detalle['fecha'];
            $sub_array[] = $detalle['nit_cliente'];
            $sub_array[] =  $nombre_cliente['nombrescliente'];

            if ($detalle['id_estado'] == 8) {
                $documento = model('facturaElectronicaModel')->select('numero')->where('id', $detalle['id_factura'])->first();
                $sub_array[] = $documento['numero'];
                //var_dump($documento);
            } else if ($detalle['id_estado'] != 8) {
                $sub_array[] = $detalle['documento'];
            }


            $tipo_documento = model('estadoModel')->select('descripcionestado')->where('idestado', $detalle['id_estado'])->first();

            $sub_array[] = $tipo_documento['descripcionestado'];
            $sub_array[] = "$ " . number_format($costo[0]['costo'], 0, ",", ".");
            $sub_array[] = number_format($detalle['total_documento'] - ($iva[0]['iva'] + $inc[0]['ico']), 0, ",", ".");
            $sub_array[] = number_format($iva[0]['iva'], 0, ",", ".");
            $sub_array[] = number_format($inc[0]['ico'], 0, ",", ".");
            $sub_array[] = "$ " . number_format($detalle['total_documento'], 0, ",", ".");


            $data[] = $sub_array;
        }


        $total_venta = model('pagosModel')->get_total_ventas($fecha_inicial, $fecha_final);
        $costo = model('pagosModel')->total_costo($fecha_inicial, $fecha_final);
        $iva = model('kardexModel')->get_distinct_iva($fecha_inicial, $fecha_final);
        $inc = model('kardexModel')->get_distinct_inc($fecha_inicial, $fecha_final);


        $json_data = [
            'draw' => intval($this->request->getGEt(index: 'draw')),
            'recordsTotal' => $total_count->total,
            'recordsFiltered' => $total_count->total,
            'data' => $data,
            'total_venta' => number_format($total_venta[0]['valor'], 0, ",", "."),
            //'costo' => number_format($costo[0]['costo'], 0, ",", "."),
            'fecha_inicial' => $fecha_inicial,
            'fecha_final' => $fecha_final,
            /*  'impuestos' => view('impuestos/impuestos', [
                'iva' => $iva,
                'inc' => $inc,
                'costo_total' => $costo[0]['costo'],
                'venta_total' => number_format($total_venta[0]['valor'], 0, ",", ".")
            ])  */
        ];

        echo  json_encode($json_data);
    }

    public function pedidos_borrados()
    {
        //$valor_buscado = $_GET['search']['value'];

        $fecha_inicial = $this->request->getGET('fecha_inicial');
        $fecha_final = $this->request->getGET('fecha_final');



        if (empty($fecha_inicial) and empty($fecha_final)) {  // Criterio de busqueda desde el inicio 
            $id_min = model('pagosModel')->selectMin('id')->first();
            $id_max = model('pagosModel')->selectMax('id')->first();

            $temp_incial = model('pagosModel')->select('fecha')->where('id', $id_min['id'])->first();
            $temp_final = model('pagosModel')->select('fecha')->where('id', $id_max['id'])->first();

            $inicial = $temp_incial['fecha'];
            $final = $temp_final['fecha'];
        }

        if (!empty($fecha_inicial) and empty($fecha_final)) {  // Criterio de busqueda por una fecha 

            $inicial = $fecha_inicial;
            $final = $fecha_inicial;
        }
        if (!empty($fecha_inicial) and !empty($fecha_final)) {  // Criterio de busqueda por una fecha 

            $inicial = $fecha_inicial;
            $final = $fecha_final;
        }


        $temp_pedido = new PedidosBorrados();
        $pedidos = $temp_pedido->get_pedidos_borrados($inicial, $final);

        $sql_count = '';
        $sql_data = '';

        $sql_count = "SELECT
        count(id) as total from pedidos_borrados where fecha_eliminacion between '$inicial'  and '$final' ";

        $sql_data = "select * from pedidos_borrados where fecha_eliminacion between '$inicial'  and '$final' ";

        $table_map = [
            0 => 'id',
            1 => 'fecha',
            2 => 'nit_cliente',
            3 => 'nombrescliente',
            4 => 'documento',
            5 => 'total_documento',

        ];



        $condition = "";

        if (!empty($valor_buscado)) {
            $condition .= " AND cliente.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR descripcionestado ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR cliente.nombrescliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR factura_venta.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR numerofactura_venta ILIKE '%" . $valor_buscado . "%'";
        }

        $sql_count .= $condition;
        $sql_data .= $condition;

        $total_count = $this->db->query($sql_count)->getRow();

        $sql_data .= " ORDER BY " . $table_map[$_GET['order'][0]['column']] . " " . $_GET['order'][0]['dir'] . " " . "LIMIT " . $_GET['length'] . " OFFSET " . $_GET['start'];

        $datos = $this->db->query($sql_data)->getResultArray();
        $data = [];


        foreach ($datos as $detalle) {
            $sub_array = array();


            $sub_array[] = $detalle['fecha_eliminacion'];
            //$sub_array[] = $detalle['hora_eliminacion'];

            $hora_eliminacion = $detalle['hora_eliminacion'];

            // Convert the time to 12-hour format with AM/PM
            $hora_eliminacion_12hr = date("g:i A", strtotime($hora_eliminacion));

            // Add to the $sub_array
            $sub_array[] = $hora_eliminacion_12hr;

            $sub_array[] =  $detalle['fecha_creacion'];
            $sub_array[] = $detalle['numero_pedido'];
            $sub_array[] = "$ " . number_format($detalle['valor_pedido'], 0, ",", ".");

            $nombre_mesero =  model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $detalle['id_mesero'])->first();
            $usuario_eliminacion =  model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $detalle['usuario_eliminacion'])->first();
            $sub_array[] =  $nombre_mesero['nombresusuario_sistema'];

            $sub_array[] = $usuario_eliminacion['nombresusuario_sistema'];
            $sub_array[] = $detalle['justificacion'];
            $sub_array[] = '<a  class="btn btn-outline-success btn-icon " title="Ver productos eliminados() " onclick="productos_borrados(' . $detalle['numero_pedido'] . ')" >
       
                            
            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-search"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>       
            
            </a> ';

            $data[] = $sub_array;
        }
        $total_venta = model('eliminacionPedidosModel')->get_total_eliminados($inicial, $final);



        $json_data = [
            'draw' => intval($this->request->getGEt(index: 'draw')),
            'recordsTotal' => $total_count->total,
            'recordsFiltered' => $total_count->total,
            'data' => $data,
            'total_venta' => number_format($total_venta[0]['total'], 0, ",", ".")
        ];

        echo  json_encode($json_data);
    }

    public function pedidos_borrados_fechas()
    {
        //$valor_buscado = $_GET['search']['value'];
        $id_apertura = model('aperturaModel')->selectMax('id')->findAll();
        $apertura = $id_apertura[0]['id'];

        $sql_count = '';
        $sql_data = '';

        $table_map = [
            0 => 'id',
            1 => 'fecha',
            2 => 'nit_cliente',
            3 => 'nombrescliente',
            4 => 'documento',
            5 => 'total_documento',

        ];

        $sql_count = "SELECT
                            count(id) as total from pedidos_borrados ";

        $sql_data = "select * from pedidos_borrados ";

        $condition = "";

        if (!empty($valor_buscado)) {
            $condition .= " AND cliente.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR descripcionestado ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR cliente.nombrescliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR factura_venta.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR numerofactura_venta ILIKE '%" . $valor_buscado . "%'";
        }

        $sql_count .= $condition;
        $sql_data .= $condition;

        $total_count = $this->db->query($sql_count)->getRow();

        $sql_data .= " ORDER BY " . $table_map[$_GET['order'][0]['column']] . " " . $_GET['order'][0]['dir'] . " " . "LIMIT " . $_GET['length'] . " OFFSET " . $_GET['start'];

        $datos = $this->db->query($sql_data)->getResultArray();
        $data = [];


        foreach ($datos as $detalle) {
            $sub_array = array();


            $sub_array[] = $detalle['fecha_eliminacion'];
            $sub_array[] = $detalle['hora_eliminacion'];
            $sub_array[] =  $detalle['fecha_creacion'];
            $sub_array[] = $detalle['numero_pedido'];
            $sub_array[] = "$ " . number_format($detalle['valor_pedido'], 0, ",", ".");

            $nombre_mesero =  model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $detalle['id_mesero'])->first();
            $usuario_eliminacion =  model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $detalle['usuario_eliminacion'])->first();
            $sub_array[] =  $nombre_mesero['nombresusuario_sistema'];

            $sub_array[] = $usuario_eliminacion['nombresusuario_sistema'];

            $data[] = $sub_array;
        }
        $total_venta = model('eliminacionPedidosModel')->selectSum('valor_pedido')->findAll();


        $costo = model('pagosModel')->total_costo($apertura);
        $json_data = [
            'draw' => intval($this->request->getGEt(index: 'draw')),
            'recordsTotal' => $total_count->total,
            'recordsFiltered' => $total_count->total,
            'data' => $data,
            'total_venta' => number_format($total_venta[0]['valor_pedido'], 0, ",", "."),
            'costo' => number_format($costo[0]['costo'], 0, ",", ".")
        ];

        echo  json_encode($json_data);
    }

    public function exportarExcel()
    {
        // Para evitar límites
        ini_set('memory_limit', '1024M');
        set_time_limit(300);

        // Ruta donde están los JSON
        $ruta = 'C:/Users/Usuario/Desktop/JSON';
        $archivos = glob($ruta . '/*.json');

        if (!$archivos) {
            return "No se encontraron archivos JSON.";
        }

        $rows = [];

        foreach ($archivos as $archivo) {

            $contenido = file_get_contents($archivo);
            $data = json_decode($contenido, true);

            // JSON dañado
            if (json_last_error() !== JSON_ERROR_NONE) {
                log_message('error', "JSON inválido en: $archivo - " . json_last_error_msg());
                continue;
            }

            // No trae usuarios
            if (!isset($data['usuarios']) || !is_array($data['usuarios'])) {
                log_message('error', "Archivo sin usuarios: $archivo");
                continue;
            }

            foreach ($data['usuarios'] as $usuario) {

                $servicios = $usuario['servicios'];

                if (isset($servicios['medicamentos'])) {
                    foreach ($servicios['medicamentos'] as $item) {
                        $rows[] = $this->flattenRow($data, $usuario, $item, 'medicamento');
                    }
                }

                if (isset($servicios['otrosServicios'])) {
                    foreach ($servicios['otrosServicios'] as $item) {
                        $rows[] = $this->flattenRow($data, $usuario, $item, 'otrosServicio');
                    }
                }

                if (isset($servicios['consultas'])) {
                    foreach ($servicios['consultas'] as $item) {
                        $rows[] = $this->flattenRow($data, $usuario, $item, 'consulta');
                    }
                }
            }
        }

        if (empty($rows)) {
            return "No hay datos para exportar.";
        }

        // Crear Excel
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 🔐 TODAS LAS COLUMNAS en formato TEXTO
        $sheet->getStyle('A:ZZ')->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

        // Encabezados
        $headers = array_keys($rows[0]);
        $sheet->fromArray($headers, null, 'A1');

        // Filas con texto real (sin comillas)
        foreach ($rows as $i => $row) {
            $col = 'A';
            $excelRow = $i + 2;

            foreach ($row as $value) {
                $sheet->setCellValueExplicit(
                    $col . $excelRow,
                    $value,
                    \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                );
                $col++;
            }
        }

        // Guardar archivo
        $filename = 'export_json_total.xlsx';
        $filepath = WRITEPATH . $filename;

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($filepath);

        return $this->response->download($filepath, null);
    }



    private function flattenRow(array $data, array $usuario, array $item, string $tipo): array
    {
        $row = [];

        // Datos generales del JSON (menos usuarios)
        foreach ($data as $k => $v) {
            if ($k === 'usuarios') continue;
            $row[$k] = $this->safeValue($v);
        }

        // Datos del usuario
        foreach ($usuario as $k => $v) {
            if ($k === 'servicios') continue;
            $row["usuario_" . $k] = $this->safeValue($v);
        }

        // Datos del item (servicio)
        foreach ($item as $k => $v) {
            $row[$tipo . "_" . $k] = $this->safeValue($v);
        }

        return $row;
    }


    private function safeValue($value)
    {
        if (is_array($value) || is_object($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        // 👇 SI ES NÚMERO LARGO, DEVOLVER COMO STRING SIN COMILLA
        if (is_numeric($value) && strlen((string)$value) >= 10) {
            return (string)$value;
        }

        return (string)$value;
    }
}
