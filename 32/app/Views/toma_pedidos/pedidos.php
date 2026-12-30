<?php $user_session = session(); ?>
<?= $this->extend('pedidos/template_mesa') ?>
<?= $this->section('title') ?>
Bienvenido DFpyme
<?= $this->endSection('title') ?>

<?= $this->section('content') ?>

<style>
    /* Estilo para ocultar el texto en dispositivos móviles */
    .mobile-hidden {
        display: none;
    }

    /* Estilo para mostrar el icono en dispositivos móviles */
    .mobile-visible {
        display: inline-block;
    }

    /* Estilo para ocultar el icono en dispositivos de escritorio */
    @media (min-width: 768px) {
        .mobile-hidden {
            display: inline-block;
        }

        .mobile-visible {
            display: none;
        }
    }
</style>

<style>
    /* Estilo para la fila de botones en dispositivos móviles */
    @media (max-width: 767px) {
        .row.mb-2 {
            display: flex;
            flex-wrap: wrap;
        }

        .col-md-4 {
            flex: 0 0 33.33%;
            /* Hace que los botones ocupen el 33.33% del ancho en dispositivos móviles */
            max-width: 33.33%;
        }
    }
</style>




<div class="page">
    <!-- Navbar -->
    <div id="header">
        <?= $this->include('layout/header_mesas') ?>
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
        <input type="hidden" id="mesero" name="mesero" value="<?php echo $user_session->id_usuario ?>">
        <input type="hidden" id="tipo_pedido" name="tipo_pedido" value="movil">

        <?php
        $justificacionProducto = model('configuracionPedidoModel')->select('justificacion_producto')->first();
        $justificacionPedido = model('configuracionPedidoModel')->select('justificacion_pedido')->first();
        ?>

        <input type="hidden" id="justificacion_eliminar_producto" value="<?= $justificacionProducto['justificacion_producto'] ?>">
        <input type="hidden" id="justificacion_eliminar_pedido" value="<?= $justificacionPedido['justificacion_pedido'] ?>">

        <div class="container-fluid">
            <div class="row row-deck row-cards">
                <div class="col-md-12 col-xl-12">
                    <div class="card">
                        <ul class="nav nav-tabs" data-bs-toggle="tabs">

                            <li class="nav-item">
                                <a href="#" class="nav-link" data-bs-toggle="offcanvas" data-bs-target="#mesasOffcanvas" onclick="listado_mesas()"><!-- Download SVG icon from http://tabler-icons.io/i/arrows-maximize -->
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $alturaCalc = "37rem + 10px"; // Calcula la altura 
                ?>


                <div class="col-12 col-sm-12 col-md-8 col-xl-8" id="productos" style="display: block">
                    <input type="hidden" id="id_mesa_pedido">
                    <div class="card" style="height: calc(<?php echo $alturaCalc; ?>)">
                        <div class="card-header border-1" style="margin-bottom: -10px; padding-bottom: 0;">
                            <div class="card-title">
                                <div class="row align-items-start">
                                    <div class="col-6">
                                        <p id="mesa_pedido" class="text-warning "> Mesa:</p>
                                        <p id="hora_pedido" class="text-warning "> Hora:</p>
                                    </div>
                                    <!--  <div class="col-3">
                                        <p id="pedido_mesa">Pedio: </p>
                                    </div>
                                    <div class="col-3">
                                        <p id="nombre_mesero" class="cursor-pointer text-primary" onclick="cambiar_mesero()" title="Cambiar de mesero " data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-toggle="tooltip" data-bs-placement="bottom">Mesero </p>
                                    </div> -->
                                    <div class="col-4 text-end">
                                        <a class="btn btn-outline-indigo " href="#" onclick="validarInputYAbrirOffcanvas()" role="button" w-100>

                                            <!--   <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M3 14c.83 .642 2.077 1.017 3.5 1c1.423 .017 2.67 -.358 3.5 -1c.83 -.642 2.077 -1.017 3.5 -1c1.423 -.017 2.67 .358 3.5 1" />
                                                <path d="M8 3a2.4 2.4 0 0 0 -1 2a2.4 2.4 0 0 0 1 2" />
                                                <path d="M12 3a2.4 2.4 0 0 0 -1 2a2.4 2.4 0 0 0 1 2" />
                                                <path d="M3 10h14v5a6 6 0 0 1 -6 6h-2a6 6 0 0 1 -6 -6v-5z" />
                                                <path d="M16.746 16.726a3 3 0 1 0 .252 -5.555" />
                                            </svg> -->Adicionar productos
                                        </a>
                                    </div>


                                </div>
                            </div>
                        </div>
                        <div class="card-body card-body-scrollable card-body-scrollable-shadow">

                            <div id="mesa_productos"></div>

                        </div>

                        <div class="container">

                            <div class="row"> <!-- Fila para el textarea -->
                                <div class="col-md-12 mb-2">
                                    <textarea
                                        class="form-control"
                                        rows="1"
                                        id="nota_pedido"
                                        placeholder="Para agregar notas al pedido debe seleccionar una mesa"
                                        oninput="this.title = this.value; insertarDatos(this.value)"
                                        readonly>
