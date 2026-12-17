<?php

namespace App\Controllers\pedidos;

use App\Controllers\BaseController;

require APPPATH . "Controllers/mike42/autoload.php";

use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use App\Libraries\impresion;
use \DateTime;
use \DateTimeZone;



class Imprimir extends BaseController
{
    public function index()
    {
        return view('home/home');
    }


    /*  function imprimirComanda()
    {

        //$id_mesa = 1;
        $id_mesa = $this->request->getPost('id_mesa');
        $id_usuario = $this->request->getPost('id_usuario');

        //$id_usuario = 6;

        $tipo_usuario = model('usuariosModel')->select('idtipo')->where('idusuario_sistema', $id_usuario)->first();
        $pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa)->first();
        $nombre_mesa = model('mesasModel')->select('nombre')->where('id', $id_mesa)->first();

        $configuracion_comanda = model('configuracionPedidoModel')->select('partir_comanda')->first();

        $impresion_comanda = model('configuracionPedidoModel')->select('comanda')->first();  //Reimpresion

        $productos = array();

      


        if (!empty($pedido)) {
            $codigo_categoria = model('productoPedidoModel')->id_categoria($pedido['id']);
            $productos_pedido = model('productoPedidoModel')->productos_pedido($pedido['id']);

            if (!empty($productos_pedido)) {



                foreach ($productos_pedido as $keyProductos) {

                    $id_impresora = model('productoModel')->select('id_impresora')->where('codigointernoproducto', $keyProductos['codigointernoproducto'])->first();



                    $model = model('productoPedidoModel');

                    $model->set('id_impresora', $id_impresora['id_impresora'])
                        ->where('codigointernoproducto', $keyProductos['codigointernoproducto'])
                        ->where('numero_de_pedido', $pedido['id'])
                        ->update();

                 
                }

                //$this->generar_comanda($productos, $pedido['id'], $nombre_mesa['nombre'], $keyCategoria['codigo_categoria'], 'Comanda');
                $impresoras = model('impresorasModel')->findAll();


                foreach ($impresoras as $keyImpresoras) {

                    $productos = model('productoPedidoModel')->productos_impresora($keyImpresoras['id']);

                    if (!empty($productos)) {
                        $this->generar_comanda_sin_partir($productos, $pedido['id'], $nombre_mesa['nombre'], $keyImpresoras['id']);
                    }
                }

                $returnData = array(
                    "resultado" => 1
                );
                echo  json_encode($returnData);
            }

            if (empty($productos_pedido)) {



                if ($impresion_comanda['comanda'] === "t") { // Todo debe imprimirse en la misma impresora 



                    if ($tipo_usuario['idtipo'] == 1 || $tipo_usuario['idtipo'] == 0) {

                        if ($configuracion_comanda['partir_comanda'] == 't') {

                            foreach ($codigo_categoria as $valor) {


                                //$items = model('productoPedidoModel')->reimprimir_comanda($pedido['id'], $valor['codigo_categoria']);

                                foreach ($items as $detalle) {
                                    $data['id'] = $detalle['id'];
                                    $data['nombreproducto'] = $detalle['nombreproducto'];
                                    $data['valor_venta'] = $detalle['valorventaproducto'];
                                    $data['valor_total'] = $detalle['valor_total'];
                                    $data['cantidad'] = $detalle['cantidad_producto'];
                                    $data['nota_producto'] = $detalle['nota_producto'];
                                    $data['valor_unitario'] = $detalle['valor_unitario'];
                                    $data['codigo_interno'] = $detalle['codigointernoproducto'];
                                    $data['impresos'] = $detalle['numero_productos_impresos_en_comanda'];
                                    array_push($productos, $data);
                                }

                                $this->generar_comanda($productos, $pedido['id'], $nombre_mesa['nombre'], $valor['codigo_categoria'], 'Comanda');
                                $productos = array();
                            }
                        }
                        if ($configuracion_comanda['partir_comanda'] == 'f') {


                         

                         
                          

                        }

                        $categoria = model('productoPedidoModel')->getCategorias($pedido['id']);


                        foreach ($categoria as $keyCategoria) {
                            $id_impresora = model('categoriasModel')->select('impresora')->where('codigocategoria', $keyCategoria['codigo_categoria'])->first();

                            $model = model('productoPedidoModel');

                            $model->set('id_impresora', $id_impresora['impresora'])
                                ->where('codigo_categoria', $keyCategoria['codigo_categoria'])
                                ->where('numero_de_pedido', $pedido['id'])
                                ->update();


                            $productos = model('productoPedidoModel')->productosReImpresion($id_impresora['impresora'], $pedido['id']);
                        }
                        //$this->generar_comanda($productos, $pedido['id'], $nombre_mesa['nombre'], $keyCategoria['codigo_categoria'], 'Reimpresion comanda');
                        //$impresoras = model('impresorasModel')->findAll();





                        $returnData = array(
                            "resultado" => 1
                        );
                        echo  json_encode($returnData);
                    } else if ($tipo_usuario['idtipo'] == 2) {
                        $returnData = array(
                            "resultado" => 0
                        );
                        echo  json_encode($returnData);
                    }
                }

                if ($impresion_comanda['comanda'] === "f") {
                    $returnData = array(
                        "resultado" => 0
                    );
                    echo  json_encode($returnData);
                }
            }
        }
    } */

    function imprimirComanda()
    {
        $id_mesa = $this->request->getPost('id_mesa');
        //$id_mesa = 17;
        $id_usuario = $this->request->getPost('id_usuario');

        //$id_usuario = 6;

        $tipo_usuario = model('usuariosModel')->select('idtipo')->where('idusuario_sistema', $id_usuario)->first();
        $pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa)->first();
        $nombre_mesa = model('mesasModel')->select('nombre')->where('id', $id_mesa)->first();
        //$partirComandaCategoria = model('configuracionPedidoModel')->select('partir_comanda')->first();
        //$duplicadoComanda = model('configuracionPedidoModel')->select('comanda')->first();  //Reimpresion
        $tipo = "Comanda";
        $productos = array();


