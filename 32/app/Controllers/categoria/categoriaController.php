<?php

namespace App\Controllers\categoria;

use App\Controllers\BaseController;

class categoriaController extends BaseController
{
    public function index()
    {

        /*    $categorias = model('categoriasModel')->select('codigocategoria');
        $categorias = model('categoriasModel')->select('permitir_categoria');
        $categorias = model('categoriasModel')->select('impresora');
        $categorias = model('categoriasModel')->select('subcategoria');
        $categorias = model('categoriasModel')->select('orden');
        $categorias = model('categoriasModel')->select('id');
        $categorias = model('categoriasModel')->select('nombrecategoria')->orderBy('codigocategoria', 'asc')->find(); */

        $categorias = model('categoriasModel')
            ->select('codigocategoria, permitir_categoria, impresora, subcategoria, orden, id, nombrecategoria')
            ->where('permitir_categoria', true)
            ->orderBy('codigocategoria', 'ASC')
            ->findAll();

        $impresoras = model('impresorasModel')->select('*')->find();

        return view('categoria/categoria', [
            'categorias' => $categorias,
            'impresoras' => $impresoras
        ]);
    }

    public function actualizar()
    {
        $id_categoria = $_POST['codigo_categoria'];
        $id_impresora = $_POST['id_impresora'];
        $estado_categoria = $_POST['estado_categoria'];
        $data = [
            'permitir_categoria' => $estado_categoria,
            'impresora' => $id_impresora
        ];

        $model = model('categoriasModel');
        $actualizar = $model->set($data);
        $actualizar = $model->where('codigocategoria', $id_categoria);
        $actualizar = $model->update();


        if ($actualizar) {
            $session = session();
            $session->setFlashdata('iconoMensaje', 'success');
            return redirect()->to(base_url('categoria/index'))->with('mensaje', 'Actualizacion correcta');
        }
    }

    function crear()
    {
        $impresoras = model('impresorasModel')->findAll();
        return view('categoria/nueva_categoria', [
            'impresoras' => $impresoras
        ]);
    }

    function guardar()
    {

        if (!$this->validate([
            'nombre_categoria' => [
                'rules' => 'required|is_unique[categoria.nombrecategoria]',
                'errors' => [
                    'required' => 'Dato necesario',
                    'is_unique' => 'Nombre ya existe'

                ]
            ],
        ])) {
            $errors = $this->validator->getErrors();
            echo json_encode([
                'code' => 0,
                'error' => $errors
            ]);
        } else {

            $consecutivos_categoria = model('consecutivosModel')->select('numeroconsecutivo')->where('idconsecutivos', 5)->first();

            $data = [
                'codigocategoria' => $consecutivos_categoria['numeroconsecutivo'],
                'nombrecategoria' => $this->request->getPost('nombre_categoria'),
                'descripcioncategoria' => '',
                'estadocategoria' => 'true',
                'permitir_categoria' => 'true',
                'impresora' => $this->request->getPost('impresora_categoria')

            ];

            $insert = model('categoriasModel')->insert($data);
            if ($insert) {
                $consecutivo = [
                    'numeroconsecutivo' => $consecutivos_categoria['numeroconsecutivo'] + 1,

                ];

                $model = model('consecutivosModel');
                $consecutivos = $model->set($consecutivo);
                $consecutivos = $model->where('idconsecutivos', 5);
                $consecutivos = $model->update();

                $categorias = model('categoriasModel')->findAll();

                echo json_encode([
                    'code' => 1,
                    'msg' => 'Usuario creado',
                    'categorias' => view('categoria/select_categorias', [
                        'codigo_categoria' => $consecutivos_categoria['numeroconsecutivo'],
                        'categorias' => $categorias
                    ])
                ]);
            }
        }
    }