</textarea>
                                </div>
                            </div>


                            <div class="row gy-2"> <!-- Fila para los botones -->
                                <div class="col-md col-sm col-6 ">
                                    <a href="#" class="btn btn-outline-indigo w-100" onclick="cambiar_mesas()">
                                        <span class="mobile-hidden">Cambio de mesa</span>
                                        <span class="mobile-visible"><!-- Download SVG icon from http://tabler-icons.io/i/refresh 
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                                                <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                                            </svg>--> Cambio mesa </span>
                                    </a>
                                </div>
                                <?php
                                $reimpresionComanda = model('configuracionPedidoModel')->select('reimpresion_meseros')->first();

                                //mostrarBono = model('configuracionPedidoModel')->select('mostrar_boton_imprimir_bono')->first();
                                ?>

                                <?php if ($reimpresionComanda['reimpresion_meseros'] == 't'): ?>
                                    <div class="col-md-3">
                                        <div class="btn-group w-100 d-flex" role="group">
                                            <a href="#" class="btn btn-outline-purple flex-fill" onclick="imprimir_comanda()" title="Imprimir comanda">
                                                <!-- Ícono SVG -->
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                                                    stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                                    <rect x="9" y="3" width="6" height="4" rx="2" />
                                                    <line x1="9" y1="12" x2="9.01" y2="12" />
                                                    <line x1="13" y1="12" x2="15" y2="12" />
                                                    <line x1="9" y1="16" x2="9.01" y2="16" />
                                                    <line x1="13" y1="16" x2="15" y2="16" />
                                                </svg>
                                            </a>
                                            <a href="#" class="btn btn-outline-secondary flex-fill" onclick="reimprimir_comanda()" title="Reimprimir comanda">
                                                <!-- Ícono SVG -->
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                                                    stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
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
                                <?php if ($reimpresionComanda['reimpresion_meseros'] == 'f'): ?>
                                    <div class="col-md-3">
                                        <a href="#" class="btn btn-outline-purple w-100" onclick="imprimir_comanda()">
                                            Comanda
                                        </a>
                                    </div>
                                <?php endif ?>


                                <div class="col-md col-sm col-6">
                                    <a href="#" class="btn btn-outline-red w-100" onclick="eliminar_pedido()">
                                        <span class="mobile-hidden">Eliminar pedido</span>
                                        <span class="mobile-visible"><!-- Download SVG icon from http://tabler-icons.io/i/trash 
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <line x1="4" y1="7" x2="20" y2="7" />
                                                <line x1="10" y1="11" x2="10" y2="17" />
                                                <line x1="14" y1="11" x2="14" y2="17" />
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                            </svg> --> Eliminar pedido </span>
                                    </a>
                                </div>
                                <div class="col-sm-3 d-md-none d-sm-block col-6">

                                    <button class="btn btn-outline-azure w-100" type="button" id="valor_pedido" onclick="valores_pedido()">
                                        $ 0
                                    </button>
                                </div>



                            </div>
                            <br>
                            <p>Software DFpyme</p>
                        </div>

                    </div>
                </div>



                <!--valor Pedido-->
                <div class="col-12 d-sm-none d-md-block col-md-4 col-xl-4 d-none ">

                    <div class="card " style="height: calc(20rem + 10px)">
                        <div class="card-header border-1" style="margin-bottom: -10px; padding-bottom: 0;">
                            <div class="card-title">
                                <div class="row align-items-start">
                                    <div class="col">
                                        <p id="pedido_mesa">Valor pedido </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body ">

                            <form>
                                <div class="row mb-3">

                                    <div class="col-sm-12">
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

                                            <?php
                                            $propina =  model('configuracionPedidoModel')->select('propina_auto')->first();
                                            $propinaManual =  model('configuracionPedidoModel')->select('propina_manual')->first();
                                            ?>

                                            <?php if ($propina['propina_auto'] == 't'): ?>

                                                <a href="#" class="btn btn-outline-green col-sm-4"
                                                    onclick="calculo_propina()"
                                                    title="Propina"
                                                    style="width:100px;"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-placement="bottom">

                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <circle cx="12" cy="12" r="9" />
                                                        <line x1="9" y1="9" x2="9.01" y2="9" />
                                                        <line x1="15" y1="9" x2="15.01" y2="9" />
                                                        <path d="M8 13a4 4 0 1 0 8 0" />
                                                    </svg>
                                                </a>

                                                <input type="text" aria-label="Last name" class="form-control w-1" style="width: 50px;" value=0 onkeyup="calcular_propina(this.value)" id="propina_pesos" placeholder="%">

                                            <?php else: ?>

                                                <button type="button"
                                                    class="btn btn-outline-secondary col-sm-4"
                                                    style="width:100px;"
                                                    disabled
                                                    title="La propina automática está deshabilitada">

                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <circle cx="12" cy="12" r="9" />
                                                        <line x1="9" y1="9" x2="9.01" y2="9" />
                                                        <line x1="15" y1="9" x2="15.01" y2="9" />
                                                        <path d="M8 13a4 4 0 1 0 8 0" />
                                                    </svg>
                                                </button>




                                                <input type="text" aria-label="Last name" class="form-control w-1" style="width: 50px;" value=0 disabled id="propina_pesos" placeholder="%">
                                            <?php endif; ?>

                                            <?php if ($propinaManual['propina_manual'] == 't'): ?>
                                                <input type="text" aria-label="Last name" class="form-control" style="width: 50px;" id="propina_del_pedido" name="propina_del_pedido" onkeyup="total_pedido(this.value)" value=0 placeholder="$">
                                            <?php else: ?>
                                                <input type="text" aria-label="Last name" class="form-control" style="width: 50px;" id="propina_del_pedido" name="propina_del_pedido" disabled value=0 placeholder="$">
                                            <?php endif; ?>

                                            <a href="#" class="btn btn-outline-warning text-center" onclick="borradoPropinaMovil()" style="width: 1px;" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Eliminar propina" data-bs-original-title="Eliminar propina"> <!-- Download SVG icon from http://tabler-icons.io/i/mood-happy -->
                                                <!-- Download SVG icon from http://tabler-icons.io/i/trash -->&nbsp;&nbsp;
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-center" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <line x1="4" y1="7" x2="20" y2="7"></line>
                                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
                                                </svg></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">

                                    <?php $configuracionImpresionOrden = model('configuracionPedidoModel')->select('preguntar_impresora_prefactura')->first();  ?>

                                    <input
                                        type="text"
                                        value="<?php echo $configuracionImpresionOrden['preguntar_impresora_prefactura'] ?>"
                                        id="configuracionOrden"
                                        hidden>

                                    <div class="col-sm-12">
                                        <a href="#" class="btn btn-outline-azure w-100 h2" id="val_pedido" onclick="prefactura()" title="Imprimir prefactura" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            $ 0
                                        </a>

                                    </div>
                                </div>

                            </form>

                        </div>

                    </div>
                </div>


                <!--partida-->
            </div>
        </div>









        <!-- Gestion pedido  -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasRightLabel">Valor pedido </h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
            </div>
            <div class="offcanvas-body">
                <!-- Contenido del offcanvas -->
                <div class="car " style="height: calc(20rem + 10px)">
                    <div class="card-heade border-1" style="margin-bottom: -10px; padding-bottom: 0;">
                        <div class="card-title">
                            <div class="row align-items-start">
                                <div class="col">

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body ">

                        <form>
                            <div class="row mb-3">
                                <label for="inputEmail3" class="col-sm-4 col-form-label">Subtotal</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="subtotal_movil" disabled="">
                                </div>
                            </div>

                            <div class="row mb-2 gy-2">
                                <div class="col-sm-12">
                                    <div class="input-group">



                                        <?php if ($propina['propina_auto'] == 't'): ?>

                                            <a href="#"
                                                class="btn btn-outline-green col-sm-4"
                                                onclick="calculo_propina_movil(); return false;"
                                                title="Propina"
                                                style="width:100px;"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="bottom">

                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                                                    stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <circle cx="12" cy="12" r="9" />
                                                    <line x1="9" y1="9" x2="9.01" y2="9" />
                                                    <line x1="15" y1="9" x2="15.01" y2="9" />
                                                    <path d="M8 13a4 4 0 1 0 8 0m0 0h-8" />
                                                </svg>

                                            </a>

                                            <input type="text" aria-label="Last name" class="form-control w-1" style="width: 50px;" value=0 onkeyup="calcularPropina(this.value)" id="propina_pesos" placeholder="%">

                                        <?php else: ?>

                                            <button
                                                type="button"
                                                class="btn btn-outline-secondary col-sm-4"
                                                style="width:100px;"
                                                title="La propina automática está deshabilitada"
                                                disabled>

                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                                                    stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <circle cx="12" cy="12" r="9" />
                                                    <line x1="9" y1="9" x2="9.01" y2="9" />
                                                    <line x1="15" y1="9" x2="15.01" y2="9" />
                                                    <path d="M8 13a4 4 0 1 0 8 0m0 0h-8" />
                                                </svg>

                                            </button>

                                            <input type="text" aria-label="Last name" class="form-control w-1" style="width: 50px;" value=0 disabled id="propina_pesos" placeholder="%">

                                        <?php endif; ?>


                                        <input
                                            type="text"
                                            class="form-control"
                                            style="width: 50px;"
                                            id="propina_movil"
                                            name="propina_movil"
                                            value="0"
                                            placeholder="$"
                                            <?= ($propinaManual['propina_manual'] == 't')
                                                ? 'onkeyup="propinaMovil(this.value)"'
                                                : 'disabled'; ?>>

                                        <a href="#" class="btn btn-outline-warning text-center" onclick="borrarPropinaMovil()" style="width: 1px;" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Eliminar propina" data-bs-original-title="Eliminar propina"> <!-- Download SVG icon from http://tabler-icons.io/i/mood-happy -->
                                            <!-- Download SVG icon from http://tabler-icons.io/i/trash -->&nbsp;&nbsp;
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-center" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <line x1="4" y1="7" x2="20" y2="7"></line>
                                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                                <line x1="14" y1="11" x2="14" y2="17"></line>
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
                                            </svg></a>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputPassword3" class="col-sm-4 col-form-label  h2">Prefactura </label>
                                <div class="col-sm-8">
                                    <a href="#" class="btn btn-outline-azure w-100 h2" id="total_movil" onclick="prefactura()" title="Pagar" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                        $ 0
                                    </a>

                                </div>
                            </div>

                        </form>

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>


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

