
<style>
    .reporte-cierre {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12px;
        color: #343a40;
        background: #fff;
    }

    .reporte-cierre .encabezado {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 18px;
    }

    .reporte-cierre .encabezado td {
        border: none;
        padding: 3px 5px;
        vertical-align: top;
    }

    .reporte-cierre .empresa {
        font-size: 15px;
        font-weight: bold;
        color: #212529;
    }

    .reporte-cierre .titulo-reporte {
        text-align: right;
        font-size: 16px;
        font-weight: bold;
    }

    .reporte-cierre .datos-generales {
        color: #555;
        font-size: 11px;
    }

    .reporte-cierre .seccion {
        margin-top: 20px;
        page-break-inside: avoid;
    }

    .reporte-cierre .seccion-titulo {
        font-size: 12px;
        font-weight: bold;
        color: #343a40;
        padding: 8px 10px;
        margin-bottom: 0;
        background: #edf0f2;
        border-left: 4px solid #495057;
        letter-spacing: .3px;
    }

    .reporte-cierre table.detalle {
        width: 100%;
        border-collapse: collapse;
        margin: 0 0 12px;
    }

    .reporte-cierre table.detalle th {
        background: #f7f8fa;
        color: #495057;
        font-weight: bold;
        font-size: 11px;
        text-align: left;
        padding: 8px;
        border-bottom: 1px solid #ced4da;
    }

    .reporte-cierre table.detalle td {
        padding: 7px 8px;
        border-bottom: 1px solid #e9ecef;
        font-size: 11px;
    }

    .reporte-cierre .text-end {
        text-align: right !important;
    }

    .reporte-cierre .text-center {
        text-align: center !important;
    }

    .reporte-cierre .terceros {
        border: 1px solid #d8e2ea;
        border-radius: 5px;
        overflow: hidden;
        margin-bottom: 15px;
    }

    .reporte-cierre .terceros .seccion-titulo {
        background: #eaf1f7;
        border-left-color: #47718f;
        color: #29465c;
    }

    .reporte-cierre .terceros table.detalle {
        margin-bottom: 0;
    }

    .reporte-cierre .terceros .total-terceros td {
        background: #f1f5f8;
        font-weight: bold;
        border-top: 1px solid #ced4da;
    }

    .reporte-cierre .valor-destacado {
        font-size: 13px;
        font-weight: bold;
        color: #29465c;
    }

    .reporte-cierre .forma-pago {
        display: flex;
        justify-content: space-between;
        padding: 7px 9px;
        border-bottom: 1px solid #e9ecef;
    }

    .reporte-cierre .total-formas {
        display: flex;
        justify-content: space-between;
        padding: 10px;
        margin-top: 8px;
        background: #edf0f2;
        font-weight: bold;
        border-top: 1px solid #ced4da;
    }

    @media print {
        .reporte-cierre {
            font-size: 11px;
        }

        .reporte-cierre .seccion {
            page-break-inside: avoid;
        }
    }
</style>