    function actualizar_estado_categoria()
    {
        $data = [
            'permitir_categoria' => $this->request->getPost('opcion')
        ];

        $model = model('categoriasModel');
        $categorias = $model->set($data);
        $categorias = $model->where('codigocategoria', $this->request->getPost('id_categoria'));
        $categorias = $model->update();

        if ($categorias) {

            $categorias = model('categoriasModel')->select('codigocategoria');
            $categorias = model('categoriasModel')->select('permitir_categoria');
            $categorias = model('categoriasModel')->select('impresora');
            $categorias = model('categoriasModel')->select('nombrecategoria')->orderBy('codigocategoria', 'asc')->find();
            $impresoras = model('impresorasModel')->select('*')->find();


            $returnData = array(
                "resultado" => 0, //No hay pedido 
                "categorias" => view('categoria/tabla_categorias', [
                    'categorias' => $categorias,
                    'impresoras' => $impresoras
                ])
            );
            echo  json_encode($returnData);
        }
    }
    function actualizar_impresora()
    {
        $data = [
            'impresora' => $this->request->getPost('opcion')
        ];

        $codigo_categoria = $this->request->getPost('id_categoria');
        //$codigo_categoria = '1';

        $model = model('categoriasModel');
        $categorias = $model->set($data);
        $categorias = $model->where('codigocategoria', $codigo_categoria);
        $categorias = $model->update();
        if ($categorias) {

            $categorias = model('categoriasModel')->select('codigocategoria');
            $categorias = model('categoriasModel')->select('permitir_categoria');
            $categorias = model('categoriasModel')->select('impresora');
            $categorias = model('categoriasModel')->select('subcategoria');
            $categorias = model('categoriasModel')->select('nombrecategoria')->orderBy('codigocategoria', 'asc')->find();
            $impresoras = model('impresorasModel')->select('*')->find();


            $returnData = array(
                "resultado" => 0, //No hay pedido 
                "categorias" => view('categoria/tabla_categorias', [
                    'categorias' => $categorias,
                    'impresoras' => $impresoras
                ])
            );
            echo  json_encode($returnData);
        }
    }


    function actualizar_nombre()
    {
        $nombre_categoria = $this->request->getPost('nombre_categoria');
        $codigo_categoria = $this->request->getPost('codigo_categoria');
        $data = [
            'nombrecategoria' => $nombre_categoria
        ];

        $model = model('categoriasModel');
        $categorias = $model->set($data);
        $categorias = $model->where('codigocategoria', $codigo_categoria);
        $categorias = $model->update();


        $sub_categoria = model('subCategoriaModel')->where('id_categoria', $codigo_categoria)->first();

        if ($categorias) {
            $categorias = model('categoriasModel')->select('codigocategoria');
            $categorias = model('categoriasModel')->select('permitir_categoria');
            $categorias = model('categoriasModel')->select('impresora');
            $categorias = model('categoriasModel')->select('subcategoria');
            $categorias = model('categoriasModel')->select('nombrecategoria')->orderBy('codigocategoria', 'asc')->find();
            $impresoras = model('impresorasModel')->select('*')->find();
            $returnData = array(
                "resultado" => 0, //No hay pedido 
                "categorias" => view('categoria/tabla_categorias', [
                    'categorias' => $categorias,
                    'impresoras' => $impresoras
                ])
            );
            echo  json_encode($returnData);
        }
    }

    function get_todas_las_marcas_producto()
    {
        $marcas = model('marcasModel')->findAll();

        return view('marcas/listado', [
            'marcas' => $marcas
        ]);
    }

    function crear_marcas()
    {

        $data = [
            'nombremarca' => $_REQUEST['marca']
        ];

        $insert = model('marcasModel')->insert($data);

        if ($insert) {
            $returnData = array(
                "resultado" => 1, //No hay pedido 
                "marcas" => view('marcas/tbody_marcas', [
                    'marcas' => model('marcasModel')->findAll(),
                ])
            );
            echo  json_encode($returnData);
        }
    }

    function editar_marca()
    {
        $id_marca = $this->request->getPost('id');
        $nombre_marca = model('marcasModel')->select('nombremarca')->where('idmarca', $id_marca)->first();
        if (!empty($nombre_marca)) {
            return view('marcas/datosIniciales', [
                'nombre_marca' => $nombre_marca['nombremarca'],
                'id_marca' => $id_marca
            ]);
        }
    }

    function actualizar_marca()
    {
        $id_marca = $this->request->getPost('id');
        $nombre_marca = $this->request->getPost('nombre');

        $data = [
            'nombremarca' => $nombre_marca
        ];

        $marca = model('marcasModel');
        $marcas = $marca->set($data);
        $marcas = $marca->where('idmarca', $id_marca);
        $marcas = $marca->update();

        $session = session();
        $session->setFlashdata('iconoMensaje', 'success');
        return redirect()->to(base_url('categoria/marcas'))->with('mensaje', 'Actualizacion correcta  ');
    }

    function sub_categoria()
    {
        $data = [
            'nombre' => $this->request->getPost('nombre_categoria'),
            'id_categoria' => $this->request->getPost('categoria')
        ];

        $insert = model('subCategoriaModel')->insert($data);


        $model = model('categoriasModel');
        $categoria = $model->set('subcategoria', 'true');
        $categoria = $model->where('id', $this->request->getPost('categoria'));
        $categoria = $model->update();



        $session = session();
        $session->setFlashdata('iconoMensaje', 'success');
        return redirect()->to(base_url('configuracion/crear_sub_categoria'))->with('mensaje', 'Subcategoria creada  ');
    }