<!-- <script>
    function borradoPropinaMovil(){

        document.getElementById('propina_del_pedido').value=0

    }
</script> -->

<script src="<?= base_url('Assets/script_js/nuevo_desarrollo/guardarImpresora.js') ?>"></script>

<script>
    function actualizar_mesas_pedido() {

        let url = document.getElementById("url").value;

        $.ajax({

            url: url + "/reportes/actualizacion_estado_mesas",
            type: "GET",

            success: function(resultado) {

                resultado = JSON.parse(resultado);

                if (resultado.resultado == 1) {

                    resultado.mesas.forEach(function(mesa) {

                        let color = '';
                        let imagen = '';
                        let accion = '';
                        let contenidoExtra = '';

                        if (mesa.ocupada == true) {

                            let total =
                                parseFloat(mesa.valor_total || 0) +
                                parseFloat(mesa.propina || 0);

                            let totalFormateado = total.toLocaleString('es-CO', {
                                style: 'currency',
                                currency: 'COP',
                                minimumFractionDigits: 0
                            });

                            let textoBase =
                                mesa.nota_pedido === 't' ?
                                (mesa.nota || '') :
                                (mesa.nombresusuario_sistema || '');

                            let textoMostrado =
                                textoBase.length > 10 ?
                                textoBase.substring(0, 10) + '...' :
                                textoBase;

                            color = 'bg-red-lt';
                            imagen = 'ocupada.png';
                            accion = `pedido_mesa('${mesa.id}','${mesa.nombre}')`;

                            contenidoExtra = `
                            <div class="text-center">
                                <strong style="font-size:12px;">
                                    ${totalFormateado}
                                </strong>
                            </div>

                            <div class="text-center">
                                <strong style="
                                    font-size:12px;
                                    height:1em;
                                    overflow:hidden;">
                                    ${textoMostrado}
                                </strong>
                            </div>
                        `;

                        } else {

                            color = 'bg-green-lt';
                            imagen = 'libre.png';
                            accion = `pedido('${mesa.id}','${mesa.nombre}')`;
                        }

                        let html = `
                    <div id="mesa${mesa.id}"
                        class="cursor-pointer card card_mesas text-white ${color}"
                        onclick="${accion}"
                        style="height:auto;">

                        <div class="row">

                            <div class="col-3">
                                <span class="avatar">
                                    <img src="${url}/Assets/img/${imagen}"
                                        width="110"
                                        height="32"
                                        alt="${mesa.nombre}"
                                        class="navbar-brand-image">
                                </span>
                            </div>

                            <div class="col">

                                <div class="text-center">
                                    <strong style="font-size:12px;">
                                        ${mesa.nombre}
                                    </strong>
                                </div>

                                ${contenidoExtra}

                            </div>

                        </div>

                    </div>
                    `;

                        let contenedor = document.getElementById(
                            'UpdateMesa' + mesa.id
                        );

                        if (contenedor) {
                            contenedor.innerHTML = html;
                        }

                    });
                }
            },

            error: function(error) {
                console.log(error);
            }

        });
    }

    // Cada 5 segundos
    setInterval(actualizar_mesas_pedido, 5000);
