<?php

namespace App\Controllers\factura_pos;

use App\Controllers\BaseController;
use \DateTime;
use \DateTimeZone;
use IntlDateFormatter;


require APPPATH . "Controllers/mike42/autoload.php";

use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use App\Libraries\Inventario;



class facturaDirectaController extends BaseController
{
    public function index()
    {
        return view('home/home');
    }

    public function facturacion()
    {

        $efectivo = $_POST['efectivo'];
        $transaccion = $_POST['transaccion'];
        $valor_venta = $_POST['valor_venta'];
        $nit_cliente = $_POST['nit_cliente'];
        $id_usuario = $_POST['id_usuario'];
        $estado = $_POST['estado'];
        $total_pagado = $_POST['total_pagado'];
        $descuento = $_POST['descuento'];
        $propina = $_POST['propina'];



        /*       $efectivo = 20.000;
        $transaccion = '';
        $valor_venta = 60.000;
        $nit_cliente = 22222222;
        $id_usuario = 6;
        $estado = 1;
        $total_pagado = 70.000;
        $descuento = 10000;
        $propina = 10000;   */


        if (empty($transaccion)) {
            $transaccion = 0;
        }

        $valor_factura = model('pedidoPosModel')->select('valor_total')->where('fk_usuario', $id_usuario)->first();


        if (empty($efectivo)) {
            $efectivo = 0;
        }

        if ($estado == 4) {
            $saldo = $valor_factura['valor_total'];
        } else if ($estado != 4) {
            $saldo = 0;
        }




        $efectivo_sin_punto = str_replace(".", "", $efectivo);
        $transaccion_sin_punto = str_replace(".", "", $transaccion);
        $valor_venta_sin_punto = str_replace(".", "", $valor_venta);
        $total_pagado_sin_punto = str_replace(".", "", $total_pagado);


        $fecha = DateTime::createFromFormat('U.u', microtime(TRUE));
        $fecha->setTimeZone(new DateTimeZone('America/Bogota'));
        $fecha_y_hora = $fecha->format('Y-m-d H:i:s.u');
        if ($valor_venta_sin_punto <= $total_pagado_sin_punto) {
            $id_regimen = model('empresaModel')->select('idregimen')->first();

            $fecha = date("Y-m-d ");
            $hora = date("H:i:s");

            $numero_factura = model('consecutivosModel')->select('numeroconsecutivo')->where('idconsecutivos', '8')->first();
            $id_resolucion_dian = model('consecutivosModel')->select('numeroconsecutivo')->Where('idconsecutivos', 6)->first();
            $prefijo_factura = model('dianModel')->select('inicialestatica')->where('iddian', $id_resolucion_dian['numeroconsecutivo'])->first();

            $serie = model('consecutivosModel')->select('numeroconsecutivo')->where('idconsecutivos', '14')->first();

            $observaciones_genereles = model('pedidoPosModel')->select('nota_general')->where('fk_usuario', $id_usuario)->first();
            $valor_total = model('pedidoPosModel')->select('valor_total')->where('fk_usuario', $id_usuario)->first();


            $numero_de_factura = '';

            if ($estado == 6 or $estado == 7) {  //Esto es es cuando es remision bien sea de contado o crédito 
                $consectivo_remision = model('consecutivosModel')->select('numeroconsecutivo')->where('idconsecutivos', '11')->first();
                $numero_de_factura = $consectivo_remision['numeroconsecutivo'];

                $incremento = [
                    'numeroconsecutivo' => $consectivo_remision['numeroconsecutivo'] + 1
                ];

                $num_consecutivo = model('consecutivosModel');
                $num_consecutivo = $num_consecutivo->set($incremento);
                $num_consecutivo = $num_consecutivo->where('idconsecutivos', 11);
                $num_consecutivo = $num_consecutivo->update();
            }

            if ($estado == 1 or $estado == 2 or $estado == 3) { // Esto es cuando la factura es credito contado o pendiente 

                $numero_de_factura = $prefijo_factura['inicialestatica'] . "-" . $numero_factura['numeroconsecutivo'];
            }

            $data = [
                'numerofactura_venta' => $numero_de_factura,
                'nitcliente' => $nit_cliente,
                'idusuario_sistema' => $id_usuario,
                'idcaja' => 1,
                'idestado' => $estado,
                'fecha_factura_venta' => $fecha,
                'horafactura_venta' => $hora,
                'descuentofactura_venta' => 0,
                'fechalimitefactura_venta' => $fecha,
                'aplica_descuento' => false,
                'estado' => true,
                'serie' => $serie['numeroconsecutivo'],
                'id_resolucion_dian' => $id_resolucion_dian['numeroconsecutivo'],
                'observaciones_generales' => $observaciones_genereles['nota_general'],
                'fk_usuario_mesero' => $id_usuario,
                'valor_factura' => $valor_total['valor_total'],
                'saldo' => 0,
                'fecha_y_hora_factura_venta' => $fecha_y_hora,
                'descuento' => $descuento,
                'propina' => $propina
            ];

            $serie_update  = $serie['numeroconsecutivo'] + 1;

            $incremento = model('consecutivosModel')->update_serie($serie_update);
            //Guardado en la tabla factura Venta 

            $factuta_venta = model('facturaVentaModel')->insert($data);

            $numero_facturaUpdate = [
                'numeroconsecutivo' => $numero_factura['numeroconsecutivo'] + 1
            ];

            if ($prefijo_factura == 0) {
                $update_numero_factura = [
                    'numero_factura' => $prefijo_factura['inicialestatica'] . $numero_factura['numeroconsecutivo']
                ];
            }
            if ($prefijo_factura != 0) {
                $update_numero_factura = [
                    'numero_factura' => $numero_factura['numeroconsecutivo']
                ];
            }

            //Actualizacion en la tabla pedido columna numero_factura
            //$num_fact = model('pedidosPosModel');

            $num_fact = model('pedidoPosModel');
            $numero_factura = $num_fact->set($update_numero_factura);
            $numero_factura = $num_fact->where('fk_usuario', $id_usuario);
            $numero_factura = $num_fact->update();


            //Actualizacion de la tabla consecutivos 
            $model = model('consecutivosModel');
            $numero_factura = $model->set($numero_facturaUpdate);
            $numero_factura = $model->where('idconsecutivos', 8);
            $numero_factura = $model->update();
            //Registros de los productos que estan la tabla producto_pedido y que vamos a facturar 
            $pk_pedido_pos = model('pedidoPosModel')->select('id')->where('fk_usuario', $id_usuario)->first();

            $productos = model('productoPedidoPosModel')->where('pk_pedido_pos', $pk_pedido_pos['id'])->find();

            foreach ($productos as $detalle) {
                $valor_venta_producto = model('productoModel')->select('valorventaproducto')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();
                $aplica_ico = model('productoModel')->select('aplica_ico')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();
                $codigo_categoria = model('productoModel')->select('codigocategoria')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();

                if ($aplica_ico['aplica_ico'] == 't') {

                    $id_ico_producto = model('productoModel')->select('id_ico_producto')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();

                    $valor_imco = model('icoConsumoModel')->select('valor_ico')->where('id_ico', $id_ico_producto)->first();
                    $valor_ico = ($valor_imco['valor_ico'] / 100) + 1;
                    $valor_antes_de_ico = $detalle['valor_unitario'] / $valor_ico;
                    $valor_venta_real = $valor_antes_de_ico;

                    $impuesto_al_consumo = $detalle['valor_unitario'] - $valor_venta_real;


                    if ($valor_imco['valor_ico'] == 0) {
                        $valor_unitario = $valor_venta_producto['valorventaproducto'];
                    }

                    if ($valor_imco['valor_ico'] != 0) {
                        $val_uni = $valor_venta_producto['valorventaproducto'] / $valor_ico;
                        $valor_unitario = $valor_venta_producto['valorventaproducto'] - $val_uni;
                    }

                    $id_medida = model('productoMedidaModel')->select('idvalor_unidad_medida')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();
                    $total = model('pedidoPosModel')->select('valor_total')->where('fk_usuario', $id_usuario)->first();

                    $precio_costo = model('productoModel')->select('precio_costo')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();
                    $id_factura = model('facturaVentaModel')->where('idusuario_sistema', $id_usuario)->insertID;

                    $numero_factura = model('pedidoPosModel')->select('numero_factura')->where('fk_usuario', $id_usuario)->first();



                    $producto_factura_venta = [
                        'numerofactura_venta' =>  $prefijo_factura['inicialestatica'] . "-" . $numero_factura['numero_factura'],
                        'codigointernoproducto' => $detalle['codigointernoproducto'],
                        'cantidadproducto_factura_venta' => $detalle['cantidad_producto'],
                        'valorunitarioproducto_factura_venta' => $valor_unitario,
                        'idmedida' => $id_medida['idvalor_unidad_medida'],
                        'idcolor' => 0,
                        'valor_descuento' => 0, //pendiente de ajuste
                        'valor_recargo' => 0,
                        'valor_iva' => 0,
                        'retorno' => false,
                        'valor' => 0,
                        'costo' => $precio_costo['precio_costo'],
                        'id_factura' => $id_factura,
                        'valor_venta_real' =>  $valor_venta_real,
                        'impoconsumo' => 0,
                        'total' => $detalle['valor_total'],
                        'valor_ico' => $valor_imco,  //Deberia de ser el 8 
                        'impuesto_al_consumo' => $impuesto_al_consumo,
                        'iva' => 0,
                        'id_iva' => 1,
                        'aplica_ico' => true,
                        'valor_total_producto' => $detalle['valor_unitario'],
                        'fecha_y_hora_venta' => $fecha_y_hora,
                        'fecha_venta' => date('Y-m-d'),
                        'id_categoria' => $codigo_categoria['codigocategoria']
                    ];

                    $insertar = model('productoFacturaVentaModel')->insert($producto_factura_venta);


                    /**
                     * Consultar el tipo de inventario y descontarlo
                     */
                    $id_tipo_inventario = model('productoModel')->select('id_tipo_inventario')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();
                    if ($id_tipo_inventario['id_tipo_inventario'] == 1) {
                        $cantidad_inventario = model('inventarioModel')->select('cantidad_inventario')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();
                        $inventario_final = $cantidad_inventario['cantidad_inventario'] - $detalle['cantidad_producto'];

                        $data = [
                            'cantidad_inventario' => $inventario_final,

                        ];
                        $model = model('inventarioModel');
                        $actualizar = $model->set($data);
                        $actualizar = $model->where('codigointernoproducto', $detalle['codigointernoproducto']);
                        $actualizar = $model->update();
                    } elseif ($id_tipo_inventario['id_tipo_inventario'] == 3) {

                        $producto_fabricado = model('productoFabricadoModel')->select('*')->where('prod_fabricado', $detalle['codigointernoproducto'])->find();


                        foreach ($producto_fabricado as $detall) {
                            $descontar_de_inventario = $detalle['cantidad_producto'] * $detall['cantidad'];

                            //echo $descontar_de_inventario."</br>"; ok

                            $cantidad_inventario = model('inventarioModel')->select('cantidad_inventario')->where('codigointernoproducto', $detall['prod_proceso'])->first();

                            $data = [
                                'cantidad_inventario' => $cantidad_inventario['cantidad_inventario'] - $descontar_de_inventario,

                            ];

                            $model = model('inventarioModel');
                            $actualizar = $model->set($data);
                            $actualizar = $model->where('codigointernoproducto', $detall['prod_proceso']);
                            $actualizar = $model->update();
                        }
                    }
                } else if ($aplica_ico['aplica_ico'] == 'f') {

                    //Valor del producto de la tabla producto 
                    $valor_venta_producto = model('productoModel')->select('valorventaproducto')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();
                    $id_iva = model('productoModel')->select('idiva')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();
                    $porcentaje_iva = model('ivaModel')->select('valoriva')->where('idiva ', $id_iva['idiva'])->first();

                    if ($porcentaje_iva['valoriva'] == 0) {
                        $valor_unitario = $valor_venta_producto['valorventaproducto'];
                        $valor_venta_real = $detalle['valor_unitario'];
                        $iva = 0;
                    }
                    if ($porcentaje_iva['valoriva'] != 0) {
                        $valor_porcentaje_iva = ($porcentaje_iva['valoriva'] / 100) + 1;
                        $valor_unitario = $valor_venta_producto['valorventaproducto'] / $valor_porcentaje_iva;
                        $valor_venta_real = $detalle['valor_unitario'] / $valor_porcentaje_iva;
                        $iva = $detalle['valor_unitario'] - $valor_venta_real;
                    }
                    $valor_imco = 0;

                    $id_medida = model('productoMedidaModel')->select('idvalor_unidad_medida')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();

                    $total = model('PedidoPosModel')->select('valor_total')->where('fk_usuario', $id_usuario)->first();

                    $precio_costo = model('productoModel')->select('precio_costo')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();
                    $id_factura = model('facturaVentaModel')->where('idusuario_sistema', $id_usuario)->insertID;
                    $numero_factura = model('pedidoPosModel')->select('numero_factura')->where('fk_usuario', $id_usuario)->first();

                    $id_iva = model('productoModel')->select('idiva')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();
                    $producto_factura_venta = [
                        'numerofactura_venta' => $prefijo_factura['inicialestatica'] . "-" . $numero_factura['numero_factura'],
                        'codigointernoproducto' => $detalle['codigointernoproducto'],
                        'cantidadproducto_factura_venta' => $detalle['cantidad_producto'],
                        'valorunitarioproducto_factura_venta' => $valor_unitario,
                        'idmedida' => $id_medida['idvalor_unidad_medida'],
                        'idcolor' => 0,
                        'valor_descuento' => 0, //pendiente de ajuste
                        'valor_recargo' => 0,
                        'valor_iva' => $porcentaje_iva['valoriva'],
                        'retorno' => false,
                        'valor' => 0,
                        'costo' => $precio_costo['precio_costo'],
                        'id_factura' => $id_factura,
                        'valor_venta_real' =>  $valor_venta_real,
                        'impoconsumo' => 0,
                        'total' => $detalle['valor_total'],
                        'valor_ico' => $valor_imco, //
                        'impuesto_al_consumo' => 0,
                        'iva' => $iva,
                        'id_iva' => $id_iva['idiva'],
                        'aplica_ico' => false,
                        'valor_total_producto' => $detalle['valor_unitario'],
                        'fecha_y_hora_venta' => $fecha_y_hora,
                        'fecha_venta' => date('Y-m-d'),
                        'id_categoria' => $codigo_categoria['codigocategoria']

                    ];

                    $insertar = model('productoFacturaVentaModel')->insert($producto_factura_venta);
                    /**
                     * Consultar el tipo de inventario y descontarlo
                     */
                    $id_tipo_inventario = model('productoModel')->select('id_tipo_inventario')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();

                    if ($id_tipo_inventario['id_tipo_inventario'] == 1) {
                        $cantidad_inventario = model('inventarioModel')->select('cantidad_inventario')->where('codigointernoproducto', $detalle['codigointernoproducto'])->first();
                        $inventario_final = $cantidad_inventario['cantidad_inventario'] - $detalle['cantidad_producto'];

                        $data = [
                            'cantidad_inventario' => $inventario_final,

                        ];
                        $model = model('inventarioModel');
                        $actualizar = $model->set($data);
                        $actualizar = $model->where('codigointernoproducto', $detalle['codigointernoproducto']);
                        $actualizar = $model->update();
                    } elseif ($id_tipo_inventario['id_tipo_inventario'] == 3) {

                        $producto_fabricado = model('productoFabricadoModel')->select('*')->where('prod_fabricado', $detalle['codigointernoproducto'])->find();


                        foreach ($producto_fabricado as $detall) {
                            $descontar_de_inventario = $detalle['cantidad_producto'] * $detall['cantidad'];

                            $cantidad_inventario = model('inventarioModel')->select('cantidad_inventario')->where('codigointernoproducto', $detall['prod_proceso'])->first();



                            $resultado = $cantidad_inventario['cantidad_inventario'] - $descontar_de_inventario;

                            $data = [
                                'cantidad_inventario' => $resultado,

                            ];


                            $model = model('inventarioModel');
                            $actualizar = $model->set($data);
                            $actualizar = $model->where('codigointernoproducto', $detall['prod_proceso']);
                            $actualizar = $model->update();
                        }
                    }
                }
            }

            $numero_factura = model('pedidoPosModel')->select('numero_factura')->where('fk_usuario', $id_usuario)->first();

            if ($efectivo_sin_punto == 0 and $transaccion_sin_punto > 0) {
                $pago_transaccion = $valor_venta_sin_punto;
                $pago_efectivo = 0;
            }
            if ($efectivo_sin_punto > 0 and $transaccion_sin_punto == 0) {
                $pago_transaccion = 0;
                $pago_efectivo = $valor_venta_sin_punto;
            }

            if ($efectivo_sin_punto > 0 and $transaccion_sin_punto > 0) {
                $temp = $valor_venta_sin_punto - $efectivo_sin_punto;
                $pago_transaccion = $temp;
                $pago_efectivo = $efectivo_sin_punto;
            }

            $factura_forma_pago_efectivo = [

                'numerofactura_venta' =>  $prefijo_factura['inicialestatica'] . "-" . $numero_factura['numero_factura'],
                'idusuario' => $id_usuario,
                'idcaja' => 1,
                'idforma_pago' => 1,
                'fechafactura_forma_pago' => $fecha,
                'hora' => $hora,
                //'valorfactura_forma_pago' => $efectivo_sin_punto,
                'valorfactura_forma_pago' =>  $pago_efectivo,
                'idturno' => 1,
                'valor_pago' => $efectivo_sin_punto,
                'id_factura' => $id_factura,
                'fecha_y_hora_forma_pago' => $fecha_y_hora
            ];


            $factura_forma_pago_transaccion = [

                'numerofactura_venta' =>  $prefijo_factura['inicialestatica'] . "-" . $numero_factura['numero_factura'],
                'idusuario' => $id_usuario,
                'idcaja' => 1,
                'idforma_pago' => 4,
                'fechafactura_forma_pago' => $fecha,
                'hora' => $hora,
                //'valorfactura_forma_pago' => $transaccion_sin_punto,
                'valorfactura_forma_pago' => $pago_transaccion,
                'idturno' => 1,
                'valor_pago' => $transaccion_sin_punto,
                'id_factura' => $id_factura,
                'fecha_y_hora_forma_pago' => $fecha_y_hora
            ];


            $valorfactura_forma_pago = model('pedidoPosModel')->select('valor_total')->where('fk_usuario', $id_usuario)->first();

            $id_facturacion = model('consecutivosModel')->select('numeroconsecutivo')->where('idconsecutivos', '6')->first();
            $factura = model('consecutivosModel')->select('numeroconsecutivo')->where('idconsecutivos', '8')->first();
            $alerta = model('dianModel')->select('alerta_facturacion')->where('iddian', $id_facturacion['numeroconsecutivo'])->first();
            $rango_final = model('dianModel')->select('rangofinaldian')->where('iddian', $id_facturacion['numeroconsecutivo'])->first();

            $resultado = "";
            $num_facturas = "";
            $result = $rango_final['rangofinaldian'] - $factura['numeroconsecutivo'];

            if ($result <= $alerta['alerta_facturacion']) {
                $resultado = 0;
            }
            if ($result > $alerta['alerta_facturacion']) {
                $resultado = 1;
            }

            if ($efectivo_sin_punto > 0 and $transaccion_sin_punto == 0) {
                $insert_efectivo = model('facturaFormaPagoModel')->insert($factura_forma_pago_efectivo);

                $pk_pedido_pos = model('pedidoPosModel')->select('id')->where('fk_usuario', $id_usuario)->first();
                $borrar_producto_pedido = model('productoPedidoPosModel')->where('pk_pedido_pos', $pk_pedido_pos['id']);
                $borrar_producto_pedido->delete();


                //$iva = model('productoFacturaVentaModel')->selectSum('iva')->where('id_factura', $id_factura)->find();
                //$ico = model('productoFacturaVentaModel')->selectSum('i')->where('id_factura', $id_factura)->find();
                $cantidad_iva = model('productoFacturaVentaModel')->impuestos($id_factura);
                $iva_temp = 0;
                $ico_temp = 0;
                $venta_real_temp = 0;
                foreach ($cantidad_iva  as $detalle) {
                    $iva = $detalle['cantidadproducto_factura_venta'] * $detalle['iva'];
                    $impuesto_al_consumo = $detalle['cantidadproducto_factura_venta'] * $detalle['impuesto_al_consumo'];
                    $total_iva = $iva + $iva_temp;
                    $iva_temp = $total_iva;

                    $total_ico = $impuesto_al_consumo + $ico_temp;
                    $ico_temp = $total_ico;

                    $sub_total = $detalle['valor_venta_real'] * $detalle['cantidadproducto_factura_venta'];
                    $sub_totales = $sub_total + $venta_real_temp;
                    $venta_real_temp = $sub_totales;
                }


                $total = model('productoFacturaVentaModel')->selectSum('total')->where('id_factura', $id_factura)->find();

                $returnData = array(
                    "id_factura" => $id_factura,
                    "resultado" => 1,
                    "efectivo" => number_format($efectivo_sin_punto, 0, ",", "."),
                    "cambio" => number_format($efectivo_sin_punto - (($valorfactura_forma_pago['valor_total'] - $descuento) + $propina), 0, ",", "."),
                    "total" =>  number_format(($valorfactura_forma_pago['valor_total'] - $descuento) + $propina, 0, ",", "."),
                    "id_regimen" => 1,
                    "Sub_total" => number_format($sub_totales, 0, ",", "."),
                    "iva" => number_format($total_iva, 0, ",", "."),
                    "impuesto_al_consumo" => number_format($total_ico, 0, ",", "."),
                    //"total" => $total[0]['total'],
                    "result" => $resultado,
                    "facturas_restantes" => number_format($result, 0, ",", "."),
                    "pr" => 1
                );
                $borrar_pedido = model('pedidoPosModel')->where('fk_usuario', $id_usuario);
                $borrar_pedido->delete();
                echo  json_encode($returnData);

                $id_impresora = model('aperturaCajonMonederoModel')->select('fk_impresora')->first();
                $nombre = model('impresorasModel')->select('nombre')->where('id', $id_impresora['fk_impresora'])->first();
                $nombre_impresora = $nombre['nombre'];
                $connector = new WindowsPrintConnector($nombre_impresora);
                $printer = new Printer($connector);
                $printer->pulse();
                $printer->close();
            }
            if ($efectivo_sin_punto > 0 and $transaccion_sin_punto > 0) {
                $insert_efectivo = model('facturaFormaPagoModel')->insert($factura_forma_pago_efectivo);
                $insert_transaccion = model('facturaFormaPagoModel')->insert($factura_forma_pago_transaccion);

                $pk_pedido_pos = model('pedidoPosModel')->select('id')->where('fk_usuario', $id_usuario)->first();
                $borrar_producto_pedido = model('productoPedidoPosModel')->where('pk_pedido_pos', $pk_pedido_pos['id']);
                $borrar_producto_pedido->delete();

                $cantidad_iva = model('productoFacturaVentaModel')->impuestos($id_factura);
                $iva_temp = 0;
                $ico_temp = 0;
                $venta_real_temp = 0;
                foreach ($cantidad_iva  as $detalle) {
                    $iva = $detalle['cantidadproducto_factura_venta'] * $detalle['iva'];
                    $impuesto_al_consumo = $detalle['cantidadproducto_factura_venta'] * $detalle['impuesto_al_consumo'];
                    $total_iva = $iva + $iva_temp;
                    $iva_temp = $total_iva;

                    $total_ico = $impuesto_al_consumo + $ico_temp;
                    $ico_temp = $total_ico;

                    $sub_total = $detalle['valor_venta_real'] * $detalle['cantidadproducto_factura_venta'];
                    $sub_totales = $sub_total + $venta_real_temp;
                    $venta_real_temp = $sub_totales;
                }


                $total = model('productoFacturaVentaModel')->selectSum('total')->where('id_factura', $id_factura)->find();

                $returnData = array(
                    "id_factura" => $id_factura,
                    "efectivo" => number_format($efectivo_sin_punto + $transaccion_sin_punto, 0, ",", "."),
                    "cambio" => number_format(($efectivo_sin_punto + $transaccion_sin_punto) - (($valorfactura_forma_pago['valor_total'] - $descuento) + $propina), 0, ",", "."),
                    //"total" =>  number_format($valorfactura_forma_pago['valor_total'], 0, ",", "."),
                    //"total" =>  50000,
                    "id_regimen" => 1,
                    "Sub_total" => number_format($sub_totales, 0, ",", "."),
                    "iva" => number_format($total_iva, 0, ",", "."),
                    "impuesto_al_consumo" => number_format($total_ico, 0, ",", "."),
                    "total" => number_format(($total[0]['total'] - $descuento) + $propina, 0, ",", "."),
                    "result" => $resultado,
                    "facturas_restantes" => number_format($result, 0, ",", ".")
                );
                $borrar_pedido = model('pedidoPosModel')->where('fk_usuario', $id_usuario);
                $borrar_pedido->delete();
                echo  json_encode($returnData);
            }

            if ($efectivo_sin_punto == 0 and $transaccion_sin_punto > 0) {



                $insert_efectivo = model('facturaFormaPagoModel')->insert($factura_forma_pago_transaccion);

                $pk_pedido_pos = model('pedidoPosModel')->select('id')->where('fk_usuario', $id_usuario)->first();
                $borrar_producto_pedido = model('productoPedidoPosModel')->where('pk_pedido_pos', $pk_pedido_pos['id']);
                $borrar_producto_pedido->delete();


                //$iva = model('productoFacturaVentaModel')->selectSum('iva')->where('id_factura', $id_factura)->find();
                //$ico = model('productoFacturaVentaModel')->selectSum('i')->where('id_factura', $id_factura)->find();
                $cantidad_iva = model('productoFacturaVentaModel')->impuestos($id_factura);
                $iva_temp = 0;
                $ico_temp = 0;
                $venta_real_temp = 0;
                foreach ($cantidad_iva  as $detalle) {
                    $iva = $detalle['cantidadproducto_factura_venta'] * $detalle['iva'];
                    $impuesto_al_consumo = $detalle['cantidadproducto_factura_venta'] * $detalle['impuesto_al_consumo'];
                    $total_iva = $iva + $iva_temp;
                    $iva_temp = $total_iva;

                    $total_ico = $impuesto_al_consumo + $ico_temp;
                    $ico_temp = $total_ico;

                    $sub_total = $detalle['valor_venta_real'] * $detalle['cantidadproducto_factura_venta'];
                    $sub_totales = $sub_total + $venta_real_temp;
                    $venta_real_temp = $sub_totales;
                }


                $total = model('productoFacturaVentaModel')->selectSum('total')->where('id_factura', $id_factura)->find();

                $returnData = array(
                    "id_factura" => $id_factura,
                    "resultado" => 1,
                    "efectivo" => number_format($efectivo_sin_punto, 0, ",", "."),
                    "cambio" => number_format($transaccion_sin_punto - (($valorfactura_forma_pago['valor_total'] - $descuento) + $propina), 0, ",", "."),
                    //"total" =>  number_format($valorfactura_forma_pago['valor_total'], 0, ",", "."),
                    "id_regimen" => 1,
                    "Sub_total" => number_format($sub_totales, 0, ",", "."),
                    "iva" => number_format($total_iva, 0, ",", "."),
                    "impuesto_al_consumo" => number_format($total_ico, 0, ",", "."),
                    "total" => ($total[0]['total'] - $descuento) + $propina,
                    "result" => $resultado,
                    "facturas_restantes" => number_format($result, 0, ",", ".")
                );
                $borrar_pedido = model('pedidoPosModel')->where('fk_usuario', $id_usuario);
                $borrar_pedido->delete();
                echo  json_encode($returnData);
            }
        } else if ($valor_venta > $total_pagado) {

            $returnData = array(
                "resultado" => 0, //Falta plata  
            );
            echo  json_encode($returnData);
        }
    }