<div class="card container reporte-cierre">
    <div class="card-body">

        <!-- ENCABEZADO -->
        <table class="encabezado">
            <tbody>
                <tr>
                    <td width="65%">
                        <div class="empresa">
                            <?php echo $nombre_comercial ?>
                        </div>

                        <div class="datos-generales">
                            <?php echo $nombre_juridico ?><br>
                            NIT: <?php echo $nit ?><br>
                            <?php echo $nombre_regimen ?><br>
                            <?php echo $direccion . " " . $nombre_ciudad . " " . $nombre_departamento ?>
                        </div>
                    </td>

                    <td width="35%" class="titulo-reporte">
                        <?php echo $titulo ?><br>

                        <span class="datos-generales">
                            N°: <?php echo $consecutivo ?><br>
                            Caja N° 1<br>
                            Fecha: <?php echo $fecha; ?>
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- REGISTROS: CONSERVAR PRESENTACIÓN ORIGINAL -->
        <table class="table table-borderless" style="margin: 10px 0;">
            <tbody>
                <tr>
                    <th style="text-align:left; font-weight:bold; border:none;">
                        Registro inicial: <?php echo $registro_inicial ?>
                    </th>

                    <td style="border:none;"></td>

                    <th style="text-align:left; font-weight:bold; border:none;">
                        Registro final: <?php echo $registro_final ?>
                    </th>

                    <td style="border:none;"></td>

                    <th style="text-align:left; font-weight:bold; border:none;">
                        Total registros: <?php echo $total_registros ?>
                    </th>

                    <td style="border:none;"></td>
                </tr>
            </tbody>
        </table>

        <hr>

        <!-- TOTALES IVA -->
        <div class="seccion">
            <p class="seccion-titulo">TOTALES POR TARIFA IVA</p>

            <table class="detalle">
                <thead>
                    <tr>
                        <th>Tarifa</th>
                        <th class="text-end">Base gravable</th>
                        <th class="text-end">Valor IVA</th>
                        <th class="text-end">Valor total</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($iva as $detalle) { ?>
                        <tr>
                            <td><?php echo $detalle['tarifa_iva'] ?>%</td>

                            <td class="text-end">
                                <?php echo "$" . number_format($detalle['base'], 0, ",", ".") ?>
                            </td>

                            <td class="text-end">
                                <?php echo "$" . number_format($detalle['total_iva'], 0, ",", ".") ?>
                            </td>

                            <td class="text-end">
                                <?php echo "$" . number_format($detalle['valor_venta'], 0, ",", ".") ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- IMPUESTO AL CONSUMO -->
        <div class="seccion">
            <p class="seccion-titulo">IMPUESTO AL CONSUMO</p>

            <table class="detalle">
                <thead>
                    <tr>
                        <th>Tarifa</th>
                        <th class="text-end">Base gravable</th>
                        <th class="text-end">Valor ICO</th>
                        <th class="text-end">Valor total</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($ico as $detalle) { ?>
                        <tr>
                            <td><?php echo $detalle['tarifa_ico'] ?>%</td>

                            <td class="text-end">
                                <?php echo "$" . number_format($detalle['base'], 0, ",", ".") ?>
                            </td>

                            <td class="text-end">
                                <?php echo "$" . number_format($detalle['total_ico'], 0, ",", ".") ?>
                            </td>

                            <td class="text-end">
                                <?php echo "$" . number_format($detalle['valor_venta'], 0, ",", ".") ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- DETALLE DE VENTAS -->
        <div class="seccion">
            <p class="seccion-titulo">DETALLE DE VENTAS</p>

            <table class="detalle">
                <thead>
                    <tr>
                        <th>Ventas contado</th>
                        <th class="text-end">Ventas crédito</th>
                        <th class="text-end">Total ventas</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>
                            <?php echo "$" . number_format($vantas_contado, 0, ",", ".") ?>
                        </td>

                        <td class="text-end">$0</td>

                        <td class="text-end valor-destacado">
                            <?php echo "$" . number_format($vantas_contado, 0, ",", ".") ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- INGRESOS PARA TERCEROS -->
        <div class="seccion terceros">
            <p class="seccion-titulo">INGRESOS PARA TERCEROS</p>

            <table class="detalle">
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th class="text-end">Valor</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>
                            <strong>Propinas</strong><br>
                            <small>
                                Valores recaudados para terceros, no corresponden a ventas propias.
                            </small>
                        </td>

                        <td class="text-end valor-destacado">
                            <?php echo "$" . number_format($propinas, 0, ",", ".") ?>
                        </td>
                    </tr>

                    <tr class="total-terceros">
                        <td>TOTAL INGRESOS PARA TERCEROS</td>

                        <td class="text-end valor-destacado">
                            <?php echo "$" . number_format($propinas, 0, ",", ".") ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- IVA EN DEVOLUCIONES -->
        <div class="seccion">
            <p class="seccion-titulo">IVA EN DEVOLUCIONES</p>

            <table class="detalle">
                <thead>
                    <tr>
                        <th>Número de factura</th>
                        <th class="text-center">Tarifa</th>
                        <th class="text-end">Base</th>
                        <th class="text-end">Impuesto</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($iva_devolucion)): ?>

                        <?php foreach ($iva_devolucion as $item): ?>
                            <tr>
                                <td>Factura General</td>

                                <td class="text-center">
                                    <?php echo $item['tarifa']; ?>%
                                </td>

                                <td class="text-end">
                                    <?php echo "$" . number_format($item['base'], 0, ",", "."); ?>
                                </td>

                                <td class="text-end">
                                    <?php echo "$" . number_format($item['impuesto'], 0, ",", "."); ?>
                                </td>

                                <td class="text-end">
                                    <?php echo "$" . number_format($item['total'], 0, ",", "."); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td>Factura General</td>
                            <td class="text-center">0%</td>
                            <td class="text-end">$0</td>
                            <td class="text-end">$0</td>
                            <td class="text-end">$0</td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- IMPUESTO AL CONSUMO EN DEVOLUCIONES -->
        <div class="seccion">
            <p class="seccion-titulo">
                IMPUESTO AL CONSUMO EN DEVOLUCIONES
            </p>

            <table class="detalle">
                <thead>
                    <tr>
                        <th>Número de factura</th>
                        <th class="text-center">Tarifa</th>
                        <th class="text-end">Base</th>
                        <th class="text-end">Impuesto</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($ico_devolucion)): ?>

                        <?php foreach ($ico_devolucion as $detalleIco): ?>
                            <tr>
                                <td>Factura General</td>

                                <td class="text-center">
                                    <?php echo $detalleIco['tarifa'] ?>%
                                </td>

                                <td class="text-end">
                                    <?php echo "$" . number_format($detalleIco['base'], 0, ",", ".") ?>
                                </td>

                                <td class="text-end">
                                    <?php echo "$" . number_format($detalleIco['impuesto'], 0, ",", ".") ?>
                                </td>

                                <td class="text-end">
                                    <?php echo "$" . number_format($detalleIco['total'], 0, ",", ".") ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td>Factura General</td>
                            <td class="text-center">0%</td>
                            <td class="text-end">$0</td>
                            <td class="text-end">$0</td>
                            <td class="text-end">$0</td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- FORMAS DE PAGO -->
        <div class="seccion">
            <p class="seccion-titulo">FORMAS DE PAGO</p>

            <?php foreach ($pago as $keyPago) {

                $nombre_comercial = model('medioPagoModel')
                    ->getNombre($keyPago['medio_pago']);

                $total = model('medioPagoModel')
                    ->getTotal($keyPago['medio_pago'], $id_apertura);

            ?>

                <div class="forma-pago">
                    <span>
                        <?php echo $nombre_comercial[0]['nombre_comercial']; ?>
                    </span>

                    <strong>
                        <?php echo "$ " . number_format($total[0]['total'], 0, ",", "."); ?>
                    </strong>
                </div>

            <?php } ?>

            <?php
            $totalFormasPago = model('medioPagoModel')
                ->getTotalFormas($id_apertura);
            ?>

            <div class="total-formas">
                <span>TOTAL FORMAS DE PAGO</span>

                <span>
                    <?php echo "$ " . number_format($totalFormasPago[0]['total'], 0, ",", ".") ?>
                </span>
            </div>
        </div>

    </div>
</div>