</script>



<script>
    function calcularPropina(propina) {

        var criterio_propina = document.getElementById("criterio_propina_final").value;
        var subtotal = document.getElementById("subtotal_pedido").value;
        var subtotalLimpio = subtotal.replace(/\$|\.+/g, "");

        temp_propina = 0;

        if (propina === "") {
            temp_propina = 0;
        } else {
            temp_propina = propina
        }



        if (criterio_propina == 1) {

            if (temp_propina >= 0 && temp_propina < 100) {
                let porcentaje = parseInt(temp_propina) / 100
                valor_propina = subtotalLimpio * porcentaje
                var propinaFormateada = valor_propina.toLocaleString('es-ES');

                total = parseInt(valor_propina) + parseInt(subtotalLimpio)

                $('#propina_del_pedido').val(propinaFormateada)
                $('#total_propina').val(propinaFormateada)

                if (total >= 0) {
                    $('#valor_pedido').html(total.toLocaleString('es-ES'))
                }

            }

            calcular_propina_movil(valor_propina)


        }


        if (criterio_propina == 2) {

            const propina_en_pesos = document.querySelector("#propina_pesos");

            function formatNumber(n) {
                // Elimina cualquier carácter que no sea un número
                n = n.replace(/\D/g, "");
                // Formatea el número
                return n === "" ? n : parseFloat(n).toLocaleString('es-CO');
            }

            propina_en_pesos.addEventListener("input", (e) => {
                const element = e.target;
                const value = element.value;
                element.value = formatNumber(value);
            });

            var propina_pesos = document.getElementById("propina_pesos").value;
            var propina_pesos_limpio = subtotal.replace(/\$|\.+/g, "");

            total = parseInt(propina_pesos_limpio) + parseInt(subtotalLimpio)

            actualizar_propina(propina_pesos_limpio)
            //$('#propina_del_pedido').val(propinaFormateada)
            $('#valor_pedido').html(total.toLocaleString('es-ES'))

        }




    }