    public function factura_pos()
    {
        return redirect()->to(base_url('factura_pos/factura_pos'))->with('mensaje', 'Creación correcta');
    }

    public function eliminar_producto()
    {
        $id_tabla_producto = $_REQUEST['id_tabla_producto'];
        $codigo_interno_producto = model('productoPedidoPosModel')->select('codigointernoproducto')->where('id', $id_tabla_producto)->first();
        $nombre_producto = model('productoModel')->select('nombreproducto')->where('codigointernoproducto', $codigo_interno_producto['codigointernoproducto'])->first();
        $returnData = array(

            "resultado" => 1,
            "nombre_producto" => $nombre_producto['nombreproducto'],
        );
        echo  json_encode($returnData);
    }

    public function eliminacion_de_producto()
    {
        $id_tabla_producto = $_REQUEST['id_tabla_producto'];
        $numero_pedido = model('productoPedidoPosModel')->select('pk_pedido_pos')->where('id', $id_tabla_producto)->first();

        $borrar_producto_pedido = model('productoPedidoPosModel')->where('id', $id_tabla_producto);
        $borrar_producto_pedido->delete();

        $valor_total = model('productoPedidoPosModel')->selectSum('valor_total')->where('pk_pedido_pos', $numero_pedido['pk_pedido_pos'])->find();

        //echo $valor_total[0]['valor_total'] ; exit('valor_total');

        $data = [
            'valor_total' => $valor_total[0]['valor_total']
        ];

        $pedido_pos = model('pedidoPosModel');
        $numero_factura = $pedido_pos->set($data);
        $numero_factura = $pedido_pos->where('id', $numero_pedido['pk_pedido_pos']);
        $numero_factura = $pedido_pos->update();


        $productos_pedido_pos = model('productoPedidoPosModel')->producto_pedido_pos($numero_pedido['pk_pedido_pos']);
        $productos_del_pedido = view('productos_pedido_pos/productos_pedido', [
            "productos" => $productos_pedido_pos
        ]);
        $returnData = array(
            "resultado" => 1,
            "productos" => $productos_del_pedido,
            "total" => number_format($valor_total[0]['valor_total'], 0, ",", "."),
        );
        echo  json_encode($returnData);
    }

