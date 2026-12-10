<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title><?= $this->renderSection('title') ?>&nbsp;-&nbsp;DF PYME</title>
    <!-- CSS files -->
    <link href="<?= base_url() ?>/Assets/css/tabler.min.css" rel="stylesheet" />
    <!-- Select 2 -->
    <link href="<?php echo base_url(); ?>/Assets/plugin/select2/select2.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>/Assets/plugin/select2/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <!-- Data tables -->
    <link href="<?= base_url() ?>/Assets/plugin/data_tables/bootstrap.min.css" />
    <link href="<?= base_url() ?>/Assets/plugin/data_tables/dataTables.bootstrap5.min.css" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo base_url(); ?>/Assets/img/favicon.png">
    <!-- Jquery-ui -->
    <link href="<?php echo base_url() ?>/Assets/plugin/jquery-ui/jquery-ui.css" rel="stylesheet">

    <!-- Data tables -->
    <link href="<?= base_url() ?>/Assets/plugin/data_tables/bootstrap.min.css" />
    <link href="<?= base_url() ?>/Assets/plugin/data_tables/dataTables.bootstrap5.min.css" />
</head>
<?php $session = session(); ?>

<body>
    <div class="wrapper">
        <?= $this->include('layout/header_mesas') ?>


        <div class="page-wrapper">
            <div class="container-xl">
            </div>
            <div class="page-body">
                <?= $this->renderSection('content') ?>
                <?= $this->include('pedidos/modal_trasmision_electronica') ?>
                <?= $this->include('modal_abono_factura/modal_detalle_factura') ?>
                <?= $this->include('ventanas_modal_duplicado_factura/detalle_factura') ?>
                <?= $this->include('modal_abono_factura/abono') ?>




            </div>
            <?= $this->include('layout/footer') ?>
        </div>
        <!-- Libs JS -->
        <!-- Tabler Core -->
        <script src="<?= base_url() ?>/Assets/js/tabler.min.js"></script>
        <!-- J QUERY -->
        <script src="<?= base_url() ?>/Assets/js/jquery-3.5.1.js"></script>
        <!-- Sweet alert -->
        <script src="<?php echo base_url(); ?>/Assets/plugin/sweet-alert2/sweetalert2@11.js"></script>

        <!-- jQuery-ui -->
        <script src="<?php echo base_url() ?>/Assets/plugin/jquery-ui/jquery-ui.js"></script>



        <!--select2 -->
        <script src="<?php echo base_url(); ?>/Assets/plugin/select2/select2.min.js"></script>

        <script src="<?= base_url() ?>/Assets/script_js/nuevo_desarrollo/nueva_factura.js"></script>
        <script src="<?= base_url() ?>/Assets/script_js/nuevo_desarrollo/detalle_f_e.js"></script>
        <script src="<?= base_url() ?>/Assets/script_js/nuevo_desarrollo/sweet_alert_start.js"></script>
        <script src="<?= base_url() ?>/Assets/script_js/nuevo_desarrollo/sweet_alert_centrado.js"></script>
        <script src="<?= base_url() ?>/Assets/script_js/duplicado_factura/imprimir_duplicado_factura.js"></script>
        <script src="<?= base_url() ?>/Assets/script_js/duplicado_factura/detalle_factura.js"></script>
        <script src="<?= base_url() ?>/Assets/script_js/nuevo_desarrollo/saltar_factura_pos.js"></script>


        <!-- Data tables -->
        <script src="<?= base_url() ?>/Assets/plugin/data_tables/jquery.dataTables.min.js"></script>
        <script src="<?= base_url() ?>/Assets/plugin/data_tables/dataTables.bootstrap5.min.js"></script>


        <script>
            let tabla;

            function cargarTabla() {

                // 🔥 Si ya existe, destruir correctamente
                if ($.fn.DataTable.isDataTable('#consulta_compras')) {
                    $('#consulta_compras').DataTable().destroy();
                }

                tabla = $('#consulta_compras').DataTable({
                    serverSide: true,
                    processing: true,
                    searching: true,
                    order: [
                        [0, 'desc']
                    ],

                    language: {
                        emptyTable: "No hay datos",
                        info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                        infoEmpty: "Mostrando 0 a 0 de 0 registros",
                        lengthMenu: "Mostrar _MENU_ registros",
                        loadingRecords: "Cargando...",
                        processing: "Procesando...",
                        search: "Buscar",
                        zeroRecords: "No se encontraron coincidencias",
                        paginate: {
                            next: "Próximo",
                            previous: "Anterior"
                        }
                    },

                    ajax: {
                        url: '<?= base_url() ?>/eventos/consultar_compras',
                        type: "POST",

                        // 🔥 CLAVE: mantener estructura DataTables + tus filtros
                        data: function(d) {
                            d.fecha_inicio = $('#fecha_inicial').val();
                            d.fecha_fin = $('#fecha_final').val();
                            d.proveedor = $('#id_proveedor').val();
                            d.buscar_por = $('#buscar_por').val();
                        },

                        dataSrc: function(json) {

                            // 🔥 Validación por seguridad
                            if (!json) return [];

                            $('#saldo').html(json.saldo_pendiente_por_cobrar ?? 0);
                            $('#abonos').html(json.abonos ?? 0);
                            $('#total_documentos').html(json.total ?? 0);
                            $('#total_ventas').html(json.titulo ?? '');
                            $('#dian_no_enviado').html(json.dian_no_enviado ?? 0);
                            $('#dian_aceptado').html(json.dian_aceptado ?? 0);
                            $('#dian_rechazado').html(json.dian_rechazado ?? 0);
                            $('#dian_error').html(json.dian_error ?? 0);

                            $('#pagos_recibidos').toggle((json.abonos_sin_punto ?? 0) > 0);
                            $('#saldo_pendiente_pago').toggle((json.saldo_pendiente_por_cobrar_sin_punto ?? 0) > 0);

                            return json.data || [];
                        }
                    },

                    columnDefs: [{
                        targets: [4],
                        orderable: false
                    }]
                });
            }
        </script>

        <script>
            $(document).on('click', '#btn_filtrar', function() {
                cargarTabla();
            });
        </script>

        <script>
            if ($.fn.DataTable.isDataTable('#consulta_compras')) {
                $('#consulta_compras').DataTable().destroy();
            }
        </script>


        <script>
            async function actualizar_factura(id) {
                try {

                    nit = document.getElementById('nit_del_cliente').value
                    id = document.getElementById('id_de_factura').value
                    formaPago = document.getElementById('formaPagoEdit').value
                    fechaLimite = document.getElementById('fechaLimiteEdit').value
                    medio_de_pago = document.getElementById('medio_de_pagoEdit').value

                    const response = await fetch("<?= base_url('pedidos/actualizarPrefactura') ?>", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: id,
                            nit: nit,
                            formaPago: formaPago,
                            fechaLimite: fechaLimite,
                            medio_de_pago: medio_de_pago


                        }) // enviamos el id como JSON
                    });

                    if (!response.ok) {
                        throw new Error('Error en la solicitud');
                    }

                    const data = await response.json(); // asumimos que la respuesta es JSON
                    console.log('Respuesta del servidor:', data);

                    if (data.response == "success") {

                        sweet_alert_centrado('success', 'Datos cambiados ')

                        location.reload();

                        $('#edicionFactura').modal('hide')

                    }



                    if (data.response == "success") {
                        document.getElementById('datosFactura').innerHTML = data.editar_factura
                        document.getElementById('tituloEditarFactura').innerHTML = data.numero


                        $('#edicionFactura').modal('show')
                    }

                } catch (error) {
                    console.error('Error al enviar el ID:', error);
                }
            }
        </script>


        <script>
            function cerrarModal() {
                async function limpiarInput(valor) {
                    const baseUrl = "<?php echo base_url(); ?>"; // Obtiene el base_url desde PHP
                    const url = `${baseUrl}/consultas_y_reportes/productos_inventario`; // Construye la URL dinámica

                    document.getElementById('noHay').innerHTML = "";

                    try {
                        const response = await fetch(url, {
                            method: 'GET',
                            headers: {
                                'Content-Type': 'application/json'
                            },

                        });

                        if (!response.ok) {
                            throw new Error(`Error en la solicitud: ${response.statusText}`);
                        }

                        const data = await response.json();

                        if (data.success === true) {
                            const input = document.getElementById('inventarioInput');
                            if (input) {
                                input.value = ''; // Limpia el valor del input
                                input.focus(); // Da el foco al input
                            }
                            document.getElementById('ProdInv').innerHTML = data.productos;
                        } else if (data.success === false) {
                            sweet_alert_centrado('warning', 'No hay inventario para cruzar');
                        }
                    } catch (error) {
                        console.error("Error al cruzar el inventario:", error);
                        sweet_alert_centrado('error', 'Ocurrió un error inesperado al cruzar el inventario');
                    }
                }
            }
        </script>



        <script>
            function validacion(movimiento, producto, fecha_inicial, fecha_final) {

                if (movimiento == "" && producto == "" && fecha_inicial == "" && fecha_final == "") {

                    $('#error_concepto_busqueda').html('Falta el concepto')
                    return false;
                } else if (!movimiento && !producto && !fecha_inicial && fecha_final) {
                    return 0;
                } else if (!movimiento && !producto && fecha_inicial && !fecha_final) {
                    return 0;
                } else if (!movimiento && !producto && fecha_inicial && fecha_final) {
                    return 0;
                } else if (!movimiento && producto && !fecha_inicial && !fecha_final) {
                    return 0;
                } else if (!movimiento && producto && !fecha_inicial && fecha_final) {
                    return 0;
                } else if (!movimiento && producto && fecha_inicial && !fecha_final) {
                    return 0;
                } else if (!movimiento && producto && fecha_inicial && fecha_final) {
                    return 0;
                } else if (movimiento && !producto && !fecha_inicial && !fecha_final) {
                    return 0;
                } else if (movimiento && !producto && !fecha_inicial && fecha_final) {
                    return 0;
                } else if (movimiento && !producto && fecha_inicial && !fecha_final) {
                    return 0;
                } else if (movimiento && !producto && fecha_inicial && fecha_final) {
                    return 0;
                } else if (movimiento && producto && !fecha_inicial && !fecha_final) {
                    return 0;
                } else if (movimiento && producto && !fecha_inicial && fecha_final) {
                    return 0;
                } else if (movimiento && producto && fecha_inicial && !fecha_final) {
                    return 0;
                } else if (movimiento && producto && fecha_inicial && fecha_final) {
                    return 1;
                }
            }

            // Ejemplo de uso
            //validarCondicion(true, true, true, true); // Verifica la salida para el caso 1111
        </script>

        <script>
            function buscar_resultados() {

                /*   var url = document.getElementById("url").value;
                  var movimiento = document.getElementById("concepto_busqueda").value;
                  var producto = document.getElementById("id_producto").value;
                  var fecha_inicial = document.getElementById("fecha_inicial").value;
                  var fecha_final = document.getElementById("fecha_final").value;
                  let id_usuario = document.getElementById("id_usuario").value; */

                var url = document.getElementById("url").value;
                var movimiento = document.getElementById("concepto_busqueda").value;
                var producto = document.getElementById("id_producto").value;
                var fecha_inicial = document.getElementById("fecha_inicial").value;
                var fecha_final = document.getElementById("fecha_final").value;
                let id_usuario = document.getElementById("id_usuario").value;

                // Validar producto
                if (!producto || producto.trim() === "") {
                    //sweet_alert('warning', 'Debe seleccionar un producto para continuar');
                    document.getElementById('errorProducto').innerHTML="Debe seleccionar producto"
                    document.getElementById("id_producto").focus();
                    return;
                }

                document.getElementById("barra_progreso").style.display = "block"



                $.ajax({
                    data: {
                        movimiento,
                        producto,
                        fecha_inicial,
                        fecha_final,
                        id_usuario
                    },
                    url: url + "/reportes/reporte_movimiento",
                    type: "post",
                    success: function(response) {
                        // Parsea la respuesta JSON
                        var resultado = JSON.parse(response);

                        // Verifica si el resultado es exitoso
                        if (resultado.resultado == 1) {
                            // Variable para acumular las filas

                            let rows = '';



                            resultado.datos.forEach(item => {
                                // Determina el icono y el color según el tipo de movimiento
                                let Entrada = `
  <!-- Download SVG icon from http://tabler-icons.io/i/arrow-big-left -->
	<svg xmlns="http://www.w3.org/2000/svg" class="icon text" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20 15h-8v3.586a1 1 0 0 1 -1.707 .707l-6.586 -6.586a1 1 0 0 1 0 -1.414l6.586 -6.586a1 1 0 0 1 1.707 .707v3.586h8a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1z" /></svg>`;

                                let Salida = `
  <!-- Download SVG icon from http://tabler-icons.io/i/arrow-big-right -->
	<span class="text-red"> <svg xmlns="http://www.w3.org/2000/svg" class="icon " width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 9h8v-3.586a1 1 0 0 1 1.707 -.707l6.586 6.586a1 1 0 0 1 0 1.414l-6.586 6.586a1 1 0 0 1 -1.707 -.707v-3.586h-8a1 1 0 0 1 -1 -1v-4a1 1 0 0 1 1 -1z" /></svg></span>`;



                                rows += `<tr>
        <td>${item.fecha}</td>
        <td>${item.hora}</td>
        <td>${item.movimiento}</td>
        <td>${item.producto}</td>
        <td>${item.cantidad_inicial}</td>
        <td>${item.cantidad_movi}</td>
        
        <td>${item.cantidad_final}</td>
        <td>${item.documento}</td>
        <td>${item.usuario}</td>
        <td>${item.nota}</td>
    </tr>`;
                            });


                            // Inserta todas las filas acumuladas de una sola vez en el tbody
                            document.getElementById('res_producto').innerHTML = rows;
                            document.getElementById("barra_progreso").style.display = "none";
                        }

                        if (resultado.resultado == 0) {

                            document.getElementById("res_producto").innerHTML = "";
                            sweet_alert_centrado('warning', 'No hay registros para la consulta ')
                            document.getElementById("barra_progreso").style.display = "none";

                        }
                    },
                    error: function(error) {
                        console.error("Error en la solicitud:", error);
                    }
                });

                //}
            }
        </script>

        <script>
            $("#producto").autocomplete({
                source: function(request, response) {
                    var url = document.getElementById("url").value;
                    $.ajax({
                        type: "POST",
                        url: url + "/" + "producto/entrada_salida",
                        data: request,
                        success: response,
                        dataType: "json",
                    });
                },
            }, {
                minLength: 1,
            }, {
                select: function(event, ui) {


                    $('#id_producto').val(ui.item.id_producto)
                    $('#cantidad_inventario').val(ui.item.cantidad)
                    $('#prod_selec').val(ui.item.nombre_producto)


                },
            });
        </script>


        <script>
            function estado_dian(id_estado) {

                if ($.fn.DataTable.isDataTable('#consulta_ventas')) {
                    $('#consulta_ventas').DataTable().destroy();
                }

                var tablaVentas = $('#consulta_ventas').DataTable({
                    serverSide: true,
                    processing: true,
                    searching: true,
                    order: [
                        [0, 'desc']
                    ],
                    language: {
                        decimal: "",
                        emptyTable: "No hay datos",
                        info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                        infoEmpty: "Mostrando 0 a 0 de 0 registros",
                        infoFiltered: "(Filtro de _MAX_ total registros)",
                        infoPostFix: "",
                        thousands: ",",
                        lengthMenu: "Mostrar _MENU_ registros",
                        loadingRecords: "Cargando...",
                        processing: "Procesando...",
                        search: "Buscar",
                        zeroRecords: "No se encontraron coincidencias",
                        paginate: {
                            first: "Primero",
                            last: "Ultimo",
                            next: "Próximo",
                            previous: "Anterior"
                        },
                        aria: {
                            sortAscending: ": Activar orden de columna ascendente",
                            sortDescending: ": Activar orden de columna desendente"
                        }
                    },
                    ajax: {
                        url: '<?php echo base_url() ?>' + "/reportes/estado_dian",
                        data: function(d) {
                            return $.extend({}, d, {
                                estado_dian: id_estado,
                                // fecha_inicial: fecha_inicial,
                                // fecha_final: fecha_final
                            });
                        },
                        dataSrc: function(json) {
                            //$('#saldo_total').html(json.total);
                            $('#saldo').html(json.saldo_pendiente_por_cobrar);
                            $('#abonos').html(json.abonos);
                            $('#total_documentos').html(json.total);
                            $('#total_ventas').html(json.titulo);
                            $('#dian_no_enviado').html(json.dian_no_enviado);
                            $('#dian_aceptado').html(json.dian_aceptado);
                            $('#dian_rechazado').html(json.dian_rechazado);
                            $('#dian_error').html(json.dian_error);

                            if (json.abonos_sin_punto > 0) {
                                var div = document.getElementById("pagos_recibidos");
                                div.style.display = "block";
                            }
                            if (json.saldo_pendiente_por_cobrar_sin_punto > 0) {
                                var div = document.getElementById("saldo_pendiente_pago");
                                div.style.display = "block";
                            }


                            return json.data;
                        }
                    },
                    columnDefs: [{
                        targets: [4],
                        orderable: false
                    }],
                    createdRow: function(row, data) {

                        // forma segura sin romper DataTable
                        //let tieneNC = Number(data.tiene_nc || 0);

                        let tieneNC = Number((data && data[11]) ? data[11] : 0);

                        if (tieneNC === 1) {

                            $(row).css({
                                'border-left': '5px solid #dc3545',
                                'background-color': '#fff1f1'
                            });

                        }
                    }
                });
            }
        </script>


        <script>
            function limpiar() {
                document.getElementById("abono_factura_credito").addEventListener("keydown", function(event) {
                    if (event.key === "Backspace") {
                        limpiar(); // Llama a la función limpiar solo si se presiona Backspace

                        $('#abono_mayor_que_saldo').html('')
                    }
                });
            }
        </script>

        <script>
            function buscar() {
                var url = document.getElementById("url").value;
                var opcion = document.getElementById("opcion_seleccionada").value;
                var fecha_inicial = document.getElementById("fecha_inicial").value;
                var fecha_final = document.getElementById("fecha_final").value;
                var tipo_documento = document.getElementById("tipo_documento").value;
                var numero_factura = document.getElementById("numero_factura").value;
                var nit_cliente = document.getElementById("nit_del_cliente").value;




                if ($.fn.DataTable.isDataTable('#consulta_ventas')) {
                    $('#consulta_ventas').DataTable().destroy();
                }


                if (opcion == "") {




                    $('#consulta_ventas').DataTable({
                        serverSide: true,
                        processing: true,
                        searching: false,
                        order: [
                            [0, 'desc']
                        ],
                        language: {
                            decimal: "",
                            emptyTable: "No hay datos",
                            info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                            infoEmpty: "Mostrando 0 a 0 de 0 registros",
                            infoFiltered: "(Filtro de _MAX_ total registros)",
                            infoPostFix: "",
                            thousands: ",",
                            lengthMenu: "Mostrar _MENU_ registros",
                            loadingRecords: "Cargando...",
                            processing: "Procesando...",
                            search: "Buscar",
                            zeroRecords: "No se encontraron coincidencias",
                            paginate: {
                                first: "Primero",
                                last: "Ultimo",
                                next: "Próximo",
                                previous: "Anterior"
                            },
                            aria: {
                                sortAscending: ": Activar orden de columna ascendente",
                                sortDescending: ": Activar orden de columna desendente"
                            }
                        },
                        ajax: {
                            url: '<?php echo base_url() ?>' + "/eventos/consultar_documento",
                            data: function(d) {
                                return $.extend({}, d, {
                                    // documento: documento,
                                    fecha_inicial: fecha_inicial,
                                    fecha_final: fecha_final,
                                    documento: tipo_documento
                                });
                            },
                            dataSrc: function(json) {
                                /*  $('#saldo_total').html(json.total);
                                 $('#saldo_cliente').html(json.saldo);
                                 $('#pagos_factura').html(json.pagos); */


                                $('#saldo').html(json.saldo_pendiente_por_cobrar);
                                $('#abonos').html(json.abonos);
                                $('#total_documentos').html(json.total);
                                $('#total_ventas').html(json.titulo);
                                return json.data;
                            }
                        },
                        columnDefs: [{
                            targets: [4],
                            orderable: false
                        }],
                        createdRow: function(row, data) {

                            // forma segura sin romper DataTable
                            //let tieneNC = Number(data.tiene_nc || 0);

                            let tieneNC = Number((data && data[11]) ? data[11] : 0);

                            if (tieneNC === 1) {

                                $(row).css({
                                    'border-left': '5px solid #dc3545',
                                    'background-color': '#fff1f1'
                                });

                            }
                        }
                    });




                }
                if (opcion != "") {

                    if (opcion == 1) {

                        if (numero_factura == "") {
                            $('#error_numero').html('No se ha definido número de documento')
                        }
                        if (numero_factura != "") {

                            $.ajax({
                                data: {
                                    numero_factura
                                },
                                url: url +
                                    "/" +
                                    "eventos/numero_documento",
                                type: "post",
                                success: function(resultado) {
                                    var resultado = JSON.parse(resultado);
                                    if (resultado.resultado == 1) {

                                        $('#resultado_consultado').html(resultado.datos)



                                    }
                                },
                            });
                        }
                    }
                    if (opcion == 2) {


                        if (tipo_documento == "") {
                            $('#error_tipo_documento').html('No hay documento seleccionado ')
                        }
                        if (tipo_documento == 8) {

                            $('#consulta_ventas').DataTable({
                                serverSide: true,
                                processing: true,
                                searching: false,
                                order: [
                                    [0, 'desc']
                                ],
                                language: {
                                    decimal: "",
                                    emptyTable: "No hay datos",
                                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                                    infoEmpty: "Mostrando 0 a 0 de 0 registros",
                                    infoFiltered: "(Filtro de _MAX_ total registros)",
                                    infoPostFix: "",
                                    thousands: ",",
                                    lengthMenu: "Mostrar _MENU_ registros",
                                    loadingRecords: "Cargando...",
                                    processing: "Procesando...",
                                    search: "Buscar",
                                    zeroRecords: "No se encontraron coincidencias",
                                    paginate: {
                                        first: "Primero",
                                        last: "Ultimo",
                                        next: "Próximo",
                                        previous: "Anterior"
                                    },
                                    aria: {
                                        sortAscending: ": Activar orden de columna ascendente",
                                        sortDescending: ": Activar orden de columna desendente"
                                    }
                                },
                                ajax: {
                                    url: '<?php echo base_url() ?>' + "/eventos/consultar_documento",
                                    data: function(d) {
                                        return $.extend({}, d, {
                                            // documento: documento,
                                            fecha_inicial: fecha_inicial,
                                            fecha_final: fecha_final
                                        });
                                    },
                                    dataSrc: function(json) {

                                        $('#saldo').html(json.saldo_pendiente_por_cobrar);
                                        $('#abonos').html(json.abonos);
                                        $('#total_documentos').html(json.total);
                                        $('#total_ventas').html(json.titulo);


                                        return json.data;
                                    }
                                },
                                columnDefs: [{
                                    targets: [4],
                                    orderable: false
                                }],
                                createdRow: function(row, data) {

                                    // forma segura sin romper DataTable
                                    //let tieneNC = Number(data.tiene_nc || 0);

                                    let tieneNC = Number((data && data[11]) ? data[11] : 0);

                                    if (tieneNC === 1) {

                                        $(row).css({
                                            'border-left': '5px solid #dc3545',
                                            'background-color': '#fff1f1'
                                        });

                                    }
                                }
                            });
                        }

                        if (tipo_documento != 8) {




                            $('#consulta_ventas').DataTable({
                                serverSide: true,
                                processing: true,
                                searching: false,
                                order: [
                                    [0, 'desc']
                                ],
                                language: {
                                    decimal: "",
                                    emptyTable: "No hay datos",
                                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                                    infoEmpty: "Mostrando 0 a 0 de 0 registros",
                                    infoFiltered: "(Filtro de _MAX_ total registros)",
                                    infoPostFix: "",
                                    thousands: ",",
                                    lengthMenu: "Mostrar _MENU_ registros",
                                    loadingRecords: "Cargando...",
                                    processing: "Procesando...",
                                    search: "Buscar",
                                    zeroRecords: "No se encontraron coincidencias",
                                    paginate: {
                                        first: "Primero",
                                        last: "Ultimo",
                                        next: "Próximo",
                                        previous: "Anterior"
                                    },
                                    aria: {
                                        sortAscending: ": Activar orden de columna ascendente",
                                        sortDescending: ": Activar orden de columna desendente"
                                    }
                                },
                                ajax: {
                                    url: '<?php echo base_url() ?>' + "/eventos/consultar_de_tipo_documento",
                                    data: function(d) {
                                        return $.extend({}, d, {
                                            tipo_documento: tipo_documento,
                                            fecha_inicial: fecha_inicial,
                                            fecha_final: fecha_final
                                        });
                                    },
                                    dataSrc: function(json) {
                                        $('#c_x_c').html(json.cuentas_por_cobrar);
                                        $('#abonos').html(json.abonos);
                                        $('#saldo').html(json.saldo_pendiente);
                                        $('#total_documentos').html(json.total);

                                        return json.data;
                                    }
                                },
                                columnDefs: [{
                                    targets: [4],
                                    orderable: false
                                }],
                                createdRow: function(row, data) {

                                    // forma segura sin romper DataTable
                                    //let tieneNC = Number(data.tiene_nc || 0);

                                    let tieneNC = Number((data && data[11]) ? data[11] : 0);

                                    if (tieneNC === 1) {

                                        $(row).css({
                                            'border-left': '5px solid #dc3545',
                                            'background-color': '#fff1f1'
                                        });

                                    }
                                }
                            });
                        }

                    }
                }
                if (opcion == 3) {
                    if (nit_cliente == "") {
                        $('#error_cliente').html('No se ha definido un cliente')

                    }
                    if (nit_cliente != "") {


                        $('#consulta_ventas').DataTable({
                            serverSide: true,
                            processing: true,
                            searching: false,
                            order: [
                                [0, 'desc']
                            ],
                            language: {
                                decimal: "",
                                emptyTable: "No hay datos",
                                info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                                infoEmpty: "Mostrando 0 a 0 de 0 registros",
                                infoFiltered: "(Filtro de _MAX_ total registros)",
                                infoPostFix: "",
                                thousands: ",",
                                lengthMenu: "Mostrar _MENU_ registros",
                                loadingRecords: "Cargando...",
                                processing: "Procesando...",
                                search: "Buscar",
                                zeroRecords: "No se encontraron coincidencias",
                                paginate: {
                                    first: "Primero",
                                    last: "Ultimo",
                                    next: "Próximo",
                                    previous: "Anterior"
                                },
                                aria: {
                                    sortAscending: ": Activar orden de columna ascendente",
                                    sortDescending: ": Activar orden de columna desendente"
                                }
                            },
                            ajax: {
                                url: '<?php echo base_url() ?>' + "/eventos/consultar_cliente",
                                data: function(d) {
                                    return $.extend({}, d, {
                                        tipo_documento: tipo_documento,
                                        fecha_inicial: fecha_inicial,
                                        fecha_final: fecha_final,
                                        nit_cliente: nit_cliente
                                    });
                                },
                                dataSrc: function(json) {
                                    $('#saldo_total').html(json.total);
                                    $('#saldo_cliente').html(json.saldo);
                                    $('#pagos_factura').html(json.pagos);
                                    return json.data;
                                }
                            },
                            columnDefs: [{
                                targets: [4],
                                orderable: false
                            }],
                            createdRow: function(row, data) {

                                // forma segura sin romper DataTable
                                //let tieneNC = Number(data.tiene_nc || 0);

                                let tieneNC = Number((data && data[11]) ? data[11] : 0);

                                if (tieneNC === 1) {

                                    $(row).css({
                                        'border-left': '5px solid #dc3545',
                                        'background-color': '#fff1f1'
                                    });

                                }
                            }
                        });

                    }
                }
            }
        </script>






        <script>
            $(document).ready(function() {
                $('#consulta_compras').DataTable({
                    serverSide: true,
                    processing: true,
                    searching: true,
                    order: [
                        [0, 'desc']
                    ],
                    language: {
                        decimal: "",
                        emptyTable: "No hay datos",
                        info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                        infoEmpty: "Mostrando 0 a 0 de 0 registros",
                        infoFiltered: "(Filtro de _MAX_ total registros)",
                        infoPostFix: "",
                        thousands: ",",
                        lengthMenu: "Mostrar _MENU_ registros",
                        loadingRecords: "Cargando...",
                        processing: "Procesando...",
                        search: "Buscar",
                        zeroRecords: "No se encontraron coincidencias",
                        paginate: {
                            first: "Primero",
                            last: "Ultimo",
                            next: "Próximo",
                            previous: "Anterior"
                        },
                        aria: {
                            sortAscending: ": Activar orden de columna ascendente",
                            sortDescending: ": Activar orden de columna desendente"
                        }
                    },
                    ajax: {
                        url: '<?php echo base_url() ?>' + "/eventos/consultar_entradas",

                        data: function(d) {
                            let buscar_por = document.getElementById("buscar_por").value;
                            return $.extend({}, d, {

                                buscar_por: buscar_por

                            });
                        },
                        dataSrc: function(json) {
                            //$('#saldo_total').html(json.total);
                            $('#saldo').html(json.saldo_pendiente_por_cobrar);
                            $('#abonos').html(json.abonos);
                            $('#total_documentos').html(json.total);
                            $('#total_ventas').html(json.titulo);
                            $('#dian_no_enviado').html(json.dian_no_enviado);
                            $('#dian_aceptado').html(json.dian_aceptado);
                            $('#dian_rechazado').html(json.dian_rechazado);
                            $('#dian_error').html(json.dian_error);

                            if (json.abonos_sin_punto > 0) {
                                var div = document.getElementById("pagos_recibidos");
                                div.style.display = "block";
                            }
                            if (json.saldo_pendiente_por_cobrar_sin_punto > 0) {
                                var div = document.getElementById("saldo_pendiente_pago");
                                div.style.display = "block";
                            }


                            return json.data;
                        }
                    },
                    columnDefs: [{
                        targets: [4],
                        orderable: false
                    }]
                });
            });
        </script>


        <!--  <script>
            $(document).ready(function() {
                $('#consulta_ventas').DataTable({
                    serverSide: true,
                    processing: true,
                    searching: true,
                    order: [
                        [0, 'desc']
                    ],
                    language: {
                        decimal: "",
                        emptyTable: "No hay datos",
                        info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                        infoEmpty: "Mostrando 0 a 0 de 0 registros",
                        infoFiltered: "(Filtro de _MAX_ total registros)",
                        infoPostFix: "",
                        thousands: ",",
                        lengthMenu: "Mostrar _MENU_ registros",
                        loadingRecords: "Cargando...",
                        processing: "Procesando...",
                        search: "Buscar",
                        zeroRecords: "No se encontraron coincidencias",
                        paginate: {
                            first: "Primero",
                            last: "Ultimo",
                            next: "Próximo",
                            previous: "Anterior"
                        },
                        aria: {
                            sortAscending: ": Activar orden de columna ascendente",
                            sortDescending: ": Activar orden de columna desendente"
                        }
                    },
                    ajax: {
                        url: '<?php echo base_url() ?>' + "/eventos/tipo_documento",
                        data: function(d) {
                            return $.extend({}, d, {
                                // documento: documento,
                                // fecha_inicial: fecha_inicial,
                                // fecha_final: fecha_final
                            });
                        },
                        dataSrc: function(json) {
                            //$('#saldo_total').html(json.total);
                            $('#saldo').html(json.saldo_pendiente_por_cobrar);
                            $('#abonos').html(json.abonos);
                            $('#total_documentos').html(json.total);
                            $('#total_ventas').html(json.titulo);
                            $('#dian_no_enviado').html(json.dian_no_enviado);
                            $('#dian_aceptado').html(json.dian_aceptado);
                            $('#dian_rechazado').html(json.dian_rechazado);
                            $('#dian_error').html(json.dian_error);

                            if (json.abonos_sin_punto > 0) {
                                var div = document.getElementById("pagos_recibidos");
                                div.style.display = "block";
                            }
                            if (json.saldo_pendiente_por_cobrar_sin_punto > 0) {
                                var div = document.getElementById("saldo_pendiente_pago");
                                div.style.display = "block";
                            }


                            return json.data;
                        }
                    },
                    columnDefs: [{
                        targets: [4],
                        orderable: false
                    }]
                });
            });
        </script> -->


        <script>
            $(document).ready(function() {

                $('#consulta_ventas').DataTable({

                    serverSide: true,
                    processing: true,
                    searching: true,
                    order: [
                        [0, 'desc']
                    ],

                    language: {
                        decimal: "",
                        emptyTable: "No hay datos",
                        info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                        infoEmpty: "Mostrando 0 a 0 de 0 registros",
                        infoFiltered: "(Filtro de _MAX_ total registros)",
                        infoPostFix: "",
                        thousands: ",",
                        lengthMenu: "Mostrar _MENU_ registros",
                        loadingRecords: "Cargando...",
                        processing: "Procesando...",
                        search: "Buscar",
                        zeroRecords: "No se encontraron coincidencias",
                        paginate: {
                            first: "Primero",
                            last: "Ultimo",
                            next: "Próximo",
                            previous: "Anterior"
                        },
                        aria: {
                            sortAscending: ": Activar orden de columna ascendente",
                            sortDescending: ": Activar orden de columna descendente"
                        }
                    },

                    ajax: {
                        url: '<?php echo base_url() ?>' + "/eventos/tipo_documento",
                        data: function(d) {
                            return $.extend({}, d, {});
                        },

                        dataSrc: function(json) {

                            $('#saldo').html(json.saldo_pendiente_por_cobrar);
                            $('#abonos').html(json.abonos);
                            $('#total_documentos').html(json.total);
                            $('#total_ventas').html(json.titulo);
                            $('#dian_no_enviado').html(json.dian_no_enviado);
                            $('#dian_aceptado').html(json.dian_aceptado);
                            $('#dian_rechazado').html(json.dian_rechazado);
                            $('#dian_error').html(json.dian_error);

                            if (json.abonos_sin_punto > 0) {
                                document.getElementById("pagos_recibidos").style.display = "block";
                            }

                            if (json.saldo_pendiente_por_cobrar_sin_punto > 0) {
                                document.getElementById("saldo_pendiente_pago").style.display = "block";
                            }

                            return json.data;
                        }
                    },

                    columnDefs: [{
                        targets: [4],
                        orderable: false
                    }],

                    // 🔥 AQUÍ ES DONDE PINTAMOS LA FILA
                    createdRow: function(row, data) {

                        // forma segura sin romper DataTable
                        //let tieneNC = Number(data.tiene_nc || 0);

                        let tieneNC = Number((data && data[11]) ? data[11] : 0);

                        if (tieneNC === 1) {

                            $(row).css({
                                'border-left': '5px solid #dc3545',
                                'background-color': '#fff1f1'
                            });

                        }
                    }

                });

            });
        </script>

        <script>
            $("#buscar_cliente").autocomplete({
                source: function(request, response) {
                    var url = document.getElementById("url").value;
                    $.ajax({
                        type: "POST",
                        url: url + "/" + "clientes/clientes_autocompletado",
                        data: request,
                        success: response,
                        dataType: "json",
                    });
                },
                appendTo: "#finalizar_venta",
            }, {
                minLength: 1,
            }, {
                select: function(event, ui) {
                    // $("#id_cliente_factura_pos").val(ui.item.value);
                    //$("#clientes_factura_pos").val(ui.item.nit_cliente);
                    $("#nit_cliente").val(ui.item.nit_cliente);
                    $("#buscar_cliente").val(ui.item.value);

                    return false;
                    //$('#buscar_cliente').val(''); 
                },
            });
        </script>

        <script>
            $("#busqueda_de_cliente").autocomplete({
                source: function(request, response) {
                    var url = document.getElementById("url").value;
                    $.ajax({
                        type: "POST",
                        url: url + "/" + "clientes/clientes_autocompletado",
                        data: request,
                        success: response,
                        dataType: "json",
                    });
                },
                appendTo: "#edicionFactura",
            }, {
                minLength: 1,
            }, {
                select: function(event, ui) {
                    // $("#id_cliente_factura_pos").val(ui.item.value);
                    //$("#clientes_factura_pos").val(ui.item.nit_cliente);
                    $("#nit_del_cliente").val(ui.item.nit_cliente);
                    $("#busqueda_de_cliente").val(ui.item.value);
                    //$("#busqueda_de_cliente").val(ui.item.value);

                    return false;
                    //$('#buscar_cliente').val(''); 
                },
            });
        </script>

        <script>
            $("#busqueda_por_cliente").autocomplete({
                source: function(request, response) {
                    var url = document.getElementById("url").value;
                    $.ajax({
                        type: "POST",
                        url: url + "/" + "clientes/clientes_autocompletado",
                        data: request,
                        success: response,
                        dataType: "json",
                    });
                }
            }, {
                minLength: 1,
            }, {
                select: function(event, ui) {
                    // $("#id_cliente_factura_pos").val(ui.item.value);
                    //$("#clientes_factura_pos").val(ui.item.nit_cliente);
                    $("#nit_del_cliente").val(ui.item.nit_cliente);
                    //$("#busqueda_de_cliente").val(ui.item.value);
                    $("#busqueda_por_cliente").val(ui.item.value);

                    return false;
                    //$('#buscar_cliente').val(''); 
                },
            });
        </script>

        <script>
            $("#concepto_busqueda").select2({
                width: "100%",
                placeholder: "Seleccionar un movimiento",
                language: "es",
                theme: "bootstrap-5",
                allowClear: true,
                minimumResultsForSearch: -1,
            });
        </script>

        <script>
            $("#fecha_proveed").select2({
                width: "100%",
                placeholder: "Seleccionar un proveedor",
                language: "es",
                theme: "bootstrap-5",
                allowClear: true,
                //minimumResultsForSearch: -1,
            });
            $("#proveedor").select2({
                width: "100%",
                placeholder: "Seleccionar un proveedor",
                language: "es",
                theme: "bootstrap-5",
                allowClear: true,
                //minimumResultsForSearch: -1,
            });
            $("#select_proveedor").select2({
                width: "100%",
                placeholder: "Seleccionar un proveedor",
                language: "es",
                theme: "bootstrap-5",
                allowClear: true,
                //minimumResultsForSearch: -1,
            });
            $("#periodo_tiempo").select2({
                width: "100%",
                //placeholder: "Definir el periodo de tiempo",
                language: "es",
                theme: "bootstrap-5",
                allowClear: false,
                minimumResultsForSearch: -1,
            });
            $("#criterio_consulta").select2({
                width: "100%",
                placeholder: "Seleccione un criterio de consulta",
                language: "es",
                theme: "bootstrap-5",
                allowClear: false,
                minimumResultsForSearch: -1,
            });
            $("#tipo_documento").select2({
                width: "100%",
                placeholder: "Seleccione un documento",
                language: "es",
                theme: "bootstrap-5",
                allowClear: false,
                minimumResultsForSearch: -1,
            });
        </script>

        <script>
            let mensaje = "<?php echo $session->getFlashdata('mensaje'); ?>";
            let iconoMensaje = "<?php echo $session->getFlashdata('iconoMensaje'); ?>";
            if (mensaje != "") {

                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })

                Toast.fire({
                    icon: iconoMensaje,
                    title: mensaje,
                })

            }
        </script>
</body>

</html>