</script>

<script>
    function calcular_propina_movil(valor_propina) {

        var url = document.getElementById("url").value;
        let id_mesa = document.getElementById("id_mesa_pedido").value;

        $.ajax({
            data: {
                id_mesa,
                valor_propina
            },
            url: url + "/" + "eventos/actualizar_propina",
            type: "POST",
            success: function(resultado) {
                var resultado = JSON.parse(resultado);
                if (resultado.resultado == 1) {

                    //$('#val_pedido').innerHTML = resultado.total

                    document.getElementById('total_movil').innerHTML = resultado.total
                    document.getElementById('propina_movil').value = resultado.propina

                    sweet_alert_start('success', 'Propina actualizada  ');


                }
            },
        });

    }
</script>

<script>
    function borradoPropinaMovil() {
        var url = document.getElementById("url").value;
        let id_mesa = document.getElementById("id_mesa_pedido").value;
        let criterio_propina = document.getElementById("criterio_propina_final").value;

        if (criterio_propina == 1) {
            $.ajax({
                data: {
                    id_mesa,
                },
                url: url + "/" + "eventos/borrar_propina",
                type: "POST",
                success: function(resultado) {
                    var resultado = JSON.parse(resultado);
                    if (resultado.resultado == 1) {

                        $('#propina_pesos').val(0)
                        $('#propina_del_pedido').val(0)
                        $('#propina_pesos_final').val(0)
                        $('#total_propina').val(0)
                        $('#valor_total_a_pagar').val(resultado.total_sin_formato)
                        //$('#efectivo').val(resultado.total)
                        $('#total_pedido').html("Valor pago: " + resultado.total)
                        $('#valor_pedido').html('$' + resultado.total)

                        document.getElementById('propina_del_pedido').value = 0

                        sweet_alert_start('success', 'Propina borrada  ');


                    }
                },
            });
        }

        if (criterio_propina == 0) {

            $.ajax({
                data: {
                    id_mesa,
                },
                url: url + "/" + "eventos/borrar_propina_parcial",
                type: "POST",
                success: function(resultado) {
                    var resultado = JSON.parse(resultado);
                    if (resultado.resultado == 1) {

                        $('#propina_pesos').val(0)
                        $('#propina_del_pedido').val(0)
                        $('#propina_pesos_final').val(0)
                        $('#total_propina').val(0)

                        $('#efectivo').val(resultado.total)
                        $('#total_pedido').html("Valor pago: " + resultado.total)
                        $('#valor_pedido').html('$' + resultado.total)
                        $('#valor_total_a_pagar').val(resultado.total_pedido)


                        sweet_alert_start('success', 'Propina borrada  ');


                    }
                },
            });

        }

    }