    function comanda_directa()
    {
        $id_usuario = $_REQUEST['id_usuario'];

        $hay_pedido = model('pedidoPosModel')->select('id')->where('fk_usuario', $id_usuario)->first();

        if (!empty($hay_pedido)) {

            $id_pedido = model('pedidoPosModel')->select('id')->where('fk_usuario', $id_usuario)->first();

            $items = model('productoPedidoModel')->productos_pedido_pos_sin_pedido($id_pedido['id']);


            if (!empty($items)) {

                $codigo_categoria = model('productoPedidoPosModel')->id_categoria($hay_pedido['id']);

                foreach ($codigo_categoria as $valor) {
                    $nombre_categoria = model('categoriasModel')->select('nombrecategoria')->where('codigocategoria', $valor['id_categoria'])->first();
                    $impresora = model('categoriasModel')->select('impresora')->where('codigocategoria', $valor['id_categoria'])->first();
                    $this->generar_comanda($hay_pedido['id'], $nombre_categoria['nombrecategoria'], $impresora['impresora'], $valor['id_categoria']);
                }
                $returnData = array(
                    "resultado" => 1, //Hay numero de pedido
                );
                echo  json_encode($returnData);
            } else if (empty($items)) {
                $returnData = array(
                    "resultado" => 0, //Hay numero de pedido
                );
                echo  json_encode($returnData);
            }
        } else  if (empty($hay_pedido)) {
            $returnData = array(
                "resultado" => 0, //Hay numero de pedido
            );
            echo  json_encode($returnData);
        }
    }
    public function generar_comanda($numero_pedido, $nombre_categoria, $id_impresora, $id_categoria)
    {



        $productos = model('productoPedidoPosModel')->imprimir_productos_pedido_pos($numero_pedido, $id_categoria);

        $nombre_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora)->first();