    function actualizar_sub_categoria()
    {

        //echo $this->request->getPost('opcion'); exit();
        $data = [
            'subcategoria' => $this->request->getPost('opcion')
        ];

        $model = model('categoriasModel');
        $categorias = $model->set($data);
        $categorias = $model->where('codigocategoria', $this->request->getPost('id_categoria'));
        $categorias = $model->update();

        if ($categorias) {

            /*      $categorias = model('categoriasModel')->select('codigocategoria');
            $categorias = model('categoriasModel')->select('permitir_categoria');
            $categorias = model('categoriasModel')->select('impresora');
            $categorias = model('categoriasModel')->select('subcategoria');
            $categorias = model('categoriasModel')->select('nombrecategoria')->orderBy('codigocategoria', 'asc')->find(); */
            $categorias = model('categoriasModel')
                ->select('codigocategoria, permitir_categoria, impresora, subcategoria, orden, id, nombrecategoria')
                ->where('permitir_categoria', true)
                ->orderBy('codigocategoria', 'ASC')
                ->findAll();
            $impresoras = model('impresorasModel')->select('*')->find();


            $returnData = array(
                "resultado" => 0, //No hay pedido 
                "categorias" => view('categoria/tabla_categorias', [
                    'categorias' => $categorias,
                    'impresoras' => $impresoras
                ])
            );
            echo  json_encode($returnData);
        }
    }

    function consulta_sub_categoria()
    {
        $id_categoria = $this->request->getPost('id_categoria');
        //$id_categoria = 4;

        $sub_categoria = model('categoriasModel')->select('subcategoria')->where('id', $id_categoria)->first();

        if ($sub_categoria['subcategoria'] == 't') {

            $sub_categorias = model('subCategoriaModel')->where('id_categoria', $id_categoria)->findAll();

            $returnData = array(
                "resultado" => 1, //No hay pedido 
                "sub_categoria" => $sub_categoria['subcategoria'],
                "datos" => view('categoria/sub_categoria', [
                    'sub_categorias' => $sub_categorias
                ])
            );
            echo  json_encode($returnData);
        }


        if ($sub_categoria['subcategoria'] == 'f') {


            $returnData = array(
                "resultado" => 1, //No hay pedido 
                "sub_categoria" => $sub_categoria['subcategoria'],
            );
            echo  json_encode($returnData);
        }
    }


    function productos_categoria()
    {

        $categorias = model('categoriasModel')->select('codigocategoria,nombrecategoria,id')->where('permitir_categoria', true)->orderBy('orden', 'asc')->findAll();

        $rectas = model('productoModel')->select('codigointernoproducto,id,nombreproducto')->where('id_tipo_inventario', 3)->findAll();
        $insumos = model('productoModel')->select('codigointernoproducto,id,nombreproducto')->where('id_tipo_inventario', 4)->findAll();


        return view('producto/categorias', [
            'categorias' => $categorias,
            'recetas' => $rectas,
            'ingredientes' => $insumos
        ]);
    }