</script>


<script>
    const propinaMoviles = document.querySelector("#propina_movil");

    function formatNumber(n) {
        // Elimina cualquier carácter que no sea un número
        n = n.replace(/\D/g, "");
        // Formatea el número
        return n === "" ? n : parseFloat(n).toLocaleString('es-CO');
    }

    propinaMoviles.addEventListener("input", (e) => {
        const element = e.target;
        const value = element.value;
        element.value = formatNumber(value);
    });
</script>


<script>
    function validarInputYAbrirOffcanvas() {
        var inputValue = document.getElementById("id_mesa_pedido").value;

        if (inputValue.trim() !== "") {
            // El input tiene un valor válido, entonces abre el offcanvas
            var offcanvas = new bootstrap.Offcanvas(document.getElementById("offcanvasExample"));
            offcanvas.show();
        } else {
            // El input no tiene un valor válido, puedes mostrar un mensaje de error o realizar alguna otra acción
            sweet_alert('warning', 'No hay mesa seleccionada')
        }
    }
</script>



<script>
    function valores_pedido() {
        var url = document.getElementById("url").value;
        let id_mesa = document.getElementById("id_mesa_pedido").value;


        // $('#offcanvasRight').modal('hide');

        if (id_mesa == "") {
            sweet_alert('warning', 'No hay mesa seleccionada')
        } else if (id_mesa != "") {

            $.ajax({
                data: {
                    id_mesa
                },
                url: url + "/" + "eventos/valor",
                type: "POST",
                success: function(resultado) {
                    var resultado = JSON.parse(resultado);
                    if (resultado.resultado == 1) {

                        $('#offcanvasRight').offcanvas('show');
                        $('#propina_movil').val(resultado.propina)
                        $('#subtotal_movil').val(resultado.sub_total)
                        $('#total_movil').html(resultado.total)
                        /*  $('#canva_producto').html(resultado.productos)

                         var categoria = document.getElementById("productos_categoria");
                         categoria.style.display = "none";

                         var productos = document.getElementById("canva_producto");
                         productos.style.display = "block"; */


                    }
                },
            });
        }
    }
</script>





<?= $this->endSection('content') ?>