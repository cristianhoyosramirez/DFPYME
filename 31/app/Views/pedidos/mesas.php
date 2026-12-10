<?php $user_session = session();   ?>
<?= $this->extend('pedidos/template_mesa') ?>
<?= $this->section('title') ?>
Bienvenido DFpyme
<?= $this->endSection('title') ?>



<?= $this->section('content') ?>
<div class="page">
    <!-- Navbar -->
    <div id="header">
        <style>
            .elemento {

                padding: 10px;
                transition: background-color 0.3s;
            }

            .elemento:hover {

                background-color: #f0f0f0;
            }
        </style>


        <style>
            .num-pad {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 5px;
                /* Reduce el espacio entre los botones */
            }

            .num-key {
                padding: 8px;
                /* Reduce el padding para hacer los botones más pequeños */
                font-size: 14px;
                /* Reduce el tamaño de fuente */
                background-color: #fff;
                border: 2px solid #ccc;
                border-radius: 5px;
                cursor: pointer;
                transition: background-color 0.3s, transform 0.2s;
            }

            .num-key:hover {
                background-color: #e0e0e0;
            }

            .num-key:active {
                transform: scale(0.95);
            }
        </style>


        <?= $this->include('layout/header_mesas') ?>

        <?php $id_tipo = model('empresaModel')->select('fk_tipo_empresa')->first() ?>



    </div>
    <div id="header_oculto" class="container" style="display:none">
        <div class="row text-center align-items-center flex-row-reverse">
            <div class="col-lg-auto ms-lg-auto">
                <ul class="list-inline list-inline-dots mb-0">

                    <li class="list-inline-item">
                        <a class=" cursor-pointer" onclick="mostrar_menu()" title="Mostar menu" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-toggle="tooltip" data-bs-placement="bottom"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <line x1="3" y1="3" x2="21" y2="21" />
                                <path d="M10.584 10.587a2 2 0 0 0 2.828 2.83" />
                                <path d="M9.363 5.365a9.466 9.466 0 0 1 2.637 -.365c4 0 7.333 2.333 10 7c-.778 1.361 -1.612 2.524 -2.503 3.488m-2.14 1.861c-1.631 1.1 -3.415 1.651 -5.357 1.651c-4 0 -7.333 -2.333 -10 -7c1.369 -2.395 2.913 -4.175 4.632 -5.341" />
                            </svg></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>


    <div class="page-wrapper">
        <!-- Page body -->
        <div class="div"></div>
        <input type="hidden" value="<?php echo base_url() ?>" id="url">
        <input type="hidden" value="<?php echo $user_session->id_usuario ?>" id="id_usuario">
        <input type="hidden" value="<?php echo $requiere_mesero ?>" id="requiere_mesero" name="requiere_mesero">
        <input type="hidden" value="<?php echo $user_session->tipo ?>" id="tipo_usuario" name="tipo_usuario">
        <input type="hidden" id="mesero" name="mesero">
        <input type="hidden" id="estado_mesa" name="estado_mesa">
        <input type="hidden" id="tipo_pedido" name="tipo_pedido" value="computador">
        <?php
        $justificacionProducto = model('configuracionPedidoModel')->select('justificacion_producto')->first();
        $justificacionPedido = model('configuracionPedidoModel')->select('justificacion_pedido')->first();
        ?>

        <input type="hidden" id="justificacion_eliminar_producto" value="<?= $justificacionProducto['justificacion_producto'] ?>">
        <input type="hidden" id="justificacion_eliminar_pedido" value="<?= $justificacionPedido['justificacion_pedido'] ?>">
        <div class="container-fluid">
            <div class="row row-deck row-cards">
                <?php $requiere_mesa = model('configuracionPedidoModel')->select('requiere_mesa')->first(); ?>
                <?php if ($requiere_mesa['requiere_mesa'] == 't') : ?>
                    <div class="col-md-12 col-xl-12">
                        <div class="card">
                            <ul class="nav nav-tabs" data-bs-toggle="tabs">

                                <li class="nav-item">
                                    <a href="#" class="nav-link" onclick="todas_las_mesas()" title="Todas las mesas "><!-- Download SVG icon from http://tabler-icons.io/i/arrows-maximize -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <polyline points="16 4 20 4 20 8" />
                                            <line x1="14" y1="10" x2="20" y2="4" />
                                            <polyline points="8 20 4 20 4 16" />
                                            <line x1="4" y1="20" x2="10" y2="14" />
                                            <polyline points="16 20 20 20 20 16" />
                                            <line x1="14" y1="14" x2="20" y2="20" />
                                            <polyline points="8 4 4 4 4 8" />
                                            <line x1="4" y1="4" x2="10" y2="10" />
                                        </svg></a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link " data-bs-toggle="tab" onclick="get_mesas()">TODAS</a>
                                </li>

                                <?php foreach ($salones as $detalle) : ?>

                                    <li class="nav-item">
                                        <a href="#tabs-home-7" class="nav-link" data-bs-toggle="tab" onclick="mesas_salon(<?php echo $detalle['id'] ?>)"><?php echo $detalle['nombre'] ?> </a>
                                    </li>

                                <?php endforeach ?>
                                <li class="nav-item ms-auto">
                                    <a href="#tabs-settings-7" class="nav-link" title="Settings" data-bs-toggle="tab"><!-- Download SVG icon from http://tabler-icons.io/i/settings -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="tab-pane active show">


                                        <div style="display: block" id="todas_las_mesas">
                                            <div id="lista_completa_mesas">
                                                <?= $this->include('pedidos/todas_las_mesas_lista') ?>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <div id="lista_categorias" style="display: none">
                                                <ul class="horizontal-list">
                                                    <?php foreach ($categorias as $detalle) : ?>

                                                        <li><button type="button" class="btn btn-outline-indigo btn-pill btn-sm" id="categoria_<?php echo $detalle['codigocategoria'] ?>" onclick="productos_categoria(<?php echo $detalle['codigocategoria'] ?>)"><?php echo $detalle['nombrecategoria'] ?></button></li>

                                                    <?php endforeach ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif ?>
                <?php

                $temp_altura = model('configuracionPedidoModel')->select('altura')->first();
                $altura = $temp_altura['altura'];
                //$alturaCalc = "30rem + 10px"; // Calcula la altura 
                $alturaCalc = $altura . "rem + 10px";
                ?>
                <?php # $venta_multiple = model('configuracionPedidoModel')->select('requiere_mesa')->first(); 
                ?>

                <!--   <?php #if (($id_tipo['fk_tipo_empresa'] == 2 || $id_tipo['fk_tipo_empresa'] == 3) || $venta_multiple['requiere_mesa'] == "f") : 
                        ?>
                    <br>
                    <div class="container">
                        <div class="card">
                            <div id="lista_categorias">
                                <ul class="horizontal-list">
                                    <?php #foreach ($categorias as $detalle) : 
                                    ?>
                                        <li>
                                            <button type="button" class="btn btn-outline-indigo btn-pill btn-sm" id="categoria_<?php #echo $detalle['codigocategoria'] 
                                                                                                                                ?>" onclick="productos_categoria(<?php #echo $detalle['codigocategoria'] 
                                                                                                                                                                    ?>)">
                                                <?php #echo $detalle['nombrecategoria'] 
                                                ?>
                                            </button>
                                        </li>
                                    <?php #endforeach; 
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php #endif; 
                ?> -->


                <!--Productos-->
                <div class="col-md-3" id="pedido" style="display: block">
                    <div class="card" style="height: calc(<?php echo $alturaCalc; ?>)">
                        <div class="card-header border-0" style="margin-bottom: -10px; padding-bottom: 0;">
                            <div class="card-title">
                                <div class="mb-3">
                                    <div class="input-group input-group-flat">
                                        <input type="text" class="form-control " autocomplete="off" placeholder="Buscar por nombre o código" id="producto">
                                        <span class="input-group-text">
                                            <a href="#" class="link-secondary" title="Limpiar campo" data-bs-toggle="tooltip" onclick="limpiarCampo()"><!-- Download SVG icon from http://tabler-icons.io/i/x -->
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M18 6l-12 12" />
                                                    <path d="M6 6l12 12" />
                                                </svg>
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                <span id="error_producto" style="color: red;"></span>
                            </div>
                        </div>
                        <div class="card-body card-body-scrollable card-body-scrollable-shadow">

                            <?php $temp_favorito = model('configuracionPedidoModel')->select('producto_favoroitos')->first() ?>

                            <?php if ($temp_favorito['producto_favoroitos'] == 't') : ?>

                                <?php $productos = model('productoModel')->select('*')->where('favorito', true)->findAll(); ?>

                                <?php if (!empty($productos)) : ?>
                                    <!-- <span class="text-primary h3">Favoritos</span> -->
                                    <?php foreach ($productos as $valor) : ?>
                                        <div class="cursor-pointer mb-1 elemento" onclick="agregar_al_pedido(<?php echo $valor['codigointernoproducto'] ?>)">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="text-truncate" title="<?php echo $valor['nombreproducto'] ?>">
                                                        <strong><?php echo $valor['nombreproducto'] ?></strong>
                                                    </div>
                                                    <div class="text-muted"><?php echo "$" . number_format($valor['valorventaproducto'], 0, ",", ".") ?></div>
                                                </div>
                                            </div>
                                            <hr class="my-1">
                                        </div>
                                    <?php endforeach ?>
                                <?php endif ?>
                            <?php endif ?>

                            <div id="productos_categoria"></div>
                            <p id="bogota"></p>


                        </div>
                    </div>
                </div>

                <?php
                $id_mesa = model('mesasModel')->select('id')->where('estado', 1)->first();
                $pedido = model('pedidoModel')->select('id')->where('fk_mesa', $id_mesa['id'])->first();
                ?>



                <!--Pedido-->
                <div class="col-md-6" id="productos" style="display: block">
                    <input type="hidden" id="id_mesa_pedido">
                    <div class="card" style="height: calc(<?php echo $alturaCalc; ?>)">
                        <div class="card-header  " style="margin-bottom: -10px; padding-bottom: 0;" id="myCardHeader">
                            <div class="card-title ">
                                <div class="row align-items-start">

                                    <table>
                                        <tr>
                                            <td tyle="width: 25%;">
                                                <?php if ($id_tipo['fk_tipo_empresa'] == 1 || $id_tipo['fk_tipo_empresa'] == 3) : ?>
                                                    <p id="mesa_pedido" class="text-warning "> Mesa:</p>
                                                    <img style="display:none" id="img_ventas_directas" src="<?php echo base_url(); ?>/Assets/img/caja-registradora.png" width="110" height="32" alt="Macondo" class="navbar-brand-image">
                                                <?php endif ?>
                                                <?php if ($id_tipo['fk_tipo_empresa'] == 2) : ?>
                                                    <p id="mesa_pedido" class="text-warning "> Venta:</p>
                                                    <img style="display:none" id="img_ventas_directas" src="<?php echo base_url(); ?>/Assets/img/caja-registradora.png" width="110" height="32" alt="Macondo" class="navbar-brand-image">
                                                <?php endif ?>
                                            </td>
                                            <td yle="width: 25%;">
                                                <?php if ($id_tipo['fk_tipo_empresa'] == 1 || $id_tipo['fk_tipo_empresa'] == 2) : ?>
                                                    <p id="pedido_mesa">Pedio: </p>
                                                <?php endif ?>
                                            </td>
                                            <td tyle="width: 50%;">
                                                <?php if ($id_tipo['fk_tipo_empresa'] == 1) : ?>
                                                    <p id="nombre_mesero" class="cursor-pointer text-primary" onclick="cambiar_mesero()" title="Cambiar de mesero " data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-toggle="tooltip" data-bs-placement="bottom">Mesero </p>
                                                <?php endif ?>
                                                <?php if ($id_tipo['fk_tipo_empresa'] == 2 || $id_tipo['fk_tipo_empresa'] == 3) : ?>
                                                    <p id="nombre_mesero" class="cursor-pointer text-primary" onclick="cambiar_mesero()" title="Cambiar de mesero " data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-toggle="tooltip" data-bs-placement="bottom">Vendedor </p>
                                                <?php endif ?>
                                            </td>

                                        </tr>
                                    </table>
                                </div>
                                <span id="info_pedido"></span>
                            </div>
                        </div>
                        <div class="card-body card-body-scrollable card-body-scrollable-shadow">

                            <div id="mesa_productos">


                            </div>

                        </div>


                        <div class="container">
                            <div class="row mb-2"> <!-- Fila para los botones -->

                                <?php if ($id_tipo['fk_tipo_empresa'] == 1) : ?>
                                    <?php if ($user_session->tipo != 3) : ?>
                                        <div class="col-md-3">
                                            <a href="#" class="btn btn-outline-azure w-100" onclick="abrir_cajon()">
                                                Abrir cajon
                                            </a>
                                        </div>

                                    <?php endif ?>
                                    <?php if ($user_session->tipo == 3) : ?>
                                        <div class="col-md-3">

                                        </div>
                                    <?php endif ?>
                                    <div class="col-md-3">
                                        <a href="#" class="btn btn-outline-indigo w-100" onclick="cambiar_mesas()">
                                            Cambio de mesa
                                        </a>
                                    </div>
                                    <?php
                                    $reimpresionComanda = model('configuracionPedidoModel')->select('reimpresion_comanda')->first();

                                    //mostrarBono = model('configuracionPedidoModel')->select('mostrar_boton_imprimir_bono')->first();
                                    ?>

                                    <?php if ($reimpresionComanda['reimpresion_comanda'] == 't'): ?>
                                        <div class="col-md-3">
                                            <div class="btn-group w-100">
                                                <a href="#" class="btn btn-outline-purple" onclick="imprimir_comanda()" title="Imprimir comanda">
                                                    <!-- Download SVG icon from http://tabler-icons.io/i/clipboard-list -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                                        <rect x="9" y="3" width="6" height="4" rx="2" />
                                                        <line x1="9" y1="12" x2="9.01" y2="12" />
                                                        <line x1="13" y1="12" x2="15" y2="12" />
                                                        <line x1="9" y1="16" x2="9.01" y2="16" />
                                                        <line x1="13" y1="16" x2="15" y2="16" />
                                                    </svg>

                                                </a>
                                                <a href="#" class="btn btn-outline-secondary" onclick="reimprimir_comanda()" title="Reimprimir comanda">
                                                    <!-- Download SVG icon from http://tabler-icons.io/i/clipboard-list -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                                        <rect x="9" y="3" width="6" height="4" rx="2" />
                                                        <line x1="9" y1="12" x2="9.01" y2="12" />
                                                        <line x1="13" y1="12" x2="15" y2="12" />
                                                        <line x1="9" y1="16" x2="9.01" y2="16" />
                                                        <line x1="13" y1="16" x2="15" y2="16" />
                                                    </svg>
                                                </a>
                                            </div>

                                        </div>
                                    <?php endif ?>
                                    <?php if ($reimpresionComanda['reimpresion_comanda'] == 'f'): ?>
                                        <div class="col-md-3">
                                            <a href="#" class="btn btn-outline-purple w-100" onclick="imprimir_comanda()">
                                                Comanda
                                            </a>

                                        </div>
                                    <?php endif ?>

                                    <div class="col-md-3">
                                        <a href="#" class="btn btn-outline-red w-100" onclick="eliminar_pedido()">
                                            Borrar pedido
                                        </a>
                                    </div>
                                <?php endif ?>
                                <?php if ($id_tipo['fk_tipo_empresa'] == 2 || $id_tipo['fk_tipo_empresa'] == 3) : ?>

                                    <div class="row justify-content-end">
                                        <div class="col-md-3">
                                            <a href="#" class="btn btn-outline-azure w-100" onclick="abrir_cajon()">
                                                Abrir cajon
                                            </a>
                                        </div>
                                        <div class="col-md-3 text-start">
                                            <a href="#" class="btn btn-outline-red w-100" onclick="eliminar_pedido()">
                                                Borrar pedido
                                            </a>
                                        </div>
                                    </div>
                                <?php endif ?>
                            </div>
                            <div class="row container"> <!-- Fila para el textarea -->
                                <div class="col-md-11">
                                    <textarea
                                        class="form-control"
                                        rows="1"
                                        id="nota_pedido"
                                        placeholder="Para agregar notas al pedido debe seleccionar una mesa "
                                        oninput="this.title = this.value; insertarDatos(this.value)"
                                        readonly></textarea>

                                    <?php $ip = model('configuracionPedidoModel')->select('ip')->first(); ?>
                                    <input type="text" class="form-control" value="<?php echo $ip['ip']; ?>" hidden id="ip">


                                </div>
                                <div class="col-md-1 mb-2">

                                    <button class="btn btn-outline-success  btn-icon " type="button" onclick="buscarCliente()" style="height: 38px; width: 50px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <circle cx="9" cy="7" r="4" />
                                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                            <path d="M16 11h6m-3 -3v6" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--valor Pedido-->
                <div class="col-md-3">

                    <div class="card" style="height: calc(<?php echo $alturaCalc; ?>)">
                        <div class="card-header border-1" style="margin-bottom: -10px; padding-bottom: 0;">
                            <div class="card-title">
                                <div class="row align-items-start">
                                    <div class="col">
                                        <?php if ($id_tipo['fk_tipo_empresa'] == 1) : ?>
                                            <p id="pedido_mesa">Valor pedido </p>
                                        <?php endif ?>
                                        <?php if ($id_tipo['fk_tipo_empresa'] == 2 || $id_tipo['fk_tipo_empresa'] == 3) : ?>
                                            <p id="pedido_mesa">Valor venta </p>
                                        <?php endif ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body ">

                            <form>
                                <?php if ($id_tipo['fk_tipo_empresa'] == 1) : ?>
                                    <div class="row mb-3">
                                        <label for="inputEmail3" class="col-sm-4 col-form-label">Subtotal</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="subtotal_pedido" disabled="">
                                        </div>
                                    </div>

                                    <div class="row mb-2 gy-2">
                                        <div class="col-sm-12">
                                            <div class="input-group">
                                                <!-- 
                                            <select class="form-select" aria-label="Default select example" id="criterio_propina" style="width: 90px;">
                                                <option value="1">Propina %</option>
                                                <option value="2">Propina $</option>

                                            </select> -->



                                                <a href="#" class="btn btn-outline-green  col-sm-4" onclick="calculo_propina()" title="Propina" style="width: 100px;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-toggle="tooltip" data-bs-placement="bottom"> <!-- Download SVG icon from http://tabler-icons.io/i/mood-happy -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <circle cx="12" cy="12" r="9" />
                                                        <line x1="9" y1="9" x2="9.01" y2="9" />
                                                        <line x1="15" y1="9" x2="15.01" y2="9" />
                                                        <path d="M8 13a4 4 0 1 0 8 0m0 0h-8" />
                                                    </svg></a>


                                                <input type="text" aria-label="Last name" class="form-control w-1" style="width: 50px;" value=0 onkeyup="calcular_propina(this.value)" id="propina_pesos" placeholder="%">
                                                <input type="text" aria-label="Last name" class="form-control" style="width: 50px;" id="propina_del_pedido" name="propina_del_pedido" onkeyup="total_pedido(this.value)" value=0 placeholder="$">
                                                <a href="#" class="btn btn-outline-warning text-center" onclick="borrar_propina()" title="Eliminar propina" style="width: 1px;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-toggle="tooltip" data-bs-placement="bottom"> <!-- Download SVG icon from http://tabler-icons.io/i/mood-happy -->
                                                    <!-- Download SVG icon from http://tabler-icons.io/i/trash -->&nbsp;&nbsp;
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-center" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <line x1="4" y1="7" x2="20" y2="7" />
                                                        <line x1="10" y1="11" x2="10" y2="17" />
                                                        <line x1="14" y1="11" x2="14" y2="17" />
                                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                    </svg></a>
                                            </div>

                                        </div>
                                    </div>


                                    <div class="row mb-2 gy-2">
                                        <div class="col-12">
                                            <div class="input-group flex-nowrap">


                                                <?php
                                                $descuento_producto = model('configuracionPedidoModel')
                                                    ->select('descuento_producto')
                                                    ->first()['descuento_producto'];
                                                ?>

                                                <div class="input-group <?= $descuento_producto == 't' ? '' : 'd-none' ?>">

                                                    <!-- Descuento por porcentaje -->
                                                    <button type="button"
                                                        class="btn btn-outline-success"
                                                        onclick="solicitar_descuento_porcentaje('porcentaje')"
                                                        title="Aplicar descuento por porcentaje">
                                                        <i class="ti ti-currency-dollar me-1"></i>
                                                        %
                                                    </button>

                                                    <input type="text"
                                                        id="descuento_por_porcentaje"
                                                        class="form-control"
                                                        inputmode="decimal"
                                                        onfocus="this.select()"
                                                        oninput="limpiar_error_porcentaje()"
                                                        value="0">

                                                    <button type="button"
                                                        class="btn btn-outline-success"
                                                        onclick="solicitar_descuento_dinero('dinero')"
                                                        title="Aplicar descuento por valor">
                                                        <i class="ti ti-currency-dollar me-1"></i>
                                                        $
                                                    </button>

                                                    <input type="text"
                                                        id="descuento_dinero"
                                                        class="form-control"
                                                        inputmode="numeric"
                                                        autocomplete="off"
                                                        value="0"
                                                        onfocus="this.select()"
                                                        oninput="formatear_descuento_dinero(this)">



                                                    <!-- Eliminar descuento -->
                                                    <button type="button"
                                                        class="btn btn-outline-warning btn-icon"
                                                        onclick="borrar_descuento()"
                                                        title="Eliminar descuento">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-center" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <line x1="4" y1="7" x2="20" y2="7" />
                                                            <line x1="10" y1="11" x2="10" y2="17" />
                                                            <line x1="14" y1="11" x2="14" y2="17" />
                                                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                                
                                            </div>
                                        </div>
                                        <span id="error_descuento" class="text-danger"> </span>
                                        <div id="mensaje_descuento" class="mt-2"></div>
                                    </div>




                                <?php endif ?>

                                <?php if ($id_tipo['fk_tipo_empresa'] == 2 || $id_tipo['fk_tipo_empresa'] == 3) : ?>
                                    <input type="hidden" aria-label="Last name" class="form-control" style="width: 50px;" id="propina_del_pedido" name="propina_del_pedido" onkeyup="total_pedido(this.value)" value=0 placeholder="$">
                                <?php endif ?>

                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-4 col-form-label  h2">Total</label>
                                    <div class="col-sm-8">
                                        <a href="#" class="btn btn-outline-azure w-100 h2" id="valor_pedido" onclick="finalizar_venta()" title="Pagar" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            $ 0
                                        </a>
                                        <p id="val_pedido" style="display: none"></p>
                                    </div>
                                </div>

                            </form>



                            <!--    <div class="num-pad">
                                <button class="num-key" onclick="addNumber('1')">1</button>
                                <button class="num-key" onclick="addNumber('2')">2</button>
                                <button class="num-key" onclick="addNumber('3')">3</button>
                                <button class="num-key" onclick="addNumber('4')">4</button>
                                <button class="num-key" onclick="addNumber('5')">5</button>
                                <button class="num-key" onclick="addNumber('6')">6</button>
                                <button class="num-key" onclick="addNumber('7')">7</button>
                                <button class="num-key" onclick="addNumber('8')">8</button>
                                <button class="num-key" onclick="addNumber('9')">9</button>
                                <button class="num-key" onclick="addNumber('0')">0</button>
                                <button class="num-key btn-warning" onclick="clearInput()">C</button>
                                <button class="num-key btn-danger" onclick="deleteLast()">←</button>
                            </div> -->



                        </div>

                        <div class="container">
                            <div class="row mb-2 gy-2"> <!-- Fila para los botones -->
                                <?php $mostrarBono = model('configuracionPedidoModel')->select('mostrar_boton_imprimir_bono')->first();
                                ?>
                                <?php if ($mostrarBono['mostrar_boton_imprimir_bono'] == 't'): ?>
                                    <div class="col-md-6">

                                    </div>
                                    <div class="col-md-6">


                                        <button type="button" class="btn btn-outline-azure w-100" data-bs-toggle="modal" data-bs-target="#modalBono">
                                            Imprimir bono
                                        </button>
                                    </div>
                                <?php endif ?>
                                <div class="col-md-6">


                                    <?php $configuracionImpresionOrden = model('configuracionPedidoModel')->select('preguntar_impresora_prefactura')->first();  ?>

                                    <input
                                        type="text"
                                        value="<?php echo $configuracionImpresionOrden['preguntar_impresora_prefactura'] ?>"
                                        id="configuracionOrden"
                                        hidden>

                                    <a href="#" class="btn btn-outline-cyan w-100" onclick="prefactura()">
                                        Orden pedido
                                    </a>



                                </div>
                                <?php if ($user_session->tipo != 3) : ?>




                                    <div class="col-md-6">
                                        <a class="btn btn-outline-muted w-100" onclick="retiro_dinero()">
                                            Retirar dinero</a>
                                    </div>

                                    <div class="col-md-6">
                                        <a href="#" class="btn btn-outline-yellow w-100" data-bs-toggle="modal" data-bs-target="#devolucion">
                                            Devolución
                                        </a>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="#" class="btn btn-outline-azure w-100" onclick="pago_parcial()">
                                            Pago parcial
                                        </a>
                                    </div>



                                    <a href="#" class="card card-link card-link-pop">
                                        <div class="card-body">
                                            <p class="text-primary bold" id="ventas_electronicas">Total ventas electrónicas:</p>
                                        </div>
                                    </a>
                                <?php endif ?>
                            </div>

                        </div>
                    </div>
                </div>

                <!--partida-->

                <!-- Modal -->
                <div class="modal fade" id="modalConfOp" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Impresoras disponibles </h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?php $impresoras = model('impresorasModel')->findAll();   ?>

                                <div class="row g-3">
                                    <?php foreach ($impresoras as $detalleImp): ?>
                                        <div class="col-12 col-sm-6 col-md-6 col-lg-6">

                                            <a href="javascript:void(0)"
                                                onclick="guardarImpresora('<?= $detalleImp['id'] ?>')"
                                                class="card card-link card-link-pop h-100">

                                                <div class="card-body text-center">
                                                    <!-- Download SVG icon from http://tabler-icons.io/i/printer -->

                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" />
                                                        <path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" />
                                                        <rect x="7" y="13" width="10" height="8" rx="2" />
                                                    </svg>

                                                    <?= $detalleImp['nombre'] ?>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>



            </div>
        </div>
    </div>
