<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OpenPaymentsService; 
class DonationController extends Controller
{
   
    public function testAuthentication()
    {
        
        $paymentService = new OpenPaymentsService();

        
        $result = $paymentService->processDonation([]); 

        
        return response()->json($result);
    }
    public function processNewDonation(Request $request)
    {
        // 1. Validar los datos que llegan desde React (monto, email, etc.)
        $validatedData = $request->validate([
            'amount' => 'required|numeric|min:1',
            'selectedProject' => 'required|string',
            // Añade aquí otras validaciones que necesites
        ]);

        // 2. Crear una instancia de nuestro servicio
        $paymentService = new OpenPaymentsService();

        // 3. Llamar a un nuevo método en el servicio para manejar la donación
        // (Crearemos este método en el siguiente paso)
        $result = $paymentService->createDonationQuote($validatedData);
        
        // 4. Devolver el resultado al frontend
        return response()->json($result);
    }
}