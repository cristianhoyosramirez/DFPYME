<?= $this->extend('template/template') ?>
<?= $this->section('title') ?>
LISTADO DE IMPRESORAS
<?= $this->endSection('title') ?>
<?= $this->section('content') ?>
<!--Sart row-->
<div class="container">
    <div class="row text-center align-items-center flex-row-reverse">
        <div class="col-lg-auto ms-lg-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Salones</a></li>
                    <li class="breadcrumb-item"><a href="#">Mesas</a></li>
                    <li class="breadcrumb-item"><a href="#">Usuarios</a></li>
                    <li class="breadcrumb-item"><a href="#">Empresa</a></li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<br>
<div class="container">
    <div class="row text-center align-items-center flex-row-reverse">
        <div class="col-lg-auto ms-lg-auto">
            <a href="<?php echo base_url('impresora/datos_iniciales'); ?>" class="btn btn-warning btn-pill w-100">Agregar impresora</a>
        </div>
        <div class="col-lg-auto ms-lg-auto">
            <p class="text-primary h3">Impresoras </p>
        </div>
        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
            <a class="nav-link"><img style="cursor:pointer;" src="<?php echo base_url(); ?>/Assets/img/atras.png" width="20" height="20" onClick="history.go(-1);" title="Sección anterior"></a>
        </div>
    </div>
</div>
<br>
<div class="container">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <!-- Configuración del ancho de papel -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                    <div>
                        <h3 class="mb-1 fw-bold">
                            <i class="bi bi-printer me-1"></i>
                            Impresoras configuradas
                        </h3>
                        <small class="text-muted">
                            Selecciona el ancho de papel para la impresión de comprobantes.
                        </small>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <label for="ancho_papel" class="form-label mb-0 fw-semibold">
                            Ancho de papel
                        </label>
                        <?php
                        $ancho_papel = model('configuracionPedidoModel')
                            ->select('ancho_papel')
                            ->first()['ancho_papel'] ?? 48;
                        ?>

                        <select
                            class="form-select"
                            name="ancho_papel"
                            id="ancho_papel"
                            style="width: 170px;"
                            onchange="ancho_papel(this.value)">

                            <option value="42" <?= (int) $ancho_papel === 42 ? 'selected' : '' ?>>
                                42 caracteres
                            </option>

                            <option value="48" <?= (int) $ancho_papel === 48 ? 'selected' : '' ?>>
                                48 caracteres
                            </option>

                        </select>
                    </div>

                </div>

                <div class="table-responsive">
                    <table id="example" class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <td>CÓDIGO IMPRESORA</th>
                                <td>NOMBRE IMPRESORA</th>
                                <td class="text-center">ACCIONES</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($impresoras as $detalle) { ?>
                                <tr id="impresora<?= $detalle['id'] ?>">
                                    <td><?= $detalle['id'] ?></td>

                                    <td><?= esc($detalle['nombre']) ?></td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">

                                            <form action="<?= base_url('impresora/editar') ?>"
                                                method="POST" class="m-0">

                                                <input type="hidden"
                                                    name="id_impresora"
                                                    value="<?= $detalle['id'] ?>">

                                                <button type="submit"
                                                    class="btn btn-outline-success ">
                                                    <i class="bi bi-pencil-square me-1"></i>
                                                    Editar
                                                </button>
                                            </form>

                                            <form action="<?= base_url('impresora/eliminar') ?>"
                                                method="POST" class="m-0">

                                                <input type="hidden"
                                                    name="id_impresora"
                                                    value="<?= $detalle['id'] ?>">

                                                <button type="submit"
                                                    class="btn btn-outline-danger ">
                                                    <i class="bi bi-trash me-1"></i>
                                                    Eliminar
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
</div>

<input type="text" value="<?php echo base_url() ?>" id="url" hidden>

<script>
    async function ancho_papel(valor) {

        try {

            const respuesta = await fetch(document.getElementById('url').value + '/impresora/actualizar_ancho_papel', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    ancho_papel: valor
                })
            });

            const resultado = await respuesta.json();

            if (!respuesta.ok || !resultado.success) {
                throw new Error(resultado.message || 'No fue posible actualizar el ancho de papel.');
            }

            Swal.fire({
                icon: 'success',
                title: 'Configuración actualizada',
                text: 'El ancho de papel se guardó correctamente.',
                timer: 1800,
                showConfirmButton: false
            });

        } catch (error) {

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message
            });

        }
    }
</script>


<script src="<?php echo base_url(); ?>/Assets/plugin/sweet-alert2/sweetalert2@11.js"></script>
<?php if (session()->getFlashdata('mensaje')): ?>
    <script>
        Swal.fire({
            icon: '<?= session()->getFlashdata('iconoMensaje') ?>',
            text: '<?= session()->getFlashdata('mensaje') ?>',
            confirmButtonText: 'Aceptar'
        });
    </script>
<?php endif; ?>
<?= $this->endSection('content') ?>
<!-- end row -->