    public function actualizar_productos()
    {
        // Obtener los datos enviados en formato JSON
        $data = $this->request->getJSON();

        if ($data && isset($data->id, $data->valor)) {
            $id = $data->id;
            $valor = $data->valor;

            // Aquí puedes agregar la lógica para actualizar en la base de datos
            // Ejemplo con un modelo (asegúrate de cargarlo en tu controlador o usar la inyección de dependencias)
            // $this->productoModel->update($id, ['nombre' => $valor]);


            $data = [
                'nombreproducto' => $valor
            ];

            $model = model('productoModel');
            $numero_factura = $model->set($data);
            $numero_factura = $model->where('id', $id);
            $numero_factura = $model->update();


            // Retornar una respuesta JSON
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Producto actualizado correctamente',
            ]);
        }

        // Si los datos están incompletos o son inválidos
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Datos insuficientes o inválidos',
        ])->setStatusCode(400); // Código de error
    }

    public function actualizacion_productos()
    {
        // Obtener los datos enviados en formato JSON
        $data = $this->request->getJSON();

        if ($data && isset($data->id, $data->valor)) {
            $id = $data->id;
            $valor = $data->valor;

            // Aquí puedes agregar la lógica para actualizar en la base de datos
            // Ejemplo con un modelo (asegúrate de cargarlo en tu controlador o usar la inyección de dependencias)
            // $this->productoModel->update($id, ['nombre' => $valor]);


            $data = [
                'nombreproducto' => $valor
            ];

            $model = model('productoModel');
            $numero_factura = $model->set($data);
            $numero_factura = $model->where('id', $id);
            $numero_factura = $model->update();


            // Retornar una respuesta JSON
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Producto actualizado correctamente',
            ]);
        }

        // Si los datos están incompletos o son inválidos
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Datos insuficientes o inválidos',
        ])->setStatusCode(400); // Código de error
    }

    function componentes_producto()
    {

        $data = $this->request->getJSON();

        $idProducto = $data->id;

        $codigointernoproducto = model('productoModel')->select('codigointernoproducto')->where('id', $idProducto)->first();
        $nombreProducto = model('productoModel')->select('nombreproducto')->where('id', $idProducto)->first();

        $ingredientes = model('productoModel')->getIngredientes($codigointernoproducto['codigointernoproducto']);
        $totalCosto = model('productoModel')->getTotalReceta($codigointernoproducto['codigointernoproducto']);


        return $this->response->setJSON([
            'success' => true,
            'ingredientes' => $ingredientes,
            'producto' => $nombreProducto['nombreproducto'],
            'costo' => "Costo total receta " . "$" . number_format($totalCosto[0]['costo_total'], 0, ',', '.')

        ]);
    }

    function verRecetas()
    {

        $recetas = model('productoModel')->select('id,nombreproducto,codigointernoproducto')->where('id_tipo_inventario', 3)->findAll();

        if (!empty($recetas)) {

            return $this->response->setJSON([
                'success' => true,
                'recetas' => view('ventas/recetas', [
                    'recetas' => $recetas
                ])
            ]);
        }
        if (empty($recetas)) {

            return $this->response->setJSON([
                'success' => false,
                'recetas' => view('ventas/recetas', [
                    'recetas' => $recetas
                ])
            ]);
        }
    }

    function buscarProducto()
    {

        //echo $valor = $this->request->getJSON()->valor; 
        $data = $this->request->getJSON();

        $valor = $data->valor;

        return $this->response->setJSON([
            'success' => true,

        ]);
    }

    function actualizarOrden()
    {

        $data = $this->request->getJSON();

        $orden = $data->orden;
        $id = $data->id;

        $actualizar = model('categoriasModel')->set('orden', $orden)->where('id', $id)->update();

        if ($actualizar) {
            return $this->response->setJSON([
                'success' => true,

            ]);
        }
    }
    public function eliminarCategoria()
    {
        $data = $this->request->getJSON();

        $id_categoria = $data->id_categoria ?? null;

        if (empty($id_categoria)) {
            return $this->response->setJSON([
                'resultado' => 0,
                'mensaje' => 'No se recibió una categoría válida.'
            ]);
        }

        $categoria = model('categoriasModel')
            ->select('codigocategoria')
            ->where('id', $id_categoria)
            ->first();

        if (!$categoria) {
            return $this->response->setJSON([
                'resultado' => 0,
                'mensaje' => 'La categoría no existe.'
            ]);
        }

        $codigo = $categoria['codigocategoria'];

        $movimientos = model('categoriasModel')->tieneMovimiento($codigo);

        if ($movimientos) {

            return $this->response->setJSON([
                'resultado' => 0,
                'mensaje' => 'No fue posible eliminar la categoría porque tiene productos asociados.'
            ]);
        }

        $eliminar = model('categoriasModel')
            ->set('permitir_categoria', false)
            ->where('id', $id_categoria)
            ->update();

        if ($eliminar) {
            return $this->response->setJSON([
                'resultado' => 1,
                'mensaje' => 'La categoría se eliminó correctamente.'
            ]);
        }

        return $this->response->setJSON([
            'resultado' => 0,
            'mensaje' => 'No fue posible eliminar la categoría.'
        ]);
    }

    public function categoriasInactivas()
    {
        try {

            $model = model('categoriasModel');

            $categorias = $model
                ->where('permitir_categoria', false)
                ->findAll();

            $html = view('categoria/inactivas', [
                'categorias' => $categorias
            ]);

            return $this->response->setJSON([
                'status'     => true,
                'categorias' => $html,
                'mensaje'    => 'Consulta realizada correctamente.'
            ]);
        } catch (\Throwable $e) {

            log_message('error', 'Error consultando categorías inactivas: ' . $e->getMessage());

            return $this->response->setJSON([
                'status'     => false,
                'categorias' => '',
                'mensaje'    => 'No fue posible consultar las categorías inactivas.'
            ]);
        }
    }

    public function activarCategoria()
    {
        try {

            $datos = $this->request->getJSON(true);



            $model = model('categoriasModel');
            // Activar categoría
            $actualizar = $model
                ->where('id', $datos['id'])
                ->set(['permitir_categoria' => true])
                ->update();

            if (!$actualizar) {
                return $this->response->setJSON([
                    'status'  => false,
                    'mensaje' => 'No fue posible activar la categoría.'
                ]);
            }

            return $this->response->setJSON([
                'status'  => true,
                'id'      => $datos['id'],
                'mensaje' => 'Categoría activada correctamente.'
            ]);
        } catch (\Throwable $e) {

            log_message('error', 'Error activando categoría: ' . $e->getMessage());

            return $this->response->setJSON([
                'status'  => false,
                'mensaje' => 'Ocurrió un error al activar la categoría.'
            ]);
        }
    }
}