</div>





<!-- Modal -->
<div class="modal fade" id="modal_cortesia" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Productos en cortesia </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="mensaje_cortesia"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-success " onclick="generar_cortesia()">Aceptar</button>
                <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalBono" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Impresión de bono </h1>
                <button type="button" class="btn-close" onclick="cleanInput()" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col">
                        <label for="" class="form-label">Valor </label>
                        <input type="text" id="valorBono" name="valorBono" class="form-control" maxlength="11" oninput="formatearMiles(this)">
                        <span id="errorValor" class="text-danger"></span>
                    </div>
                    <div class="col">
                        <label for="" class="form-label">Nota</label>
                        <textarea name="notaBono" id="notaBono" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-success" onclick="imprimirBono()">Guardar</button>
                <button type="button" class="btn btn-outline-danger" onclick="cleanInput()">Cancelar</button>

            </div>
        </div>
    </div>

    <?php
    $consultar = model('configuracionPedidoModel')
        ->select('consultar_pedidos_whatsapp')
        ->first();

    $ejecutarConsulta = ($consultar['consultar_pedidos_whatsapp'] === 't') ? 'true' : 'false';

    //echo $ejecutarConsulta; exit();
    ?>





    <script src="<?= base_url() ?>/Assets/script_js/bloqueos/licencia/licencia.js"></script>
    <script src="<?= base_url() ?>/Assets/script_js/bloqueos/consumo/consumo.js"></script>
    <script src="<?= base_url() ?>/Assets/script_js/nuevo_desarrollo/guardarImpresora.js"></script>
    <script src="<?= base_url() ?>/Assets/script_js/nuevo_desarrollo/solicitar_descuento_porcentaje.js"></script>
    <script src="<?= base_url() ?>/Assets/script_js/nuevo_desarrollo/borrar_descuento.js"></script>
    <script src="<?= base_url() ?>/Assets/script_js/nuevo_desarrollo/solicitar_descuento_dinero.js"></script>

    <script>
        function formatear_descuento_dinero(input) {

            // Conservar únicamente los números.
            let valor = input.value.replace(/\D/g, '');

            // Eliminar ceros iniciales innecesarios.
            valor = valor.replace(/^0+/, '');

            console.log(valor);

            // Aplicar separador de miles (formato colombiano).
            input.value = valor.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
    </script>

    <script>
        function limpiar_error_porcentaje() {
            document.getElementById('error_descuento').innerHTML = ""
        }
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const campos = [
                document.getElementById('descuento_porcentaje')
            ];

            campos.forEach(function(campo) {

                if (!campo) {
                    return;
                }

                // Permitir únicamente números y un separador decimal.
                campo.addEventListener('input', function() {

                    let valor = this.value;

                    // Eliminar todo excepto dígitos, comas y puntos.
                    valor = valor.replace(/[^\d.,]/g, '');

                    // Permitir un solo separador decimal.
                    const separador = valor.match(/[.,]/);

                    if (separador) {
                        const posicion = valor.search(/[.,]/);
                        const entero = valor.substring(0, posicion);
                        const decimal = valor
                            .substring(posicion + 1)
                            .replace(/[.,]/g, '')
                            .substring(0, 2);

                        valor = entero + separador[0] + decimal;
                    }

                    this.value = valor;
                });

            });

        });
    </script>





    <script>
        async function buscarCliente() {
            let id_mesa = document.getElementById("id_mesa_pedido").value;

            if (id_mesa === "" || id_mesa === null) {
                sweet_alert_centrado('warning', 'No hay mesa seleccionada');
                return false;
            }

            try {
                let url = document.getElementById("url").value + "/mesas/mesaPedido";

                let response = await fetch(url, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        id_mesa: id_mesa
                    })
                });

                let data = await response.json();

                if (data.response == "success") {
                    $('#notaCliente').modal('show');
                } else {
                    sweet_alert_centrado('error', data.message || 'No se pudo validar la mesa');
                }

            } catch (error) {
                sweet_alert_centrado('error', 'Error de conexión con el servidor');
                console.error(error);
            }
        }
    </script>



    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Flag proveniente de PHP
            const ejecutarConsulta = <?= $ejecutarConsulta ?>;

            if (!ejecutarConsulta) {
                console.log("La consulta de pedidos está deshabilitada desde configuración.");
                return; // no ejecuta nada
            }

            async function procesarPedidos() {
                try {
                    const url = document.getElementById('url').value;
                    const response = await fetch(url + "/whatsapp/index");

                    if (!response.ok) {
                        throw new Error("Error en la petición: " + response.status);
                    }

                    const data = await response.json();
                    console.log("Respuesta del servidor:", data);

                    if (data.procesados) {
                        data.procesados.forEach(p => {
                            console.log(`Pedido ${p.pedido}: ${p.message}`);
                        });
                    } else {
                        console.log(data.message || "Sin datos");
                    }

                } catch (error) {
                    console.error("Error al procesar pedidos:", error);
                }
            }

            // Ejecutar inmediatamente y luego cada 15s
            procesarPedidos();
            setInterval(procesarPedidos, 15000);
        });
    </script>

    <script>
        function cleanInput() {
            document.getElementById('valorBono').value = '';
            document.getElementById('notaBono').value = '';
            document.getElementById('errorValor').innerText = '';
            $('#modalBono').modal('hide')
        }
    </script>




    <script>
        function formatearMiles(input) {
            // Elimina todo lo que no sea dígito
            let valor = input.value.replace(/\D/g, '');

            // Limita a 8 dígitos
            valor = valor.substring(0, 8);

            // Formatea con puntos cada 3 dígitos desde el final
            input.value = valor.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            document.getElementById('errorValor').textContent = '';
        }
    </script>




    <?= $this->endSection('content') ?>