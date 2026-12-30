<?php

namespace App\Controllers\pedidos;

use App\Controllers\BaseController;
use App\Libraries\Impuestos;
use DateTime;

class PartirFactura extends BaseController
{
    public function index()
    {
        return view('home/home');
    }


    function partir_factura()
    {
        $id_tabla_partir_factura = $_REQUEST['id'];
        $cantidad = $_REQUEST['cantidad'];  //Se refiere al pago parcial 
        $cantidad_producto = $_REQUEST['cantidad_producto'];
        $id_mesa = $_REQUEST['id_mesa'];
        $numero_pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa)->first();

        $valor_unitario = model('productoPedidoModel')->select('valor_unitario')->where('id', $id_tabla_partir_factura)->first();
        $codigo_interno = model('productoPedidoModel')->select('codigointernoproducto')->where('id', $id_tabla_partir_factura)->first();
        $nombre_producto = model('productoModel')->select('nombreproducto')->where('codigointernoproducto', $codigo_interno['codigointernoproducto'])->first();

        if ($cantidad_producto >= $cantidad) {
            $data = [
                'numero_de_pedido' => $numero_pedido['id'],
                'cantidad_producto' => $cantidad,
                'valor_unitario' => $valor_unitario['valor_unitario'],
                'valor_total' => $valor_unitario['valor_unitario'] * $cantidad,
                'codigointernoproducto' => $codigo_interno['codigointernoproducto'],
                'nombre_producto' => $nombre_producto['nombreproducto'],
                'id_tabla_producto' => $id_tabla_partir_factura

            ];

            $insertar = model('partirFacturaModel')->insert($data);

            if ($insertar) {

                $numero_pedido = $numero_pedido['id'];
                $producto_partir_factura = model('partirFacturaModel')->productos($numero_pedido);



                $returnData = array(
                    "resultado" => 1,

                );
                echo  json_encode($returnData);
            }
        } else {
            $returnData = array(
                "resultado" => 0,

            );
            echo  json_encode($returnData);
        }
    }

    /*    function valor()
    {

        //$id_usuario = $this->request->getPost('id_usuario');
        $id_usuario = 6;

        $rol = model('usuariosModel')->select('idtipo')->where('idusuario_sistema', $id_usuario)->first();

        if ($rol['idtipo'] == 1 or $rol['idtipo'] == 0 or $rol['idtipo'] == 4 or $rol['idtipo'] == 5) {
            $tiene_apertura = model('aperturaRegistroModel')->select('id')->first();

            $estado_licencia = model('configuracionPedidoModel')->select('estado_licencia')->first();



            //if (!empty($tiene_apertura['id'])) {
            if ($tiene_apertura != NULL) {
                $impuestos = new Impuestos();


                $id_mesa = $this->request->getPost('id_mesa');
                //$id_mesa = 1;
                $base = 0;
                $tributos = 0;
                $factura_electronica = "";

                $valor_pedido = model('pedidoModel')->select('valor_total')->where('fk_mesa', $id_mesa)->first();
                $numero_pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa)->first();

                $productos = model('productoPedidoModel')->where('numero_de_pedido', $numero_pedido['id'])->find();
                $totalBase = 0;
                foreach ($productos as $detalle) {

                    $calculo = $impuestos->calcular_impuestos($detalle['codigointernoproducto'], $detalle['valor_total'], $detalle['valor_unitario'], $detalle['cantidad_producto']);

                    foreach ($calculo as $valor) {

                        $totalBase += $valor['base_ico'] + $valor['base_iva'];
                    }
                }
                $maxVenta = model('consecutivosModel')->select('numeroconsecutivo')->where('idconsecutivos', 48)->first();




                $requiere_factura_electronica = "";
                if ($totalBase >= $maxVenta['numeroconsecutivo']) {
                    $factura_electronica = '
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>El valor del documento supera el monto permitido para FACTURA POS, seleccione FACTURACIÓN ELECTRÓNICA </strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
                    $requiere_factura_electronica = "si";
                }
                if ($totalBase < $maxVenta['numeroconsecutivo']) {
                    $factura_electronica = "";
                    $requiere_factura_electronica = "no";
                }

                //$temp_pedido =$numero_pedido['id'];


                $productoCero = model('productoPedidoModel')
                    ->where('valor_unitario', 0)
                    ->where('numero_de_pedido', $numero_pedido['id'])
                    ->first();

                $facturarCero = model('configuracionPedidoModel')->select('facturar_cero')->first();


                $resultado = ($productoCero !== null && $facturarCero['facturar_cero'] === 'f') ? 2 : 1;

                $returnData = [
                    "resultado" => $resultado
                ];

                // Solo agregamos los demás datos si resultado = 1
                if ($resultado === 1) {
                    $returnData += [
                        "total" => "Total: $" . number_format($valor_pedido['valor_total'], 0, ",", "."),
                        "sub_total" => "Sub total: $" . number_format($valor_pedido['valor_total'], 0, ",", "."),
                        "valor_total" => $valor_pedido['valor_total'],
                        "factura_electronica" => $factura_electronica,
                        "requiere_factura_electronica" => $requiere_factura_electronica,
                        "estado_licencia" => $estado_licencia['estado_licencia']
                    ];
                }

                echo json_encode($returnData);
            } else if ($tiene_apertura == NULL) {
                $returnData = array(
                    "resultado" => 0,
                );
                echo  json_encode($returnData);
            } else if ($rol['idtipo'] != 1) {

                //} else if (empty($tiene_apertura['id'])) {
            }
            $returnData = array(
                "resultado" => 2,
            );
            echo  json_encode($returnData);
        }
    }
 */

    function valor()
    {
        $id_usuario = $this->request->getPost('id_usuario');
        //$id_usuario = 44;

        // Obtener rol del usuario
        $rol = model('usuariosModel')->select('idtipo')->where('idusuario_sistema', $id_usuario)->first();

        // Validar si el rol tiene permisos
        if (in_array($rol['idtipo'], [0, 1, 4, 5])) {

            // Obtener apertura y estado de licencia
            $tiene_apertura = model('aperturaRegistroModel')->select('id')->first();
            $estado_licencia = model('configuracionPedidoModel')->select('estado_licencia')->first();

            if ($tiene_apertura && array_key_exists('id', $tiene_apertura)) {
                $impuestos = new Impuestos();

                $id_mesa = $this->request->getPost('id_mesa');
                //$id_mesa = 1;
                $base = 0;
                $tributos = 0;
                $factura_electronica = "";

                // Obtener pedido y número de pedido
                $valor_pedido = model('pedidoModel')->select('valor_total')->where('fk_mesa', $id_mesa)->first();
                $numero_pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa)->first();

                // Productos del pedido
                $productos = model('productoPedidoModel')->where('numero_de_pedido', $numero_pedido['id'])->find();
                $totalBase = 0;

                foreach ($productos as $detalle) {
                    $calculo = $impuestos->calcular_impuestos(
                        $detalle['codigointernoproducto'],
                        $detalle['valor_total'],
                        $detalle['valor_unitario'],
                        $detalle['cantidad_producto']
                    );

                    foreach ($calculo as $valor) {
                        $totalBase += $valor['base_ico'] + $valor['base_iva'];
                    }
                }

                // Obtener límite de venta
                $maxVenta = model('consecutivosModel')->select('numeroconsecutivo')->where('idconsecutivos', 48)->first();

                $requiere_factura_electronica = "";
                if ($totalBase >= $maxVenta['numeroconsecutivo']) {
                    $factura_electronica = '
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>El valor del documento supera el monto permitido para FACTURA POS, seleccione FACTURACIÓN ELECTRÓNICA </strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
                    $requiere_factura_electronica = "si";
                } else {
                    $factura_electronica = "";
                    $requiere_factura_electronica = "no";
                }

                // Validar productos con valor cero
                $productoCero = model('productoPedidoModel')
                    ->where('valor_unitario', 0)
                    ->where('numero_de_pedido', $numero_pedido['id'])
                    ->first();

                $facturarCero = model('configuracionPedidoModel')->select('facturar_cero')->first();

                $resultado = ($productoCero !== null && $facturarCero['facturar_cero'] === 'f') ? 2 : 1;

                $returnData = [
                    "resultado" => $resultado
                ];

                if ($resultado === 1) {
                    $returnData += [
                        "total" => "Total: $" . number_format($valor_pedido['valor_total'], 0, ",", "."),
                        "sub_total" => "Sub total: $" . number_format($valor_pedido['valor_total'], 0, ",", "."),
                        "valor_total" => $valor_pedido['valor_total'],
                        "factura_electronica" => $factura_electronica,
                        "requiere_factura_electronica" => $requiere_factura_electronica,
                        "estado_licencia" => $estado_licencia['estado_licencia']
                    ];
                }

                echo json_encode($returnData);
                return;
            }

            // Si no hay apertura
            $returnData = [
                "resultado" => 0
            ];
            echo json_encode($returnData);
            return;
        }

        // Si el rol no tiene permisos
        $returnData = [
            "resultado" => 2
        ];
        echo json_encode($returnData);
    }

    function actualizar_cantidad_pago_parcial()
    {

        $cantidad_tabla_partir_factura = $this->request->getPost('cantidad');  // Cantidad actual en la tabla partir factura 

        $cantidad = $cantidad_tabla_partir_factura + 1;


        $id_tabla_partir_factura = $this->request->getPost('id_tabla_partir_factura');
        // $id_tabla_producto = 29;


        $numero_pedido = model('partirFacturaModel')->select('numero_de_pedido')->where('id', $id_tabla_partir_factura)->first();
        $id_producto = model('partirFacturaModel')->select('id_tabla_producto')->where('id', $id_tabla_partir_factura)->first();
        $id_producto = model('partirFacturaModel')->select('id_tabla_producto')->where('id', $id_tabla_partir_factura)->first();
        $cantidad_producto_pedido = model('productoPedidoModel')->select('cantidad_producto')->where('id', $id_producto['id_tabla_producto'])->first();



        if ($cantidad <= $cantidad_producto_pedido['cantidad_producto']) {

            $valor_unitario = model('partirFacturaModel')->select('valor_unitario')->where('id', $id_tabla_partir_factura)->first();

            $data = [
                'cantidad_producto' => $cantidad,
                'valor_total' => $cantidad * $valor_unitario['valor_unitario']

            ];

            $model = model('partirFacturaModel');
            $actualizar_cantidad = $model->set($data);
            $actualizar_cantidad = $model->where('id', $id_tabla_partir_factura);
            $actualizar_cantidad = $model->update();


            $productos = model('partirFacturaModel')->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])->orderBy('id', 'ASC')->findAll();
            $total = model('partirFacturaModel')->get_total($numero_pedido['numero_de_pedido']);

            $returnData = array(
                "resultado" => 1,
                "productos" => view('pedidos/productos_pedido_parcial', [
                    "productos" => $productos,
                ]),
                "total" => "Total $" . number_format($total[0]['valor_total'], 0, ',', '.')
            );
            echo  json_encode($returnData);
        }
    }

    function restar_partir_factura()
    {

        $cantidad_tabla_producto_partir = $this->request->getPost('cantidad');  // Cantidad actual en la tabla partir factura


        $cantidad = $cantidad_tabla_producto_partir - 1;


        $id_tabla_producto = $this->request->getPost('id_tabla_producto');

        $cantidad_producto = model('partirFacturaModel')->select('cantidad_producto')->where('id', $id_tabla_producto)->first();  // Cantidad actual en la tabla producto pedidio 

        $numero_pedido = model('partirFacturaModel')->select('numero_de_pedido')->where('id', $id_tabla_producto)->first();



        if ($cantidad < $cantidad_producto['cantidad_producto'] and $cantidad >= 0) {


            $valor_unitario = model('partirFacturaModel')->select('valor_unitario')->where('id', $id_tabla_producto)->first();

            $data = [
                'cantidad_producto' => $cantidad,
                'valor_total' => $cantidad * $valor_unitario['valor_unitario']

            ];

            $model = model('partirFacturaModel');
            $actualizar_cantidad = $model->set($data);
            $actualizar_cantidad = $model->where('id', $id_tabla_producto);
            $actualizar_cantidad = $model->update();


            $productos = model('partirFacturaModel')->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])->orderBy('id', 'asc')->findAll();
            $total = model('partirFacturaModel')->get_total($numero_pedido['numero_de_pedido']);



            $returnData = array(
                "resultado" => 1,
                "productos" => view('pedidos/productos_pedido_parcial', [
                    "productos" => $productos,
                ]),
                "total" => "Total $" . number_format($total[0]['valor_total'], 0, ',', '.')
            );
            echo  json_encode($returnData);
        }
    }

    function cancelar_pago_parcial()
    {

        $id_mesa = $this->request->getPost('id_mesa');
        $numero_pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa)->first();

        /*   $model = model('partirFacturaModel');
        $borrar = $model->truncate(); */
        /* 
        $model = model('partirFacturaModel');
        $borrar = $model->where('numero_de_pedido', $numero_pedido['id']);
        $borrar = $model->delete(); */

        $truncate = model('partirFacturaModel')->truncate();


        $returnData = array(
            "resultado" => 1,
        );
        echo  json_encode($returnData);
    }

    function valor_pago_parcial()
    {
        $impuestos = new Impuestos();

        $id_mesa = $this->request->getPost('id_mesa');
        //$id_mesa = 99;
        $base = 0;
        $tributos = 0;
        $factura_electronica = "";
        $requiere_factura_electronica = "";


        $numero_pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa)->first();

        $productos = model('partirFacturaModel')->get_productos_pago_parcial($numero_pedido['id']);

        $totalBase = 0;
        foreach ($productos as $detalle) {

            $calculo = $impuestos->calcular_impuestos($detalle['codigointernoproducto'], $detalle['valor_total'], $detalle['valor_unitario'], $detalle['cantidad_producto']);

            foreach ($calculo as $valor) {

                $totalBase += $valor['base_ico'] + $valor['base_iva'];
            }
        }
        $maxVenta = model('consecutivosModel')->select('numeroconsecutivo')->where('idconsecutivos', 48)->first();

        if ($totalBase >= $maxVenta['numeroconsecutivo']) {
            $factura_electronica = '
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>El valor del documento supera el monto permitido para FACTURA POS, seleccione FACTURACIÓN ELECTRÓNICA </strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
            $requiere_factura_electronica = "si";
        }
        if ($totalBase < $maxVenta['numeroconsecutivo']) {
            $factura_electronica = "";
            $requiere_factura_electronica = "no";
        }


        $total = model('partirFacturaModel')->get_total($numero_pedido['id']);
        $estado_licencia = model('configuracionPedidoModel')->select('estado_licencia')->first();
        $returnData = array(
            "resultado" => 1,

            "valor_total" => $total[0]['valor_total'],
            "factura_electronica" => $factura_electronica,
            "total" => "$" . number_format($total[0]['valor_total'], 0, ",", "."),
            "factura_electronica" => $factura_electronica,
            "requiere_factura_electronica" => $requiere_factura_electronica,
            "estado_licencia" => $estado_licencia['estado_licencia']
        );
        echo  json_encode($returnData);
    }



    function reporteHoras()
    {
        $json = $this->request->getJSON();
        $fecha = $json->inicio;



        return $this->response->setJSON([
            'response' => 'success',
            'productos' => view('consultas_y_reportes/reporteHoras', [
                'fecha' => $fecha
            ])
        ]);
    }

    function editarPrefactura()
    {

        $json = $this->request->getJSON();
        $id = $json->id;
        $id_estado = $json->id_estado;



        if ($id_estado == 8) {
            $datosFactura = model('facturaElectronicaModel')->getDatosFectura($id);
        } else if ($id_estado != 8) {
            $datosFactura = model('facturaElectronicaModel')->getDatosFecturaPos($id, $id_estado);
        }



        return $this->response->setJSON([
            'response' => 'success',
            'editar_factura' => view(
                'editar_factura/editar_factura',
                [

                    'nombreCliente' => $datosFactura[0]['nombrescliente'],
                    'nitCliente' => $datosFactura[0]['nit_cliente'],
                    'medio_pago' => $datosFactura[0]['medio_pago'],
                    'metodo_pago' => $datosFactura[0]['metodo_pago'],
                    'fecha_limite' => $datosFactura[0]['fecha_limite'],
                    'id_factura' => $id

                ]

            ),
            'numero' => "Cambiar datos de la factura: " . $datosFactura[0]['numero']
        ]);
    }

    function actualizarPrefactura()
    {

        $json = $this->request->getJSON();
        $id = $json->id;
        $nit = $json->nit;
        $formaPago = $json->formaPago;
        $fechaLimite = $json->fechaLimite;
        $medio_de_pago = $json->medio_de_pago;

        $data = [

            'nit_cliente' => $nit,
            'fecha_limite' => $fechaLimite,
            'metodo_pago' => $formaPago,
            'medio_pago' => $medio_de_pago
        ];


        $actualizarF = model('facturaElectronicaModel')->set($data)->where('id', $id)->update();
        $actualizarP = model('pagosModel')->set('nit_cliente', $nit)
            ->where('id_factura', $id)
            ->where('id_estado', 8)
            ->update();


        return $this->response->setJSON([
            'response' => 'success',
        ]);
    }

    function actualizarCantidad()
    {

        $id = $this->request->getPost('id');
        //$id = 1;
        $cantidad = $this->request->getPost('cantidad');
        //$cantidad = 1;

        $id_tabla_producto = model('partirFacturaModel')->select('id_tabla_producto,valor_unitario')->where('id', $id)->first();

        $cantidad_producto = model('productoPedidoModel')->select('cantidad_producto')->where('id', $id_tabla_producto['id_tabla_producto'])->first();



        if ($cantidad <= $cantidad_producto['cantidad_producto']) {

            $data = [
                'cantidad_producto' => $cantidad,
                'valor_total' => $cantidad * $id_tabla_producto['valor_unitario']
            ];

            $actualizar = model('partirFacturaModel')->set($data)->where('id', $id)->update();


            $resultado = model('partirFacturaModel')->total_producto($id);

            $total_producto = $resultado[0]['total'];


            $totalPedido = model('partirFacturaModel')->selectSum('valor_total')->first();

            $total_pedido = $totalPedido['valor_total'] ?? 0;



            return $this->response->setJSON([
                'success' => true,
                'mensaje' => "Cantidad correcta ",
                'total_producto' => number_format($total_producto, 0, ",", "."),
                'total_pedido' => number_format($total_pedido, 0, ",", "."),
                'total_a_pagar' => $total_pedido,
                'id' => $id
            ]);
        } else {

            return $this->response->setJSON([
                'success' => false,
                'mensaje' => "Cantidad superior ",
                'id' => $id
            ]);
        }
    }


    public function validar_factura()
    {
        $datos = $this->request->getJSON(true);

        //$id_factura = 13918; // 
        $id_factura = $datos['id'] ?? null;

        $partirFacturaModel = model('partirFacturaModel');
        $itemFacturaElectronicaModel = model('itemFacturaElectronicaModel');

        // Consultar descuento de la factura
        $tiene_descuento = $partirFacturaModel->get_descuento($id_factura);

        if (empty($tiene_descuento)) {
            return $this->response->setJSON([
                'validar' => true,
                'mensaje' => 'La factura no tiene descuento'
            ]);
        }

        // Consultar productos
        $productos = $itemFacturaElectronicaModel
            ->select('precio_unitario, iva, icn, cantidad')
            ->where('id_de', $id_factura)
            ->findAll();

        $total_productos = 0;

        foreach ($productos as $producto) {

            // Determinar el impuesto aplicable
            $porcentaje = $producto['icn'] != 0
                ? $producto['icn']
                : $producto['iva'];

            // Calcular impuesto
            $impuesto = $producto['precio_unitario'] * ($porcentaje / 100);

            // Calcular total del producto
            $total = ($producto['precio_unitario'] + $impuesto) * $producto['cantidad'];

            // Acumular total
            $total_productos += $total;
        }

        // Redondear total a dos decimales
        $total_factura = round($total_productos, 2);

        // Validar y actualizar descuento
        if ($tiene_descuento[0]['valor'] > $total_factura) {

            $itemFacturaElectronicaModel->actualizarDescuento(
                $id_factura,
                $total_factura
            );
        }

        return $this->response->setJSON([
            'validar' => true,
            'mensaje' => 'Factura validada correctamente'
        ]);
    }
}