        $id_usuario = model('pedidoModel')->select('fk_usuario')->where('id', $numero_pedido)->first();
        $nombre_usuario = model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $id_usuario)->first();

        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);

        if (!empty($productos)) {
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setTextSize(1, 1);
            $printer->text("**" . $nombre_categoria . "**" . "\n");


            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setTextSize(1, 1);
            $printer->text("Pedido N°" . $numero_pedido . "\n");
            $printer->text("Fecha :" . "   " . date('d/m/Y ') . "\n");
            $printer->text("Hora  :" . "   " . date('h:i:s a', time()) . "\n");



            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("----------------------------------------------- \n");
            $printer->text("CÓDIGO   PRODUCTO      CANTIDAD     NOTAS  \n");
            $printer->text("----------------------------------------------- \n");


            $items = model('productoPedidoPosModel')->productos_pedido_pos($numero_pedido, $id_categoria);

            foreach ($productos as $productos) {

                $data = [
                    'impreso_en_comanda' => true,
                ];

                $actualizar = model('productoPedidoPosModel')->set($data);
                $actualizar = model('productoPedidoPosModel')->where('id', $productos['id']);
                $actualizar = model('productoPedidoPosModel')->update();
                $printer->setJustification(Printer::JUSTIFY_LEFT);
                $printer->setTextSize(2, 1);
                $printer->text($productos['nombreproducto'] . "\n");
                $printer->text("Cant. " . $productos['cantidad_producto'] . "\n");
                if (!empty($productos['nota_producto'])) {
                    $printer->setJustification(Printer::JUSTIFY_LEFT);
                    $printer->text("NOTAS:\n");
                    $printer->setJustification(Printer::JUSTIFY_LEFT);
                    $printer->text($productos['nota_producto'] . "\n");
                }
                $printer->text("-----------------------\n");
                $printer->text("\n");
            }


            $observaciones_genereles = model('pedidoPosModel')->select('nota_general')->where('id', $numero_pedido)->first();

            if (!empty($observaciones_genereles['nota_general'])) {
                $printer->setJustification(Printer::JUSTIFY_CENTER);
                $printer->setTextSize(1, 2);
                $printer->text("** OBSERVACIONES GENERALES **\n");
                $printer->text("\n");
                $printer->setJustification(Printer::JUSTIFY_LEFT);
                $printer->setTextSize(2, 1);
                $printer->text($observaciones_genereles['nota_general'] . "\n");
            }

            /*
            Cortamos el papel. Si nuestra impresora
            no tiene soporte para ello, no generará
            ningún error
            */
            $printer->cut();
        }
        /*
            Por medio de la impresora mandamos un pulso.
            Esto es útil cuando la tenemos conectada
            por ejemplo a un cajón
            */
        //$printer->pulse();
        $printer->close();
        # $printer = new Printer($connector);

        //$milibreria = new Ejemplolibreria();
        //$data = $milibreria->getRegistros();

    }

    function reporteCosto()
    {
        $fechaInicial = date('Y-m-d');
        $fechaFinal = date('Y-m-d');

        $productos = model('ReporteImpuestosModel')->getProductos($fechaInicial, $fechaFinal);

        //dd($productos);

        $idInicial = model('facturaElectronicaModel')->selectMin('id')->where('fecha', $fechaInicial)->first();
        $idFinal = model('facturaElectronicaModel')->selectMax('id')->where('fecha', $fechaFinal)->first();


        /*     if ($idInicial['id'] !== null && $idFinal['id'] !== null && $idInicial['id'] !== '' && $idFinal['id'] !== '') {
            $productos = model('itemFacturaElectronicaModel')->getProducto($idInicial['id'], $idFinal['id']);
        } else { */

        // $productos = "";
        //}

        //dd($productos);
        $total = model('ReporteImpuestosModel')->getTotal($fechaInicial, $fechaFinal);



        return view('reportes/costo_producto', [
            'productos' => $productos,
            'total' => $total
        ]);
    }

    function reporteCostoExcel() {}

    /* function BuscarReporteCosto()
    {

        $json = $this->request->getJSON();
        //$fechaInicial = $json->fecha_inicial;
        $fechaInicial = '2025-05-06';
        //$fechaFinal = $json->fecha_final;
        $fechaFinal = '2025-05-07';


        //$productos = model('ReporteImpuestosModel')->getProductos($fecha_inicial, $fecha_final);

        $tempIdInicial = model('facturaElectronicaModel')->selectMin('id')->where('fecha', $fechaInicial)->first();
        

        if (!empty($tempIdInicial['id'])){
            $idInicial=$tempIdInicial['id'];
            $tempIdFinal = model('facturaElectronicaModel')->selectMax('id')->where('fecha', $fechaFinal)->first();

            if (empty($tempIdFinal['id'])){

                $tempoIdFinal=model('facturaElectronicaModel')->selectMax('id')->where('fecha', $fechaInicial)->first();
                $idFinal=$tempoIdFinal['id'];

            }else if(!empty($tempIdFinal['id'])){
                $idFinal=$tempIdFinal['id'];
            }

        }

        if (!empty($idInicial) && !empty($idFinal)) {
            $productos = model('itemFacturaElectronicaModel')->getProducto($idInicial['id'], $idFinal['id']);

            $total = model('ReporteImpuestosModel')->getTotal($fechaInicial, $fechaFinal);

            return $this->response->setJSON([
                'response' => 'success',
                'productos' => view('reportes/costoProducto', [
                    'productos' => $productos
                ]),
                'total' => "Total  " . number_format($total[0]['total'], 0, '.', '.'),
                'iva' => "Iva  " . number_format($total[0]['iva'], 0, '.', '.'),
                'inc' => "Impoconsumo:  " . number_format($total[0]['inc'], 0, '.', '.')

            ]);
        } else {

            return $this->response->setJSON([
                'response' => 'false',
            ]);
        }
    } */

    public function BuscarReporteCosto()
    {
        $json = $this->request->getJSON();

        // Fechas fijas (puedes reemplazarlas por $json->fecha_inicial y $json->fecha_final cuando lo necesites)

        $json = $this->request->getJSON();

        $fechaInicial = $json->fecha_inicial;
        $fechaFinal = $json->fecha_final;
        //$fechaInicial = '2025-05-06';
        //$fechaFinal = '2025-05-07';



        $facturaModel = model('facturaElectronicaModel');

        // Obtener ID inicial
        //$tempIdInicial = $facturaModel->selectMin('id')->where('fecha', $fechaInicial)->first();

        $tempIdInicial = $facturaModel
            ->selectMin('id')
            ->where('fecha >=', $fechaInicial)
            ->where('fecha <=', $fechaFinal)
            ->first();


        $idInicial = $tempIdInicial['id'] ?? null;



        // Solo continuar si hay un ID inicial
        if ($idInicial !== null) {
            // Intentar obtener ID final por la fecha final
            //$tempIdFinal = $facturaModel->selectMax('id')->where('fecha', $fechaFinal)->first();

            $tempIdFinal = $facturaModel
                ->selectMax('id')
                ->where('fecha >=', $fechaInicial)
                ->where('fecha <=', $fechaFinal)
                ->first();

            $idFinal = $tempIdFinal['id'] ?? null;

            // Si no hay ID final, usar el máximo ID de la fecha inicial
            if ($idFinal === null) {
                $tempIdFinalAlt = $facturaModel->selectMax('id')->where('fecha', $fechaInicial)->first();
                $idFinal = $tempIdFinalAlt['id'] ?? null;
            }

            // Validar ambos ID
            if ($idFinal !== null) {
                // Obtener productos y totales
                $productoModel = model('itemFacturaElectronicaModel');
                $reporteModel = model('ReporteImpuestosModel');

                $productos = $productoModel->getProducto($idInicial, $idFinal);
                $total = $reporteModel->getTotal($fechaInicial, $fechaFinal);

                return $this->response->setJSON([
                    'response' => 'success',
                    'productos' => view('reportes/costoProducto', ['productos' => $productos]),
                    'total'    => "Total  " . number_format($total[0]['total'], 0, '.', '.'),
                    'iva'      => "Iva  " . number_format($total[0]['iva'], 0, '.', '.'),
                    'inc'      => "Impoconsumo:  " . number_format($total[0]['inc'], 0, '.', '.'),
                ]);
            }
        }

        // Si no hay IDs válidos
        return $this->response->setJSON([
            'response' => 'false',
        ]);
    }

    /* public function exportCostoExcel()
    {
        $fechaInicial = $this->request->getPost('fecha_inicial');
        $fechaFinal = $this->request->getPost('fecha_final');

        $empresaModel = model('empresaModel');
        $facturaModel = model('facturaElectronicaModel');
        $itemModel = model('itemFacturaElectronicaModel');
        $reporteModel = model('ReporteImpuestosModel');

        $datos_empresa = $empresaModel->datosEmpresa();

        // Validar y obtener ID inicial y final
        //$tempIdInicial = $facturaModel->selectMin('id')->where('fecha', $fechaInicial)->first();

        $tempIdInicial = $facturaModel
            ->selectMin('id')
            ->where('fecha >=', $fechaInicial)
            ->where('fecha <=', $fechaFinal)
            ->first();


        $idInicial = $tempIdInicial['id'] ?? null;

        $idFinal = null;
        if ($idInicial !== null) {
            //$tempIdFinal = $facturaModel->selectMax('id')->where('fecha', $fechaFinal)->first();


            $tempIdFinal = $facturaModel
                ->selectMax('id')
                ->where('fecha >=', $fechaInicial)
                ->where('fecha <=', $fechaFinal)
                ->first();


            $idFinal = $tempIdFinal['id'] ?? null;

            if ($idFinal === null) {
                $tempIdFinalAlt = $facturaModel->selectMax('id')->where('fecha', $fechaInicial)->first();
                $idFinal = $tempIdFinalAlt['id'] ?? null;
            }
        }

        // Validar que ambos IDs sean válidos
        if ($idInicial === null || $idFinal === null) {
            return redirect()->back()->with('error', 'No se encontraron facturas en el rango de fechas proporcionado.');
        }

        $productos = $itemModel->getProducto($idInicial, $idFinal);
        $total = $reporteModel->getTotal($fechaInicial, $fechaFinal);

        $file_name = 'Reporte de costos de ' . $fechaInicial . ' al ' . $fechaFinal . '.xlsx';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $spreadsheet->getDefaultStyle()->getFont()->setName('Aptos Narrow')->setSize(11);

        $headerStyle = [
            'font' => ['bold' => true, 'size' => 12, 'color' => ['argb' => '000000'], 'name' => 'Aptos Narrow'],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            //'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'F2F2F2']],
            //'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => '000000']]],
        ];

        // Encabezado empresa
        $sheet->setCellValue('A1', $datos_empresa[0]['nombrejuridicoempresa'])->mergeCells('A1:G1');
        $sheet->setCellValue('A2', 'NIT: ' . $datos_empresa[0]['nitempresa'])->mergeCells('A2:G2');
        $sheet->setCellValue('A3', 'PUNTO DE VENTA ' . $datos_empresa[0]['nombrecomercialempresa'])->mergeCells('A3:G3');

        foreach (['A1:G1', 'A2:G2', 'A3:G3'] as $range) {
            $sheet->getStyle($range)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        }

        $fmt = new IntlDateFormatter('es_ES', IntlDateFormatter::FULL, IntlDateFormatter::NONE, 'America/Bogota', IntlDateFormatter::GREGORIAN, "EEEE d 'de' MMMM 'de' y");
        $fecha_inicial_formateada = $fmt->format(new DateTime($fechaInicial));
        $fecha_final_formateada = $fmt->format(new DateTime($fechaFinal));

        $sheet->setCellValue('A4', 'REPORTE COSTO DE VENTA POR UNIDAD DE PRODUCTO  PERIODO: ' . $fecha_inicial_formateada . " AL " . $fecha_final_formateada);
        $sheet->mergeCells('A4:J4');
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

        // Encabezados de tabla
        $encabezados = ['Factura', 'Fecha', 'Código', 'Producto', 'Cantidad', 'Costo base sin IVA unidad', 'Costo base sin IVA total', 'Costo + IVA unidad', 'Costo + IVA total', 'Valor venta base unidad', 'Valor venta base total', 'ICO 8 % total', 'IVA 5 % total', 'IVA 19 % total', 'Total venta'];
        $col = 'A';
        foreach ($encabezados as $titulo) {
            $sheet->setCellValue($col . '8', $titulo);
            $col++;
        }
        $sheet->getStyle('A8:O8')->applyFromArray($headerStyle);

        // Datos
        $row = 9;
        foreach ($productos as $detalle) {
            $sheet->setCellValue("A$row", $detalle['numero']);
            $sheet->setCellValue("B$row", date('d/m/Y', strtotime($detalle['fecha'])));
            $sheet->setCellValue("C$row", $detalle['codigo']);
            $sheet->setCellValue("D$row", $detalle['nombreproducto']);
            $sheet->setCellValue("E$row", $detalle['cantidad']);
            $sheet->setCellValue("F$row", round($detalle['costo'], 0));
            $sheet->setCellValue("G$row", round($detalle['costo'] * $detalle['cantidad'], 0));

            $iva_porcentaje = is_numeric($detalle['iva']) ? $detalle['iva'] : 0;
            $valor_con_iva_unidad = $detalle['costo'] * (1 + $iva_porcentaje / 100);
            $valor_con_iva_total = $valor_con_iva_unidad * $detalle['cantidad'];
            $sheet->setCellValue("H$row", round($valor_con_iva_unidad, 0));
            $sheet->setCellValue("I$row", round($valor_con_iva_total, 0));

            $sheet->setCellValue("J$row", round($detalle['precio_unitario'], 0));
            $sheet->setCellValue("K$row", round($detalle['precio_unitario'] * $detalle['cantidad'], 0));

            $ico = ($detalle['icn'] == 8) ? ($detalle['neto'] - $detalle['precio_unitario']) * $detalle['cantidad'] : 0;
            $sheet->setCellValue("L$row", round($ico, 0));

            $iva5 = ($detalle['icn'] == 0 && $detalle['iva'] == 5) ? ($detalle['neto'] - $detalle['precio_unitario']) * $detalle['cantidad'] : 0;
            $sheet->setCellValue("M$row", round($iva5, 0));

            $iva19 = ($detalle['icn'] == 0 && $detalle['iva'] == 19) ? ($detalle['neto'] - $detalle['precio_unitario']) * $detalle['cantidad'] : 0;
            $sheet->setCellValue("N$row", round($iva19, 0));

            $sheet->setCellValue("O$row", round($detalle['total'], 0));
            $row++;
        }

        // Descargar archivo
        $writer = new Xlsx($spreadsheet);
        $writer->save($file_name);

        header("Content-Type: application/vnd.ms-excel");
        header('Content-Disposition: attachment; filename="' . basename($file_name) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length:' . filesize($file_name));
        flush();
        readfile($file_name);
        exit;
    } */



    public function exportCostoExcel()
    {
        try {

            //$fechaInicial = $this->request->getPost('fecha_inicial');
            $fechaInicial = $this->request->getPost('fecha_inicial');
            $fechaFinal   = $this->request->getPost('fecha_final');

            

            if (empty($fechaInicial) || empty($fechaFinal)) {
                return redirect()->back()->with(
                    'error',
                    'Debe seleccionar la fecha inicial y la fecha final.'
                );
            }

            $empresaModel = model('empresaModel');
            $facturaModel = model('facturaElectronicaModel');
            $itemModel    = model('itemFacturaElectronicaModel');

            $datos_empresa = $empresaModel->datosEmpresa();

            if (empty($datos_empresa)) {
                return redirect()->back()->with(
                    'error',
                    'No se encontraron los datos de la empresa.'
                );
            }

            // Buscar factura inicial
            $tempIdInicial = $facturaModel
                ->selectMin('id', 'id')
                ->where('fecha >=', $fechaInicial)
                ->where('fecha <=', $fechaFinal)
                ->first();

            $idInicial = $tempIdInicial['id'] ?? null;

            // Buscar factura final
            $tempIdFinal = $facturaModel
                ->selectMax('id', 'id')
                ->where('fecha >=', $fechaInicial)
                ->where('fecha <=', $fechaFinal)
                ->first();

            $idFinal = $tempIdFinal['id'] ?? null;

            if ($idInicial === null || $idFinal === null) {
                return redirect()->back()->with(
                    'error',
                    'No se encontraron facturas en el rango de fechas.'
                );
            }

            // Obtener productos del rango de facturas
            $productos = $itemModel->getProducto($idInicial, $idFinal);

            if (empty($productos) || !is_array($productos)) {
                return redirect()->back()->with(
                    'error',
                    'No se encontraron productos para exportar en el rango seleccionado.'
                );
            }

            // Crear Excel
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setTitle('Costo de venta');

            $spreadsheet->getDefaultStyle()->getFont()
                ->setName('Aptos Narrow')
                ->setSize(11);

            // Estilo encabezado
            $headerStyle = [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                    'name' => 'Aptos Narrow',
                    'color' => [
                        'argb' => '000000'
                    ]
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true
                ]
            ];

            // Datos de la empresa
            $sheet->setCellValue(
                'A1',
                $datos_empresa[0]['nombrejuridicoempresa'] ?? ''
            );

            $sheet->mergeCells('A1:O1');

            $sheet->setCellValue(
                'A2',
                'NIT: ' . ($datos_empresa[0]['nitempresa'] ?? '')
            );

            $sheet->mergeCells('A2:O2');

            $sheet->setCellValue(
                'A3',
                'PUNTO DE VENTA ' . ($datos_empresa[0]['nombrecomercialempresa'] ?? '')
            );

            $sheet->mergeCells('A3:O3');

            foreach (['A1:O1', 'A2:O2', 'A3:O3'] as $rango) {
                $sheet->getStyle($rango)->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }

            // Formato de fechas en español
            $fmt = new IntlDateFormatter(
                'es_ES',
                IntlDateFormatter::FULL,
                IntlDateFormatter::NONE,
                'America/Bogota',
                IntlDateFormatter::GREGORIAN,
                "EEEE d 'de' MMMM 'de' y"
            );

            $fechaInicialTexto = strtoupper(
                $fmt->format(new DateTime($fechaInicial))
            );

            $fechaFinalTexto = strtoupper(
                $fmt->format(new DateTime($fechaFinal))
            );

            $sheet->setCellValue(
                'A4',
                'REPORTE COSTO DE VENTA POR UNIDAD DE PRODUCTO PERIODO: ' .
                    $fechaInicialTexto .
                    ' AL ' .
                    $fechaFinalTexto
            );

            $sheet->mergeCells('A4:O4');

            $sheet->getStyle('A4')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Encabezados
            $encabezados = [
                'Factura',
                'Fecha',
                'Código',
                'Producto',
                'Cantidad',
                'Costo base sin IVA unidad',
                'Costo base sin IVA total',
                'Costo + IVA unidad',
                'Costo + IVA total',
                'Valor venta base unidad',
                'Valor venta base total',
                'ICO 8 % total',
                'IVA 5 % total',
                'IVA 19 % total',
                'Total venta'
            ];

            $col = 'A';

            foreach ($encabezados as $titulo) {
                $sheet->setCellValue($col . '8', $titulo);
                $col++;
            }

            $sheet->getStyle('A8:O8')->applyFromArray($headerStyle);

            $sheet->getRowDimension(8)->setRowHeight(35);

            // Función auxiliar para obtener campos sin errores
            $obtenerValor = static function (
                array $detalle,
                array $campos,
                $valorPorDefecto = 0
            ) {
                foreach ($campos as $campo) {
                    if (array_key_exists($campo, $detalle) && $detalle[$campo] !== null) {
                        return $detalle[$campo];
                    }
                }

                return $valorPorDefecto;
            };

            // Totales generales
            $totalCantidad       = 0;
            $totalCostoUnidad    = 0;
            $totalCosto          = 0;
            $totalCostoIVAUnidad = 0;
            $totalCostoIVA       = 0;
            $totalVentaUnidad    = 0;
            $totalVentaBase      = 0;
            $totalICO            = 0;
            $totalIVA5           = 0;
            $totalIVA19          = 0;
            $granTotal           = 0;

            $fila = 9;

            foreach ($productos as $detalle) {

                // Valores principales
                $cantidad = (float) $obtenerValor(
                    $detalle,
                    ['cantidad'],
                    0
                );

                $costoUnidad = (float) $obtenerValor(
                    $detalle,
                    ['costo', 'valor'],
                    0
                );

                $ivaPorcentaje = (float) $obtenerValor(
                    $detalle,
                    ['iva'],
                    0
                );

                $icoPorcentaje = (float) $obtenerValor(
                    $detalle,
                    ['ico', 'icn'],
                    0
                );

                $ventaUnidad = (float) $obtenerValor(
                    $detalle,
                    [
                        'precio_unitario',
                        'valor_unitario',
                        'valor_venta_base_unidad'
                    ],
                    0
                );

                // Costo base sin IVA
                $costoUnidad = round($costoUnidad, 0);

                $costoTotal = round(
                    $costoUnidad * $cantidad,
                    0
                );

                // Costo más IVA por unidad
                $valorConIVAUnidad = round(
                    $costoUnidad * (1 + ($ivaPorcentaje / 100)),
                    0
                );

                $valorConIVATotal = round(
                    $valorConIVAUnidad * $cantidad,
                    0
                );

                // Valor de venta base
                $ventaUnidad = round($ventaUnidad, 0);

                $ventaTotal = round(
                    $ventaUnidad * $cantidad,
                    0
                );

                // Impuestos
                $valorICO = (float) $obtenerValor(
                    $detalle,
                    ['valor_ico', 'ico_8_total'],
                    0
                );

                $valorIVA = (float) $obtenerValor(
                    $detalle,
                    ['valor_iva'],
                    0
                );

                // Si el modelo trae el impuesto calculado, utilizarlo
                if (array_key_exists('ico_8_total', $detalle)) {

                    $ico = (float) $detalle['ico_8_total'];
                } else {

                    $aplicaICO = $obtenerValor(
                        $detalle,
                        ['aplica_ico'],
                        false
                    );

                    if ($aplicaICO && $icoPorcentaje == 8) {
                        $ico = $valorICO;
                    } else {
                        $ico = 0;
                    }
                }

                if (array_key_exists('iva_5_total', $detalle)) {

                    $iva5 = (float) $detalle['iva_5_total'];
                } else {

                    $iva5 = ($ivaPorcentaje == 5)
                        ? $valorIVA
                        : 0;
                }

                if (array_key_exists('iva_19_total', $detalle)) {

                    $iva19 = (float) $detalle['iva_19_total'];
                } else {

                    $iva19 = ($ivaPorcentaje == 19)
                        ? $valorIVA
                        : 0;
                }

                // Total venta
                $totalVenta = (float) $obtenerValor(
                    $detalle,
                    ['total', 'total_venta'],
                    0
                );

                $totalVenta = round($totalVenta, 0);

                // Datos del producto
                $numero = $obtenerValor(
                    $detalle,
                    ['numero', 'numerodocumento'],
                    ''
                );

                $fecha = $obtenerValor(
                    $detalle,
                    ['fecha'],
                    ''
                );

                $codigo = $obtenerValor(
                    $detalle,
                    ['codigo'],
                    ''
                );

                $nombreProducto = $obtenerValor(
                    $detalle,
                    ['nombreproducto'],
                    ''
                );

                // Escribir fila
                $sheet->setCellValue("A$fila", $numero);

                $sheet->setCellValue(
                    "B$fila",
                    !empty($fecha)
                        ? date('d/m/Y', strtotime($fecha))
                        : ''
                );

                $sheet->setCellValue("C$fila", $codigo);
                $sheet->setCellValue("D$fila", $nombreProducto);
                $sheet->setCellValue("E$fila", $cantidad);
                $sheet->setCellValue("F$fila", $costoUnidad);
                $sheet->setCellValue("G$fila", $costoTotal);
                $sheet->setCellValue("H$fila", $valorConIVAUnidad);
                $sheet->setCellValue("I$fila", $valorConIVATotal);
                $sheet->setCellValue("J$fila", $ventaUnidad);
                $sheet->setCellValue("K$fila", $ventaTotal);
                $sheet->setCellValue("L$fila", $ico);
                $sheet->setCellValue("M$fila", $iva5);
                $sheet->setCellValue("N$fila", $iva19);
                $sheet->setCellValue("O$fila", $totalVenta);

                // Acumular totales
                $totalCantidad += $cantidad;
                $totalCostoUnidad += $costoUnidad;
                $totalCosto += $costoTotal;
                $totalCostoIVAUnidad += $valorConIVAUnidad;
                $totalCostoIVA += $valorConIVATotal;
                $totalVentaUnidad += $ventaUnidad;
                $totalVentaBase += $ventaTotal;
                $totalICO += $ico;
                $totalIVA5 += $iva5;
                $totalIVA19 += $iva19;
                $granTotal += $totalVenta;

                $fila++;
            }

            // Fila de totales
            $sheet->mergeCells("A$fila:D$fila");

            $sheet->setCellValue("A$fila", 'TOTAL GENERAL');

            $sheet->setCellValue("E$fila", $totalCantidad);
            $sheet->setCellValue("F$fila", $totalCostoUnidad);
            $sheet->setCellValue("G$fila", $totalCosto);
            $sheet->setCellValue("H$fila", $totalCostoIVAUnidad);
            $sheet->setCellValue("I$fila", $totalCostoIVA);
            $sheet->setCellValue("J$fila", $totalVentaUnidad);
            $sheet->setCellValue("K$fila", $totalVentaBase);
            $sheet->setCellValue("L$fila", $totalICO);
            $sheet->setCellValue("M$fila", $totalIVA5);
            $sheet->setCellValue("N$fila", $totalIVA19);
            $sheet->setCellValue("O$fila", $granTotal);

            $sheet->getStyle("A$fila:O$fila")->getFont()
                ->setBold(true);

            $sheet->getStyle("A$fila:O$fila")->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()
                ->setARGB('D9EAD3');

            // Formato numérico
            $sheet->getStyle("E9:O$fila")
                ->getNumberFormat()
                ->setFormatCode('#,##0');

            // Alinear columnas numéricas
            $sheet->getStyle("E9:O$fila")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            // Autoajustar columnas
            foreach (range('A', 'O') as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
            }

            // Congelar encabezados
            $sheet->freezePane('A9');

            // Filtros
            $sheet->setAutoFilter("A8:O" . ($fila - 1));

            // Configuración de impresión
            $sheet->getPageSetup()
                ->setOrientation(
                    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                );

            $sheet->getPageSetup()
                ->setFitToWidth(1);

            $sheet->getPageSetup()
                ->setFitToHeight(0);

            $sheet->getPageSetup()
                ->setRowsToRepeatAtTopByStartAndEnd(8, 8);

            // Nombre del archivo
            $fileName = 'Reporte_Costos_' .
                $fechaInicial .
                '_al_' .
                $fechaFinal .
                '.xlsx';

            // Generar archivo temporal
            $writer = new Xlsx($spreadsheet);

            $tempFile = tempnam(sys_get_temp_dir(), 'costos_');

            if ($tempFile === false) {
                throw new \RuntimeException(
                    'No fue posible crear el archivo temporal.'
                );
            }

            $writer->save($tempFile);

            $contenidoArchivo = file_get_contents($tempFile);

            // Eliminar archivo temporal
            unlink($tempFile);

            if ($contenidoArchivo === false) {
                throw new \RuntimeException(
                    'No fue posible leer el archivo Excel generado.'
                );
            }

            // Descargar Excel mediante CodeIgniter
            return $this->response
                ->download($fileName, $contenidoArchivo, true)
                ->setFileName($fileName);
        } catch (\Throwable $e) {

            log_message(
                'error',
                'Error exportCostoExcel: ' . $e->getMessage()
            );

            return redirect()->back()->with(
                'error',
                'No fue posible generar el reporte de costos. Revise el registro de errores.'
            );
        }
    }




    public function ventasHora()
    {
        $fechaInicial = $this->request->getPost('fecha_inicio');

        $empresaModel = model('empresaModel');
        $datos_empresa = $empresaModel->datosEmpresa();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Estilo encabezado
        $headerStyle = [
            'font' => ['bold' => true, 'size' => 12, 'color' => ['argb' => '000000']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ];

        $spreadsheet->getDefaultStyle()->getFont()->setName('Aptos Narrow')->setSize(11);

        $row = 1;

        // Encabezado empresa
        $sheet->setCellValue("A$row", $datos_empresa[0]['nombrejuridicoempresa']);
        $sheet->mergeCells("A{$row}:E{$row}");
        $sheet->getStyle("A{$row}")->applyFromArray($headerStyle);
        $row++;

        $sheet->setCellValue("A$row", "NIT: " . $datos_empresa[0]['nitempresa']);
        $sheet->mergeCells("A{$row}:E{$row}");
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $row++;

        $sheet->setCellValue("A$row", "PUNTO DE VENTA: " . $datos_empresa[0]['nombrecomercialempresa']);
        $sheet->mergeCells("A{$row}:E{$row}");
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $row++;

        // Espacio
        $row++;

        // Título reporte
        $sheet->setCellValue("A$row", "VENTAS POR HORA - " . $fechaInicial);
        $sheet->mergeCells("A{$row}:E{$row}");
        $sheet->getStyle("A{$row}")->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $row++;

        // Encabezados
        $sheet->setCellValue("A$row", "Hora");
        $sheet->setCellValue("B$row", "Código");
        $sheet->setCellValue("C$row", "Producto");
        $sheet->setCellValue("D$row", "Cantidad");
        $sheet->setCellValue("E$row", "Total");
        $sheet->getStyle("A{$row}:E{$row}")->applyFromArray($headerStyle);
        $row++;

        // Datos por hora
        for ($hora = 0; $hora < 24; $hora++) {
            $inicio = str_pad($hora, 2, '0', STR_PAD_LEFT) . ":00";
            $fin = str_pad($hora + 1, 2, '0', STR_PAD_LEFT) . ":00";

            $productos_hora = model('reporteProductoModel')->getProductos($inicio, $fin, $fechaInicial);
            $total_hora = model('reporteProductoModel')->getTotal($inicio, $fin, $fechaInicial);

            if (!empty($productos_hora)) {
                $sheet->setCellValue("A$row", "{$inicio} - {$fin}");
                $sheet->getStyle("A$row")->getFont()->setBold(true);
                $row++;

                foreach ($productos_hora as $producto) {
                    $sheet->setCellValue("B$row", $producto['codigo']);
                    $sheet->setCellValue("C$row", $producto['nombreproducto']);
                    $sheet->setCellValue("D$row", $producto['total_cantidad']);
                    $sheet->setCellValue("E$row", $producto['total_valor']);
                    $row++;
                }

                // Total por hora
                $sheet->setCellValue("A$row", "TOTAL {$inicio} - {$fin}");
                $sheet->mergeCells("A{$row}:D{$row}");
                $sheet->setCellValue("E$row", $total_hora[0]['total_valor']);
                $sheet->getStyle("A{$row}:E{$row}")->getFont()->setBold(true);
                $row++;
            }
        }

        // Descargar archivo
        $nombreArchivo = 'Ventas_por_hora_' . $fechaInicial . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($nombreArchivo);

        header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        header("Content-Disposition: attachment; filename=\"$nombreArchivo\"");
        header("Cache-Control: max-age=0");
        readfile($nombreArchivo);
        exit;
    }




    function formas_pago()
    {

        $formasPago = model('formaPagoModel')->getFacturas(date('Y-m-d'), date('Y-m-d'));

        $total = model('formaPagoModel')->totalVentas(date('Y-m-d'), date('Y-m-d'));

        return view('reportes/formas_pago', [
            'formasPago' => $formasPago,
            'total_ventas' => number_format($total[0]['total'], 0, ",", ".")
        ]);
    }


    public function reporteCortesias()
    {
        /*
     * =========================================================
     * DATOS RECIBIDOS
     * =========================================================
     */

        $fecha_inicial = $this->request->getPost('fecha_inicial');
        $fecha_final   = $this->request->getPost('fecha_final');
        $id_apertura   = $this->request->getPost('id_apertura');


        /*
     * =========================================================
     * CONSULTAR CORTESÍAS
     * =========================================================
     */

        $filtro_fechas = new Inventario();

        $where = $filtro_fechas->fitro_fechas(
            $fecha_inicial,
            $fecha_final,
            $id_apertura
        );

        $kardexConcepto = model('KardexConceptoModel');

        $sql = $kardexConcepto->sqlReporteVentas($where);

        $cortesias = model('kardexModel')->reporteKardex($sql);

        $total_registros = $kardexConcepto->totalRegistros($where);

        $total_cortesias = model('pagosModel')->total_cortesias($where);


        /*
     * =========================================================
     * DATOS EMPRESA
     * =========================================================
     */

        $empresaModel = model('empresaModel');

        $datos_empresa = $empresaModel->datosEmpresa();


        /*
     * =========================================================
     * CREAR EXCEL
     * =========================================================
     */

        $spreadsheet = new Spreadsheet();


        /*
     * =========================================================
     * HOJA CORTESÍAS
     * =========================================================
     */

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Cortesías');


        /*
     * =========================================================
     * HOJA DETALLE PRODUCTOS
     * =========================================================
     */

        $sheetProductos = $spreadsheet->createSheet();

        $sheetProductos->setTitle('Detalle Productos');


        /*
     * =========================================================
     * CONFIGURACIÓN GENERAL
     * =========================================================
     */

        $spreadsheet
            ->getDefaultStyle()
            ->getFont()
            ->setName('Aptos')
            ->setSize(10);


        /*
     * =========================================================
     * COLORES
     * =========================================================
     */

        $colorSecundario = 'EAF4EE';
        $colorBorde      = 'D9E2DC';
        $colorTexto      = '212529';
        $colorBlanco     = 'FFFFFF';


        /*
     * =========================================================
     * ESTILO EMPRESA
     * =========================================================
     */

        $estiloEmpresa = [

            'font' => [
                'bold' => true,
                'size' => 15,
                'color' => [
                    'argb' => $colorTexto
                ]
            ],

            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER
            ]
        ];


        /*
     * =========================================================
     * ESTILO INFORMACIÓN
     * =========================================================
     */

        $estiloInformacion = [

            'font' => [
                'size' => 10,
                'color' => [
                    'argb' => $colorTexto
                ]
            ],

            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER
            ]
        ];


        /*
     * =========================================================
     * ESTILO TÍTULO
     * =========================================================
     */

        $estiloTitulo = [

            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => [
                    'argb' => '000000'
                ]
            ],

            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER
            ]
        ];


        /*
     * =========================================================
     * ESTILO ENCABEZADO
     * =========================================================
     */

        $estiloEncabezado = [

            'font' => [
                'bold' => true,
                'size' => 10,
                'color' => [
                    'argb' => $colorBlanco
                ]
            ],

            'fill' => [
                'fillType' => Fill::FILL_SOLID,

                'startColor' => [
                    'argb' => '000000'
                ]
            ],

            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'wrapText'   => true
            ],

            'borders' => [

                'left' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'argb' => '000000'
                    ]
                ],

                'right' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'argb' => '000000'
                    ]
                ],

                'top' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'argb' => '000000'
                    ]
                ],

                'bottom' => [
                    'borderStyle' => Border::BORDER_NONE
                ]
            ]
        ];


        /*
     * =========================================================
     * ESTILO DATOS
     * =========================================================
     */

        $estiloDatos = [

            'font' => [
                'size' => 10,
                'color' => [
                    'argb' => $colorTexto
                ]
            ],

            'borders' => [

                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'argb' => $colorBorde
                    ]
                ]
            ],

            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ];


        /*
     * =========================================================
     * ESTILO TOTAL
     * =========================================================
     */

        $estiloTotal = [

            'font' => [
                'bold' => true,
                'size' => 11
            ],

            'fill' => [
                'fillType' => Fill::FILL_SOLID,

                'startColor' => [
                    'argb' => $colorSecundario
                ]
            ],

            'borders' => [

                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'argb' => $colorBorde
                    ]
                ]
            ]
        ];


        /*
     * =========================================================
     * ENCABEZADO EMPRESA - CORTESÍAS
     * =========================================================
     */

        $row = 1;

        $sheet->setCellValue(
            "A{$row}",
            $datos_empresa[0]['nombrejuridicoempresa']
        );

        $sheet->mergeCells("A{$row}:I{$row}");

        $sheet
            ->getStyle("A{$row}:I{$row}")
            ->applyFromArray($estiloEmpresa);

        $sheet
            ->getRowDimension($row)
            ->setRowHeight(25);

        $row++;


        /*
     * NIT
     */

        $sheet->setCellValue(
            "A{$row}",
            "NIT: " . $datos_empresa[0]['nitempresa']
        );

        $sheet->mergeCells("A{$row}:I{$row}");

        $sheet
            ->getStyle("A{$row}:I{$row}")
            ->applyFromArray($estiloInformacion);

        $row++;


        /*
     * PUNTO DE VENTA
     */

        $sheet->setCellValue(
            "A{$row}",
            "PUNTO DE VENTA: " .
                $datos_empresa[0]['nombrecomercialempresa']
        );

        $sheet->mergeCells("A{$row}:I{$row}");

        $sheet
            ->getStyle("A{$row}:I{$row}")
            ->applyFromArray($estiloInformacion);

        $row++;

        $row++;


        /*
     * =========================================================
     * TÍTULO CORTESÍAS
     * =========================================================
     */

        $sheet->setCellValue(
            "A{$row}",
            "REPORTE DE CORTESÍAS"
        );

        $sheet->mergeCells("A{$row}:I{$row}");

        $sheet
            ->getStyle("A{$row}:I{$row}")
            ->applyFromArray($estiloTitulo);

        $sheet
            ->getRowDimension($row)
            ->setRowHeight(25);

        $row++;


        /*
     * =========================================================
     * PERIODO
     * =========================================================
     */

        if (empty($fecha_inicial) && empty($fecha_final)) {

            $fechas = model('KardexConceptoModel')->fechasApertura($id_apertura);

            if (!empty($fechas)) {

                $fecha_apertura = $fechas[0]['fecha_apertura'];

                $hora_apertura = date(
                    'h:i A',
                    strtotime($fechas[0]['hora_apertura'])
                );

                $fecha_cierre = $fechas[0]['fecha_cierre'];

                $hora_cierre = !empty($fechas[0]['hora_cierre'])
                    ? date(
                        'h:i A',
                        strtotime($fechas[0]['hora_cierre'])
                    )
                    : null;

                $textoFecha =
                    "Apertura de caja: {$fecha_apertura} {$hora_apertura}";

                if (!empty($fecha_cierre)) {

                    $textoFecha .=
                        " | Cierre de caja: {$fecha_cierre} {$hora_cierre}";
                } else {

                    $textoFecha .=
                        " | Caja sin cierre registrado";
                }
            } else {

                $textoFecha =
                    "No se encontró información de la apertura de caja.";
            }
        } else {

            $textoFecha = "Periodo: " . $fecha_inicial;

            if ($fecha_final != $fecha_inicial) {

                $textoFecha .=
                    " hasta " . $fecha_final;
            }
        }


        $sheet->setCellValue(
            "A{$row}",
            $textoFecha
        );

        $sheet->mergeCells("A{$row}:I{$row}");

        $sheet
            ->getStyle("A{$row}:I{$row}")
            ->applyFromArray($estiloInformacion);

        $row++;

        $row++;


        /*
     * =========================================================
     * ENCABEZADOS CORTESÍAS
     * =========================================================
     */

        $filaEncabezado = $row;

        $encabezados = [
            'Fecha',
            'Hora',
            'NIT',
            'Cliente',
            'Documento',
            'Base',
            'Valor',
            'IVA',
            'INC'
        ];

        $columna = 'A';

        foreach ($encabezados as $encabezado) {

            $sheet->setCellValue(
                "{$columna}{$row}",
                $encabezado
            );

            $columna++;
        }


        /*
     * 9 columnas = A:I
     */

        $sheet
            ->getStyle("A{$row}:I{$row}")
            ->applyFromArray($estiloEncabezado);

        $sheet
            ->getRowDimension($row)
            ->setRowHeight(25);

        $row++;


        /*
     * =========================================================
     * ENCABEZADO EMPRESA - PRODUCTOS
     * =========================================================
     */

        $filaProductos = 1;


        /*
     * Empresa
     */

        $sheetProductos->setCellValue(
            "A{$filaProductos}",
            $datos_empresa[0]['nombrejuridicoempresa']
        );

        $sheetProductos->mergeCells(
            "A{$filaProductos}:N{$filaProductos}"
        );

        $sheetProductos
            ->getStyle("A{$filaProductos}:N{$filaProductos}")
            ->applyFromArray($estiloEmpresa);

        $sheetProductos
            ->getRowDimension($filaProductos)
            ->setRowHeight(25);

        $filaProductos++;


        /*
     * NIT
     */

        $sheetProductos->setCellValue(
            "A{$filaProductos}",
            "NIT: " . $datos_empresa[0]['nitempresa']
        );

        $sheetProductos->mergeCells(
            "A{$filaProductos}:N{$filaProductos}"
        );

        $sheetProductos
            ->getStyle("A{$filaProductos}:N{$filaProductos}")
            ->applyFromArray($estiloInformacion);

        $filaProductos++;


        /*
     * Punto de venta
     */

        $sheetProductos->setCellValue(
            "A{$filaProductos}",
            "PUNTO DE VENTA: " .
                $datos_empresa[0]['nombrecomercialempresa']
        );

        $sheetProductos->mergeCells(
            "A{$filaProductos}:N{$filaProductos}"
        );

        $sheetProductos
            ->getStyle("A{$filaProductos}:N{$filaProductos}")
            ->applyFromArray($estiloInformacion);

        $filaProductos++;

        $filaProductos++;


        /*
     * =========================================================
     * TÍTULO PRODUCTOS
     * =========================================================
     */

        $sheetProductos->setCellValue(
            "A{$filaProductos}",
            "DETALLE DE PRODUCTOS - CORTESÍAS"
        );

        $sheetProductos->mergeCells(
            "A{$filaProductos}:N{$filaProductos}"
        );

        $sheetProductos
            ->getStyle("A{$filaProductos}:N{$filaProductos}")
            ->applyFromArray($estiloTitulo);

        $sheetProductos
            ->getRowDimension($filaProductos)
            ->setRowHeight(25);

        $filaProductos++;


        /*
     * =========================================================
     * PERIODO PRODUCTOS
     * =========================================================
     */

        $sheetProductos->setCellValue(
            "A{$filaProductos}",
            $textoFecha
        );

        $sheetProductos->mergeCells(
            "A{$filaProductos}:N{$filaProductos}"
        );

        $sheetProductos
            ->getStyle("A{$filaProductos}:N{$filaProductos}")
            ->applyFromArray($estiloInformacion);

        $filaProductos++;

        $filaProductos++;


        /*
     * =========================================================
     * ENCABEZADOS PRODUCTOS
     * =========================================================
     */

        $filaEncabezadoProductos = $filaProductos;

        $encabezadosProductos = [

            'Fecha',
            'Hora',
            'NIT',
            'Cliente',
            'Documento',
            'Código',
            'Producto',
            'Cantidad',
            'Costo unidad',
            'Base unidad',
            'Vr. Unitario',
            'IVA',
            'Imp. Consumo',
            'Total'
        ];

        $columna = 'A';

        foreach ($encabezadosProductos as $encabezado) {

            $sheetProductos->setCellValue(
                "{$columna}{$filaProductos}",
                $encabezado
            );

            $columna++;
        }


        /*
     * 14 columnas = A:N
     */

        $sheetProductos
            ->getStyle("A{$filaProductos}:N{$filaProductos}")
            ->applyFromArray($estiloEncabezado);

        $sheetProductos
            ->getRowDimension($filaProductos)
            ->setRowHeight(25);

        $filaProductos++;


        /*
     * =========================================================
     * VARIABLES DE TOTALES
     * =========================================================
     */

        $filaInicioDatos = $row;

        $total = 0;

        $totalProductos = 0;

        $totalIva = 0;

        $totalIco = 0;


        /*
     * =========================================================
     * MODELO PRODUCTOS
     * =========================================================
     */

        $productoModel = model('productoFacturaVentaModel');


        /*
     * =========================================================
     * RECORRER CORTESÍAS
     * =========================================================
     */

        foreach ($cortesias as $cortesia) {


            /*
         * =====================================================
         * PRODUCTOS DE LA FACTURA
         * =====================================================
         */

            $productos = model('productoFacturaVentaModel')->productosCortesia(
                $cortesia['id_factura']
            );


            /*
         * =====================================================
         * RECORRER PRODUCTOS
         * =====================================================
         */

            foreach ($productos as $producto) {


                /*
             * Fecha
             */

                $sheetProductos->setCellValue(
                    "A{$filaProductos}",
                    $cortesia['fecha']
                );


                /*
             * Hora
             */

                $sheetProductos->setCellValue(
                    "B{$filaProductos}",
                    date(
                        'h:i A',
                        strtotime(
                            substr(
                                $cortesia['hora'],
                                0,
                                8
                            )
                        )
                    )
                );


                /*
             * NIT
             */

                $sheetProductos->setCellValueExplicit(
                    "C{$filaProductos}",
                    (string) $cortesia['nit_cliente'],
                    DataType::TYPE_STRING
                );


                /*
             * Cliente
             */

                $sheetProductos->setCellValue(
                    "D{$filaProductos}",
                    $cortesia['nombrescliente']
                );


                /*
             * Documento
             */

                $sheetProductos->setCellValueExplicit(
                    "E{$filaProductos}",
                    (string) $cortesia['documento'],
                    DataType::TYPE_STRING
                );


                /*
             * Código
             */

                $sheetProductos->setCellValueExplicit(
                    "F{$filaProductos}",
                    (string) $producto['codigo'],
                    DataType::TYPE_STRING
                );


                /*
             * Producto
             */

                $sheetProductos->setCellValue(
                    "G{$filaProductos}",
                    $producto['nombreproducto']
                );


                /*
             * Cantidad
             */

                $cantidad = (float) ($producto['cantidad'] ?? 0);

                if ($cantidad == (int) $cantidad) {
                    $cantidad = (int) $cantidad;
                }

                $sheetProductos->setCellValue(
                    "H{$filaProductos}",
                    $producto['cantidad']
                );


                /*
             * Costo unidad
             */

                $costoUnidad = (float) (
                    $producto['costo'] ?? 0
                );

                $sheetProductos->setCellValue(
                    "I{$filaProductos}",
                    $costoUnidad
                );


                /*
             * Base unidad
             */

                $baseUnidad = (float) (
                    $producto['base_unidad'] ?? 0
                );

                $sheetProductos->setCellValue(
                    "J{$filaProductos}",
                    $baseUnidad
                );


                /*
             * Valor unitario
             */

                $valorUnitario = (float) (
                    $producto['valor_unitario'] ?? 0
                );

                $sheetProductos->setCellValue(
                    "K{$filaProductos}",
                    $valorUnitario
                );


                /*
             * IVA
             */

                $iva = (float) (
                    $producto['iva'] ?? 0
                );

                $sheetProductos->setCellValue(
                    "L{$filaProductos}",
                    $iva
                );


                /*
             * Impoconsumo
             */

                $ico = (float) (
                    $producto['ico'] ?? 0
                );

                $sheetProductos->setCellValue(
                    "M{$filaProductos}",
                    $ico
                );


                /*
             * Total
             */

                $valorTotal = (float) (
                    $producto['total'] ?? 0
                );

                $sheetProductos->setCellValue(
                    "N{$filaProductos}",
                    $valorTotal
                );


                /*
             * =================================================
             * ACUMULAR TOTALES
             * =================================================
             */

                $totalProductos += $valorTotal;

                $totalIva += $iva;

                $totalIco += $ico;


                $filaProductos++;
            }


            /*
         * =====================================================
         * INSERTAR CORTESÍA
         * =====================================================
         */


            /*
         * Fecha
         */

            $sheet->setCellValue(
                "A{$row}",
                $cortesia['fecha']
            );


            /*
         * Hora
         */

            $sheet->setCellValue(
                "B{$row}",
                date(
                    'h:i A',
                    strtotime(
                        substr(
                            $cortesia['hora'],
                            0,
                            8
                        )
                    )
                )
            );


            /*
         * NIT
         */

            $sheet->setCellValueExplicit(
                "C{$row}",
                (string) $cortesia['nit_cliente'],
                DataType::TYPE_STRING
            );


            /*
         * Cliente
         */

            $sheet->setCellValue(
                "D{$row}",
                $cortesia['nombrescliente']
            );


            /*
         * Documento
         */

            $sheet->setCellValueExplicit(
                "E{$row}",
                (string) $cortesia['documento'],
                DataType::TYPE_STRING
            );


            /*
         * Base
         */

            $base = 0;

            $sheet->setCellValue(
                "F{$row}",
                $base
            );


            /*
         * Valor
         */

            $valor = (float) $cortesia['total_documento'];

            $sheet->setCellValue(
                "G{$row}",
                $valor
            );


            /*
         * IVA
         */

            $ivaCortesia = 0;

            $sheet->setCellValue(
                "H{$row}",
                $ivaCortesia
            );


            /*
         * INC
         */

            $incCortesia = 0;

            $sheet->setCellValue(
                "I{$row}",
                $incCortesia
            );


            $total += $valor;

            $row++;
        }


        /*
     * =========================================================
     * ESTILO DATOS CORTESÍAS
     * =========================================================
     */

        if ($row > $filaInicioDatos) {

            $ultimaFilaDatos = $row - 1;

            $sheet
                ->getStyle(
                    "A{$filaInicioDatos}:I{$ultimaFilaDatos}"
                )
                ->applyFromArray($estiloDatos);


            /*
         * Moneda
         */

            $sheet
                ->getStyle(
                    "F{$filaInicioDatos}:I{$ultimaFilaDatos}"
                )
                ->getNumberFormat()
                ->setFormatCode('$ #,##0');


            /*
         * Centrar
         */

            $sheet
                ->getStyle(
                    "A{$filaInicioDatos}:C{$ultimaFilaDatos}"
                )
                ->getAlignment()
                ->setHorizontal(
                    Alignment::HORIZONTAL_CENTER
                );


            $sheet
                ->getStyle(
                    "E{$filaInicioDatos}:E{$ultimaFilaDatos}"
                )
                ->getAlignment()
                ->setHorizontal(
                    Alignment::HORIZONTAL_CENTER
                );


            /*
         * Valores monetarios a la derecha
         */

            $sheet
                ->getStyle(
                    "F{$filaInicioDatos}:I{$ultimaFilaDatos}"
                )
                ->getAlignment()
                ->setHorizontal(
                    Alignment::HORIZONTAL_RIGHT
                );


            /*
         * Filtro
         */

            $sheet->setAutoFilter(
                "A{$filaEncabezado}:I{$ultimaFilaDatos}"
            );
        }


        /*
     * =========================================================
     * TOTAL CORTESÍAS
     * =========================================================
     */

        $sheet->setCellValue(
            "F{$row}",
            "TOTAL"
        );

        $sheet->setCellValue(
            "G{$row}",
            $total
        );

        $sheet
            ->getStyle("F{$row}:I{$row}")
            ->applyFromArray($estiloTotal);

        $sheet
            ->getStyle("G{$row}:I{$row}")
            ->getNumberFormat()
            ->setFormatCode('$ #,##0');

        $sheet
            ->getStyle("G{$row}:I{$row}")
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_RIGHT
            );


        /*
     * =========================================================
     * FORMATO PRODUCTOS
     * =========================================================
     */

        $filaDatosProductos = $filaEncabezadoProductos + 1;

        $ultimaFilaProductos = $filaProductos - 1;


        if ($ultimaFilaProductos >= $filaDatosProductos) {


            /*
         * Estilo general
         */

            $sheetProductos
                ->getStyle(
                    "A{$filaDatosProductos}:N{$ultimaFilaProductos}"
                )
                ->applyFromArray($estiloDatos);


            /*
         * Cantidad
         */

            $sheetProductos
                ->getStyle(
                    "H{$filaDatosProductos}:H{$ultimaFilaProductos}"
                )
                ->getNumberFormat()
                ->setFormatCode('0.##');


            /*
         * Costo unidad
         */

            $sheetProductos
                ->getStyle(
                    "I{$filaDatosProductos}:I{$ultimaFilaProductos}"
                )
                ->getNumberFormat()
                ->setFormatCode('$ #,##0');


            /*
         * Base unidad
         */

            $sheetProductos
                ->getStyle(
                    "J{$filaDatosProductos}:J{$ultimaFilaProductos}"
                )
                ->getNumberFormat()
                ->setFormatCode('$ #,##0');


            /*
         * Valor unitario
         */

            $sheetProductos
                ->getStyle(
                    "K{$filaDatosProductos}:K{$ultimaFilaProductos}"
                )
                ->getNumberFormat()
                ->setFormatCode('$ #,##0');


            /*
         * IVA
         */

            $sheetProductos
                ->getStyle(
                    "L{$filaDatosProductos}:L{$ultimaFilaProductos}"
                )
                ->getNumberFormat()
                ->setFormatCode('$ #,##0');


            /*
         * Impoconsumo
         */

            $sheetProductos
                ->getStyle(
                    "M{$filaDatosProductos}:M{$ultimaFilaProductos}"
                )
                ->getNumberFormat()
                ->setFormatCode('$ #,##0');


            /*
         * Total
         */

            $sheetProductos
                ->getStyle(
                    "N{$filaDatosProductos}:N{$ultimaFilaProductos}"
                )
                ->getNumberFormat()
                ->setFormatCode('$ #,##0');


            /*
         * Centrar datos generales
         */

            $sheetProductos
                ->getStyle(
                    "A{$filaDatosProductos}:H{$ultimaFilaProductos}"
                )
                ->getAlignment()
                ->setHorizontal(
                    Alignment::HORIZONTAL_CENTER
                );


            /*
         * Valores monetarios a la derecha
         */

            $sheetProductos
                ->getStyle(
                    "I{$filaDatosProductos}:N{$ultimaFilaProductos}"
                )
                ->getAlignment()
                ->setHorizontal(
                    Alignment::HORIZONTAL_RIGHT
                );


            /*
         * Filtro
         */

            $sheetProductos->setAutoFilter(
                "A{$filaEncabezadoProductos}:N{$ultimaFilaProductos}"
            );
        }


        /*
     * =========================================================
     * TOTALES PRODUCTOS
     * =========================================================
     */

        $filaTotalProductos = $filaProductos;


        /*
     * Texto TOTAL
     */

        $sheetProductos->setCellValue(
            "K{$filaTotalProductos}",
            "TOTAL"
        );


        /*
     * TOTAL IVA
     */

        $sheetProductos->setCellValue(
            "L{$filaTotalProductos}",
            $totalIva
        );


        /*
     * TOTAL IMP. CONSUMO
     */

        $sheetProductos->setCellValue(
            "M{$filaTotalProductos}",
            $totalIco
        );


        /*
     * TOTAL PRODUCTOS
     */

        $sheetProductos->setCellValue(
            "N{$filaTotalProductos}",
            $totalProductos
        );


        /*
     * Aplicar estilo a toda la zona de totales
     */

        $sheetProductos
            ->getStyle(
                "K{$filaTotalProductos}:N{$filaTotalProductos}"
            )
            ->applyFromArray($estiloTotal);


        /*
     * Formato IVA
     */

        $sheetProductos
            ->getStyle("L{$filaTotalProductos}")
            ->getNumberFormat()
            ->setFormatCode('$ #,##0');


        /*
     * Formato Impoconsumo
     */

        $sheetProductos
            ->getStyle("M{$filaTotalProductos}")
            ->getNumberFormat()
            ->setFormatCode('$ #,##0');


        /*
     * Formato Total
     */

        $sheetProductos
            ->getStyle("N{$filaTotalProductos}")
            ->getNumberFormat()
            ->setFormatCode('$ #,##0');


        /*
     * Alinear
     */

        $sheetProductos
            ->getStyle(
                "K{$filaTotalProductos}:N{$filaTotalProductos}"
            )
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_RIGHT
            );


        /*
     * =========================================================
     * ANCHOS CORTESÍAS
     * =========================================================
     */

        $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getColumnDimension('B')->setWidth(12);
        $sheet->getColumnDimension('C')->setWidth(18);
        $sheet->getColumnDimension('D')->setWidth(35);
        $sheet->getColumnDimension('E')->setWidth(18);
        $sheet->getColumnDimension('F')->setWidth(18);
        $sheet->getColumnDimension('G')->setWidth(18);
        $sheet->getColumnDimension('H')->setWidth(15);
        $sheet->getColumnDimension('I')->setWidth(15);


        /*
     * =========================================================
     * ANCHOS PRODUCTOS
     * =========================================================
     */

        $sheetProductos->getColumnDimension('A')->setWidth(14);
        $sheetProductos->getColumnDimension('B')->setWidth(12);
        $sheetProductos->getColumnDimension('C')->setWidth(18);
        $sheetProductos->getColumnDimension('D')->setWidth(30);
        $sheetProductos->getColumnDimension('E')->setWidth(18);
        $sheetProductos->getColumnDimension('F')->setWidth(16);
        $sheetProductos->getColumnDimension('G')->setWidth(40);
        $sheetProductos->getColumnDimension('H')->setWidth(12);
        $sheetProductos->getColumnDimension('I')->setWidth(16);
        $sheetProductos->getColumnDimension('J')->setWidth(18);
        $sheetProductos->getColumnDimension('K')->setWidth(18);
        $sheetProductos->getColumnDimension('L')->setWidth(15);
        $sheetProductos->getColumnDimension('M')->setWidth(18);
        $sheetProductos->getColumnDimension('N')->setWidth(18);


        /*
     * =========================================================
     * CONGELAR ENCABEZADOS
     * =========================================================
     */

        $sheet->freezePane(
            "A{$filaInicioDatos}"
        );

        $sheetProductos->freezePane(
            "A{$filaDatosProductos}"
        );


        /*
     * =========================================================
     * CONFIGURACIÓN IMPRESIÓN
     * =========================================================
     */

        foreach ([$sheet, $sheetProductos] as $hoja) {

            $hoja->getPageSetup()
                ->setOrientation(
                    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                );

            $hoja->getPageSetup()
                ->setPaperSize(
                    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_LETTER
                );

            $hoja->getPageSetup()
                ->setFitToWidth(1);

            $hoja->getPageMargins()
                ->setTop(0.5)
                ->setRight(0.3)
                ->setLeft(0.3)
                ->setBottom(0.5);
        }


        /*
     * =========================================================
     * DESCARGA
     * =========================================================
     */

        $nombreArchivo =
            'Reporte_Cortesias_' .
            date('Y-m-d_H-i-s') .
            '.xlsx';


        $writer = new Xlsx($spreadsheet);


        /*
     * Limpiar cualquier salida previa
     */

        while (ob_get_level() > 0) {
            ob_end_clean();
        }


        /*
     * Headers
     */

        header(
            'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );

        header(
            'Content-Disposition: attachment; filename="' .
                $nombreArchivo .
                '"'
        );

        header('Cache-Control: max-age=0');
        header('Pragma: public');


        /*
     * Generar Excel
     */

        $writer->save('php://output');

        exit;
    }
}
