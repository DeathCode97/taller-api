<?php

namespace App\Http\Controllers;
use App\Models\CitasModel;
use App\ApiResponse as AppApiResponse;
use Illuminate\Http\Request;

class CitasController extends Controller
{
    use AppApiResponse;

    public function index()
    {
        $response = null;
        try {
            $response = CitasModel::index();
            // $response = OrdenesModel::index();
            return $this->successResponse($response, "Datos obtenidos con exito");
        } catch (\Exception $ex) {
            return $this->errorResponse($ex->getMessage(), 500);
        }
    }

    public function update(Request $request, int $id)
    {
        $response = null;
        try {
            $response = CitasModel::actualizar($request->all(), $id);

            if ($response === null) {
                return $this->errorResponse("Cita no encontrada", 404);
            }
             return $this->successResponse($response, "Cita actualizada con éxito");
        } catch (\Exception $ex) {
            return $this->errorResponse($ex->getMessage(), 500);
        }
    }
}
