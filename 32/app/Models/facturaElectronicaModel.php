<?php

namespace App\Models;

use CodeIgniter\Model;

class facturaElectronicaModel extends Model
{
    protected $table      = 'documento_electronico';
    // Uncomment below if you want add primary key
    // protected $primaryKey = 'id';
    protected $allowedFields = [
        'nit_cliente',
        'estado',
        'tipo',
        'tipo_factura',
        'tipo_operacion',
        'tipo_ambiente',
        'id_status',
        'numero',
        'fecha',
        'hora',
        'fecha_limite',
        'numero_items',
        'total',
        'neto',
        'moneda',
        'id_resolucion',
        'metodo_pago',
        'medio_pago',
        'fecha_pago',
        'version_ubl',
        'version_dian',
        'transaccion_id',
        'id_caja',
        'cancelled',
        'fecha_y_hora_factura_venta',
        'id_apertura',
        'propina',
        'id_apertura',
        'qrcode',
        'cufe',
        'pdf_url',
        'nota'
    ];

    public function insertar($datos)
    {
        $Nombres = $this->db->table('documento_electronico');
        $Nombres->insert($datos);

        return $this->db->insertID();
    }

    public function  dian_ceptado()
    {
        $datos = $this->db->query("
        SELECT
        COUNT(id) AS dian_aceptado
        FROM
                documento_electronico
        WHERE
         id_status = 2
    ");
        return $datos->getResultArray();
    }
    public function  dian_no_enviado()
    {
        $datos = $this->db->query("
            SELECT
            COUNT(id) AS dian_no_enviado
            FROM
                    documento_electronico
            WHERE
            id_status = 1  
    ");
        return $datos->getResultArray();
    }
    public function  dian_rechazado()
    {
        $datos = $this->db->query("
        SELECT
        COUNT(id) AS dian_rechazado
        FROM
                documento_electronico
        WHERE
         id_status = 3
    ");
        return $datos->getResultArray();
    }
    public function  dian_error()
    {
        $datos = $this->db->query("
        SELECT
        COUNT(id) AS dian_error
        FROM
                documento_electronico
        WHERE
         id_status = 4
    ");
        return $datos->getResultArray();
    }
    public function  dian_estado_error($id_estado)
    {
        $datos = $this->db->query("
        SELECT fecha,
            nit_cliente,
            numero,
            neto,
            cliente.nombrescliente
        FROM documento_electronico
        INNER JOIN cliente ON documento_electronico.nit_cliente = cliente.nitcliente
        WHERE id_status= $id_estado
    ");
        return $datos->getResultArray();
    }

    public function  inicial_final($id_inicial, $id_final)
    {
        $datos = $this->db->query("
     SELECT 
    (SELECT numero 
     FROM documento_electronico 
     WHERE id BETWEEN $id_inicial AND $id_final
     AND numero LIKE 'FESP%' 
     ORDER BY CAST(SUBSTRING(numero, 5, LENGTH(numero) - 4) AS INTEGER) ASC 
     LIMIT 1) AS primer_registro,
     
    (SELECT numero 
     FROM documento_electronico 
     WHERE id BETWEEN $id_inicial AND $id_final
     AND numero LIKE 'FESP%' 
     ORDER BY CAST(SUBSTRING(numero, 5, LENGTH(numero) - 4) AS INTEGER) DESC 
     LIMIT 1) AS ultimo_registro;

    ");
        return $datos->getResultArray();
    }
    public function  id_inicial_final($fecha_inicial, $fecha_final)
    {
        $datos = $this->db->query("
        SELECT MIN(id) AS id_minimo, MAX(id) AS id_maximo
        FROM documento_electronico
            WHERE fecha BETWEEN '$fecha_inicial' AND '$fecha_final';
    ");
        return $datos->getResultArray();
    }
    public function  total_venta($fecha_inicial, $fecha_final)
    {
        $datos = $this->db->query("
        select sum (valor) as total_venta from pagos where fecha between '$fecha_inicial' and '$fecha_final';
    ");
        return $datos->getResultArray();
    }
    public function  getFacturasTrasmitidas($id_inicial, $id_final)
    {
        $datos = $this->db->query("
        SELECT id 
        FROM documento_electronico 
        WHERE id_status = 2 
        AND transaccion_id IS NOT NULL 
        AND transaccion_id != ''
        AND id BETWEEN $id_inicial AND $id_final order by id asc;
    ");
        return $datos->getResultArray();
    }

    public function  getDatosFectura($id)
    {
        $datos = $this->db->query("
    SELECT 
    cliente.nombrescliente,
    documento_electronico.fecha_limite,
    documento_electronico.numero,
    documento_electronico.id,
    documento_electronico.medio_pago,
    documento_electronico.metodo_pago,
    medio_pago.nombre_comercial AS nombre_medio_pago,
    nit_cliente
FROM 
    documento_electronico
INNER JOIN 
    cliente 
    ON documento_electronico.nit_cliente = cliente.nitcliente
INNER JOIN 
    medio_pago  
    ON documento_electronico.medio_pago = medio_pago.codigo
WHERE 
    documento_electronico.id = $id;


    ");
        return $datos->getResultArray();
    }

    public function  getDatosFecturaPos($id, $id_estado)
    {
        $datos = $this->db->query("
 SELECT 
    cliente.nombrescliente,
    pagos.fecha as fecha_limite,
    pagos.documento as numero,
    pagos.id,
    pagos.id_clase_pago as medio_pago,
    pagos.forma_pago as metodo_pago,
    pagos.nit_cliente
FROM 
    pagos
INNER JOIN 
    cliente 
    ON pagos.nit_cliente = cliente.nitcliente

WHERE 
    pagos.id_factura = $id and id_estado=$id_estado


    ");
        return $datos->getResultArray();
    }

    public function  getDocumento($id)
    {
        $datos = $this->db->query("
            SELECT nit_cliente,
                numero,
                fecha,
                cliente.nombrescliente,
                neto+propina as total, 
                propina 
            FROM documento_electronico
            INNER JOIN cliente ON cliente.nitcliente=documento_electronico.nit_cliente
            WHERE documento_electronico.id=$id
    ");
        return $datos->getResultArray();
    }

    public function  regIniRegFin($idInicial, $idFinal)
    {
        $datos = $this->db->query("
   WITH numeros AS (
    SELECT numero,
           CAST(REGEXP_REPLACE(numero, '\D', '', 'g') AS INTEGER) AS num_valor
    FROM documento_electronico
    WHERE id BETWEEN $idInicial AND $idFinal
)
SELECT 
    (SELECT numero FROM numeros ORDER BY num_valor ASC LIMIT 1) AS minimo,
    (SELECT numero FROM numeros ORDER BY num_valor DESC LIMIT 1) AS maximo;



    ");
        return $datos->getResultArray();
    }

    public function  getClienteFacturas($nit)
    {
        $datos = $this->db->query("
       SELECT 
            id
        FROM 
            documento_electronico
        WHERE 
            nit_cliente = '$nit'
            AND id_status = 2;
    ");
        return $datos->getResultArray();
    }
    /*    public function  getProductos($id)
    {
        $datos = $this->db->query("
                SELECT producto.nombreproducto,
                kardex.codigo,
                kardex.cantidad,
                kardex.iva,
                kardex.ico,
                kardex.valor,
                kardex.total,

            FROM kardex
            INNER JOIN producto ON producto.codigointernoproducto= kardex.codigo
            WHERE id_factura = $id
            AND id_estado =8 ;
    "); */
    public function  getProductos($id)
    {
        $datos = $this->db->query("
                        SELECT codigo, descripcion, unidad_medida, cantidad, 
                            costo, iva, icn, precio_unitario, neto, total,  
                            imp_ic
                        FROM item_documento_electronico
                        WHERE id_de =$id;
    ");
        return $datos->getResultArray();
    }
    public function  idUnidadMedida($codigo)
    {
        $datos = $this->db->query("
            select idvalor_unidad_medida from producto_medida where codigointernoproducto='$codigo';

    ");
        return $datos->getResultArray();
    }

    public function  valorUnidad($id)
    {
        $datos = $this->db->query("
            select codigo from valor_unidad_medida where idunidad_medida=$id;

    ");
        return $datos->getResultArray();
    }
    public function  getDescuento($id)
    {
        $datos = $this->db->query("
            select valor,concepto from documento_electronico_descuento where id_de = $id

    ");
        return $datos->getResultArray();
    }

    public function  getInicialFinal($id_apertura)
    {
        $datos = $this->db->query("
                    SELECT
            (ARRAY_AGG(numero ORDER BY consecutivo ASC))[1] AS numero_inicial,
            (ARRAY_AGG(numero ORDER BY consecutivo DESC))[1] AS numero_final
        FROM (
            SELECT
                numero,
                SUBSTRING(numero FROM '[0-9]+$')::BIGINT AS consecutivo
            FROM documento_electronico
            WHERE id_apertura = $id_apertura 
            AND numero ~ '^[A-Za-z]+[0-9]+$'
        ) AS facturas;
    ");
        return $datos->getResultArray();
    }
}
