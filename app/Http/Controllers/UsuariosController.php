<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsuariosModel;
use App\ApiResponse as AppApiResponse;

class UsuariosController extends Controller
{
    use AppApiResponse;
    //
    public function index(Request $request)
    {
        $response = null;
        try {
            // $datosValidados = $request->validate([
            //     'sectorName' => 'required|string|max:200',
            //     'fromGiroId' => 'required|integer'
            // ]);
            $response = UsuariosModel::index();
            return $this->successResponse($response, "Datos obtenidos con exito");
        } catch (\Exception $ex) {
            return $this->errorResponse($ex->getMessage(), 500);
        }

    }

    public function ejemploUser(Request $request)
    {
        $response = null;
        try {
            // $response = UsuariosModel::index();
            return $this->successResponse(["kiubo" => "perrota"], "Datos obtenidos con exito");
        } catch (\Exception $ex) {
            return $this->errorResponse($ex->getMessage(), 500);
        }

    }
}