        if (!empty($pedido)) {  //La mesa tiene pedido 

            $productos_pedido = model('productoPedidoModel')->productos_pedido($pedido['id']);

            // var_dump( $productos_pedido); exit();

            if (!empty($productos_pedido)) {
                //dd($productos_pedido);
                foreach ($productos_pedido as $keyProductos) {

                    $id_grupo = model('productoModel')
                        ->select('grupo_impresion_comanda')
                        ->where('codigointernoproducto', $keyProductos['codigointernoproducto'])
                        ->first();
                    model('productoPedidoModel')
                        ->set('id_grupo', $id_grupo['grupo_impresion_comanda'])
                        ->where('codigointernoproducto', $keyProductos['codigointernoproducto'])
                        ->where('numero_de_pedido', $pedido['id'])
                        ->update();
                }

                $grupos = model('grupoImpresionModel')->findAll();

                foreach ($grupos as $keyGrupos) {

                    $productos = model('productoPedidoModel')->productos_grupo($keyGrupos['id'], $pedido['id']);

                    if (!empty($productos)) {

                        $numeroImpresiones = $keyGrupos['numero_copias'];

                        for ($i = 1; $i <= (int)$numeroImpresiones; $i++) {

                            $this->generar_comanda_grupo(
                                $productos,
                                $pedido['id'],
                                $nombre_mesa['nombre'],
                                $keyGrupos['id_impresora_asignada'],
                                $i,
                                $tipo
                            );
                        }
                    }
                }
                $returnData = array("resultado" => 1);
                echo json_encode($returnData);
            } else  if (empty($productos_pedido)) {

                $returnData = array("resultado" => 0);
                echo json_encode($returnData);
            }
        }
    }
    function reimprimirComanda()
    {
        $id_mesa = $this->request->getPost('id_mesa');
        //$id_mesa = 96;
        $id_usuario = $this->request->getPost('id_usuario');

        //$id_usuario = 6;

        $tipo_usuario = model('usuariosModel')->select('idtipo')->where('idusuario_sistema', $id_usuario)->first();
        $pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa)->first();
        $nombre_mesa = model('mesasModel')->select('nombre')->where('id', $id_mesa)->first();

        $partirComandaCategoria = model('configuracionPedidoModel')->select('partir_comanda')->first();
        $duplicadoComanda = model('configuracionPedidoModel')->select('comanda')->first();  //Reimpresion
        $productos = array();


        if (!empty($pedido)) {  //La mesa tiene pedido 


            //$tipoAgrupacion = model('configuracionPedidoModel')->select('criterio_impresion_comanda')->where('id', 1)->first();

            /* switch ($tipoAgrupacion['criterio_impresion_comanda']) {
                case 1:
                    // Imprimir agrupado por categorías
                    $categorias = model('productoPedidoModel')->getCategorias($pedido['id']);

                    foreach ($categorias as $detalleCategorias) {
                        $nombreCategoria = model('categoriasModel')
                            ->select('nombrecategoria')
                            ->where('codigocategoria', $detalleCategorias['codigo_categoria'])
                            ->first();

                        $productos_pedido = model('productoPedidoModel')
                            ->productosPedidoCategoria($pedido['id'], $detalleCategorias['codigo_categoria']);

                        if (!empty($productos_pedido)) {
                            $this->generar_comanda(
                                $productos_pedido,
                                $pedido['id'],
                                $nombre_mesa['nombre'],
                                $detalleCategorias['codigo_categoria'],
                                $nombreCategoria['nombrecategoria']
                            );

                            $returnData = array("resultado" => 1);
                            echo json_encode($returnData);
                        }
                    }
                    break;

                case 2:
                    // Agrupación por impresoras
                    $productos_pedido = model('productoPedidoModel')->productos_pedido($pedido['id']);

                    foreach ($productos_pedido as $keyProductos) {
                        $id_impresora = model('productoModel')
                            ->select('id_impresora')
                            ->where('codigointernoproducto', $keyProductos['codigointernoproducto'])
                            ->first();

                        model('productoPedidoModel')
                            ->set('id_impresora', $id_impresora['id_impresora'])
                            ->where('codigointernoproducto', $keyProductos['codigointernoproducto'])
                            ->where('numero_de_pedido', $pedido['id'])
                            ->update();
                    }

                    $impresoras = model('impresorasModel')->findAll();

                    foreach ($impresoras as $keyImpresoras) {
                        $productos = model('productoPedidoModel')->productos_impresora($keyImpresoras['id']);

                        if (!empty($productos)) {
                            $this->generar_comanda_sin_partir(
                                $productos,
                                $pedido['id'],
                                $nombre_mesa['nombre'],
                                $keyImpresoras['id']
                            );
                        }
                    }

                    $returnData = array("resultado" => 1);
                    echo json_encode($returnData);
                    break;

                case 3:

                    $productos_pedido = model('productoPedidoModel')->productosPedidoReimprimir($pedido['id']);

                    $tipo = "Reimpresion de comanda";

                    foreach ($productos_pedido as $keyProductos) {
                        $id_grupo = model('productoModel')
                            ->select('grupo_impresion_comanda')
                            ->where('codigointernoproducto', $keyProductos['codigointernoproducto'])
                            ->first();

                        model('productoPedidoModel')
                            ->set('id_grupo', $id_grupo['grupo_impresion_comanda'])
                            ->where('codigointernoproducto', $keyProductos['codigointernoproducto'])
                            ->where('numero_de_pedido', $pedido['id'])
                            ->update();
                    }

                    $grupos = model('grupoImpresionModel')->findAll();

                    foreach ($grupos as $keyGrupos) {
                        $productos = model('productoPedidoModel')->productosGrupoReimprimir($keyGrupos['id'], $pedido['id']);

                        if (!empty($productos)) {

                            $numeroImpresiones = $keyGrupos['numero_copias'];

                            for ($i = 1; $i <= (int)$numeroImpresiones; $i++) {

                                $this->generar_comanda_grupo(
                                    $productos,
                                    $pedido['id'],
                                    $nombre_mesa['nombre'],
                                    $keyGrupos['id_impresora_asignada'],
                                    $i,
                                    $tipo
                                );
                            }
                        }
                    }

                    $returnData = array("resultado" => 1);
                    echo json_encode($returnData);
                    break;

                default:
                    // Opción por defecto si no coincide ningún case
                    $returnData = array("resultado" => 0, "mensaje" => "Tipo de agrupación no válido");
                    echo json_encode($returnData);
                    break;
            } */




            $productos_pedido = model('productoPedidoModel')->productosPedidoReimprimir($pedido['id']);

            $tipo = "Reimpresion de comanda";

            foreach ($productos_pedido as $keyProductos) {
                $id_grupo = model('productoModel')
                    ->select('grupo_impresion_comanda')
                    ->where('codigointernoproducto', $keyProductos['codigointernoproducto'])
                    ->first();

                model('productoPedidoModel')
                    ->set('id_grupo', $id_grupo['grupo_impresion_comanda'])
                    ->where('codigointernoproducto', $keyProductos['codigointernoproducto'])
                    ->where('numero_de_pedido', $pedido['id'])
                    ->update();
            }

            $grupos = model('grupoImpresionModel')->findAll();

            foreach ($grupos as $keyGrupos) {
                $productos = model('productoPedidoModel')->productosGrupoReimprimir($keyGrupos['id'], $pedido['id']);

                if (!empty($productos)) {

                    $numeroImpresiones = $keyGrupos['numero_copias'];

                    for ($i = 1; $i <= (int)$numeroImpresiones; $i++) {

                        $this->generar_comanda_grupo(
                            $productos,
                            $pedido['id'],
                            $nombre_mesa['nombre'],
                            $keyGrupos['id_impresora_asignada'],
                            $i,
                            $tipo
                        );
                    }
                }
            }
        }
    }
    function generar_comanda($productos, $numero_pedido, $nombre_mesa, $codigo_categoria, $tipoImpresion)

    {

        $nombre_categoria = model('categoriasModel')->select('nombrecategoria')->where('codigocategoria', $codigo_categoria)->first();

        // $impresora = model('categoriasModel')->select('impresora')->where('codigocategoria', $codigo_categoria)->first();
        $id_impresora = model('categoriasModel')->select('impresora')->where('codigocategoria', $codigo_categoria)->first();
        $nombre_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora)->first();
        $id_usuario = model('pedidoModel')->select('fk_usuario')->where('id', $numero_pedido)->first();
        $nombre_usuario = model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $id_usuario['fk_usuario'])->first();



        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);


        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(1, 1);

        $printer->text("**" .  $nombre_categoria['nombrecategoria'] . "**" . "\n\n");



        $printer->setJustification(Printer::JUSTIFY_LEFT);
        $printer->setTextSize(1, 2);
        $printer->text("Pedido: " . $numero_pedido . "       Mesa: " . $nombre_mesa . "\n\n");
        $printer->setTextSize(1, 1);
        $printer->text("Mesero: " . $nombre_usuario['nombresusuario_sistema'] . "\n");

        $printer->text("Fecha :" . "   " . date('d/m/Y ') . "Hora  :" . "   " . date('h:i:s a', time()) . "\n\n");

        $printer->setJustification(Printer::JUSTIFY_LEFT);


        foreach ($productos as $producto) {
            // Obtener cantidades
            $cantidad_impresa = model('productoPedidoModel')->select('numero_productos_impresos_en_comanda')->where('id', $producto['id'])->first();
            $cantidad_total = model('productoPedidoModel')->select('cantidad_producto')->where('id', $producto['id'])->first();

            $cant_impresa = $cantidad_impresa['numero_productos_impresos_en_comanda'];
            $cant_total = $cantidad_total['cantidad_producto'];
            $cant_restante = $cant_total - $cant_impresa;

            // Actualizar productos impresos
            $data = [
                'numero_productos_impresos_en_comanda' => $cant_total
            ];
            model('productoPedidoModel')->set($data)->where('id', $producto['id'])->update();

            // --- Impresión ---
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setTextSize(2, 1);
            $printer->text($producto['nombreproducto'] . "\n");

            $printer->setTextSize(1, 1);
            $printer->text("Cant. " . ($cant_restante > 0 ? $cant_restante : $cant_total) . "\n");

            // Atributos
            $atributos = model('atributosDeProductoModel')->getAtributosPedido($producto['id']);
            if (!empty($atributos)) {
                foreach ($atributos as $atributo) {
                    $componentes = model('atributosDeProductoModel')->getComponentes($producto['id'], $atributo['id_atributo']);
                    $componentesNombres = array_map(fn($c) => $c['nombre'], $componentes);
                    $printer->setTextSize(2, 1);
                    $linea_atributo = "* " . $atributo['nombre'] . " (" . implode("- ", $componentesNombres) . ")";
                    $printer->text($linea_atributo . "\n");
                }
            }

            // Notas
            if (!empty($producto['nota_producto'])) {
                $printer->text("NOTAS:\n");
                $printer->setEmphasis(true);
                $printer->text($producto['nota_producto'] . "\n");
                $printer->setEmphasis(false);
            }
            $printer->setTextSize(1, 1);
            // Línea separadora
            $printer->text("---------------------------------------------\n");
        }



        $observaciones_genereles = model('pedidoModel')->select('nota_pedido')->where('id', $numero_pedido)->first();
        if (!empty($observaciones_genereles['nota_pedido'])) {
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setTextSize(2, 1);
            $printer->text("OBSERVACIONES GENERALES \n");
            $printer->text("\n");
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setTextSize(2, 1);
            $printer->text($observaciones_genereles['nota_pedido'] . "\n");
            /*
            Cortamos el papel. Si nuestra impresora
            no tiene soporte para ello, no generará
            ningún error
            */
            //$printer->cut();

            /*
            Por medio de la impresora mandamos un pulso.
            Esto es útil cuando la tenemos conectada
            por ejemplo a un cajón
            */
            //$printer->pulse();
            //$printer->close();
            # $printer = new Printer($connector);

            //$milibreria = new Ejemplolibreria();
            //$data = $milibreria->getRegistros();
        }
        $printer->cut();

        $printer->close();
    }
    function generar_comanda_grupo($productos, $numero_pedido, $nombre_mesa, $id_impresora, $i, $tipo)
    {


        // $impresora = model('categoriasModel')->select('impresora')->where('codigocategoria', $codigo_categoria)->first();

        $nombre_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora)->first();
        $id_usuario = model('pedidoModel')->select('fk_usuario')->where('id', $numero_pedido)->first();
        $nombre_usuario = model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $id_usuario['fk_usuario'])->first();



        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);


        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(1, 1);

        $encabezado = model('configuracionPedidoModel')->select('espacios_comanda_encabezado')->first();
        $printer->text(str_repeat("\n", (int)$encabezado['espacios_comanda_encabezado']));

        $printer->text("** $tipo **" . "\n\n");

        $printer->setJustification(Printer::JUSTIFY_LEFT);
        $titulo_pedido = model('configuracionPedidoModel')->select('titulo_pedido')->first();
        /*   if ($titulo_pedido['titulo_pedido'] == 0) {
            $printer->setTextSize(1, 2);
            $printer->text("Pedido: " . $numero_pedido . "       Mesa: " . $nombre_mesa . "\n\n"); aca imprime normal 
        }
        if ($titulo_pedido['titulo_pedido'] == 0) {
            $printer->setTextSize(1, 2);
            $printer->text("Pedido: " . $numero_pedido . "       Mesa: " . $nombre_mesa . "\n\n");  qeu lo imprima grande 
        }
        $printer->setTextSize(1, 1); */
        switch ($titulo_pedido['titulo_pedido']) {

            case 0: // Normal
                $printer->setTextSize(1, 1);
                $printer->text("Pedido: {$numero_pedido}       Mesa: {$nombre_mesa}\n\n");
                break;

            case 1: // Grande
                $printer->setTextSize(2, 2);
                $printer->text("Pedido: {$numero_pedido}\n");
                $printer->text("Mesa: {$nombre_mesa}\n\n");
                break;

            default: // Por defecto imprime normal
                $printer->setTextSize(1, 1);
                $printer->text("Pedido: {$numero_pedido}       Mesa: {$nombre_mesa}\n\n");
                break;
        }

        // Restablecer el tamaño normal para el resto de la impresión
        $printer->setTextSize(1, 1);

        // Opcional: Restablecer el tamaño para el resto de la impresión
        $printer->setTextSize(1, 1);
        $printer->text("Mesero: " . $nombre_usuario['nombresusuario_sistema'] . "\n");

        $printer->text("Fecha :" . "   " . date('d/m/Y ') . "Hora  :" . "   " . date('h:i:s a', time()) . "\n\n");

        $printer->setJustification(Printer::JUSTIFY_LEFT);


        $numeroImpresion = model('configuracionPedidoModel')->select('numero_copias_comanda')->first();
        $imprimirPrecios = model('configuracionPedidoModel')->select('precios_comanda')->first();
        $tamaño = model('configuracionPedidoModel')->select('tamano_comanda')->first();



        $mapa_tamanos = [
            "pequena" => [1, 1],   // ancho=1, alto=1
            "mediana" => [2, 1],   // ancho=2, alto=1
            "grande"  => [2, 2],   // ancho=2, alto=2
        ];

        // Traer configuración desde la BD
        $tamano_config = model('configuracionPedidoModel')
            ->select('tamano_comanda')
            ->first();

        // Definir valores por defecto
        $ancho_texto = 1;
        $alto_texto  = 1;

        // Validar si existe el tamaño configurado
        if (isset($mapa_tamanos[$tamano_config['tamano_comanda']])) {
            [$ancho_texto, $alto_texto] = $mapa_tamanos[$tamano_config['tamano_comanda']];
        }

        // Aplicar tamaño base
        $printer->setTextSize($ancho_texto, $alto_texto);

        // ================================
        // Lógica de impresión
        // ================================
        $total_general = 0; // inicializar acumulador antes del foreach

        foreach ($productos as $producto) {

            // Obtener cantidades
            $cantidad_impresa = model('productoPedidoModel')
                ->select('numero_productos_impresos_en_comanda')
                ->where('id', $producto['id'])
                ->first();

            $cantidad_total = model('productoPedidoModel')
                ->select('cantidad_producto')
                ->where('id', $producto['id'])
                ->first();

            $cant_impresa  = $cantidad_impresa['numero_productos_impresos_en_comanda'];
            $cant_total    = $cantidad_total['cantidad_producto'];
            $cant_restante = $cant_total - $cant_impresa;

            // Calcular el total del producto (unitario x cantidad)
            $total_producto = $producto['valor_unitario'] * $cant_total;

            // Actualizar productos impresos
            if ($i == 1) {
                $data = [
                    'numero_productos_impresos_en_comanda' => $cant_total
                ];
                model('productoPedidoModel')
                    ->set($data)
                    ->where('id', $producto['id'])
                    ->update();
            }

            // --- Impresión producto ---
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setTextSize($ancho_texto, $alto_texto);
            $printer->text($producto['nombreproducto'] . "\n");

            $printer->setTextSize($ancho_texto, $alto_texto);
            $printer->text("Cant. " . ($cant_restante > 0 ? $cant_restante : $cant_total) . "\n");

            // --- Atributos del producto ---
            $atributos = model('atributosDeProductoModel')->getAtributosPedido($producto['id']);
            if (!empty($atributos)) {
                foreach ($atributos as $atributo) {
                    $componentes = model('atributosDeProductoModel')->getComponentes($producto['id'], $atributo['id_atributo']);
                    $componentesNombres = array_map(fn($c) => $c['nombre'], $componentes);

                    $printer->setTextSize($ancho_texto, $alto_texto);
                    $linea_atributo = "* " . $atributo['nombre'] . " (" . implode("- ", $componentesNombres) . ")";
                    $printer->text($linea_atributo . "\n");
                }
            }

            // --- Notas del producto ---
            if (!empty($producto['nota_producto'])) {
                $printer->text("NOTAS:\n");
                $printer->setTextSize($ancho_texto, $alto_texto);
                $printer->text($producto['nota_producto'] . "\n");
                $printer->setTextSize($ancho_texto, $alto_texto); // asegurar volver al tamaño base
            }


            $printer->text("\n");
            $printer->setTextSize(1, 1); // reset a tamaño normal para precios

            // --- Precios ---
            if ($imprimirPrecios['precios_comanda'] == "t") {
                $printer->text("V unitario. " . number_format($producto['valor_unitario'], 0, ",", ".") . "\n");
                $printer->text("V total. " . number_format($producto['valor_unitario'] * $cant_restante, 0, ",", ".") . "\n");
            }

            // 👉 Acumular el total general
            $total_general += $producto['valor_unitario'] * $cant_restante;

            // Línea separadora
            $printer->text("---------------------------------------------\n");
        }

        // ================================
        // Total general al final
        // ================================
        if ($imprimirPrecios['precios_comanda'] == "t") {
            $printer->setJustification(Printer::JUSTIFY_RIGHT);
            $printer->setTextSize($ancho_texto, $alto_texto);
            $printer->setEmphasis(true);
            $printer->text("TOTAL: " . number_format($total_general, 0, ",", ".") . "\n");
            $printer->setEmphasis(false);
            $printer->setJustification(Printer::JUSTIFY_LEFT);
        }




        $observaciones_genereles = model('pedidoModel')->select('nota_pedido')->where('id', $numero_pedido)->first();
        if (!empty($observaciones_genereles['nota_pedido'])) {
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setTextSize(2, 1);
            $printer->text("OBSERVACIONES GENERALES \n");
            $printer->text("\n");
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setTextSize(2, 1);
            $printer->text($observaciones_genereles['nota_pedido'] . "\n");
            /*
            Cortamos el papel. Si nuestra impresora
            no tiene soporte para ello, no generará
            ningún error
            */
            //$printer->cut();

            /*
            Por medio de la impresora mandamos un pulso.
            Esto es útil cuando la tenemos conectada
            por ejemplo a un cajón
            */
            //$printer->pulse();
            //$printer->close();
            # $printer = new Printer($connector);

            //$milibreria = new Ejemplolibreria();
            //$data = $milibreria->getRegistros();
        }

        $pie = model('configuracionPedidoModel')->select('espacios_comanda_pie')->first();
        $printer->text(str_repeat("\n", (int)$pie['espacios_comanda_pie']));

        $beep = model('configuracionPedidoModel')->select('beep')->first();

        if ($beep['beep'] == 't') {
            $printer->getPrintConnector()->write("\x1B\x42\x03\x02");
        }
        $printer->cut();

        $printer->close();
    }
    function generar_comanda_sin_partir($productos, $numero_pedido, $nombre_mesa, $id_impresora)

    {



        // $impresora = model('categoriasModel')->select('impresora')->where('codigocategoria', $codigo_categoria)->first();

        $nombre_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora)->first();
        $id_usuario = model('pedidoModel')->select('fk_usuario')->where('id', $numero_pedido)->first();
        $nombre_usuario = model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $id_usuario['fk_usuario'])->first();

        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);

        $printer->setTextSize(2, 2);

        $printer->text("** REIMPRESIÓN COMANDA **" . "\n\n");

        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(1, 1);




        $printer->setJustification(Printer::JUSTIFY_LEFT);
        $printer->setTextSize(1, 2);
        $printer->text("Pedido: " . $numero_pedido . "       Mesa: " . $nombre_mesa . "\n\n");
        $printer->setTextSize(1, 1);
        $printer->text("Mesero: " . $nombre_usuario['nombresusuario_sistema'] . "\n");

        $printer->text("Fecha :" . "   " . date('d/m/Y ') . "Hora  :" . "   " . date('h:i:s a', time()) . "\n\n");

        $printer->setJustification(Printer::JUSTIFY_LEFT);

        foreach ($productos as $productos) {

            $cantidad_productos_impresos = model('productoPedidoModel')
                ->select('numero_productos_impresos_en_comanda')
                ->where('id', $productos['id'])
                ->first();

            $cantidad_productos = model('productoPedidoModel')
                ->select('cantidad_producto')
                ->where('id', $productos['id'])
                ->first();

            $cantidad_a_imprimir = $cantidad_productos['cantidad_producto'] - $cantidad_productos_impresos['numero_productos_impresos_en_comanda'];

            $data = [
                'numero_productos_impresos_en_comanda' => $cantidad_productos_impresos['numero_productos_impresos_en_comanda'] + $cantidad_a_imprimir,
            ];

            model('productoPedidoModel')
                ->where('id', $productos['id'])
                ->set($data)
                ->update();

            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setTextSize(2, 1);
            $printer->text($productos['nombreproducto'] . "\n");

            $printer->setTextSize(1, 1); // Establecer tamaño normal antes de imprimir cantidad

            if ($cantidad_a_imprimir > 0) {
                $printer->text("Cant. " . $cantidad_a_imprimir . "\n");
            } else {
                $printer->text("Cant. " . $cantidad_productos['cantidad_producto'] . "\n");
            }

            $atributos = model('atributosDeProductoModel')->getAtributosPedido($productos['id']);

            if (!empty($atributos)) {
                $printer->setJustification(Printer::JUSTIFY_LEFT);
                $printer->text("\n");

                foreach ($atributos as $keyAtributos) {
                    $componentes = model('atributosDeProductoModel')->getComponentes($productos['id'], $keyAtributos['id_atributo']);

                    $componentesNombres = [];
                    foreach ($componentes as $keyComponentes) {
                        $componentesNombres[] = $keyComponentes['nombre'];
                    }

                    $printer->setTextSize(2, 1);
                    $printer->text("* " . $keyAtributos['nombre'] . " (" . implode("- ", $componentesNombres) . ")\n");
                }
            }

            if (!empty($productos['nota_producto'])) {
                $printer->setJustification(Printer::JUSTIFY_LEFT);
                $printer->text("NOTAS:\n");
                $printer->setEmphasis(true);
                $printer->text($productos['nota_producto'] . "\n");
                $printer->setEmphasis(false);
            }

            // Línea divisoria estándar
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setTextSize(1, 1); // Asegura tamaño estándar
            $printer->text(str_repeat('-', 30) . "\n");

            $printer->text("\n");
        }

        $observaciones_genereles = model('pedidoModel')->select('nota_pedido')->where('id', $numero_pedido)->first();
        if (!empty($observaciones_genereles['nota_pedido'])) {
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setTextSize(1, 1);
            $printer->text("*** NOTA GENERAL *** \n");
            $printer->text("\n");
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setTextSize(2, 1);
            $printer->text($observaciones_genereles['nota_pedido'] . "\n");
            /*
            Cortamos el papel. Si nuestra impresora
            no tiene soporte para ello, no generará
            ningún error
            */
            //$printer->cut();

            /*
            Por medio de la impresora mandamos un pulso.
            Esto es útil cuando la tenemos conectada
            por ejemplo a un cajón
            */
            //$printer->pulse();
            //$printer->close();
            # $printer = new Printer($connector);

            //$milibreria = new Ejemplolibreria();
            //$data = $milibreria->getRegistros();
        }
        $printer->cut();

        $printer->close();
    }

    public function imprimir_prefactura()
    {

        $id_mesa = $this->request->getPost('id_mesa');
        //$id_mesa = 418;
        //$propina = $this->request->getPost('propina');
        $tempPropina = model('pedidoModel')->select('propina')->where('fk_mesa', $id_mesa)->first();
        $propina = $tempPropina['propina'];
        $pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa)->first();
        $numero_pedido = $pedido['id'];

        $id_usuario = model('pedidoModel')->select('fk_usuario')->where('id', $numero_pedido)->first();
        $id_mesa = model('pedidoModel')->select('fk_mesa')->where('id', $numero_pedido)->first();
        $nombre_mesa = model('mesasModel')->select('nombre')->where('id', $id_mesa['fk_mesa'])->first();
        $nombre_usuario = model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $id_usuario['fk_usuario'])->first();
        $id_mesero = model('pedidoModel')->select('fk_usuario')->where('id', $id_mesa['fk_mesa'])->first();

        //$nombre_mesero = model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $id_mesero['fk_usuario'])->first();

        $id_impresora = model('cajaModel')->select('id_impresora')->first();
        if (!empty($id_impresora)) {
            $nombre_de_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora['id_impresora'])->first();
            $connector = new WindowsPrintConnector($nombre_de_impresora['nombre']);
            $printer = new Printer($connector);

            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setTextSize(2, 2);
            $printer->text("Orden de pedido " . "\n");



            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setTextSize(1, 1);
            $printer->text("Pedido N°   " . $numero_pedido . "\n");
            $printer->text("Mesa   N°   " . $nombre_mesa['nombre'] . "\n");
            if (!empty($nombre_mesero)) {
                $printer->text("Mesero:     " .    $nombre_mesero['nombresusuario_sistema'] . "\n");
            }
            if (empty($nombre_mesero)) {
                $printer->text("Mesero:     " .    $nombre_usuario['nombresusuario_sistema'] . "\n");
            }


            $printer->text("Fecha :  " . "   " . date('d/m/Y ') . "\n");
            $printer->text("Hora  :  " .  "   " .     date('h:i:s a', time()) . "\n");
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("----------------------------------------------- \n");
            $printer->text("CÓDIGO   PRODUCTO      CANTIDAD     NOTAS  \n");
            $printer->text("----------------------------------------------- \n");


            $items = model('productoPedidoModel')->pre_factura($numero_pedido);


            foreach ($items as $productos) {
                $printer->setJustification(Printer::JUSTIFY_LEFT);
                $printer->setTextSize(1, 1);
                $printer->text("Cod." . $productos['codigointernoproducto'] . "      " . $productos['nombreproducto'] . "\n");
                $printer->text("Cant. " . $productos['cantidad_producto'] . "      " . "$" . number_format($productos['valor_unitario'], 0, ',', '.') . "                   " . "$" . number_format($productos['valor_total'], 0, ',', '.') . "\n");
                if (!empty($productos['nota_producto'])) {
                    $printer->setJustification(Printer::JUSTIFY_CENTER);
                    $printer->text("NOTAS:\n");
                    $printer->setJustification(Printer::JUSTIFY_LEFT);
                    $printer->text($productos['nota_producto'] . "\n");
                }
                $printer->text("_______________________________________________ \n");
                $printer->text("\n");
            }

            $observacion_general = model('pedidoModel')->select('nota_pedido')->where('id', $numero_pedido)->first();
            if (!empty($observacion_general['nota_pedido'])) {
                $printer->setTextSize(2, 1);
                $printer->text("OBSERVACION GENERAL\n");
                $printer->text($observacion_general['nota_pedido'] . "\n");
            }

            $total = model('pedidoModel')->select('valor_total')->where('id', $numero_pedido)->first();
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setTextSize(2, 1);
            $printer->setTextSize(1, 1);
            $printer->text("SUB TOTAL  :" . "$" . number_format($total['valor_total'], 0, ",", ".") . "\n");
            $printer->text("SERVICIO    :" . "$" . number_format($propina, 0, ",", ".") . "\n");
            $printer->text("---------------------------------------------" . "\n");

            $printer->setTextSize(2, 2);
            $printer->text("TOTAL      :" . "$" . number_format($total['valor_total'] + $propina, 0, ",", ".") . "\n");
            $printer->setTextSize(1, 1);
            $printer->text("---------------------------------------------" . "\n");



            $textoPropina = model('configuracionPedidoModel')->select('permitir_impresion_texto_propina')->first();

            if ($textoPropina['permitir_impresion_texto_propina'] == 't') {

                $texto = model('configuracionPedidoModel')->select('texto_propina')->first();

                $printer->text($texto['texto_propina'] . "\n");
            }




            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("GRACIAS POR SU VISITA " . "\n");

            /*
            Cortamos el papel. Si nuestra impresora
            no tiene soporte para ello, no generará
            ningún error
            */
            $printer->cut();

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
            $returnData = array(
                "resultado" => 1
            );
            echo  json_encode($returnData);
        } else if (empty($id_impresora)) {
            $returnData = array(
                "resultado" => 0
            );
            echo  json_encode($returnData);
        }
    }

    public function imprimir_op()
    {

        $json = $this->request->getJSON();
        $idImpresora = $json->idImpresora;
        $idMesa = $json->id_mesa;


        $id_mesa = $idMesa;
        //$id_mesa = 418;
        //$propina = $this->request->getPost('propina');
        $tempPropina = model('pedidoModel')->select('propina')->where('fk_mesa', $id_mesa)->first();
        $propina = $tempPropina['propina'];
        $pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa)->first();
        $numero_pedido = $pedido['id'];

        $id_usuario = model('pedidoModel')->select('fk_usuario')->where('id', $numero_pedido)->first();
        $id_mesa = model('pedidoModel')->select('fk_mesa')->where('id', $numero_pedido)->first();
        $nombre_mesa = model('mesasModel')->select('nombre')->where('id', $id_mesa['fk_mesa'])->first();
        $nombre_usuario = model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $id_usuario['fk_usuario'])->first();
        $id_mesero = model('pedidoModel')->select('fk_usuario')->where('id', $id_mesa['fk_mesa'])->first();

        //$nombre_mesero = model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $id_mesero['fk_usuario'])->first();



        $nombre_de_impresora = model('impresorasModel')->select('nombre')->where('id', $idImpresora)->first();
        $connector = new WindowsPrintConnector($nombre_de_impresora['nombre']);
        $printer = new Printer($connector);

        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(2, 2);
        $printer->text("Orden de pedido " . "\n");



        $printer->setJustification(Printer::JUSTIFY_LEFT);
        $printer->setTextSize(1, 1);
        $printer->text("Pedido N°   " . $numero_pedido . "\n");
        $printer->text("Mesa   N°   " . $nombre_mesa['nombre'] . "\n");
        if (!empty($nombre_mesero)) {
            $printer->text("Mesero:     " .    $nombre_mesero['nombresusuario_sistema'] . "\n");
        }
        if (empty($nombre_mesero)) {
            $printer->text("Mesero:     " .    $nombre_usuario['nombresusuario_sistema'] . "\n");
        }


        $printer->text("Fecha :  " . "   " . date('d/m/Y ') . "\n");
        $printer->text("Hora  :  " .  "   " .     date('h:i:s a', time()) . "\n");
        $printer->setJustification(Printer::JUSTIFY_LEFT);
        $printer->text("----------------------------------------------- \n");
        $printer->text("CÓDIGO   PRODUCTO      CANTIDAD     NOTAS  \n");
        $printer->text("----------------------------------------------- \n");


        $items = model('productoPedidoModel')->pre_factura($numero_pedido);


        foreach ($items as $productos) {
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setTextSize(1, 1);
            $printer->text("Cod." . $productos['codigointernoproducto'] . "      " . $productos['nombreproducto'] . "\n");
            $printer->text("Cant. " . $productos['cantidad_producto'] . "      " . "$" . number_format($productos['valor_unitario'], 0, ',', '.') . "                   " . "$" . number_format($productos['valor_total'], 0, ',', '.') . "\n");
            if (!empty($productos['nota_producto'])) {
                $printer->setJustification(Printer::JUSTIFY_CENTER);
                $printer->text("NOTAS:\n");
                $printer->setJustification(Printer::JUSTIFY_LEFT);
                $printer->text($productos['nota_producto'] . "\n");
            }
            $printer->text("_______________________________________________ \n");
            $printer->text("\n");
        }

        $observacion_general = model('pedidoModel')->select('nota_pedido')->where('id', $numero_pedido)->first();
        if (!empty($observacion_general['nota_pedido'])) {
            $printer->setTextSize(2, 1);
            $printer->text("OBSERVACION GENERAL\n");
            $printer->text($observacion_general['nota_pedido'] . "\n");
        }

        $total = model('pedidoModel')->select('valor_total')->where('id', $numero_pedido)->first();
        $printer->setJustification(Printer::JUSTIFY_LEFT);
        $printer->setTextSize(2, 1);
        $printer->setTextSize(1, 1);
        $printer->text("SUB TOTAL  :" . "$" . number_format($total['valor_total'], 0, ",", ".") . "\n");
        $printer->text("SERVICIO    :" . "$" . number_format($propina, 0, ",", ".") . "\n");
        $printer->text("---------------------------------------------" . "\n");

        $printer->setTextSize(2, 2);
        $printer->text("TOTAL      :" . "$" . number_format($total['valor_total'] + $propina, 0, ",", ".") . "\n");
        $printer->setTextSize(1, 1);
        $printer->text("---------------------------------------------" . "\n");



        $textoPropina = model('configuracionPedidoModel')->select('permitir_impresion_texto_propina')->first();

        if ($textoPropina['permitir_impresion_texto_propina'] == 't') {

            $texto = model('configuracionPedidoModel')->select('texto_propina')->first();

            $printer->text($texto['texto_propina'] . "\n");
        }




        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("GRACIAS POR SU VISITA " . "\n");

        /*
            Cortamos el papel. Si nuestra impresora
            no tiene soporte para ello, no generará
            ningún error
            */
        $printer->cut();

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

        return $this->response->setJSON([
            'response' => 'success'
        ]);
    }


    public function imprimir_factura()
    {

        //$id_factura = 7534;
        //die('punto de control');

        $id_factura = $_POST['numero_de_factura'];
        //$id_factura = 7547;

        $imp = new impresion();
        $impresion = $imp->imprimir_factura($id_factura);

        $imprime_boucher = model('cajaModel')->select('imp_comprobante_transferencia')->where('numerocaja', 1)->first();


        if ($imprime_boucher['imp_comprobante_transferencia'] == 1) {


            $movimientos_transaccion = model('pagosModel')->pago_transferencia($id_factura);
            $movimientos_efectivo = model('pagosModel')->pago_efectivo($id_factura);

            if (!empty($movimientos_transaccion)) {

                //$imprimir = $imp->imprimir_comprobnate_transferencia($id_factura, $movimientos_transaccion[0]['recibido_transferencia'], $movimientos_efectivo[0]['recibido_efectivo'], $movimientos_efectivo[0]['total_pago']);
                $imprimir = $imp->imprimir_comprobnate_transferencia($id_factura);
            }
        }
    }


    function imprimir_movimiento_caja()
    {


        $id_apertura = $this->request->getPost('id_apertura');
        //$id_apertura = 298; 



        $imp = new impresion();

        $impresion = $imp->imprimir_cuadre_caja($id_apertura);
    }

    function lista_electronicas()
    {

        $facturas_electronicas = model('facturaElectronicaModel')->orderBy('id', 'desc')->findAll();



        return view('duplicado_de_factura/factura_electronica', [
            'facturas' => $facturas_electronicas
        ]);
    }

    function imprimir_factura_electronica()
    {
        $imp = new impresion();


        $id_factura = $this->request->getPost('id_factura');
        //$id_factura = 2;

        $id_resolucion = model('facturaElectronicaModel')->select('id_resolucion')->where('id', $id_factura)->first();

        $datos_resolucion = model('resolucionElectronicaModel')->where('id', $id_resolucion['id_resolucion'])->first();

        if (!empty($datos_resolucion)) {

            $impresion = $imp->impresion_factura_electronica($id_factura);
        }
        if (empty($datos_resolucion)) {

            $impresion = $imp->imprimir_factura_electronica($id_factura);
        }
    }

    function impresion_factura_electronica()
    {

        $imp = new impresion();

        $id_factura = $this->request->getPost('id_factura');
        //$id_factura = 32;

        $id_resolucion = model('facturaElectronicaModel')->select('id_resolucion')->where('id', $id_factura)->first();

        $datos_resolucion = model('resolucionElectronicaModel')->where('id', $id_resolucion['id_resolucion'])->first();

        if (!empty($datos_resolucion)) {

            $impresion = $imp->impresion_factura_electronica($id_factura);
        }
        if (empty($datos_resolucion)) {


            $impresion = $imp->imprimir_factura_electronica($id_factura);
        }
    }

    /*   function detalle_f_e()
    {
        $id_factura = $this->request->getPost('id_factura');
        $items = model('itemFacturaElectronicaModel')->where('id_de', $id_factura)->findAll();

        $total = model('facturaElectronicaModel')->select('total')->where('id', $id_factura)->first();
        $numero = model('facturaElectronicaModel')->select('numero')->where('id', $id_factura)->first();
        $nit_cliente = model('facturaElectronicaModel')->select('nit_cliente')->where('id', $id_factura)->first();
        $nit_cliente = model('facturaElectronicaModel')->select('nit_cliente')->where('id', $id_factura)->first();
        $fecha = model('facturaElectronicaModel')->select('fecha')->where('id', $id_factura)->first();
        $nombre_cliente = model('clientesModel')->select('nombrescliente')->where('nitcliente', $nit_cliente['nit_cliente'])->first();


        $returnData = array(
            "resultado" => 1,
            "f_e" => view('consultas/detalle_factura_electronica', [
                'productos' => $items,
                'numero' => $numero['numero'],
                'nombre' => $nombre_cliente['nombrescliente'],
                'fecha' => $fecha['fecha']

            ]),
            "total" => "Total $ " . number_format($total['total'], 0, ',', '.')
        );
        echo  json_encode($returnData);
    } */

    function detalle_f_e()
    {
        $id_factura = $_POST['id_factura'];
        //$id_factura = 10163;




        $forma_pago = model('pagosModel')->select('forma_pago,saldo')->where('id_factura', $id_factura)
            ->where('id_estado', 8)
            ->first();

        $items = model('itemFacturaElectronicaModel')->getProductosFe($id_factura);
        //dd($items);

        $numero = model('facturaElectronicaModel')->select('numero')->where('id', $id_factura)->first();
        $nit_cliente = model('facturaElectronicaModel')->select('nit_cliente')->where('id', $id_factura)->first();
        $nit_cliente = model('facturaElectronicaModel')->select('nit_cliente')->where('id', $id_factura)->first();
        $fecha = model('facturaElectronicaModel')->select('fecha')->where('id', $id_factura)->first();
        $nombre_cliente = model('clientesModel')->select('nombrescliente')->where('nitcliente', $nit_cliente['nit_cliente'])->first();

        $propina = model('pagosModel')->select('propina')->where('id_factura', $id_factura)->where('id_estado', 8)->first()['propina'] ?? 0;
        $descuentos = model('pagosModel')->select('descuentos')->where('id_factura', $id_factura)->where('id_estado', 8)->first()['descuentos'] ?? 0;
        $total = model('facturaElectronicaModel')->select('total')->where('id', $id_factura)->first();

        $abonos = "";
        $total_abonos = "";
        if ($forma_pago['forma_pago'] == 2) {
            $abonos = model('facturaFormaPagoModel')->where('id_factura', $id_factura)->where('id_estado', 8)->findAll();
            $temp_abonos = model('facturaFormaPagoModel')
                ->selectSum('valor_pago')
                ->where('id_factura', $id_factura)
                ->where('id_estado', 8)
                ->first()['valor_pago'];
            $total_abonos = $temp_abonos;
        }

        $productos = view('duplicado_de_factura/productos_factura_duplicado', [
            'productos' => $items,
            'fecha_factura' => $fecha['fecha'],
            'numero_factura' => $numero['numero'],
            'nit_cliente' => $nit_cliente['nit_cliente'] . "/" . $nombre_cliente['nombrescliente'],
            'hora_factura' => "",
            'total_factura' => $total['total'],
            'abonos' => $abonos,
            'forma_pago' => $forma_pago['forma_pago'],
            'saldo' => $forma_pago['saldo'],
            'total_abonos' => $total_abonos,
            'propina' => $propina,
            'descuentos' => $descuentos
        ]);

        /*  $returnData = array(
            "resultado" => 1, //Hay numero de pedido
            "productos" => $productos


        );
        echo  json_encode($returnData); */

        $returnData = array(
            "resultado" => 1,
            "f_e" => $productos,
            "total" => ""
        );
        echo  json_encode($returnData);
    }




    function reporte_ventas()
    {
        //var_dump($this->request->getPost()); exit();
        $id_apertura = $this->request->getPost('id_apertura');
        //$id_apertura = 12;
        $id_cierre = $this->request->getPost('id_cierre');

        /*  $imp = new impresion();
        $impresion = $imp->imp_reporte_ventas($id_cierre); */


        if (!empty($id_apertura)) {
            $imp = new impresion();
            $impresion = $imp->imp_reporte_ventas($id_apertura);
        }
        if (!empty($id_cierre)) {
            $apertura = model('cierreModel')->select('idapertura')->where('id', $id_cierre)->first();
            $imp = new impresion();
            $impresion = $imp->imp_reporte_ventas($apertura['idapertura']);
        }
    }

    function reporte_ventasSinCantidades()
    {
        //var_dump($this->request->getPost()); exit();
        $id_apertura = $this->request->getPost('id_apertura');
        //$id_apertura = 12;
        $id_cierre = $this->request->getPost('id_cierre');

        /*  $imp = new impresion();
        $impresion = $imp->imp_reporte_ventas($id_cierre); */


        if (!empty($id_apertura)) {
            $imp = new impresion();
            $impresion = $imp->imp_reporte_ventasSinCantidades($id_apertura);
        }
        if (!empty($id_cierre)) {
            $apertura = model('cierreModel')->select('idapertura')->where('id', $id_cierre)->first();
            $imp = new impresion();
            $impresion = $imp->imp_reporte_ventasSinCantidades($apertura['idapertura']);
        }
    }




    /*   function imprimir_fiscal()
    {

        $id_apertura = $this->request->getPost('id_apertura');
        //$id_apertura = 249;
        $id_usuario = $this->request->getPost('id_usuario');
        //$id_usuario = 6;
        $nombreUsuario = model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $id_usuario)->first();
        //$id_apertura = 38;

        $id_impresora = model('impresionFacturaModel')->select('id_impresora')->first();
        $datos_empresa = model('empresaModel')->datosEmpresa();

        $nombre_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora['id_impresora'])->first();



        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);

        $fecha_y_hora_cierre = "";
        $ventas_credito = "";


        $datos_empresa = model('empresaModel')->find();
        $id_regimen = $datos_empresa[0]['idregimen'];
        $regimen = model('regimenModel')->select('descripcion')->where('idregimen', $id_regimen)->first();
        $nombre_ciudad = model('ciudadModel')->select('nombreciudad')->where('idciudad', $datos_empresa[0]['idciudad'])->first();
        $nombre_departamento = model('departamentoModel')->select('nombredepartamento')->where('iddepartamento', $datos_empresa[0]['iddepartamento'])->first();

        $fecha_y_hora_apertura = model('aperturaModel')->select('fecha_y_hora_apertura')->where('id', $id_apertura)->first();
        $fecha_cierre = model('cierreModel')->select('fecha_y_hora_cierre')->where('idapertura', $id_apertura)->first();

        if (empty($fecha_cierre['fecha_y_hora_cierre'])) {
            $fecha_y_hora_cierre = date('Y-m-d H:i:s');
        } else if (!empty($fecha_cierre['fecha_y_hora_cierre'])) {
            $fecha_y_hora_cierre = $fecha_cierre['fecha_y_hora_cierre'];
        }


        $id_inicial = model('pagosModel')->get_min_id_electronico($id_apertura);
        $id_final = model('pagosModel')->get_max_id_electronico($id_apertura);

        if (!empty($id_inicial[0]['id']) and !empty($id_final[0]['id'])) {
            //$total_registros = model('pagosModel')->get_total_registros_electronicos($id_apertura);
            $total_registros = model('pagosModel')->get_total_registros_electronicos($id_inicial[0]['id'], $id_final[0]['id']);
            //$reg_inicial = model('facturaElectronicaModel')->select('numero')->where('id', $id_inicial[0]['id'])->first();
            $fecha_hora_inicial = model('facturaElectronicaModel')->select('fecha,hora')->where('id', $id_inicial[0]['id'])->first();


            //$reg_final = model('facturaElectronicaModel')->select('numero')->where('id', $id_final[0]['id'])->first();
            $fecha_hora_final = model('facturaElectronicaModel')->select('fecha,hora')->where('id', $id_final[0]['id'])->first();

            //$numero = model('facturaElectronicaModel')->regIniRegFin($id_inicial[0]['id'], $id_final[0]['id']);

            $numeroInicial = model('facturaElectronicaModel')
                ->select('numero')
                ->where('id', $id_inicial[0]['id'])
                ->first();

            $numeroFinal = model('facturaElectronicaModel')
                ->select('numero')
                ->where('id', $id_final[0]['id'])
                ->first();

            $iva = model('pagosModel')->fiscal_iva($id_inicial[0]['id'], $id_final[0]['id']);
            $array_iva = array();


            $facturas = model('facturaElectronicaModel')->getFacturasTrasmitidas($id_inicial[0]['id'], $id_final[0]['id']);
            $array_iva = []; // Arreglo para almacenar los resultados finales.

            if (!empty($iva)) {  //Tarifas de IVA 

                foreach ($iva as $detalle) { // Inicializar acumuladores para cada tarifa de IVA.

                    $tarifa_iva = $detalle['valor_iva'];
                    $total_base = 0;
                    $total_iva = 0;
                    $total_venta = 0;

                    foreach ($facturas as $keyFacturas) {  //Recorrrer los ID's de las facturas y que han sido trasmitidas 
                        // Obtener los datos de IVA por factura y tarifa.
                        $iva_factura = model('kardexModel')->get_iva_electronico($keyFacturas['id'], $tarifa_iva);   //Obtengo el IVA de la factura 
                        $total_factura = model('kardexModel')->total_iva_electronico($keyFacturas['id'], $tarifa_iva); //Obtengo el total de la factura 


                        if (!empty($iva_factura) && !empty($total_factura)) {
                            // Acumular valores por tarifa.

                            $total_base += $total_factura[0]['total'] - $iva_factura[0]['iva'];
                            $total_iva += $iva_factura[0]['iva'];
                            $total_venta += $total_factura[0]['total'];
                        }
                    }

                    // Guardar los resultados en el arreglo final.
                    $data_iva = [
                        'tarifa_iva' => $tarifa_iva,
                        'base' => $total_base,
                        'total_iva' => $total_iva,
                        'valor_venta' => $total_venta,
                    ];



                    array_push($array_iva, $data_iva);
                }
            } else {
                $data_iva['tarifa_iva'] =  0;
                $data_iva['base'] = 0;
                $data_iva['total_iva'] = 0;
                $data_iva['valor_venta'] = 0;
                array_push($array_iva, $data_iva);
            }



            $ico = model('kardexModel')->fiscal_ico($id_inicial[0]['id'], $id_final[0]['id']);
            //  $array_ico = array();

            $facturas_inc = model('facturaElectronicaModel')->getFacturasTrasmitidas($id_inicial[0]['id'], $id_final[0]['id']);
            $array_ico = [];

            if (!empty($ico)) {
                foreach ($ico as $detalle) {

                    $tarifa_inc = $detalle['valor_ico'];
                    $total_base_inc = 0;
                    $total_inc = 0;
                    $total_venta_inc = 0;

                    foreach ($facturas as $keyFacturas) {  //Recorrrer los ID's de las facturas y que han sido trasmitidas 
                        // Obtener los datos de IVA por factura y tarifa.
                        $inc_factura = model('kardexModel')->get_inc_electronico($keyFacturas['id'], $tarifa_inc);   //Obtengo el IVA de la factura 
                        $total_factura_inc = model('kardexModel')->total_inc_electronico($keyFacturas['id'], $tarifa_inc); //Obtengo el total de la factura 

                        if (!empty($inc_factura) && !empty($total_factura_inc)) {
                            // Acumular valores por tarifa.
                            $total_base_inc += $total_factura_inc[0]['total'] - $inc_factura[0]['total'];
                            $total_inc += $inc_factura[0]['total'];
                            $total_venta_inc += $total_factura_inc[0]['total'];
                        }
                    }
                    // Guardar los resultados en el arreglo final.
                    $data_ico = [
                        'tarifa_ico' => $tarifa_inc,
                        'base' => $total_base_inc,
                        'total_ico' => $total_inc,
                        'valor_venta' => $total_venta_inc,
                    ];
                    array_push($array_ico, $data_ico);
                }
            } else {
                $data_ico['tarifa_ico'] =  0;
                $data_ico['base'] = 0;
                $data_ico['total_ico'] = 0;
                $data_ico['valor_venta'] = 0;
                array_push($array_ico, $data_ico);
            }


            $vantas_contado = model('kardexModel')->ventas_contado_electronicas($id_inicial[0]['id'], $id_final[0]['id']);
            $venta_credito = model('facturaVentaModel')->venta_credito($fecha_y_hora_apertura['fecha_y_hora_apertura'], $fecha_y_hora_cierre);

            if (empty($venta_credito[0]['total_ventas_credito'])) {
                $ventas_credito = 0;
            } else if (!empty($venta_credito[0]['total_ventas_credito'])) {
                $ventas_credito = $venta_credito[0]['total_ventas_credito'];
            }



            $iva_devolucion = model('devolucionModel')->tarifa_iva($fecha_y_hora_apertura['fecha_y_hora_apertura'], $fecha_y_hora_cierre);

            $array_devoluciones_iva = array();
            // if (!empty($iva_devolucion)) {

            foreach ($iva_devolucion as $detalle) {

                $aplica_ico = model('productoModel')->select('aplica_ico')->where('codigointernoproducto', $detalle['codigo'])->first();
            }


            $ico_devolucion = model('devolucionModel')->tarifa_ico($fecha_y_hora_apertura['fecha_y_hora_apertura'], $fecha_y_hora_cierre);

            $array_devoluciones_ico = array();
            if (!empty($ico_devolucion)) {

                foreach ($ico_devolucion as $detalle) {

                    $ico_devolucion = model('devolucionModel')->devolucion_ico($detalle['ico'], $fecha_y_hora_apertura['fecha_y_hora_apertura'], $fecha_y_hora_cierre);
                    $temp_porcentaje = $detalle['ico'] / 100;
                    $sub_total = $ico_devolucion[0]['base'] * $temp_porcentaje;
                    $total = $ico_devolucion[0]['base'] + $sub_total;
                    $impuesto = $total - $ico_devolucion[0]['base'];

                    $data_devo_ico['tarifa'] = $detalle['ico'];
                    $data_devo_ico['base'] =  $ico_devolucion[0]['base'];
                    $data_devo_ico['impuesto'] = $impuesto;
                    $data_devo_ico['total'] = $total;
                    array_push($array_devoluciones_ico, $data_devo_ico);
                }
            } else if (empty($ico_devolucion)) {

                $data_devo_ico['base'] =  0;
                $data_devo_ico['tarifa'] = 0;
                $data_devo_ico['impuesto'] = 0;
                $data_devo_ico['total'] = 0;
                array_push($array_devoluciones_ico, $data_devo_ico);
            }


            $fecha_apertura = model('aperturaModel')->select('fecha')->where('id', $id_apertura)->first();
            $consecutivo_fiscal = model('consecutivoInformeModel')->select('numero')->where('id_apertura', $id_apertura)->first();

            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setTextSize(1, 1);

            $printer->text($datos_empresa[0]['nombrejuridicoempresa'] . "\n");
            $printer->text("NIT :" . $datos_empresa[0]['nitempresa'] . "-" . $datos_empresa[0]['dv'] . "\n");
            $printer->text($datos_empresa[0]['direccionempresa'] . "  " . $nombre_ciudad['nombreciudad'] . " " . $nombre_departamento['nombredepartamento'] . "\n");
            $printer->text($regimen['descripcion'] . "\n");
            $printer->text("\n");


            $hora_inicial = DateTime::createFromFormat('H:i:s', $fecha_hora_inicial['hora'])->format('g:i A');
            $hora_final = DateTime::createFromFormat('H:i:s', $fecha_hora_final['hora'])->format('g:i A');


            $printer->text("***INFORME FISCAL DE VENTAS ***\n\n");
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("Informe N°       : " . $consecutivo_fiscal['numero']  . "\n");
            $printer->text("Fecha            : " . $fecha_apertura['fecha'] . "\n");
            $printer->text("Registro inicial : " . $numeroInicial['numero'] . " "  . $fecha_hora_inicial['fecha'] . " " . $hora_inicial . "\n");
            $printer->text("Registro final   : " . $numeroFinal['numero'] . " " . $fecha_hora_final['fecha'] . " " . $hora_final . "\n");
            $printer->text("Total registros  : " . $total_registros[0]['id'] . "\n");
            $printer->text("Fecha generacion : " . date('Y-m-d H:i:s') . "\n");
            $printer->text("Usuario          : " . $nombreUsuario['nombresusuario_sistema'] . "\n\n");

            // Título de la tabla
            $printer->setEmphasis(true);

            $printer->text("Total ventas  por tarifa IVA\n");

            $printer->setEmphasis(true);
            $printer->text("------------------------------------------------\n");
            $printer->text(
                str_pad("Tarifa", 8) .
                    str_pad("Base", 14, " ", STR_PAD_LEFT) .
                    str_pad("IVA", 12, " ", STR_PAD_LEFT) .
                    str_pad("Total", 12, " ", STR_PAD_LEFT) .
                    "\n"
            );
            $printer->text("------------------------------------------------\n");
            $printer->setEmphasis(false);

            foreach ($array_iva as $detalle) {

                $tarifa = str_pad(
                    $detalle['tarifa_iva'] . "%",
                    8,
                    " ",
                    STR_PAD_RIGHT
                );

                $base = str_pad(
                    number_format($detalle['base'], 0, ",", "."),
                    14,
                    " ",
                    STR_PAD_LEFT
                );

                $iva = str_pad(
                    number_format($detalle['total_iva'] ?? 0, 0, ",", "."),
                    12,
                    " ",
                    STR_PAD_LEFT
                );

                $total = str_pad(
                    number_format($detalle['valor_venta'], 0, ",", "."),
                    12,
                    " ",
                    STR_PAD_LEFT
                );

                $printer->text($tarifa . $base . $iva . $total . "\n");
            }


            $printer->text("\n");

            $printer->setEmphasis(true);

            $printer->text("Total ventas  por tarifa IMPOCONSUMO\n");
            $printer->text("------------------------------------------------\n");

            $printer->text(
                str_pad("Tarifa", 8) .
                    str_pad("Base", 14, " ", STR_PAD_LEFT) .
                    str_pad("INC", 12, " ", STR_PAD_LEFT) .
                    str_pad("Total", 14, " ", STR_PAD_LEFT) . "\n"
            );

            $printer->text("------------------------------------------------\n");

            $printer->setEmphasis(false);

            foreach ($array_ico as $detalle) {

                $tarifa = str_pad($detalle['tarifa_ico'] . "%", 8);

                $base = str_pad(
                    number_format($detalle['base'], 0, ",", "."),
                    14,
                    " ",
                    STR_PAD_LEFT
                );

                $inc = str_pad(
                    number_format($detalle['total_ico'], 0, ",", "."),
                    12,
                    " ",
                    STR_PAD_LEFT
                );

                $total = str_pad(
                    number_format($detalle['valor_venta'], 0, ",", "."),
                    14,
                    " ",
                    STR_PAD_LEFT
                );

                $printer->text($tarifa . $base . $inc . $total . "\n");
            }

            $printer->text("\n");

            $resultado = model('facturaElectronicaModel')
                ->selectSum('total')
                ->where('id_apertura', $id_apertura)
                ->where('id_status', 2)
                ->first();

            $totalVentas = $resultado['total'] ?? 0;
            $printer->setEmphasis(true);

            $printer->text(
                str_pad("TOTAL VENTAS", 24, " ", STR_PAD_RIGHT) .
                    str_pad("$" . number_format($totalVentas, 0, ",", "."), 24, " ", STR_PAD_LEFT) .
                    "\n"
            );

            $printer->setEmphasis(false);

            $printer->text("\n");


            $iva_devolucion = model('devolucionModel')->impuesto_iva($id_apertura);
            $inc_devolucion = model('devolucionModel')->impuesto_inc($id_apertura);
            $totalImpuestos = model('devolucionModel')->totalImpuestos($id_apertura);



            $printer->setEmphasis(true);

            $printer->text("IVA en devoluciones\n");

            $printer->setEmphasis(true);
            $printer->text("------------------------------------------------\n");
            $printer->text(
                str_pad("Tarifa", 8) .
                    str_pad("Base", 14, " ", STR_PAD_LEFT) .
                    str_pad("IVA", 12, " ", STR_PAD_LEFT) .
                    str_pad("Total", 12, " ", STR_PAD_LEFT) .
                    "\n"
            );
            $printer->text("------------------------------------------------\n");
            $printer->setEmphasis(false);
            //dd($iva_devolucion);
            foreach ($iva_devolucion as $detalle) {

                $tarifa = str_pad(
                    $detalle['porcentaje_iva'] . "%",
                    8,
                    " ",
                    STR_PAD_RIGHT
                );

                $base = str_pad(
                    number_format($detalle['base_gravable'], 0, ",", "."),
                    14,
                    " ",
                    STR_PAD_LEFT
                );

                $iva = str_pad(
                    number_format($detalle['valor_iva'] ?? 0, 0, ",", "."),
                    12,
                    " ",
                    STR_PAD_LEFT
                );

                $total = str_pad(
                    number_format($detalle['valor_iva'] + $detalle['base_gravable'], 0, ",", "."),
                    12,
                    " ",
                    STR_PAD_LEFT
                );

                $printer->text($tarifa . $base . $iva . $total . "\n");
            }


            $printer->text("\n");
            $printer->setEmphasis(true);

            $printer->text("IMPOCONSUMO en devoluciones\n");

            $printer->setEmphasis(true);
            $printer->text("------------------------------------------------\n");
            $printer->text(
                str_pad("Tarifa", 8) .
                    str_pad("Base", 14, " ", STR_PAD_LEFT) .
                    str_pad("INC", 12, " ", STR_PAD_LEFT) .
                    str_pad("Total", 12, " ", STR_PAD_LEFT) .
                    "\n"
            );
            $printer->text("------------------------------------------------\n");
            $printer->setEmphasis(false);
            //dd($inc_devolucion);
            foreach ($inc_devolucion as $detalle) {

                $tarifa = str_pad(
                    $detalle['porcentaje_ico'] . "%",
                    8,
                    " ",
                    STR_PAD_RIGHT
                );

                $base = str_pad(
                    number_format($detalle['base_gravable'], 0, ",", "."),
                    14,
                    " ",
                    STR_PAD_LEFT
                );

                $inc = str_pad(
                    number_format($detalle['valor_ico'] ?? 0, 0, ",", "."),
                    12,
                    " ",
                    STR_PAD_LEFT
                );

                $total = str_pad(
                    number_format($detalle['valor_ico'] + $detalle['base_gravable'], 0, ",", "."),
                    12,
                    " ",
                    STR_PAD_LEFT
                );

                $printer->text($tarifa . $base . $inc . $total . "\n");
            }
            $totalImpuesto = ($totalImpuestos['inc'] ?? 0) + ($totalImpuestos['iva'] ?? 0);

            $printer->text("------------------------------------------------\n\n");

            $printer->setEmphasis(true);
            $printer->text(
                str_pad("TOTAL IMPUESTOS", 24) .
                    str_pad(
                        "$" . number_format($totalImpuesto, 0, ",", "."),
                        24,
                        " ",
                        STR_PAD_LEFT
                    ) .
                    "\n"
            );
            $printer->setEmphasis(false);


            $printer->text("\n");



            $pago = model('pagosModel')->total_formas_pago($id_apertura);
            $printer->text("\n");
            $printer->setJustification(Printer::JUSTIFY_CENTER);


            $printer->setJustification(Printer::JUSTIFY_LEFT);

            // Imprimir cada forma de pago
            $printer->setEmphasis(true);
            $printer->text("FORMAS DE PAGO\n");
            $printer->text("------------------------------------------------\n");

            $printer->text(
                str_pad("MEDIO DE PAGO", 32, " ", STR_PAD_RIGHT) .
                    str_pad("VALOR", 12, " ", STR_PAD_LEFT) .
                    "\n"
            );

            $printer->text("------------------------------------------------\n");
            $printer->setEmphasis(false);

            foreach ($pago as $keyPago) {

                $nombre_comercial = model('medioPagoModel')->getNombre($keyPago['medio_pago']);
                $total = model('medioPagoModel')->getTotal($keyPago['medio_pago'], $id_apertura);

                $nombreTexto = $nombre_comercial[0]['nombre_comercial'] ?? '';
                $valorTotal  = $total[0]['total'] ?? 0;

                $colNombre = 32;
                $colValor  = 12;

                if (strlen($nombreTexto) > $colNombre) {
                    $nombreTexto = substr($nombreTexto, 0, $colNombre - 3) . '...';
                }

                $nombre = str_pad($nombreTexto, $colNombre, " ", STR_PAD_RIGHT);
                $monto  = str_pad(
                    "$" . number_format($valorTotal, 0, ",", "."),
                    $colValor,
                    " ",
                    STR_PAD_LEFT
                );

                $printer->text($nombre . $monto . "\n");
            }

            $printer->text("------------------------------------------------\n");

            // TOTAL FORMAS DE PAGO
            $totalFormasPago = model('medioPagoModel')->getTotalFormas($id_apertura);
            $totalValor = $totalFormasPago[0]['total'] ?? 0;

            // Alinear usando los mismos anchos de columna
            $nombreTotal = str_pad("TOTAL FORMAS DE PAGO", $colNombre, " ", STR_PAD_RIGHT);
            $montoTotal  = str_pad(number_format($totalValor, 0, ",", "."), $colValor, " ", STR_PAD_LEFT);

            $printer->text($nombreTotal . $montoTotal . "\n");

            $printer->feed(1);
            $printer->cut();

            $printer->close();

            $returnData = array(
                "resultado" => 1
            );
            echo  json_encode($returnData);
        }
    } */




    function imprimir_fiscal()
    {
        $id_apertura = $this->request->getPost('id_apertura');
        $id_usuario = $this->request->getPost('id_usuario');

        $nombreUsuario = model('usuariosModel')
            ->select('nombresusuario_sistema')
            ->where('idusuario_sistema', $id_usuario)
            ->first();

        $id_impresora = model('impresionFacturaModel')
            ->select('id_impresora')
            ->first();

        $datos_empresa = model('empresaModel')->find();

        $nombre_impresora = model('impresorasModel')
            ->select('nombre')
            ->where('id', $id_impresora['id_impresora'])
            ->first();

        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);

        $id_regimen = $datos_empresa[0]['idregimen'];

        $regimen = model('regimenModel')
            ->select('descripcion')
            ->where('idregimen', $id_regimen)
            ->first();

        $nombre_ciudad = model('ciudadModel')
            ->select('nombreciudad')
            ->where('idciudad', $datos_empresa[0]['idciudad'])
            ->first();

        $nombre_departamento = model('departamentoModel')
            ->select('nombredepartamento')
            ->where('iddepartamento', $datos_empresa[0]['iddepartamento'])
            ->first();

        $fecha_y_hora_apertura = model('aperturaModel')
            ->select('fecha_y_hora_apertura')
            ->where('id', $id_apertura)
            ->first();

        $fecha_cierre = model('cierreModel')
            ->select('fecha_y_hora_cierre')
            ->where('idapertura', $id_apertura)
            ->first();

        $fecha_y_hora_cierre = !empty($fecha_cierre['fecha_y_hora_cierre'])
            ? $fecha_cierre['fecha_y_hora_cierre']
            : date('Y-m-d H:i:s');

        $id_inicial = model('pagosModel')->get_min_id_electronico($id_apertura);
        $id_final = model('pagosModel')->get_max_id_electronico($id_apertura);

        if (!empty($id_inicial[0]['id']) && !empty($id_final[0]['id'])) {

            /*
         * ---------------------------------------------------------
         * INFORMACIÓN DE REGISTROS
         * ---------------------------------------------------------
         */

            $total_registros = model('pagosModel')->get_total_registros_electronicos(
                $id_inicial[0]['id'],
                $id_final[0]['id']
            );

            $fecha_hora_inicial = model('facturaElectronicaModel')
                ->select('fecha,hora')
                ->where('id', $id_inicial[0]['id'])
                ->first();

            $fecha_hora_final = model('facturaElectronicaModel')
                ->select('fecha,hora')
                ->where('id', $id_final[0]['id'])
                ->first();
            /* 
        $numeroInicial = model('facturaElectronicaModel')
            ->select('numero')
            ->where('id', $id_inicial[0]['id'])
            ->first();

        $numeroFinal = model('facturaElectronicaModel')
            ->select('numero')
            ->where('id', $id_final[0]['id'])
            ->first(); */

            $registros = model('facturaElectronicaModel')->getInicialFinal($id_apertura);

            $fecha_apertura = model('aperturaModel')
                ->select('fecha')
                ->where('id', $id_apertura)
                ->first();

            $consecutivo_fiscal = model('consecutivoInformeModel')
                ->select('numero')
                ->where('id_apertura', $id_apertura)
                ->first();

            /*
         * ---------------------------------------------------------
         * VENTAS - IVA
         * ---------------------------------------------------------
         */

            $iva = model('pagosModel')->fiscal_iva(
                $id_inicial[0]['id'],
                $id_final[0]['id']
            );

            $facturas = model('facturaElectronicaModel')->getFacturasTrasmitidas(
                $id_inicial[0]['id'],
                $id_final[0]['id']
            );

            $array_iva = [];

            foreach ($iva as $detalle) {

                $tarifa_iva = $detalle['valor_iva'];

                $total_base = 0;
                $total_iva = 0;
                $total_venta = 0;

                foreach ($facturas as $keyFacturas) {

                    $iva_factura = model('kardexModel')->get_iva_electronico(
                        $keyFacturas['id'],
                        $tarifa_iva
                    );

                    $total_factura = model('kardexModel')->total_iva_electronico(
                        $keyFacturas['id'],
                        $tarifa_iva
                    );

                    if (!empty($iva_factura) && !empty($total_factura)) {

                        $total_base += $total_factura[0]['total'] - $iva_factura[0]['iva'];
                        $total_iva += $iva_factura[0]['iva'];
                        $total_venta += $total_factura[0]['total'];
                    }
                }

                $array_iva[] = [
                    'tarifa_iva' => $tarifa_iva,
                    'base' => $total_base,
                    'total_iva' => $total_iva,
                    'valor_venta' => $total_venta
                ];
            }

            if (empty($array_iva)) {
                $array_iva[] = [
                    'tarifa_iva' => 0,
                    'base' => 0,
                    'total_iva' => 0,
                    'valor_venta' => 0
                ];
            }

            /*
         * ---------------------------------------------------------
         * VENTAS - IMPOCONSUMO
         * ---------------------------------------------------------
         */

            $ico = model('kardexModel')->fiscal_ico(
                $id_inicial[0]['id'],
                $id_final[0]['id']
            );

            $array_ico = [];

            foreach ($ico as $detalle) {

                $tarifa_inc = $detalle['valor_ico'];

                $total_base_inc = 0;
                $total_inc = 0;
                $total_venta_inc = 0;

                foreach ($facturas as $keyFacturas) {

                    $inc_factura = model('kardexModel')->get_inc_electronico(
                        $keyFacturas['id'],
                        $tarifa_inc
                    );

                    $total_factura_inc = model('kardexModel')->total_inc_electronico(
                        $keyFacturas['id'],
                        $tarifa_inc
                    );

                    if (!empty($inc_factura) && !empty($total_factura_inc)) {

                        $total_base_inc += $total_factura_inc[0]['total'] - $inc_factura[0]['total'];
                        $total_inc += $inc_factura[0]['total'];
                        $total_venta_inc += $total_factura_inc[0]['total'];
                    }
                }

                $array_ico[] = [
                    'tarifa_ico' => $tarifa_inc,
                    'base' => $total_base_inc,
                    'total_ico' => $total_inc,
                    'valor_venta' => $total_venta_inc
                ];
            }

            if (empty($array_ico)) {
                $array_ico[] = [
                    'tarifa_ico' => 0,
                    'base' => 0,
                    'total_ico' => 0,
                    'valor_venta' => 0
                ];
            }

            /*
         * ---------------------------------------------------------
         * TOTALES DE VENTAS
         * ---------------------------------------------------------
         */

            $resultado = model('facturaElectronicaModel')
                ->selectSum('total')
                ->where('id_apertura', $id_apertura)
                ->where('id_status', 2)
                ->first();

            $totalVentas = (float) ($resultado['total'] ?? 0);

            /*
         * ---------------------------------------------------------
         * DESCUENTOS COMERCIALES
         * ---------------------------------------------------------
         */

            $id_facturas = model('facturaElectronicaModel')
                ->select('id')
                ->where('id_apertura', $id_apertura)
                ->findAll();

            $temp_descuento = 0;

            foreach ($id_facturas as $detalle_id) {

                $descuentos = model('DescuentoModel')
                    ->getDescuento($detalle_id['id']);

                $temp_descuento += (float) ($descuentos[0]['descuento'] ?? 0);
            }

            /*
         * ---------------------------------------------------------
         * INGRESOS PARA TERCEROS - PROPINAS
         * ---------------------------------------------------------
         */

            $resultadoPropinas = model('pagosModel')
                ->selectSum('propina')
                ->where('id_apertura', $id_apertura)
                ->first();

            $propinas = (float) ($resultadoPropinas['propina'] ?? 0);

            /*
         * ---------------------------------------------------------
         * DEVOLUCIONES
         * ---------------------------------------------------------
         */

            $iva_devolucion = model('devolucionModel')->impuesto_iva($id_apertura);
            $inc_devolucion = model('devolucionModel')->impuesto_inc($id_apertura);
            $totalImpuestos = model('devolucionModel')->totalImpuestos($id_apertura);

            $totalBaseDevolucionIva = 0;
            $totalIvaDevolucion = 0;
            $totalDevolucionIva = 0;

            foreach ($iva_devolucion as $detalle) {

                $base = (float) ($detalle['base_gravable'] ?? 0);
                $impuesto = (float) ($detalle['valor_iva'] ?? 0);

                $totalBaseDevolucionIva += $base;
                $totalIvaDevolucion += $impuesto;
                $totalDevolucionIva += $base + $impuesto;
            }

            $totalBaseDevolucionInc = 0;
            $totalIncDevolucion = 0;
            $totalDevolucionInc = 0;

            foreach ($inc_devolucion as $detalle) {

                $base = (float) ($detalle['base_gravable'] ?? 0);
                $impuesto = (float) ($detalle['valor_ico'] ?? 0);

                $totalBaseDevolucionInc += $base;
                $totalIncDevolucion += $impuesto;
                $totalDevolucionInc += $base + $impuesto;
            }

            $totalGeneralDevoluciones = $totalDevolucionIva + $totalDevolucionInc;

            $totalImpuesto = (float) ($totalImpuestos['inc'] ?? 0)
                + (float) ($totalImpuestos['iva'] ?? 0);

            /*
         * ---------------------------------------------------------
         * FORMAS DE PAGO
         * ---------------------------------------------------------
         */

            $pago = model('pagosModel')->total_formas_pago($id_apertura);

            /*
         * ---------------------------------------------------------
         * FUNCIONES DE FORMATO
         * ---------------------------------------------------------
         */

            $anchoLinea = 48;

            $imprimirTotal = function ($titulo, $valor) use ($printer) {

                $printer->text(
                    str_pad($titulo, 24, " ", STR_PAD_RIGHT) .
                        str_pad(
                            "$" . number_format($valor, 0, ",", "."),
                            24,
                            " ",
                            STR_PAD_LEFT
                        ) .
                        "\n"
                );
            };

            $imprimirSeparador = function () use ($printer, $anchoLinea) {
                $printer->text(str_repeat("-", $anchoLinea) . "\n");
            };

            /*
         * ---------------------------------------------------------
         * IMPRESIÓN DE IMPUESTOS POR TARIFA
         * ---------------------------------------------------------
         */

            $imprimirTarifa = function ($impuesto, $tarifa, $base, $valor) use (
                $printer,
                $imprimirTotal,
                $imprimirSeparador
            ) {

                $porcentaje = number_format((float) $tarifa, 2, ',', '.');
                $porcentaje = rtrim(rtrim($porcentaje, '0'), ',');

                $printer->setEmphasis(true);
                $printer->text($impuesto . " " . $porcentaje . "%\n");
                $printer->setEmphasis(false);

                $imprimirTotal("Base gravable:", $base);
                $imprimirTotal("Valor " . $impuesto . ":", $valor);

                $imprimirSeparador();
            };

            /*
         * ---------------------------------------------------------
         * ENCABEZADO
         * ---------------------------------------------------------
         */

            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setTextSize(1, 1);

            $printer->text($datos_empresa[0]['nombrejuridicoempresa'] . "\n");

            $printer->text(
                "NIT :" . $datos_empresa[0]['nitempresa'] .
                    "-" . $datos_empresa[0]['dv'] . "\n"
            );

            $printer->text(
                $datos_empresa[0]['direccionempresa'] .
                    " " . $nombre_ciudad['nombreciudad'] .
                    " " . $nombre_departamento['nombredepartamento'] . "\n"
            );

            $printer->text($regimen['descripcion'] . "\n\n");

            $hora_inicial = DateTime::createFromFormat(
                'H:i:s',
                $fecha_hora_inicial['hora']
            )->format('g:i A');

            $hora_final = DateTime::createFromFormat(
                'H:i:s',
                $fecha_hora_final['hora']
            )->format('g:i A');

            $printer->setEmphasis(true);
            $printer->text("*** INFORME FISCAL DE VENTAS ***\n\n");
            $printer->setEmphasis(false);

            $printer->setJustification(Printer::JUSTIFY_LEFT);

            $printer->text("Informe N°       : " . ($consecutivo_fiscal['numero'] ?? '') . "\n");
            $printer->text("Fecha            : " . ($fecha_apertura['fecha'] ?? '') . "\n");

            $printer->text(
                "Registro inicial : " .
                    ($registros[0]['numero_inicial'] ?? '') . " " .
                    $fecha_hora_inicial['fecha'] . " " .
                    $hora_inicial . "\n"
            );

            $printer->text(
                "Registro final   : " .
                    ($registros[0]['numero_final'] ?? '') . " " .
                    $fecha_hora_final['fecha'] . " " .
                    $hora_final . "\n"
            );

            $printer->text("Total registros  : " . ($total_registros[0]['id'] ?? 0) . "\n");
            $printer->text("Fecha generacion : " . date('Y-m-d H:i:s') . "\n");
            $printer->text("Usuario          : " . ($nombreUsuario['nombresusuario_sistema'] ?? '') . "\n\n");

            /*
         * ---------------------------------------------------------
         * RESUMEN DE VENTAS POR TARIFA
         * ---------------------------------------------------------
         */

            $totalBaseIva = array_sum(array_column($array_iva, 'base'));
            $totalValorIva = array_sum(array_column($array_iva, 'total_iva'));

            $totalBaseInc = array_sum(array_column($array_ico, 'base'));
            $totalValorInc = array_sum(array_column($array_ico, 'total_ico'));

            $printer->setEmphasis(true);
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("RESUMEN DE VENTAS\n");
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setEmphasis(false);

            $imprimirSeparador();

            /*
         * ---------------------------------------------------------
         * IVA POR PORCENTAJE
         * ---------------------------------------------------------
         */

            $printer->setEmphasis(true);
            $printer->text("VENTAS GRAVADAS CON IVA\n");
            $printer->setEmphasis(false);

            foreach ($array_iva as $detalle) {

                $imprimirTarifa(
                    "IVA",
                    $detalle['tarifa_iva'],
                    $detalle['base'],
                    $detalle['total_iva']
                );
            }

            $printer->setEmphasis(true);
            $imprimirTotal("TOTAL BASE IVA:", $totalBaseIva);
            $imprimirTotal("TOTAL IVA:", $totalValorIva);
            $printer->setEmphasis(false);

            $imprimirSeparador();

            /*
         * ---------------------------------------------------------
         * IMPOCONSUMO POR PORCENTAJE
         * ---------------------------------------------------------
         */

            $printer->setEmphasis(true);
            $printer->text("VENTAS GRAVADAS CON IMPOCONSUMO\n");
            $printer->setEmphasis(false);

            foreach ($array_ico as $detalle) {

                $imprimirTarifa(
                    "ICO",
                    $detalle['tarifa_ico'],
                    $detalle['base'],
                    $detalle['total_ico']
                );
            }

            $printer->setEmphasis(true);
            $imprimirTotal("TOTAL BASE ICO:", $totalBaseInc);
            $imprimirTotal("TOTAL ICO:", $totalValorInc);
            $printer->setEmphasis(false);

            $imprimirSeparador();

            /*
         * ---------------------------------------------------------
         * TOTAL VENTAS
         * ---------------------------------------------------------
         */

            $printer->setEmphasis(true);
            $imprimirTotal("TOTAL VENTAS:", $totalVentas);
            $printer->setEmphasis(false);

            /*
         * ---------------------------------------------------------
         * DESCUENTOS COMERCIALES
         * ---------------------------------------------------------
         */

            $printer->text("\n");

            $printer->setEmphasis(true);
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("DESCUENTOS COMERCIALES\n");
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setEmphasis(false);

            $imprimirSeparador();

            $imprimirTotal("TOTAL DESCUENTOS:", $temp_descuento);

            $imprimirSeparador();

            /*
         * ---------------------------------------------------------
         * INGRESOS PARA TERCEROS
         * ---------------------------------------------------------
         */

            $printer->text("\n");

            $printer->setEmphasis(true);
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("INGRESOS PARA TERCEROS\n");
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setEmphasis(false);

            $imprimirSeparador();

            $printer->text("Propinas recaudadas\n");
            $printer->text("Valores correspondientes a terceros.\n");

            $printer->setEmphasis(true);
            $imprimirTotal("TOTAL PROPINAS:", $propinas);
            $printer->setEmphasis(false);

            $imprimirSeparador();

            /*
         * ---------------------------------------------------------
         * DEVOLUCIONES
         * ---------------------------------------------------------
         */

            $printer->text("\n");

            $printer->setEmphasis(true);
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("RESUMEN DE DEVOLUCIONES\n");
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setEmphasis(false);

            $imprimirSeparador();

            $printer->text("IVA EN DEVOLUCIONES\n");
            $imprimirTotal("Base gravable:", $totalBaseDevolucionIva);
            $imprimirTotal("Valor IVA:", $totalIvaDevolucion);
            $imprimirTotal("Total devoluciones IVA:", $totalDevolucionIva);

            $imprimirSeparador();

            $printer->text("IMPOCONSUMO EN DEVOLUCIONES\n");
            $imprimirTotal("Base gravable:", $totalBaseDevolucionInc);
            $imprimirTotal("Valor INC:", $totalIncDevolucion);
            $imprimirTotal("Total devoluciones INC:", $totalDevolucionInc);

            $imprimirSeparador();

            $printer->setEmphasis(true);
            $imprimirTotal("TOTAL DEVOLUCIONES:", $totalGeneralDevoluciones);
            $imprimirTotal("TOTAL IMPUESTOS:", $totalImpuesto);
            $printer->setEmphasis(false);

            /*
         * ---------------------------------------------------------
         * FORMAS DE PAGO
         * ---------------------------------------------------------
         */

            $printer->text("\n");

            $printer->setEmphasis(true);
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("FORMAS DE PAGO\n");
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setEmphasis(false);

            $imprimirSeparador();

            $colNombre = 32;
            $colValor = 16;

            $printer->text(
                str_pad("MEDIO DE PAGO", $colNombre, " ", STR_PAD_RIGHT) .
                    str_pad("VALOR", $colValor, " ", STR_PAD_LEFT) .
                    "\n"
            );

            $imprimirSeparador();

            foreach ($pago as $keyPago) {

                $nombre_comercial = model('medioPagoModel')->getNombre(
                    $keyPago['medio_pago']
                );

                $total = model('medioPagoModel')->getTotal(
                    $keyPago['medio_pago'],
                    $id_apertura
                );

                $nombreTexto = $nombre_comercial[0]['nombre_comercial'] ?? '';
                $valorTotal = (float) ($total[0]['total'] ?? 0);

                $nombreTexto = mb_strimwidth(
                    $nombreTexto,
                    0,
                    $colNombre,
                    '',
                    'UTF-8'
                );

                $printer->text(
                    str_pad($nombreTexto, $colNombre, " ", STR_PAD_RIGHT) .
                        str_pad(
                            "$" . number_format($valorTotal, 0, ",", "."),
                            $colValor,
                            " ",
                            STR_PAD_LEFT
                        ) .
                        "\n"
                );
            }

            $imprimirSeparador();

            $totalFormasPago = model('medioPagoModel')->getTotalFormas($id_apertura);
            $totalValor = (float) ($totalFormasPago[0]['total'] ?? 0);

            $printer->setEmphasis(true);

            $printer->text(
                str_pad("TOTAL FORMAS DE PAGO", $colNombre, " ", STR_PAD_RIGHT) .
                    str_pad(
                        "$" . number_format($totalValor, 0, ",", "."),
                        $colValor,
                        " ",
                        STR_PAD_LEFT
                    ) .
                    "\n"
            );

            $printer->setEmphasis(false);

            /*
         * ---------------------------------------------------------
         * FINALIZAR IMPRESIÓN
         * ---------------------------------------------------------
         */

            $printer->feed(1);
            $printer->cut();
            $printer->close();

            $returnData = [
                "resultado" => 1
            ];

            echo json_encode($returnData);
        }
    }







    function imprimir_inventario()
    {

        $id_impresora = model('impresionFacturaModel')->select('id_impresora')->first();
        $datos_empresa = model('empresaModel')->datosEmpresa();

        $nombre_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora['id_impresora'])->first();

        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);

        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(1, 1);
        $printer->text($datos_empresa[0]['nombrecomercialempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombrejuridicoempresa'] . "\n");
        $printer->text("NIT :" . $datos_empresa[0]['nitempresa'] . "\n");
        $printer->text($datos_empresa[0]['direccionempresa'] . "  " . $datos_empresa[0]['nombreciudad'] . " " . $datos_empresa[0]['nombredepartamento'] . "\n");
        $printer->text("TELEFONO:" . $datos_empresa[0]['telefonoempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombreregimen'] . "\n");
        $printer->text("\n");

        $inventario = model('inventarioModel')->impresion_invetario();
        $printer->text(str_pad("Cód", 4) . "    " . str_pad("Producto", 30) . str_pad("Cantidad", 10) . "\n");
        $printer->setJustification(Printer::JUSTIFY_LEFT);

        foreach ($inventario as $detalle) {
            // Limita el nombre del producto a 20 caracteres y ajusta si es más corto
            $codigo = str_pad($detalle['codigointernoproducto'], 4);  // Espacio de 4 caracteres para el código
            $producto = str_pad(substr($detalle['nombreproducto'], 0, 30), 30);  // Limita el nombre a 20 caracteres
            $cantidad = str_pad($detalle['cantidad_inventario'], 10);  // Espacio de 10 caracteres para la cantidad

            // Imprime el texto alineado
            $printer->text($codigo . "   " . $producto . "    " . $cantidad);
            $printer->text("____________________________________________\n");
        }



        $printer->setJustification(Printer::JUSTIFY_CENTER);

        $printer->text("\n");
        $printer->text("IMPRESO POR DFPYME \n");


        $printer->feed(1);
        $printer->cut();

        $printer->close();

        $returnData = array(
            "resultado" => 1
        );
        echo  json_encode($returnData);
    }




    function imprimir_inventario_sin_cantidades()
    {

        $id_impresora = model('impresionFacturaModel')->select('id_impresora')->first();
        $datos_empresa = model('empresaModel')->datosEmpresa();

        $nombre_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora['id_impresora'])->first();

        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);

        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(1, 1);
        $printer->text($datos_empresa[0]['nombrecomercialempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombrejuridicoempresa'] . "\n");
        $printer->text("NIT :" . $datos_empresa[0]['nitempresa'] . "\n");
        $printer->text($datos_empresa[0]['direccionempresa'] . "  " . $datos_empresa[0]['nombreciudad'] . " " . $datos_empresa[0]['nombredepartamento'] . "\n");
        $printer->text("TELEFONO:" . $datos_empresa[0]['telefonoempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombreregimen'] . "\n");
        $printer->text("\n");

        $inventario = model('inventarioModel')->impresion_invetario();
        $printer->text(str_pad("Cód", 4) . "    " . str_pad("Producto", 30)  . "\n");
        $printer->setJustification(Printer::JUSTIFY_LEFT);

        foreach ($inventario as $detalle) {
            // Limita el nombre del producto a 20 caracteres y ajusta si es más corto
            $codigo = str_pad($detalle['codigointernoproducto'], 4);  // Espacio de 4 caracteres para el código
            $producto = str_pad($detalle['nombreproducto'], 30);  // Limita el nombre a 20 caracteres

            $printer->text("  _________________________________________\n  ");
            // Imprime el texto alineado
            $printer->text($codigo . "   " . $producto . "  \n  ");
        }



        $printer->setJustification(Printer::JUSTIFY_CENTER);

        $printer->text("\n");
        $printer->text("IMPRESO POR DFPYME \n");


        $printer->feed(1);
        $printer->cut();

        $printer->close();

        $returnData = array(
            "resultado" => 1
        );
        echo  json_encode($returnData);
    }

    /*  function imprimir_categoria_con_cantidades()
    {

        $codigo_categoria = $this->request->getPost('categorias');
        //$codigo_categoria = 6;

        $id_impresora = model('impresionFacturaModel')->select('id_impresora')->first();
        $datos_empresa = model('empresaModel')->datosEmpresa();

        $nombre_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora['id_impresora'])->first();

        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);

        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(1, 1);
        $printer->text($datos_empresa[0]['nombrecomercialempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombrejuridicoempresa'] . "\n");
        $printer->text("NIT :" . $datos_empresa[0]['nitempresa'] . "\n");
        $printer->text($datos_empresa[0]['direccionempresa'] . "  " . $datos_empresa[0]['nombreciudad'] . " " . $datos_empresa[0]['nombredepartamento'] . "\n");
        $printer->text("TELEFONO:" . $datos_empresa[0]['telefonoempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombreregimen'] . "\n");
        $printer->text("\n");

        $nombre_categoria = model('categoriasModel')->nombre_categorias($codigo_categoria);
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("**CATEGORIA: " . $nombre_categoria[0]['nombrecategoria'] . "**\n\n");

        $inventario = model('inventarioModel')->impresion_invetario_categorias($codigo_categoria);
        $printer->text(str_pad("Cód", 4) . "    " . str_pad("Producto", 30)  . str_pad("Cant", 10) . "\n");
        $printer->setJustification(Printer::JUSTIFY_LEFT);




        foreach ($inventario as $detalle) {
            $codigo = str_pad($detalle['codigointernoproducto'], 4);
            $producto = str_pad(substr($detalle['nombreproducto'], 0, 30), 30); // Corta a 30 caracteres máximo
            $cantidad = str_pad(number_format($detalle['cantidad_inventario'], 2), 10, ' ', STR_PAD_LEFT); // Alineado a la derecha

            // Imprime los datos del producto
            $printer->text($codigo . " " . $producto . " " . $cantidad . "\n");

            // Línea divisoria justo después del producto, sin espacios extra
            $printer->text(str_repeat("-", 46) . "\n");
        }




        $printer->setJustification(Printer::JUSTIFY_CENTER);

        $printer->text("\n");
        $printer->text("IMPRESO POR DFPYME \n");


        $printer->feed(1);
        $printer->cut();

        $printer->close();

        $returnData = array(
            "resultado" => 1
        );
        echo  json_encode($returnData);
    } */

    function imprimir_categoria_con_cantidades()
    {
        $codigo_categoria = $this->request->getPost('categorias');

        $id_impresora = model('impresionFacturaModel')->select('id_impresora')->first();
        $datos_empresa = model('empresaModel')->datosEmpresa();
        $nombre_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora['id_impresora'])->first();

        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);

        // Encabezado empresa
        $printer->setFont(Printer::FONT_A); // Letra más pequeña
        $printer->setTextSize(1, 1);
        $printer->setLineSpacing(24);       // Espaciado reducido
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text($datos_empresa[0]['nombrecomercialempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombrejuridicoempresa'] . "\n");
        $printer->text("NIT: " . $datos_empresa[0]['nitempresa'] . "\n");
        $printer->text($datos_empresa[0]['direccionempresa'] . " " . $datos_empresa[0]['nombreciudad'] . " " . $datos_empresa[0]['nombredepartamento'] . "\n");
        $printer->text("TEL: " . $datos_empresa[0]['telefonoempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombreregimen'] . "\n");
        $printer->feed(1);

        // Nombre de la categoría
        $nombre_categoria = model('categoriasModel')->nombre_categorias($codigo_categoria);
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("** CATEGORÍA: " . strtoupper($nombre_categoria[0]['nombrecategoria']) . " **\n");
        $printer->feed(1);

        // Encabezados de columnas
        $printer->setJustification(Printer::JUSTIFY_LEFT);
        $printer->text(str_pad("Cód", 4) . " " . str_pad("Producto", 25) . " " . str_pad("Cant", 8) . "\n");
        $printer->text(str_repeat("-", 40) . "\n");

        // Cuerpo de productos
        $inventario = model('inventarioModel')->impresion_invetario_categorias($codigo_categoria);
        foreach ($inventario as $detalle) {
            $codigo   = str_pad($detalle['codigointernoproducto'], 4);
            $producto = str_pad(substr($detalle['nombreproducto'], 0, 25), 25);
            $cantidad = str_pad(number_format($detalle['cantidad_inventario'], 2), 8, ' ', STR_PAD_LEFT);

            $printer->text($codigo . " " . $producto . " " . $cantidad . "\n");
            $printer->text(str_repeat("-", 40) . "\n");
        }

        // Pie de impresión
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->feed(1);
        $printer->text("IMPRESO POR DFPYME\n");

        $printer->feed(1);
        $printer->cut();
        $printer->close();

        echo json_encode(["resultado" => 1]);
    }

    /* function imprimir_categoria_sin_cantidades()
    {

        $codigo_categoria = $this->request->getPost('categorias');
        //$codigo_categoria = 6;

        $id_impresora = model('impresionFacturaModel')->select('id_impresora')->first();
        $datos_empresa = model('empresaModel')->datosEmpresa();

        $nombre_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora['id_impresora'])->first();

        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);

        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(1, 1);
        $printer->text($datos_empresa[0]['nombrecomercialempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombrejuridicoempresa'] . "\n");
        $printer->text("NIT :" . $datos_empresa[0]['nitempresa'] . "\n");
        $printer->text($datos_empresa[0]['direccionempresa'] . "  " . $datos_empresa[0]['nombreciudad'] . " " . $datos_empresa[0]['nombredepartamento'] . "\n");
        $printer->text("TELEFONO:" . $datos_empresa[0]['telefonoempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombreregimen'] . "\n");
        $printer->text("\n");

        $nombre_categoria = model('categoriasModel')->nombre_categorias($codigo_categoria);
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("**CATEGORIA: " . $nombre_categoria[0]['nombrecategoria'] . "**\n\n");

        $inventario = model('inventarioModel')->impresion_invetario_categorias($codigo_categoria);
        $printer->text(str_pad("Cód", 4) . "    " . str_pad("Producto", 30)  . "\n");
        $printer->setJustification(Printer::JUSTIFY_LEFT);




        foreach ($inventario as $detalle) {
            // Limita el nombre del producto a 20 caracteres y ajusta si es más corto
            $codigo = str_pad($detalle['codigointernoproducto'], 4);  // Espacio de 4 caracteres para el código
            $producto = str_pad($detalle['nombreproducto'], 30);  // Limita el nombre a 20 caracteres
            $cantidad = str_pad($detalle['cantidad_inventario'], 10);  // Limita el nombre a 20 caracteres

            $printer->text("  _________________________________________\n  ");
            // Imprime el texto alineado
            $printer->text($codigo . "   " . $producto . "  \n  ");
        }



        $printer->setJustification(Printer::JUSTIFY_CENTER);

        $printer->text("\n");
        $printer->text("IMPRESO POR DFPYME \n");


        $printer->feed(1);
        $printer->cut();

        $printer->close();

        $returnData = array(
            "resultado" => 1
        );
        echo  json_encode($returnData);
    } */

    function imprimir_categoria_sin_cantidades()
    {
        $codigo_categoria = $this->request->getPost('categorias');

        $id_impresora = model('impresionFacturaModel')->select('id_impresora')->first();
        $datos_empresa = model('empresaModel')->datosEmpresa();
        $nombre_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora['id_impresora'])->first();

        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);

        // Letra más pequeña para ahorrar papel
        $printer->setFont(Printer::FONT_B);
        $printer->setJustification(Printer::JUSTIFY_CENTER);

        // Encabezado compacto
        $printer->text($datos_empresa[0]['nombrecomercialempresa'] . "\n");
        $printer->text("NIT: " . $datos_empresa[0]['nitempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombreciudad'] . " - " . $datos_empresa[0]['telefonoempresa'] . "\n");

        // Categoría
        $printer->setJustification(Printer::JUSTIFY_LEFT);
        $nombre_categoria = model('categoriasModel')->nombre_categorias($codigo_categoria);
        $printer->text("CATEGORÍA: " . strtoupper($nombre_categoria[0]['nombrecategoria']) . "\n");

        // Columnas
        $printer->setJustification(Printer::JUSTIFY_LEFT);
        $printer->text(str_pad("Cód", 4) . " " . "Producto\n");

        // Contenido
        $inventario = model('inventarioModel')->impresion_invetario_categorias($codigo_categoria);
        foreach ($inventario as $detalle) {
            $codigo = str_pad($detalle['codigointernoproducto'], 4);
            $producto = substr($detalle['nombreproducto'], 0, 32); // compactado
            $printer->text($codigo . " " . $producto . "\n");
            $printer->text(str_repeat("-", 42) . "\n"); // línea divisoria
        }

        // Pie de página
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("IMPRESO POR DFPYME");

        $printer->feed(1);
        $printer->cut();
        $printer->close();

        echo json_encode(["resultado" => 1]);
    }




    function imprimirBono()
    {
        $json = $this->request->getJSON();
        $valor = str_replace('.', '', $json->valor);
        //$valor = str_replace('.', '', 4.000);
        $observacion = $json->observacion;
        $id_usuario = $json->id_usuario;

        $data =
            [
                'id_usuario' => $id_usuario,
                'fecha_generacion' => date('Y-m-d'),
                'hora' => date('H:i:s'),
                'observacion' => (string) $observacion,
                'valor' => $valor
            ];


        /*    $data = [
            'id_usuario'       => 6,
            'fecha_generacion' => date('Y-m-d'), // o $json->fecha_generacion si ya viene
            'hora'             => date('H:i:s'), // o $json->hora si ya viene
            'observacion'      => 'saS', // corregimos el nombre del campo
            'valor'            => (int) str_replace('.', '', 4.000), // limpiamos y convertimos a número
        ]; */




        $insertar = model('bonoModel')->insert($data);
        $ultimoID = model('bonoModel')->getInsertID();

        $datos_empresa = model('empresaModel')->datosEmpresa();
        $id_impresora = model('impresionFacturaModel')->select('id_impresora')->first();

        $nombre_impresora = model('impresorasModel')->select('nombre')->where('id', $id_impresora['id_impresora'])->first();
        $nombreUsuario = model('usuariosModel')->select('nombresusuario_sistema')->where('idusuario_sistema', $id_usuario)->first();
        $usuario = $nombreUsuario['nombresusuario_sistema'];

        $connector = new WindowsPrintConnector($nombre_impresora['nombre']);
        $printer = new Printer($connector);


        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(1, 1);
        $printer->text($datos_empresa[0]['nombrecomercialempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombrejuridicoempresa'] . "\n");
        $printer->text("NIT :" . $datos_empresa[0]['nitempresa'] . "\n");
        $printer->text($datos_empresa[0]['direccionempresa'] . "\n");
        $printer->text($datos_empresa[0]['nombreciudad'] . " " . $datos_empresa[0]['nombredepartamento'] . "\n");
        $printer->text("TELEFONO:" . $datos_empresa[0]['telefonoempresa'] . "\n\n");
        $printer->setJustification(Printer::JUSTIFY_LEFT);
        $printer->text("Fecha de emisión: " . date('Y-m-d') . " \n");
        $printer->text("BONO # $ultimoID\n");
        $printer->text("Usuario generación:  $usuario\n");
        $printer->text("\n");

        $printer->setJustification(Printer::JUSTIFY_CENTER);

        $printer->text(" BONO PARA REDIMIR POR VALOR DE :\n\n");
        $printer->setTextSize(2, 1);
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("$ $valor \n\n");

        $printer->setTextSize(1, 1);
        $printer->setJustification(Printer::JUSTIFY_CENTER);

        $printer->text(" ** Términos y condciones **  \n\n");

        $terminos = model('configuracionPedidoModel')->select('terminos_condiones')->first();
        $html = $terminos['terminos_condiones'];

        $terminos = model('configuracionPedidoModel')->select('terminos_condiones')->first();
        $html = $terminos['terminos_condiones'];

        // Reemplazar etiquetas importantes por saltos de línea
        $html = str_replace(['<br>', '<br/>', '<br />', '</p>', '</div>', '</li>'], "\n", $html);

        // Eliminar otras etiquetas HTML
        $textoPlano = strip_tags($html);

        // Decodificar entidades HTML (como &nbsp;)
        $terminosCondiciones = html_entity_decode($textoPlano, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Imprimir
        $printer->text($terminosCondiciones . "\n");

        if (!empty($observacion)) {
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("Nota: $observacion \n");
        }


        $printer->text(" \n\n\n\n\n\n");
        $printer->setJustification(Printer::JUSTIFY_LEFT);
        $printer->text(str_repeat("-", 48) . "\n");
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(1, 1);
        $printer->text("\n");
        $printer->barcode($ultimoID, Printer::BARCODE_CODE39);


        $printer->feed(1);
        $printer->cut();

        $printer->close();

        return $this->response->setJSON([
            'response' => 'success',

        ]);
    }
}
