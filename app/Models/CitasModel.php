<?php

namespace App\Models;
use PDO;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class CitasModel extends Model
{
    //
     public static function index()
    {
        $db = DB::connection()->getPdo();
        $query = "select id, nombre_cliente , telefono_cliente , vehiculo_info , placas , fecha_cita , hora_cita , motivo , estado , notas from citas";
        $statement = $db->prepare($query);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_OBJ);
    }

    public static function actualizar($data, int $id)
    {
        // return $;
        $db = DB::connection()->getPdo();
        $query = "update citas set nombre_cliente = :nombre_cliente, telefono_cliente = :telefono_cliente, vehiculo_info = :vehiculo_info, placas = :placas, fecha_cita = :fecha_cita, hora_cita = :hora_cita, motivo = :motivo, estado = :estado, notas = :notas where id = :id RETURNING id, nombre_cliente, telefono_cliente, vehiculo_info, placas, fecha_cita, hora_cita, motivo, estado, notas";
        $statement = $db->prepare($query);
        $statement->bindParam(':nombre_cliente', $data['nombre_cliente']);
        $statement->bindParam(':telefono_cliente', $data['telefono_cliente']);
        $statement->bindParam(':vehiculo_info', $data['vehiculo_info']);
        $statement->bindParam(':placas', $data['placas']);
        $statement->bindParam(':fecha_cita', $data['fecha_cita']);
        $statement->bindParam(':hora_cita', $data['hora_cita']);
        $statement->bindParam(':motivo', $data['motivo']);
        $statement->bindParam(':estado', $data['estado']);
        $statement->bindParam(':notas', $data['notas']);
        $statement->bindParam(':id', $id);
        $statement->execute();
        $cita = $statement->fetch(PDO::FETCH_ASSOC);
        return $cita === false ? null : $cita;

    }
}
