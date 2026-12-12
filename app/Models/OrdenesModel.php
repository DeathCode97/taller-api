<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use PDO;

class OrdenesModel extends Model
{
    public static function obtenerEstadisticas()
    {
        $db = DB::connection()->getPdo();
        $query = "
            SELECT json_build_object(
                'abierta',    COUNT(*) FILTER (WHERE estado = 'abierta'),
                'en_proceso', COUNT(*) FILTER (WHERE estado = 'en_proceso'),
                'lista',      COUNT(*) FILTER (WHERE estado = 'lista'),
                'entregada',  COUNT(*) FILTER (WHERE estado = 'entregada')
            ) AS resumen_estados
            FROM public.ordenes_servicio;
        ";
        $statement = $db->prepare($query);
        $statement->execute();
        $obj = $statement->fetch(PDO::FETCH_OBJ);
        // var_dump($obj->resumen_estados); 
        // echo $obj->resumen_estados;
        return json_decode($obj->resumen_estados);
        // return $statement->fetchAll(PDO::FETCH_OBJ);
    }

    public static function index()
    {
        $db = DB::connection()->getPdo();
        $query = "SELECT
                o.id,
                'OS-' || LPAD(o.numero_orden::text, 4, '0') AS numero_orden,
                o.estado,
                o.descripcion_falla,
                c.nombre AS cliente_nombre,
                u.marca || ' ' || u.modelo AS unidad_label,
                TO_CHAR(o.created_at AT TIME ZONE 'America/Mexico_City', 'YYYY-MM-DD HH24:MI:SS') AS created_at
            FROM public.ordenes_servicio o
            INNER JOIN public.clientes c
                ON c.id = o.cliente_id
            INNER JOIN public.unidades u
                ON u.id = o.unidad_id
            ORDER BY o.created_at DESC
            LIMIT 5;";
        $statement = $db->prepare($query);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_OBJ);
    }
}
