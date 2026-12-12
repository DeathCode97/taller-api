<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Models\OrdenesModel;  
use App\ApiResponse as AppApiResponse;

class OrdenesServicioController extends Controller
{
    use AppApiResponse;
    public function obtenerEstadisticas()
    {
        $response = null;
        try {
            $response = OrdenesModel::obtenerEstadisticas();
            return $this->successResponse($response, "Datos obtenidos con exito");
        } catch (\Exception $ex) {
            return $this->errorResponse($ex->getMessage(), 500);
        }

    }
    

    public function index()
    {
        $response = null;
        try {
            $response = OrdenesModel::index();
            return $this->successResponse($response, "Datos obtenidos con exito");
        } catch (\Exception $ex) {
            return $this->errorResponse($ex->getMessage(), 500);
        }
    }
}
