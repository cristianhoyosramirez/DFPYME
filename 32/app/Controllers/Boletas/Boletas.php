<?php

namespace App\Controllers\Boletas;

use App\Controllers\BaseController;
use App\Libraries\data_table;
use App\Libraries\tipo_consulta;
use App\Libraries\Propina;
use App\Libraries\convertirAdecimal;


require APPPATH . "Controllers/phpqrcode/qrlib.php";

use QRcode;



class Boletas extends BaseController
{
    public $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }


    public function boletas()
    {

        $localidad = model('localidadModel')->where('estado', true)->findAll();
        return view('boletas/boletas', [
            'localidad' => $localidad
        ]);
    }


    function set_boletas()
    {



        if (!$this->validate([
            'clientes_factura_pos' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Dato necesario',
                ]
            ],
            'localidad' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Dato necesario',
                ]
            ],

        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nombre_localidad = model('localidadModel')->select('nombre')->where('id', $_POST['localidad'])->first();



        $data = [

            'nitcliente' => $_POST['id_cliente_factura_pos'],
            'fecha_generacion' => date('Y-m-d'),
            'hora_generacion' => date("H:i:s"),
            'estado' => 'Generada',
            'fecha_ingreso' => date('Y-m-d'),
            'hora_ingreso' => date("H:i:s"),
            'observaciones' => '',
            'localidad' => $nombre_localidad['nombre']
        ];


        $insert = model('BoletasModel')->insert($data);


        //$ultimoID = model('BoletasModel')->insertID();

        $ultimoID = (string) model('BoletasModel')->insertID();

        $qrtext = $ultimoID;

        $path = 'images/';
        $qrcode = $path .  1 . ".png";
        $qrimage = time() . ".png";

        $model = model('boletasModel');
        $numero_factura = $model->set('nombre_qr', $qrtext . ".png");
        $numero_factura = $model->where('id', $ultimoID);
        $numero_factura = $model->update();


        if ($_POST['localidad'] != "General") {
            /* $borrar_localidad = model('localidadModel')->where('id', $_POST['localidad']);
            $borrar_localidad->delete(); */

            $num_fact = model('localidadModel');
            $numero_factura = $num_fact->set('estado', 'f');
            $numero_factura = $num_fact->where('id', $_POST['localidad']);
            $numero_factura = $num_fact->update();
        }



        QRcode::png($qrtext, $qrcode, 'H', 10, 10);



        return view('boletas/listado');
    }


    function consultar_boleta()
    {
        return view('boletas/consultar_codigo');
    }


    function cliente()
    {


        $data = [
            'nitcliente' => $this->request->getPost('cedula'),
            'idregimen' => 2,
            'nombrescliente' => $this->request->getPost('nombre'),
            'telefonocliente' => $this->request->getPost('telefono'),
            'celularcliente' => $this->request->getPost('telefono'),
            'emailcliente' => "",
            'idciudad' => 317,
            'direccioncliente' => "",
            'estadocliente' => true,
            'idtipo_cliente' => 1,
            'punto' => 0,
            'id_clasificacion' => 1
        ];


        $insert = model('clientesModel')->insert($data);


        $returnData = array(
            "resultado" => 1, //Falta plata 
            "nit_cliente" => $this->request->getPost('cedula'),
            "nombre_cliente" => $this->request->getPost('nombre')
        );
        echo  json_encode($returnData);
    }


    function actualizar_producto_porcentaje()
    {
        $id_producto = $this->request->getPost('id_producto_pedido');

        $id_usuario = $this->request->getPost('id_usuario');
        //$nuevoPrecio = $this->request->getPost('nuevoPrecio');}
        $nuevoPrecio = str_replace('.', '', $this->request->getPost('nuevoPrecio'));
        $porcentaje = $this->request->getPost('porcentaje');


        $codigo_interno = model('productoPedidoModel')->select('codigointernoproducto')->where('id', $id_producto)->first();
        $nombreProducto = model('productoModel')->select('nombreproducto')->where('codigointernoproducto', $codigo_interno['codigointernoproducto'])->first();
        $cantidad = model('productoPedidoModel')->select('cantidad_producto')->where('id', $id_producto)->first();

        $model = model('productoPedidoModel');
        $actualizar = $model->set('valor_unitario', $nuevoPrecio);
        $actualizar = $model->set('valor_total', $nuevoPrecio * $cantidad['cantidad_producto']);
        $actualizar = $model->where('id', $id_producto);
        $actualizar = $model->update();

        $numero_pedido = model('productoPedidoModel')->select('numero_de_pedido')->where('id', $id_producto)->first();

        $total_pedido = model('productoPedidoModel')->selectSum('valor_total')->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])->findAll();

        $model = model('pedidoModel');
        $actualizar = $model->set('valor_total', $total_pedido[0]['valor_total']);
        $actualizar = $model->where('id',  $numero_pedido['numero_de_pedido']);
        $actualizar = $model->update();


        $valorPedido = model('pedidoModel')->select('valor_total,propina')->where('id', $numero_pedido['numero_de_pedido'])->first();


        $returnData = array(
            "resultado" => 1,
            "valorUnitario" => "$ " . number_format($nuevoPrecio, 0, ',', '.'),
            "total" => "$ " . number_format($nuevoPrecio * $cantidad['cantidad_producto'], 0, ',', '.'),
            'id' => $id_producto,
            'porcentaje' => $porcentaje,
            'nombreProducto' => $nombreProducto['nombreproducto'],
            'sub_total' => "$" . number_format($valorPedido['valor_total'], 0, ',', '.'),
            'total_pedido' => "$" . number_format($valorPedido['valor_total'] + $valorPedido['propina'], 0, ',', '.')



        );
        echo  json_encode($returnData);
    }

    function restablecerPrecio()
    {
        $id_producto = $this->request->getPost('id_producto_pedido');

        $id_usuario = $this->request->getPost('id_usuario');
        //$nuevoPrecio = $this->request->getPost('nuevoPrecio');}



        $codigo_interno = model('productoPedidoModel')->select('codigointernoproducto')->where('id', $id_producto)->first();
        $datosProducto = model('productoModel')->select('nombreproducto,valorventaproducto')->where('codigointernoproducto', $codigo_interno['codigointernoproducto'])->first();
        $cantidad = model('productoPedidoModel')->select('cantidad_producto')->where('id', $id_producto)->first();

        $model = model('productoPedidoModel');
        $actualizar = $model->set('valor_unitario', $datosProducto['valorventaproducto']);
        $actualizar = $model->set('valor_total', $datosProducto['valorventaproducto'] * $cantidad['cantidad_producto']);
        $actualizar = $model->where('id', $id_producto);
        $actualizar = $model->update();

        $numero_pedido = model('productoPedidoModel')->select('numero_de_pedido')->where('id', $id_producto)->first();

        $total_pedido = model('productoPedidoModel')->selectSum('valor_total')->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])->findAll();

        $model = model('pedidoModel');
        $actualizar = $model->set('valor_total', $total_pedido[0]['valor_total']);
        $actualizar = $model->where('id',  $numero_pedido['numero_de_pedido']);
        $actualizar = $model->update();


        $valorPedido = model('pedidoModel')->select('valor_total,propina')->where('id', $numero_pedido['numero_de_pedido'])->first();


        $returnData = array(
            "resultado" => 1,
            "valorUnitario" => "$ " . number_format($datosProducto['valorventaproducto'], 0, ',', '.'),
            "total" => "$ " . number_format($datosProducto['valorventaproducto'] * $cantidad['cantidad_producto'], 0, ',', '.'),
            'id' => $id_producto,
            //'porcentaje'=>$porcentaje,
            'nombreProducto' => $datosProducto['nombreproducto'],
            'sub_total' => "$" . number_format($valorPedido['valor_total'], 0, ',', '.'),
            'total_pedido' => "$" . number_format($valorPedido['valor_total'] + $valorPedido['propina'], 0, ',', '.')



        );
        echo  json_encode($returnData);
    }

    /* function actualizar_producto_porcentaje()
    {
        $id_producto = $this->request->getPost('id_producto_pedido');

        $id_usuario = $this->request->getPost('id_usuario');


        $porcentaje_producto = $this->request->getPost('valor');
        $codigo_interno = model('productoPedidoModel')->select('codigointernoproducto')->where('id', $id_producto)->first();

        //$valor_unitario = model('productoModel')->select('valorventaproducto')->where('codigointernoproducto',  $codigo_interno['codigointernoproducto'])->first();
        $valor_unitario = model('productoPedidoModel')->select('valor_unitario')->where('codigointernoproducto',  $codigo_interno['codigointernoproducto'])->first();
        $cantidad = model('productoPedidoModel')->select('cantidad_producto')->where('id', $id_producto)->first();

        // Calcula el valor total usando la fórmula
        $valorUnidad = $valor_unitario['valor_unitario'] * (1 - ($porcentaje_producto / 100));  //Valor unitario 
        //echo $valorUnidad; exit();
        $total =  $valorUnidad * $cantidad['cantidad_producto'];

        $model = model('productoPedidoModel');
        $actualizar = $model->set('valor_unitario', $valorUnidad);
        $actualizar = $model->set('valor_total', $total);
        $actualizar = $model->where('id', $id_producto);
        $actualizar = $model->update();


        $numero_pedido = model('productoPedidoModel')->select('numero_de_pedido')->where('id', $id_producto)->first();

        $total_pedido = model('productoPedidoModel')->selectSum('valor_total')->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])->findAll();

        $model = model('pedidoModel');
        $actualizar = $model->set('valor_total', $total_pedido[0]['valor_total']);
        $actualizar = $model->where('id',  $numero_pedido['numero_de_pedido']);
        $actualizar = $model->update();

        $returnData = array(
            "resultado" => 1,
            "valorUnitario" => number_format($valorUnidad, 0, ',', '.'),
            "total" => $total

        );
        echo  json_encode($returnData);
    } */

    function editar_precio_producto()
    {
        $id_producto = $this->request->getPost('id_producto_pedido');
        $precio  = $this->request->getPost('valor');

        if ($precio >= 0) {


            $cantidad = model('productoPedidoModel')->select('cantidad_producto')->where('id', $id_producto)->first();

            $total_producto = $precio * $cantidad['cantidad_producto'];

            $model = model('productoPedidoModel');
            $actualizar = $model->set('valor_unitario', $precio);
            $actualizar = $model->set('valor_total', $total_producto);
            $actualizar = $model->where('id', $id_producto);
            $actualizar = $model->update();

            $numero_pedido = model('productoPedidoModel')->select('numero_de_pedido')->where('id', $id_producto)->first();

            $total_pedido = model('productoPedidoModel')->selectSum('valor_total')->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])->findAll();

            $model = model('pedidoModel');
            $actualizar = $model->set('valor_total', $total_pedido[0]['valor_total']);
            $actualizar = $model->where('id',  $numero_pedido['numero_de_pedido']);
            $actualizar = $model->update();

            $returnData = array(
                "resultado" => 1, //Falta plata 
                "precio_producto" => number_format($precio, 0, ',', '.'),
                "total_pedido" => number_format($total_pedido[0]['valor_total'], 0, ',', '.'),
                "id" => $id_producto,
                "total_producto" => number_format($total_producto, 0, ',', '.')
            );
            echo  json_encode($returnData);
        }
    }


    function lista_precios()
    {
        $id_producto = $this->request->getPost('id_producto_pedido');
        $codigo_interno = model('productoPedidoModel')->select('codigointernoproducto')->where('id', $id_producto)->first();

        $valor_venta = model('productoModel')->select('valorventaproducto')->where('codigointernoproducto', $codigo_interno['codigointernoproducto'])->first();
        $descto_mayor = model('productoModel')->select('descto_mayor')->where('codigointernoproducto', $codigo_interno['codigointernoproducto'])->first();

        $temp_precio_2 = ($descto_mayor['descto_mayor'] * $valor_venta['valorventaproducto']) / 100;
        $precio_2 = $valor_venta['valorventaproducto'] - $temp_precio_2;

        $precio_3 = model('productoModel')->select('precio_3')->where('codigointernoproducto', $codigo_interno['codigointernoproducto'])->first();

        $returnData = array(
            "resultado" => 1, //Falta plata 
            "precio_1" => "$ " . number_format($valor_venta['valorventaproducto'], 0, ',', '.'),
            "precio_2" => "$ " . number_format($precio_2, 0, ',', '.'),
            "precio_3" => "$ " . number_format($precio_3['precio_3'], 0, ',', '.'),
        );
        echo  json_encode($returnData);
    }

    function cortesia()
    {
        $id_producto = $this->request->getPost('id_producto_pedido');
        $codigo_interno = model('productoPedidoModel')->select('codigointernoproducto')->where('id', $id_producto)->first();

        $returnData = array(
            "resultado" => 1, //Falta plata 

        );
        echo  json_encode($returnData);
    }

    function cerrar_modal()
    {
        $id_mesa = $this->request->getPost('id_mesa');

        $numero_pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa)->first();

        $productos_pedido = model('productoPedidoModel')->producto_pedido($numero_pedido['id']);
        $total_pedido = model('pedidoModel')->select('valor_total')->where('id', $numero_pedido['id'])->first();


        $returnData = array(
            "resultado" => 1,

            "productos" => view('pedidos/productos_pedido', [
                "productos" => $productos_pedido,
            ]),
            "total_pedido" =>  "$" . number_format($total_pedido['valor_total'], 0, ',', '.'),


        );
        echo  json_encode($returnData);
    }


    function descontar_dinero()
    {
        $id_producto = $this->request->getPost('id_producto_pedido');
        $valor_descontar = $this->request->getPost('valor');
        $codigo_interno = model('productoPedidoModel')->select('codigointernoproducto')->where('id', $id_producto)->first();
        $valor_unitario = model('productoModel')->select('valorventaproducto')->where('codigointernoproducto',  $codigo_interno['codigointernoproducto'])->first();
        $cantidad = model('productoPedidoModel')->select('cantidad_producto')->where('id', $id_producto)->first();

        if ($valor_descontar > 0 && $valor_descontar <= $valor_unitario['valorventaproducto']) {
            $nuevo_precio = $valor_unitario['valorventaproducto'] - $valor_descontar;

            $model = model('productoPedidoModel');
            $actualizar = $model->set('valor_unitario', $nuevo_precio);
            $actualizar = $model->set('valor_total', $nuevo_precio * $cantidad['cantidad_producto']);
            $actualizar = $model->where('id',  $id_producto);
            $actualizar = $model->update();


            $numero_pedido = model('productoPedidoModel')->select('numero_de_pedido')->where('id', $id_producto)->first();

            $total = model('productoPedidoModel')->selectSum('valor_total')->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])->findAll();


            $model = model('pedidoModel');
            $pedido = $model->set('valor_total', $total[0]['valor_total']);
            $pedido = $model->where('id', $numero_pedido['numero_de_pedido']);
            $pedido = $model->update();


            $returnData = array(
                "resultado" => 1, //Falta plata 
                "precio_producto" => number_format($nuevo_precio, 0, ',', '.')
            );
            echo  json_encode($returnData);
        }
    }


    function nombre_producto()
    {
        $id_producto = $this->request->getPost('id_producto_pedido');
        $codigo_interno = model('productoPedidoModel')->select('codigointernoproducto')->where('id', $id_producto)->first();
        $nombre_producto = model('productoModel')->select('nombreproducto')->where('codigointernoproducto',  $codigo_interno['codigointernoproducto'])->first();
        $returnData = array(
            "resultado" => 1, //Falta plata 
            "nombre_producto" => "¿Esta seguro de generar cortesia para el producto: " . $nombre_producto['nombreproducto'] . "?"
        );
        echo  json_encode($returnData);
    }


    function generar_cortesia()
    {

        $id_producto = $this->request->getPost('id_producto_pedido');
        $codigo_interno = model('productoPedidoModel')->select('codigointernoproducto')->where('id', $id_producto)->first();
        $nombre_producto = model('productoModel')->select('nombreproducto')->where('codigointernoproducto',  $codigo_interno['codigointernoproducto'])->first();

        $model = model('productoPedidoModel');
        $actualizar = $model->set('valor_unitario', 1);
        $actualizar = $model->set('valor_total', 1);
        $actualizar = $model->where('id',  $id_producto);
        $actualizar = $model->update();

        $numero_pedido = model('productoPedidoModel')->select('numero_de_pedido')->where('id', $id_producto)->first();

        $total = model('productoPedidoModel')->selectSum('valor_total')->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])->findAll();


        $model = model('pedidoModel');
        $pedido = $model->set('valor_total', $total[0]['valor_total']);
        $pedido = $model->where('id', $numero_pedido['numero_de_pedido']);
        $pedido = $model->update();

        $productos_pedido = model('productoPedidoModel')->producto_pedido($numero_pedido['numero_de_pedido']);
        $total_pedido = model('pedidoModel')->select('valor_total')->where('id', $numero_pedido['numero_de_pedido'])->first();


        $returnData = array(
            "resultado" => 1, //Falta plata 
            "nombre_producto" => "¿Esta seguro de generar cortesia para el producto: " . $nombre_producto['nombreproducto'] . "?",
            "productos" => view('pedidos/productos_pedido', [
                "productos" => $productos_pedido,
            ]),
            "total_pedido" =>  "$" . number_format($total_pedido['valor_total'], 0, ',', '.'),
        );
        echo  json_encode($returnData);
    }

    function asignar_p1()
    {

        $valor = $this->request->getPost('valor');
        //$valor = 50000;
        $id_producto = $this->request->getPost('id_producto_pedido');
        //$id_producto = 509;
        $codigo_interno = model('productoPedidoModel')->select('codigointernoproducto')->where('id', $id_producto)->first();

        $valor_venta = model('productoModel')->select('valorventaproducto')->where('codigointernoproducto', $codigo_interno['codigointernoproducto'])->first();
        $descto_mayor = model('productoModel')->select('descto_mayor')->where('codigointernoproducto', $codigo_interno['codigointernoproducto'])->first();
        $cantidad = model('productoPedidoModel')->select('cantidad_producto')->where('id', $id_producto)->first();
        $precio_3 = model('productoModel')->select('precio_3')->where('codigointernoproducto', $codigo_interno['codigointernoproducto'])->first();


        $temp_precio_2 = ($descto_mayor['descto_mayor'] * $valor_venta['valorventaproducto']) / 100;
        $precio_2 = $valor_venta['valorventaproducto'] - $temp_precio_2;
        $numero_pedido = model('productoPedidoModel')->select('numero_de_pedido')->where('id', $id_producto)->first();
        $model = model('productoPedidoModel');
        if ($valor == 1) {

            $actualizar = $model->set('valor_unitario', $valor_venta['valorventaproducto']);
            $actualizar = $model->set('valor_total', $valor_venta['valorventaproducto'] * $cantidad['cantidad_producto']);
            $actualizar = $model->where('id',  $id_producto);
            $actualizar = $model->update();
        }
        if ($valor == 2) {

            $actualizar = $model->set('valor_unitario', $precio_2);
            $actualizar = $model->set('valor_total', $precio_2 * $cantidad['cantidad_producto']);
            $actualizar = $model->where('id',  $id_producto);
            $actualizar = $model->update();
        }
        if ($valor == 3) {

            $actualizar = $model->set('valor_unitario', $precio_3['precio_3']);
            $actualizar = $model->set('valor_total', $precio_3['precio_3'] * $cantidad['cantidad_producto']);
            $actualizar = $model->where('id',  $id_producto);
            $actualizar = $model->update();
        }

        $total_pedido = model('productoPedidoModel')->selectSum('valor_total')->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])->findAll();
        $model = model('pedidoModel');
        $actualizar = $model->set('valor_total', $total_pedido[0]['valor_total']);
        $actualizar = $model->where('id',  $numero_pedido['numero_de_pedido']);
        $actualizar = $model->update();


        $valor_unitario = model('productoPedidoModel')->select('valor_unitario')->where('id', $id_producto)->first();
        $valor_total = model('productoPedidoModel')->select('valor_total')->where('id', $id_producto)->first();
        $total_pedido = model('pedidoModel')->select('valor_total')->where('id', $numero_pedido['numero_de_pedido'])->first();


        $tem_id = model('productoPedidoModel')->select('numero_de_pedido')->where('id', $id_producto)->first();
        $id_mesa = model('pedidoModel')->select('fk_mesa')->where('id', $tem_id['numero_de_pedido'])->first();


        $configuracion_propina = model('configuracionPedidoModel')->select('calculo_propina')->first();



        /*   $temp_propina = new Propina();
        $propina = $temp_propina->calcularPropina($id_mesa['fk_mesa']);
        $sub_total = $total_pedido['valor_total']; */

        if ($configuracion_propina['calculo_propina'] == 't') {

            $temp_propina = new Propina();
            $propina = $temp_propina->calcularPropina($id_mesa['fk_mesa']);
            $sub_total = $total_pedido['valor_total'];

            $model = model('pedidoModel');
            $configuracion = $model->set('propina', $propina['propina']);
            $actualizar = $model->where('id', $numero_pedido['id']);
            $configuracion = $model->update();

            $propina_final = $propina['propina'];
        }

        if ($configuracion_propina['calculo_propina'] == 'f') {

            $sub_total = $total_pedido['valor_total'];
            $propina_final = 0;
        }


        $returnData = array(
            "resultado" => 1,
            'valor_unitario' => "$ " . number_format($valor_unitario['valor_unitario'], 0, ",", "."),
            'valor_total' => "$ " . number_format($valor_total['valor_total'], 0, ",", "."),
            'total_pedido' => "$ " . number_format($total_pedido['valor_total'], 0, ",", "."),
            'sub_total' => "$ " . number_format($sub_total, 0, ",", "."),
            'id' => $id_producto,
            'propina' =>  "$ " . number_format($propina_final, 0, ",", ".")

        );
        echo  json_encode($returnData);
    }

    function municipios()
    {

        $id_departamento = $this->request->getPost('valorSelect1');
        // $id_departamento = strval($id_departamento);


        $code_depto = model('departamentoModel')->select('code')->where('iddepartamento', $id_departamento)->first();


        /* 
        if ($code_depto['code'] === '08') {
            $codigo_departamento = $code_depto['code'];
        } else if (in_array($code_depto['code'], array('5', '8'))) {
            $codigo_departamento = '0' . $code_depto['code'];
        } else {
            $codigo_departamento = $code_depto['code'];
        } */

        $codigo_departamento = $code_depto['code'];

        $municipios = model('municipiosModel')->where('code_depto', $codigo_departamento)->orderBy('nombre', 'asc')->findAll();

        $ciudad = model('ciudadModel')->where('iddepartamento', $id_departamento)->orderBy('nombreciudad', 'asc')->findAll();

        $returnData = array(
            "resultado" => 1, //Falta plata
            'municipios' => view('municipios/municipios', [
                'municipios' => $municipios
            ]),
            'ciudad' => view('municipios/ciudad', [
                'ciudad' => $ciudad
            ])

        );
        echo  json_encode($returnData);
    }

    function ciudad()
    {
        $code_departamento = $this->request->getPost('valorSelect1');

        // Supongamos que tienes un modelo que obtiene las opciones en función del valor seleccionado.
        $municipios = model('municipiosModel')->where('iddepartamento', $code_departamento)->findAll();

        $data = array();

        foreach ($municipios as $opcion) {
            $data[] = array(
                'value' => $opcion['idciudad'], // Reemplaza 'id' con el campo adecuado de tu base de datos.
                'text' => $opcion['nombreciudad'], // Reemplaza 'nombre' con el campo adecuado de tu base de datos.
            );
        }

        return $this->response->setJSON($data);
    }


    function cancelar_descuentos()
    {
        $id_producto = $this->request->getPost('id_producto_pedido');
        $codigo_interno = model('productoPedidoModel')->select('codigointernoproducto')->where('id', $id_producto)->first();

        $valor_venta = model('productoModel')->select('valorventaproducto')->where('codigointernoproducto', $codigo_interno['codigointernoproducto'])->first();
        $cantidad = model('productoPedidoModel')->select('cantidad_producto')->where('id', $id_producto)->first();
        $model = model('productoPedidoModel');
        $actualizar = $model->set('valor_unitario', $valor_venta['valorventaproducto']);
        $actualizar = $model->set('valor_total', $valor_venta['valorventaproducto'] * $cantidad['cantidad_producto']);
        $actualizar = $model->where('id',  $id_producto);
        $actualizar = $model->update();

        $returnData = array(
            "resultado" => 1, //Falta plata 

        );
        echo  json_encode($returnData);
    }

    function valor()
    {

        $id_mesa = $this->request->getPost('id_mesa');

        $propina = model('pedidoModel')->select('propina')->where('fk_mesa', $id_mesa)->first();
        $total = model('pedidoModel')->select('valor_total')->where('fk_mesa', $id_mesa)->first();


        $returnData = array(
            "resultado" => 1, //Falta plata 
            "propina" => number_format($propina['propina'], 0, ",", "."),
            "sub_total" => number_format($total['valor_total'], 0, ",", "."),
            "total" => number_format($total['valor_total'] + $propina['propina'], 0, ",", ".")
        );
        echo  json_encode($returnData);
    }

    function editar_cantidades()
    {
        //$id_tabla_producto= 2425;
        $id_tabla_producto = $this->request->getPost('id');

        $codigo_interno_producto = model('productoPedidoModel')->select('codigointernoproducto')->where('id', $id_tabla_producto)->first();
        $cantidad_producto = model('productoPedidoModel')->select('cantidad_producto')->where('id', $id_tabla_producto)->first();
        $valor_unitario = model('productoPedidoModel')->select('valor_unitario')->where('id', $id_tabla_producto)->first();
        $valor_total = model('productoPedidoModel')->select('valor_total')->where('id', $id_tabla_producto)->first();
        $nombre_producto = model('productoModel')->select('nombreproducto')->where('codigointernoproducto', $codigo_interno_producto['codigointernoproducto'])->first();

        $returnData = array(
            "resultado" => 1, //Falta plata 
            "producto_cantidad" => view('pedidos/editar_cantidades', [
                'cantidad' => $cantidad_producto['cantidad_producto'],
                'nombre_producto' => $nombre_producto['nombreproducto'],
                'valor_unitario' => "$ " . number_format($valor_unitario['valor_unitario'], 0, ",", "."),
                'valor_total' => "$ " . number_format($valor_total['valor_total'], 0, ",", "."),
                'id_tabla_producto' => $id_tabla_producto
            ])
        );
        echo  json_encode($returnData);
    }




    function actualizar_cantidades()
    {
        // Inicializar resultado para evitar Undefined variable
        $resultado = 0;

        $id_tabla_producto = $this->request->getPost('id_producto');
        //$id_tabla_producto = 16948;

        $cantidad_actualizar = $this->request->getPost('cantidad_producto');
        //$cantidad_actualizar = 10;

        $temPConvertirNumero = new convertirAdecimal();
        $numero = $temPConvertirNumero->convertirAdecimal($cantidad_actualizar);

        $numeroDecimal = $numero;

        // $cantidad_actualizar = 1;
        $id_usuario = $this->request->getPost('id_usuario');
        //$id_usuario = 6;

        $numero_pedido = model('productoPedidoModel')
            ->select('numero_de_pedido')
            ->where('id', $id_tabla_producto)
            ->first();

        $tipo_usuario = model('usuariosModel')
            ->select('idtipo')
            ->where('idusuario_sistema', $id_usuario)
            ->first();

        $cantidad_producto = model('productoPedidoModel')
            ->select('cantidad_producto')
            ->where('id', $id_tabla_producto)
            ->first();

        $cantidad_impresos = model('productoPedidoModel')
            ->select('numero_productos_impresos_en_comanda')
            ->where('id', $id_tabla_producto)
            ->first();

        $valor_unitario = model('productoPedidoModel')
            ->select('valor_unitario')
            ->where('id', $id_tabla_producto)
            ->first();

        $model_pedido = model('pedidoModel');

        // echo $cantidad_producto['cantidad_producto']; exit();

        if ($cantidad_actualizar > $cantidad_producto['cantidad_producto']) {

            $model = model('productoPedidoModel');

            $cantidades = [
                'valor_total' => $cantidad_actualizar * $valor_unitario['valor_unitario'],
                'cantidad_producto' => $cantidad_actualizar
            ];

            $actualizar = model('productoPedidoModel')
                ->actualizacion_cantidad_producto($id_tabla_producto, $cantidades);

            $total_pedido = $model->selectSum('valor_total')
                ->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])
                ->find();

            $actualizacion = $model_pedido->set(
                'valor_total',
                $total_pedido[0]['valor_total']
            );

            $actualizacion = $model_pedido->where(
                'id',
                $numero_pedido['numero_de_pedido']
            );

            $actualizacion = $model_pedido->update();

            $resultado = 1;
        }

        if ($cantidad_actualizar < $cantidad_producto['cantidad_producto']) {

            // echo $tipo_usuario['idtipo']; exit();

            if ($tipo_usuario['idtipo'] == 4 || $tipo_usuario['idtipo'] == 0) {

                $cantidades = [
                    'valor_total' => $cantidad_actualizar * $valor_unitario['valor_unitario'],
                    'cantidad_producto' => $cantidad_actualizar
                ];

                $actualizar = model('productoPedidoModel')
                    ->actualizacion_cantidad_producto($id_tabla_producto, $cantidades);

                $model = model('productoPedidoModel');

                $total_pedido = $model->selectSum('valor_total')
                    ->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])
                    ->find();

                $model_pedido = model('pedidoModel');

                $actualizacion = $model_pedido->set(
                    'valor_total',
                    $total_pedido[0]['valor_total']
                );

                $actualizacion = $model_pedido->where(
                    'id',
                    $numero_pedido['numero_de_pedido']
                );

                $actualizacion = $model_pedido->update();

                $resultado = 1;
            }

            if ($tipo_usuario['idtipo'] == 2) {

                if (
                    $cantidad_actualizar >
                    $cantidad_impresos['numero_productos_impresos_en_comanda']
                ) {

                    $cantidades = [
                        'valor_total' => $cantidad_actualizar * $valor_unitario['valor_unitario'],
                        'cantidad_producto' => $cantidad_actualizar
                    ];

                    $actualizar = model('productoPedidoModel')
                        ->actualizacion_cantidad_producto($id_tabla_producto, $cantidades);

                    $model = model('productoPedidoModel');

                    $total_pedido = $model->selectSum('valor_total')
                        ->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])
                        ->find();

                    $model_pedido = model('pedidoModel');

                    $actualizacion = $model_pedido->set(
                        'valor_total',
                        $total_pedido[0]['valor_total']
                    );

                    $actualizacion = $model_pedido->where(
                        'id',
                        $numero_pedido['numero_de_pedido']
                    );

                    $actualizacion = $model_pedido->update();

                    $resultado = 1;
                }

                if (
                    $cantidad_actualizar <
                    $cantidad_impresos['numero_productos_impresos_en_comanda']
                ) {
                    $resultado = 0;
                }
            }
        }

        if (
            $cantidad_impresos['numero_productos_impresos_en_comanda'] ==
            $cantidad_producto['cantidad_producto']
        ) {
            $resultado = 0;
        }

        if ($resultado == 1) {

            $productos_pedido = model('productoPedidoModel')
                ->producto_pedido($numero_pedido['numero_de_pedido']);

            $total_pedido = model('pedidoModel')
                ->select('valor_total')
                ->where('id', $numero_pedido['numero_de_pedido'])
                ->first();

            $id_mesa = model('pedidoModel')
                ->select('fk_mesa')
                ->where('id', $numero_pedido['numero_de_pedido'])
                ->first();

            $estado_mesa = model('mesasModel')
                ->select('estado')
                ->where('id', $id_mesa['fk_mesa'])
                ->first();

            $cantidad_de_productos = model('pedidoModel')
                ->select('cantidad_de_productos')
                ->where('id', $numero_pedido['numero_de_pedido'])
                ->first();

            $productos_del_pedido = view('pedidos/productos_pedido', [
                "productos" => $productos_pedido,
                "pedido" => $numero_pedido['numero_de_pedido']
            ]);

            $productos_pedido = model('productoPedidoModel')
                ->producto_pedido($numero_pedido['numero_de_pedido']);

            $returnData = array(
                "resultado" => 1, // Se actualizó el registro
                //"productos_pedido" => $productos_del_pedido,
                "total_pedido" => "$" . number_format(
                    $total_pedido['valor_total'],
                    0,
                    ',',
                    '.'
                ),
                "cantidad_de_pruductos" => $cantidad_de_productos['cantidad_de_productos'],
                "numero_pedido" => $numero_pedido['numero_de_pedido'],
                "estado_mesa" => $estado_mesa['estado'],
                "productos_pedido" => view('pedidos/productos_pedido', [
                    "productos" => $productos_pedido,
                ]),
            );

            echo json_encode($returnData);
        }

        if ($resultado == 0) {

            $returnData = array(
                "resultado" => 0, // No se actualizó el registro
            );

            echo json_encode($returnData);
        }
    }


    function consultar_ventas()
    {


        $estado = model('estadoModel')->consultar_ventas();

        //$estado = model('estadoModel')->findAll();

        $consulta = "select * from documento_electronico";



        $documentos = model('pagosModel')->get_ventas_credito($consulta);
        $actualizacion_pagos = model('pagosModel')->actualizacionPagos();


        return view('ventas/ventas', [
            'estado' => $estado,
            'documentos' => $documentos
        ]);
    }




    public function documento()
    {
        $valor_buscado = $_GET['search']['value'];
        $fecha_inicial = $this->request->getGet('fecha_inicial');
        //$fecha_inicial = '2024-04-03';
        $fecha_final = $this->request->getGet('fecha_final');
        //$fecha_final = '2024-04-03';;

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
                     COUNT(id) AS total
                    FROM
                        pagos 
                WHERE
                        fecha BETWEEN '$fecha_inicial' AND '$fecha_final' AND id_estado = 8 ";

        $sql_data = "SELECT
                    id,
                    fecha,
                    documento,
                    total_documento,
                    id_factura,
                    id_estado,
                    nit_cliente,
                    id_estado,
                    id_factura,
                    saldo,
                    hora,
                    forma_pago
                FROM
                    pagos 
                where
                    fecha BETWEEN '$fecha_inicial' AND '$fecha_final' AND id_estado = 8";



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
        $accion = new data_table();



        foreach ($datos as $detalle) {
            $sub_array = array();

            $idMesa = model('pagosModel')
                ->select('id_mesa')
                ->where('id_factura', $detalle['id'])
                ->where('id_estado', 8)
                ->first();

            if (!empty($idMesa)) {
                $tempNombreMesa = model('mesasModel')->select('nombre')->where('id', $idMesa['id_mesa'])->first();
                $mesa = $tempNombreMesa['nombre'] ?? '';
            } else {
                $mesa = "";
            }

            //$nombre_cliente = model('clientesModel')->select('nombrescliente')->where('nitcliente', $detalle['nit_cliente'])->first();
            $nombre = model('clientesModel')
                ->select('nombrescliente')
                ->where('nitcliente', $detalle['nit_cliente'])
                ->first()['nombrescliente'] ?? 'CLIENTE EDITADO';
            $sub_array[] = $detalle['fecha'];
            $hora_original = $detalle['hora']; // Por ejemplo, '14:30:00'
            $hora_formateada = date('h:i A', strtotime($hora_original));
            $sub_array[] = $hora_formateada;
            //$sub_array[] = $detalle['hora'];
            $sub_array[] = $detalle['nit_cliente'];
            $sub_array[] =  $nombre;

            //$sub_array[] = $detalle['documento'];


            if ($detalle['id_estado'] == 8) {
                $documento = model('facturaElectronicaModel')->select('numero')->where('id', $detalle['id_factura'])->first();
                $sub_array[] = $documento['numero'];
                //var_dump($documento);
            } else if ($detalle['id_estado'] != 8) {
                $sub_array[] = $detalle['documento'];
            }


            $sub_array[] =  number_format($detalle['total_documento'], 0, ",", ".");
            $forma_pago = "";
            if ($detalle['forma_pago'] == 1) {
                $forma_pago = "Contado";
            }
            if ($detalle['forma_pago'] == 2) {
                $forma_pago = "Credito";
            }
            $sub_array[] = $forma_pago;
            $sub_array[] = $detalle['saldo'];
            $tipo_documento = model('estadoModel')->select('descripcionestado')->where('idestado', $detalle['id_estado'])->first();

            //$sub_array[] = $tipo_documento['descripcionestado'];
            $sub_array[] = "FE";
            $sub_array[] = $mesa;


            $acciones = $accion->row_data_table($detalle['id_estado'], $detalle['id_factura'], $detalle['saldo']);

            $sub_array[] = $acciones;

            $sub_array[] = model('notaCreditoModel')
                ->where('id_factura', $detalle['id_factura'])
                ->countAllResults() > 0 ? 1 : 0;
            $data[] = $sub_array;
        }

        /*       $json_data = [
            'draw' => intval($this->request->getGEt(index: 'draw')),
            'recordsTotal' => $total_count->total,
            'recordsFiltered' => $total_count->total,
            'data' => $data,
        ];

        echo  json_encode($json_data); */





        $total_venta = model('pagosModel')->total_venta_fecha_estado($fecha_inicial, $fecha_final, 8);

        //$c_x_c = model('pagosModel')->c_x_c($fecha_inicial, $fecha_final);
        //$abonos = model('pagosModel')->abonos($fecha_inicial, $fecha_final);

        $temp_c_x_c = model('pagosModel')->c_x_c($fecha_inicial, $fecha_final);
        $temp_abonos = model('pagosModel')->abonos($fecha_inicial, $fecha_final);

        if (!empty($temp_abonos)) {
            $abonos = $temp_abonos[0]['pagos_recibidos'];
        } else if (empty($temp_abonos)) {
            $abonos = 0;
        }


        if (!empty($temp_c_x_c)) {
            $c_x_c = $temp_c_x_c[0]['total_por_cobrar'];
        } else if (empty($temp_abonos)) {
            $c_x_c = 0;
        }


        $json_data = [
            'draw' => intval($this->request->getGEt(index: 'draw')),
            'recordsTotal' => $total_count->total,
            'recordsFiltered' => $total_count->total,
            'data' => $data,
            'total' => "$ " . number_format($total_venta[0]['total'], 0, ",", "."),
            'cuentas_por_cobrar' => "$ " . number_format($c_x_c, 0, ",", "."),
            'abonos' => "$ " . number_format($abonos, 0, ",", "."),
            'abonos_sin_punto' => $abonos,
            'saldo_pendiente' => "$ " . number_format($c_x_c - $abonos, 0, ",", "."),
            'saldo_pendiente_sin_punto' => ($c_x_c - $abonos),

        ];

        echo  json_encode($json_data);
    }

    function numero_documento()
    {
        $numero_documento = $this->request->getPost('numero_factura');

        $factura = model('pagosModel')->get_documento($numero_documento);


        if (!empty($factura)) {
            $returnData = array(
                "resultado" => 1,  // Se actulizo el registro 


            );
            echo  json_encode($returnData);
        }
        if (empty($factura)) {
            $returnData = array(
                "resultado" => 0,  // Se actulizo el registro 

            );
            echo  json_encode($returnData);
        }
    }

    function get_cliente()
    {

        echo "Hola mundo ";
    }

    function borrar_propina()
    {

        $id_mesa = $this->request->getPost('id_mesa');


        $pedido = model('pedidoModel')->set('propina', 0)->where('fk_mesa', $id_mesa)->update();
        $valor_pedido = model('pedidoModel')->select('valor_total')->where('fk_mesa', $id_mesa)->first();

        if ($pedido) {
            $returnData = array(
                "resultado" => 1,  // Se actulizo el registro 
                "total" => number_format($valor_pedido['valor_total'], 0, ",", "."),
                "total_sin_formato" => $valor_pedido['valor_total']

            );
            echo  json_encode($returnData);
        }
    }


    public function tipo_documento()
    {
        $valor_buscado = $_GET['search']['value'];
        $id_apertura = model('aperturaModel')->selectMax('id')->findAll();
        $apertura = $id_apertura[0]['id'];


        if (!empty($apertura)) {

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
                    pagos 
                     inner join cliente on cliente.nitcliente=nit_cliente
                    where id_apertura=$apertura";

            $sql_data = "
        SELECT
    pagos.id,
    pagos.fecha,
    pagos.documento,
    pagos.total_documento as total_documento,
    pagos.id_factura,
    pagos.id_estado,
    pagos.nit_cliente,
    pagos.saldo,
    pagos.id_mesa,
    pagos.hora,
    cliente.nombrescliente,
    mesas.nombre as mesa,
    documento_electronico.numero as numero_fe,
    forma_pago
FROM pagos
INNER JOIN cliente 
    ON cliente.nitcliente = pagos.nit_cliente
LEFT JOIN mesas 
    ON mesas.id = pagos.id_mesa
LEFT JOIN documento_electronico 
    ON documento_electronico.id = pagos.id_factura
WHERE pagos.id_apertura = $apertura
                    
                    ";

            $condition = "";

            if (!empty($valor_buscado)) {
                $condition .= " AND cliente.nitcliente ILIKE '%" . $valor_buscado . "%'";
                $condition .= " OR cliente.nombrescliente ILIKE '%" . $valor_buscado . "%'";
                $condition .= " OR documento ILIKE '%" . $valor_buscado . "%'";
            }

            $sql_count .= $condition;
            $sql_data .= $condition;

            $total_count = $this->db->query($sql_count)->getRow();

            $sql_data .= " ORDER BY " . $table_map[$_GET['order'][0]['column']] . " " . $_GET['order'][0]['dir'] . " " . "LIMIT " . $_GET['length'] . " OFFSET " . $_GET['start'];

            $datos = $this->db->query($sql_data)->getResultArray();
            $data = [];

            $accion = new data_table();


            /* 
        foreach ($datos as $detalle) {

            $sub_array = [];

            $sub_array[] = $detalle['fecha'];

            $hora_original = $detalle['hora'];
            $hora_sin_zona = preg_replace('/[+-]\d{2}$/', '', $hora_original);
            $hora_formateada = date('h:i A', strtotime($hora_sin_zona));

            $sub_array[] = $hora_formateada;
            $sub_array[] = $detalle['nit_cliente'];
            $sub_array[] = $detalle['nombrescliente'];

            if ($detalle['id_estado'] == 8) {
                $numero_documento = $detalle['numero_fe'];
                $tipoDocumento = "FE";
            } else {
                $numero_documento = $detalle['documento'];
                $tipoDocumento = "POS";
            }

            $sub_array[] = $numero_documento;

            $forma_pago = "";
            if ($detalle['forma_pago'] == 1) {
                $forma_pago = "Contado";
            } else if ($detalle['forma_pago'] == 2) {
                $forma_pago = "Crédito";
            }
            $sub_array[] = $forma_pago;
            $sub_array[] = number_format($detalle['total_documento'], 0, ",", ".");
            $sub_array[] = number_format($detalle['saldo'], 0, ",", ".");
            $sub_array[] = $tipoDocumento;

            $sub_array[] = $detalle['mesa'];

            $acciones = $accion->row_data_table($detalle['id_estado'], $detalle['id_factura'], $detalle['saldo']);
            $sub_array[] = $acciones;
            $sub_array[] = 1;

           $data[] = $sub_array;
        } */


            foreach ($datos as $detalle) {

                $sub_array = [];

                // 📅 FECHA
                $sub_array[] = $detalle['fecha'];

                // ⏰ HORA FORMATEADA (segura)
                $hora = $detalle['hora'] ?? '';
                $hora_limpia = preg_replace('/[+-]\d{2}$/', '', $hora);
                $hora_formateada = date('h:i A', strtotime($hora_limpia));
                $sub_array[] = $hora_formateada;

                // 👤 CLIENTE
                $sub_array[] = $detalle['nit_cliente'];
                $sub_array[] = $detalle['nombrescliente'];

                // 📄 DOCUMENTO (FE o POS)
                if ($detalle['id_estado'] == 8) {
                    $numero_documento = $detalle['numero_fe'];
                    $tipoDocumento = "FE";
                } else {
                    $numero_documento = $detalle['documento'];
                    $tipoDocumento = "POS";
                }

                $sub_array[] = $numero_documento;

                // 💳 FORMA DE PAGO
                if ($detalle['forma_pago'] == 1) {
                    $forma_pago = "Contado";
                } elseif ($detalle['forma_pago'] == 2) {
                    $forma_pago = "Crédito";
                } else {
                    $forma_pago = "N/A";
                }

                $sub_array[] = $forma_pago;

                // 💰 VALORES
                $sub_array[] = number_format($detalle['total_documento'], 0, ",", ".");
                $sub_array[] = number_format($detalle['saldo'], 0, ",", ".");

                // 🧾 TIPO DOCUMENTO
                $sub_array[] = $tipoDocumento;

                // 🪑 MESA
                $sub_array[] = $detalle['mesa'] ?? '';

                // ⚙️ ACCIONES
                $acciones = $accion->row_data_table(
                    $detalle['id_estado'],
                    $detalle['id_factura'],
                    $detalle['saldo']
                );

                $sub_array[] = $acciones;

                // 🚨 BANDERA NOTA CRÉDITO (IMPORTANTE PARA FRONT)

                /*       $tieneNC=model('notaCreditoModel')->select('id')->where('id_factura',$detalle['id_factura'])->first();

            $sub_array[] = $tieneNC['id'] ?? 0; */

                $sub_array[] = model('notaCreditoModel')
                    ->where('id_factura', $detalle['id_factura'])
                    ->countAllResults() > 0 ? 1 : 0;

                // 📦 DATA FINAL
                $data[] = $sub_array;
            }



            $temp_abonos = model('pagosModel')->abonos_generales();
            $saldo = model('pagosModel')->selectSum('saldo')->findAll();

            if (empty($temp_abonos)) {
                $abonos = 0;
            }
            if (!empty($temp_abonos)) {
                //$abonos = $temp_abonos[0]['pagos_recibidos'];
                $abonos = 0;
            }
            $total_ventas = model('pagosModel')->total_venta($id_apertura[0]['id']);

            $dian_aceptado = model('facturaElectronicaModel')->dian_ceptado();
            $dian_no_enviado = model('facturaElectronicaModel')->dian_no_enviado();



            $dian_rechazado = model('facturaElectronicaModel')->dian_rechazado();
            $dian_error = model('facturaElectronicaModel')->dian_error();

            $json_data = [
                'draw' => intval($this->request->getGEt(index: 'draw')),
                'recordsTotal' => $total_count->total,
                'recordsFiltered' => $total_count->total,
                'data' => $data,
                'total' => "$ " . number_format($total_ventas[0]['total'], 0, ",", "."),
                'titulo' => "Total ventas ",
                'abonos' => "$ " . number_format($abonos, 0, ",", "."),
                'abonos_sin_punto' => $abonos,
                'saldo_pendiente_por_cobrar' => "$ " . number_format($saldo[0]['saldo'], 0, ",", "."),
                'saldo_pendiente_por_cobrar_sin_punto' => $saldo[0]['saldo'],
                'dian_aceptado' => $dian_aceptado[0]['dian_aceptado'],
                'dian_no_enviado' => $dian_no_enviado[0]['dian_no_enviado'],
                'dian_rechazado' => $dian_rechazado[0]['dian_rechazado'],
                'dian_error' => $dian_error[0]['dian_error'],
            ];

            echo  json_encode($json_data);
        } else if (empty($apertura)) {
            $json_data = [
                'draw' => intval($this->request->getGet('draw') ?? 1),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'total' => '$ 0',
                'titulo' => 'Total ventas',
                'abonos' => '$ 0',
                'abonos_sin_punto' => 0,
                'saldo_pendiente_por_cobrar' => '$ 0',
                'saldo_pendiente_por_cobrar_sin_punto' => 0,
                'dian_aceptado' => 0,
                'dian_no_enviado' => 0,
                'dian_rechazado' => 0,
                'dian_error' => 0,
            ];

            echo  json_encode($json_data);
        }
    }




    function actualizar_propina()
    {
        $valor_propina = $this->request->getPost('valor_propina');
        $valor_propina = str_replace('.', '', $valor_propina);

        if ($valor_propina == "") {
            $propina = 0;
        } else if ($valor_propina != "") {
            $propina = $valor_propina;
        }

        $id_mesa = $this->request->getPost('id_mesa');


        $model = model('pedidoModel');
        $actualizar = $model->set('propina', $propina);
        $actualizar = $model->where('fk_mesa', $id_mesa);
        $actualizar = $model->update();

        $valorPedido = model('pedidoModel')->select('valor_total')->where('fk_mesa', $id_mesa)->first();


        if ($actualizar) {

            $returnData = array(
                "resultado" => 1,
                "total" => number_format($valorPedido['valor_total'] + $valor_propina, 0, ",", "."), // Se actulizo el registro 
                "propina" => $this->request->getPost('valor_propina')

            );
            echo  json_encode($returnData);
        }
    }
    function propinaMovil()
    {
        $json = $this->request->getJSON();
        $valor_propina    = $json->propina;
        $id_mesa          = $json->id_mesa;
        $propina          = str_replace('.', '', $valor_propina);

        /*         $valor_propina    = 1000;
        $id_mesa          = 68;
        $propina          = str_replace('.', '', $valor_propina); */

        $model = model('pedidoModel');
        if (!empty($propina)) {
            $actualizar = $model->set('propina', $propina);
            $actualizar = $model->where('fk_mesa', $id_mesa);
            $actualizar = $model->update();
            $totalPedido = model('pedidoModel')->select('valor_total')->where('fk_mesa', $id_mesa)->first();

            if ($actualizar) {

                return $this->response->setJSON([
                    'response' => 'success',
                    'total' => number_format($totalPedido['valor_total'] + $propina, 0, ",", ".")
                ]);
            }
        }
    }




    function consultar_de_tipo_documento()
    {

        //$valor_buscado = $_GET['search']['value'];
        //$fecha_inicial = '2024-03-21';
        $fecha_inicial = $this->request->getGet('fecha_inicial');
        //$fecha_final = '2024-03-21';
        $fecha_final = $this->request->getGet('fecha_final');
        $tipo_documento = $this->request->getGet('tipo_documento');
        //$tipo_documento = 5;


        $acciones = new tipo_consulta();
        $acci = $acciones->consulta($fecha_inicial, $fecha_final, $tipo_documento);

        $table_map = [
            0 => 'id',
            1 => 'fecha',
            2 => 'nit_cliente',
            3 => 'nombrescliente',
            4 => 'documento',
            5 => 'total_documento',

        ];

        $sql_count = $acci['sql_count'];
        $sql_data = $acci['sql_data'];




        $condition = "";

        if (!empty($valor_buscado)) {
            $condition .= " AND cliente.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR descripcionestado ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR cliente.nombrescliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR factura_venta.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR numerofactura_venta ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR documento ILIKE '%" . $valor_buscado . "%'";
        }

        $sql_count .= $condition;
        $sql_data .= $condition;

        $total_count = $this->db->query($sql_count)->getRow();

        $sql_data .= " ORDER BY " . $table_map[$_GET['order'][0]['column']] . " " . $_GET['order'][0]['dir'] . " " . "LIMIT " . $_GET['length'] . " OFFSET " . $_GET['start'];




        $datos = $this->db->query($sql_data)->getResultArray();
        $data = [];



        $accion = new data_table();



        foreach ($datos as $detalle) {
            $sub_array = array();

            $nombre_cliente = model('clientesModel')->select('nombrescliente')->where('nitcliente', $detalle['nit_cliente'])->first();
            $sub_array[] = $detalle['fecha'];
            $sub_array[] = $detalle['hora'];


            if (!empty($detalle['id_mesa'])) {
                $tempNombreMesa = model('mesasModel')->select('nombre')->where('id', $detalle['id_mesa'])->first();
                $mesa = $tempNombreMesa['nombre'] ?? '';
            } else {
                $mesa = "sdfdsaf";
            }

            $sub_array[] = $detalle['nit_cliente'];
            $sub_array[] =  $nombre_cliente['nombrescliente'];
            $sub_array[] = $detalle['documento'];

            if ($detalle['forma_pago'] == 1) {
                $sub_array[] = "Contado";
            }

            if ($detalle['forma_pago'] == 2) {
                $sub_array[] = "Crédito";
            }


            $sub_array[] =  number_format($detalle['total_documento'], 0, ",", ".");
            $sub_array[] =  number_format($detalle['saldo'], 0, ",", ".");
            $documento = model('estadoModel')->select('descripcionestado')->where('idestado', $detalle['id_estado'])->first();

            $sub_array[] = $documento['descripcionestado'];
            $sub_array[] = $mesa;
            $acciones = $accion->row_data_table($detalle['id_estado'], $detalle['id_factura'], $detalle['saldo']);

            $sub_array[] = $acciones;


            $data[] = $sub_array;
        }


        if ($tipo_documento == 5) {
            $total_venta = model('pagosModel')->total_venta_fecha($fecha_inicial, $fecha_final);
        }

        if ($tipo_documento != 5) {

            $total_venta = model('pagosModel')->total_venta_fecha_estado($fecha_inicial, $fecha_final, $tipo_documento);
        }

        $temp_c_x_c = model('pagosModel')->c_x_c($fecha_inicial, $fecha_final);
        $temp_abonos = model('pagosModel')->abonos($fecha_inicial, $fecha_final);

        if (!empty($temp_abonos)) {
            $abonos = $temp_abonos[0]['pagos_recibidos'];
        } else if (empty($temp_abonos)) {
            $abonos = 0;
        }


        if (!empty($temp_c_x_c)) {
            $c_x_c = $temp_c_x_c[0]['total_por_cobrar'];
        } else if (empty($temp_abonos)) {
            $c_x_c = 0;
        }

        $json_data = [
            'draw' => intval($this->request->getGEt(index: 'draw')),
            'recordsTotal' => $total_count->total,
            'recordsFiltered' => $total_count->total,
            'data' => $data,
            'total' => "$ " . number_format($total_venta[0]['total'], 0, ",", "."),
            'cuentas_por_cobrar' => "$ " . number_format($c_x_c, 0, ",", "."),
            'abonos' => "$ " . number_format($abonos, 0, ",", "."),
            'saldo_pendiente' => "$ " . number_format($c_x_c - $abonos, 0, ",", "."),
        ];

        echo  json_encode($json_data);
    }
    function consultar_cliente()
    {

        //$valor_buscado = $_GET['search']['value'];
        //$fecha_inicial = '2024-01-01';
        $fecha_inicial = $this->request->getGet('fecha_inicial');
        //$fecha_final = '2024-03-04';
        $fecha_final = $this->request->getGet('fecha_final');
        $tipo_documento = $this->request->getGet('tipo_documento');
        $nit_cliente = $this->request->getGet('nit_cliente');
        //$tipo_documento = 5;

        $acciones = new tipo_consulta();
        $acci = $acciones->consulta_cliente($fecha_inicial, $fecha_final, $tipo_documento, $nit_cliente);

        $table_map = [
            0 => 'id',
            1 => 'fecha',
            2 => 'nit_cliente',
            3 => 'nombrescliente',
            4 => 'documento',
            5 => 'total_documento',

        ];

        $sql_count = $acci['sql_count'];
        $sql_data = $acci['sql_data'];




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



        $accion = new data_table();
        foreach ($datos as $detalle) {
            $sub_array = array();

            $nombre_cliente = model('clientesModel')->select('nombrescliente')->where('nitcliente', $detalle['nit_cliente'])->first();
            $sub_array[] = $detalle['fecha'];
            $hora_original = $detalle['hora']; // Por ejemplo, '14:30:00'
            $hora_formateada = date('h:i A', strtotime($hora_original));
            $sub_array[] = $hora_formateada;
            $sub_array[] = $detalle['nit_cliente'];
            $sub_array[] =  $nombre_cliente['nombrescliente'];

            if ($detalle['id_estado'] == 8) {
                $documento = model('facturaElectronicaModel')->select('numero')->where('id', $detalle['id_factura'])->first();
                $sub_array[] = $documento['numero'];
            } else if ($detalle['id_estado'] != 8) {
                $sub_array[] = $detalle['documento'];
            }

            $forma_pago = "";
            if ($detalle['forma_pago'] == 1) {
                $forma_pago = "Contado";
            }
            if ($detalle['forma_pago'] == 2) {
                $forma_pago = "Crédito";
            }

            $sub_array[] =  $forma_pago;
            $sub_array[] =  number_format($detalle['total_documento'], 0, ",", ".");
            $sub_array[] =  number_format($detalle['saldo'], 0, ",", ".");
            $tipo_documento = model('estadoModel')->select('descripcionestado')->where('idestado', $detalle['id_estado'])->first();

            //$sub_array[] = $tipo_documento['descripcionestado'];
            $sub_array[] = "FE";

            $nombreMesa = model('mesasModel')->getNombremesas($detalle['id']);

            // d($nombreMesa);

            $sub_array[] = $nombreMesa[0]['nombre_mesa'];

            $acciones = $accion->row_data_table($detalle['id_estado'], $detalle['id_factura'], $detalle['saldo']);

            $sub_array[] = $acciones;

            $sub_array[] = model('notaCreditoModel')
                ->where('id_factura', $detalle['id'])
                ->countAllResults() > 0 ? 1 : 0;


            $data[] = $sub_array;
        }

        $json_data = [
            'draw' => intval($this->request->getGEt(index: 'draw')),
            'recordsTotal' => $total_count->total,
            'recordsFiltered' => $total_count->total,
            'data' => $data,
        ];

        echo  json_encode($json_data);
    }

    function get_mesas_pedido()
    {
        $mesas = model('pedidoModel')->select('fk_mesa')->find();


        $returnData = array(
            "resultado" => 1,
            "mesas" => $mesas  // Se actulizo el registro 

        );
        echo  json_encode($returnData);
    }

    function venta_multiple()
    {

        $venta_multiple = model('configuracionPedidoModel')->select('requiere_mesa')->first();
        return view('configuracion/venta_multiple', [
            'venta_multiple' => $venta_multiple['requiere_mesa']
        ]);
    }

    function actualizar_venta_multiple()
    {
        $valor = $this->request->getPost('valor');

        $actualizar = model('configuracionPedidoModel')->set('requiere_mesa', $valor)->update();


        if ($actualizar) {
            $returnData = array(
                "resultado" => 1, //Falta plata  
            );
            echo  json_encode($returnData);
        }
    }

    function validar_venta_directa()
    {

        $id_mesa = model('mesasModel')->select('id')->where('estado', 1)->first();
        $pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa['id'])->first();
        $valor_pedido = model('pedidoModel')->select('valor_total')->where('fk_mesa', $id_mesa['id'])->first();
        $propina = model('pedidoModel')->select('propina')->where('fk_mesa', $id_mesa['id'])->first();
        $nombre_mesa = model('mesasModel')->select('nombre')->where('id', $id_mesa['id'])->first();



        if (!empty($pedido)) {
            $productos_pedido = model('productoPedidoModel')->producto_pedido($pedido['id']);

            $returnData = array(
                "resultado" => 1,
                "productos" => view('pedidos/productos_pedido', [
                    "productos" => $productos_pedido
                ]),
                'id_mesa' => $id_mesa['id'],
                'sub_total' => number_format($valor_pedido['valor_total'] - $propina['propina'], 0, ",", "."),
                'total' => "$ " . number_format($valor_pedido['valor_total'] + $propina['propina'], 0, ",", "."),
                'propina' => "$ " . number_format($propina['propina'], 0, ",", "."),
                'nombre_mesa' => $nombre_mesa['nombre'],
                "estado" => 1
            );

            echo  json_encode($returnData);
        }
    }

    function editar_precio()
    {
        $id_producto = $this->request->getPost('id');
        $precio  = $this->request->getPost('precio');
        $cantidad  = $this->request->getPost('cantidad');

        if ($precio >= 0) {


            //$cantidad = model('productoPedidoModel')->select('cantidad_producto')->where('id', $id_producto)->first();

            $total_producto = $precio * $cantidad;

            $model = model('productoPedidoModel');
            $actualizar = $model->set('valor_unitario', $precio);
            $actualizar = $model->set('cantidad_producto', $cantidad);
            $actualizar = $model->set('valor_total', $total_producto);
            $actualizar = $model->where('id', $id_producto);
            $actualizar = $model->update();

            $numero_pedido = model('productoPedidoModel')->select('numero_de_pedido')->where('id', $id_producto)->first();

            $total_pedido = model('productoPedidoModel')->selectSum('valor_total')->where('numero_de_pedido', $numero_pedido['numero_de_pedido'])->findAll();

            $model = model('pedidoModel');
            $actualizar = $model->set('valor_total', $total_pedido[0]['valor_total']);
            $actualizar = $model->where('id',  $numero_pedido['numero_de_pedido']);
            $actualizar = $model->update();



            $productos_pedido = model('productoPedidoModel')->producto_pedido($numero_pedido['numero_de_pedido']);

            $returnData = array(
                "resultado" => 1, //Falta plata 
                "precio_producto" => number_format($precio, 0, ',', '.'),
                "total_pedido" => number_format($total_pedido[0]['valor_total'], 0, ',', '.'),
                "id" => $id_producto,
                "total_producto" => number_format($total_producto, 0, ',', '.'),
                "productos_pedido" => view('pedidos/productos_pedido', [
                    "productos" => $productos_pedido,
                ]),
            );
            echo  json_encode($returnData);
        }
    }

    /*  function eliminar_f_e()
    {
        //$id = $this->request->getPost('id');
        $id = 120625;

        $factura = model('facturaElectronicaModel')
            ->select('id_resolucion, numero')
            ->where('id', $id)
            ->first();

        $idFactura = $id;
        $idResolucion = $factura['id_resolucion'];
        if ($idResolucion != 0) {
            $resolucion = model('resolElectronicaModel')
                ->select('prefijo')
                ->where('id', $idResolucion)
                ->first();
            $numero = strtolower(trim($factura['numero']));

            $prefijo = strtolower(trim($resolucion['prefijo']));

            if (!str_contains($numero, $prefijo)) {

                $borrar = model('pagosModel')->borrar_f_e($id);
            }
        }

        if ($borrar) {
            $borrar_documento = model('facturaElectronicaModel')->where('id', $id)->delete();
            $borrar_item = model('itemFacturaElectronicaModel')->where('id_de', $id)->delete();
            $borrar_pago = model('FacturaElectronicaformaPago')->where('id_de', $id)->delete();
        }

        $returnData = array(
            "resultado" => 1, //Falta plata 
        );
        echo  json_encode($returnData);
    } */



    public function eliminar_f_e()
    {
        $id = $this->request->getPost('id');
        //$id = 120625;

        $borrar = false;

        // Consultar factura
        $factura = model('facturaElectronicaModel')
            ->select('id_resolucion, numero')
            ->where('id', $id)
            ->first();

        if (!$factura) {
            return $this->response->setJSON([
                'resultado' => 0,
                'mensaje'   => 'No se encontró la factura.'
            ]);
        }

        $idFactura = $id;
        $idResolucion = $factura['id_resolucion'];

        // Si tiene resolución, validar el prefijo
        if ($idResolucion != 0) {

            $resolucion = model('resolElectronicaModel')
                ->select('prefijo')
                ->where('id', $idResolucion)
                ->first();

            if (!$resolucion) {
                return $this->response->setJSON([
                    'resultado' => 0,
                    'mensaje'   => 'No se encontró la resolución.'
                ]);
            }

            $numero = strtolower(trim($factura['numero']));
            $prefijo = strtolower(trim($resolucion['prefijo']));

            // Si NO contiene el prefijo, se permite borrar
            if (!str_contains($numero, $prefijo)) {
                $borrar = model('pagosModel')->borrar_f_e($id);
            }
        } else {

            $borrar = true;
        }

        // Eliminar registros
        if ($borrar) {

            model('pagosModel')
                ->where('id_factura', $id)
                ->where('id_estado', 8)
                ->delete();

            model('kardexModel')
                ->where('id_factura', $id)
                ->where('id_estado', 8)
                ->delete();

            model('facturaElectronicaModel')
                ->where('id', $id)
                ->delete();

            model('itemFacturaElectronicaModel')
                ->where('id_de', $id)
                ->delete();

            model('FacturaElectronicaformaPago')
                ->where('id_de', $id)
                ->delete();
        }

        return $this->response->setJSON([
            'resultado' => $borrar ? 1 : 0
        ]);
    }







    function validar_pass()
    {
        $pass = $this->request->getPost('password');

        $pin = model('configuracionPedidoModel')->select('eliminar_factura_electronica')->first();

        if ($pass === $pin['eliminar_factura_electronica']) {
            $returnData = array(
                "resultado" => 1, //Falta plata 
            );
            echo  json_encode($returnData);
        }
        if ($pass != $pin['eliminar_factura_electronica']) {
            $returnData = array(
                "resultado" => 0, //Falta plata 
            );
            echo  json_encode($returnData);
        }
    }

    function borrar_propina_parcial()
    {
        $id_mesa = $this->request->getPost('id_mesa');

        $numero_pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa)->first();

        $total = model('partirFacturaModel')->propina_partida($numero_pedido['id']);

        $returnData = array(
            "resultado" => 1, //Falta plata 
            "total" => number_format($total[0]['valor_total'], 0, ',', '.'),
            "total_pedido" => $total[0]['valor_total'],
        );
        echo  json_encode($returnData);
    }

    public function consultar_entradas()
    {
        $valor_buscado = $_GET['search']['value'];
        $busqueda = $this->request->getGet('buscar_por');


        if ($busqueda == "general") {
            $sql = new tipo_consulta();
            $temp_sql = $sql->getAllCompras();
        }

        $sql_count = $temp_sql['sql_count'];
        $sql_data  = $temp_sql['sql_data'];

        $table_map = [
            0 => 'id',
            1 => 'fecha_ingreso',
            2 => 'nitproveedor',
            3 => 'usuario',
            4 => 'nombre_proveedor',
        ];

        $condition = "";

        if (!empty($valor_buscado)) {
            $condition .= " AND (cliente.nitcliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR cliente.nombrescliente ILIKE '%" . $valor_buscado . "%'";
            $condition .= " OR documento ILIKE '%" . $valor_buscado . "%')";
        }

        $sql_count .= $condition;
        $sql_data  .= $condition;

        // Ejecutar conteo
        $total_count = $this->db->query($sql_count)->getRow();

        // Controlar si no hay resultados
        if (!$total_count || $total_count->total == 0) {
            $json_data = [
                'draw' => intval($this->request->getGet('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [] // <-- Data vacía, evita el error de DataTable
            ];

            return $this->response->setJSON($json_data);
        }

        // Solo ejecutar la consulta si hay resultados
        $sql_data .= " ORDER BY " . $table_map[$_GET['order'][0]['column']] . " " . $_GET['order'][0]['dir'] .
            " LIMIT " . $_GET['length'] . " OFFSET " . $_GET['start'];

        $datos = $this->db->query($sql_data)->getResultArray();

        $data = []; // Inicializar para evitar undefined variable
        foreach ($datos as $detalle) {
            $sub_array = [];

            $total = model('ComprasModel')->total_compra($detalle['id']);

            $sub_array[] = $detalle['fecha_ingreso'];
            $sub_array[] = $detalle['numerofactura_proveedor'];
            $sub_array[] = $detalle['nombre_proveedor'];
            $sub_array[] = $detalle['nitproveedor'];
            //$sub_array[] = number_format($total[0]['total_compra'], 0, ',', '.');
            $sub_array[] = number_format($total[0]['total_compra'] ?? 0, 0, ',', '.');
            $sub_array[] = $detalle['usuario'];
            $sub_array[] = '
            <a class="btn btn-outline-success btn-icon" title="Imprimir compra" onclick="imprimir_compra(' . $detalle['id'] . ')">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" />
                    <path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" />
                    <rect x="7" y="13" width="10" height="8" rx="2" />
                </svg>
            </a>
            <a class="btn btn-outline-secondary btn-icon" title="Ver productos" onclick="detalle_compra(' . $detalle['id'] . ')">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <circle cx="12" cy="12" r="2" />
                    <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                </svg>
            </a>';

            $data[] = $sub_array;
        }

        $json_data = [
            'draw' => intval($this->request->getGet('draw')),
            'recordsTotal' => $total_count->total,
            'recordsFiltered' => $total_count->total,
            'data' => $data
        ];

        return $this->response->setJSON($json_data);
    }

    public function consultar_compras()
    {
        $request = $this->request;

        // 🔥 TODO POR POST (DataTables)
        $draw   = intval($request->getPost('draw'));
        $start  = intval($request->getPost('start'));
        $length = intval($request->getPost('length'));

        $order  = $request->getPost('order');
        $search = $request->getPost('search');

        $orderColumn = $order[0]['column'] ?? 0;
        $orderDir    = $order[0]['dir'] ?? 'desc';

        $valor_buscado = $search['value'] ?? '';

        // 🔎 FILTROS (desde frontend)
        /*     $fecha_inicio = '2026-04-01';
        $fecha_fin    = '2026-04-25';
        $proveedor    = 3; */
        $fecha_inicio = $request->getPost('fecha_inicio');
        $fecha_fin    = $request->getPost('fecha_fin');
        $proveedor    = $request->getPost('proveedor');


        // 🧠 MAPEO COLUMNAS
        $table_map = [
            0 => 'numeroconsecutivofactura_proveedor',
            1 => 'fechaingresofactura_proveedor',
            2 => 'nitproveedor',
            3 => 'nombresusuario_sistema',
            4 => 'nombrecomercialproveedor',
        ];

        $orderBy = $table_map[$orderColumn] ?? 'numeroconsecutivofactura_proveedor';

        // 🧱 BASE SQL
        $base_sql = "
        FROM factura_proveedor
        INNER JOIN proveedor 
            ON proveedor.codigointernoproveedor = factura_proveedor.codigointernoproveedor
        INNER JOIN usuario_sistema 
            ON usuario_sistema.idusuario_sistema = factura_proveedor.idusuario_sistema
            
    ";


        $params = [];

        // 📅 FILTRO FECHA (CORRECTO PARA DATETIME)
        if (!empty($fecha_inicio) && !empty($fecha_fin)) {
            $base_sql .= " 
            where fechaingresofactura_proveedor BETWEEN ' $fecha_inicio' AND ' $fecha_fin' 
        ";
        }


        // 🏢 FILTRO PROVEEDOR (OPCIONAL Y CORREGIDO)
        /*  if (isset($proveedor) && $proveedor !== '' && $proveedor !== '0') {
            $base_sql .= " AND factura_proveedor.codigointernoproveedor = ?";
            $params[] = (int)$proveedor;
        } */

        if (isset($proveedor) && $proveedor !== '' && $proveedor !== '0') {
            $base_sql .= " 
        AND factura_proveedor.codigointernoproveedor = $proveedor
    ";
        }
        // 🔍 BUSCADOR GLOBAL
        if (!empty($valor_buscado)) {
            $base_sql .= " AND (
            proveedor.nitproveedor ILIKE ? OR
            proveedor.nombrecomercialproveedor ILIKE ? OR
            factura_proveedor.numerofactura_proveedor ILIKE ?
        )";

            $searchValue = "%$valor_buscado%";
            $params[] = $searchValue;
            $params[] = $searchValue;
            $params[] = $searchValue;
        }



        // 📊 TOTAL REGISTROS
        $sql_count = "SELECT COUNT(*) as total " . $base_sql;
        $total_count = $this->db->query($sql_count, $params)->getRow();


        // 📦 CONSULTA PRINCIPAL
        $sql_data = "
        SELECT 
            numeroconsecutivofactura_proveedor as id, 
            nombrecomercialproveedor as nombre_proveedor, 
            nombresusuario_sistema as usuario, 
            fechaingresofactura_proveedor as fecha_ingreso,
            nitproveedor,
            numerofactura_proveedor
        " . $base_sql . "
        ORDER BY $orderBy $orderDir
        
    ";

        $params_data = array_merge($params, [$length, $start]);

        $datos = $this->db->query($sql_data, $params_data)->getResultArray();

        $data = [];

        foreach ($datos as $detalle) {

            $total = model('ComprasModel')->total_compra($detalle['id']);

            $data[] = [
                $detalle['fecha_ingreso'],
                $detalle['numerofactura_proveedor'],
                $detalle['nombre_proveedor'],
                $detalle['nitproveedor'],
                number_format($total[0]['total_compra'] ?? 0, 0, ',', '.'),
                $detalle['usuario'],
                '
            <a class="btn btn-outline-success btn-icon" title="Imprimir" onclick="imprimir_compra(' . $detalle['id'] . ')">🖨️</a>
            <a class="btn btn-outline-secondary btn-icon" title="Detalle" onclick="detalle_compra(' . $detalle['id'] . ')">👁️</a>
            '
            ];
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $total_count->total,
            'recordsFiltered' => $total_count->total,
            'data' => $data
        ]);
    }
}
