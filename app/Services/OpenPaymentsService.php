<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Ramsey\Uuid\Uuid;

class OpenPaymentsService
{
    protected $clientId;
    protected $privateKeyPath;
    protected $walletUrl;

    public function __construct()
    {
        $this->clientId = env('OPEN_PAYMENTS_CLIENT_ID');
        $this->privateKeyPath = storage_path('keys/private.key');
        $this->walletUrl = 'https://wallet.interledger-test.dev';
    }

    public function processDonation(array $data)
    {
        try {
            $accessToken = $this->getAccessToken();
            // Aquí construiremos la lógica de la donación en los siguientes pasos
            return ['success' => true, 'message' => 'Token simulado obtenido!', 'token' => $accessToken];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function getAccessToken()
    {
        // *** SIMULACIÓN (MOCK) ***
        // Devolvemos un token de acceso falso para poder continuar el desarrollo.
        // Esto nos permite construir el resto del flujo sin que la autenticación nos bloquee.
        return 'TOKEN_DE_ACCESO_FALSO_PARA_DESARROLLO';
    }
    public function createDonationQuote(array $donationData)
    {
        // Obtenemos nuestro token de acceso (actualmente es el falso)
        $accessToken = $this->getAccessToken();

        // --- IMPORTANTE ---
        // Este es el "payment pointer" del proyecto que recibirá el dinero.
        // Por ahora, usaremos uno de ejemplo. Deberás crear una segunda cuenta en la
        // billetera de prueba para obtener un payment pointer real al que donar.
        $receiverPaymentPointer = '$ilp.interledger-test.dev/a_la_cuenta_del_proyecto';

        // Hacemos la llamada a la API para crear la cotización
        $response = Http::withToken($accessToken) // Usamos el token para autorizar
            ->withHeaders([
                'Content-Type' => 'application/json'
            ])
            ->post($this->walletUrl . '/quotes', [
                'receiver' => $receiverPaymentPointer,
                'sendAmount' => [
                    'value' => (string) $donationData['amount'], // El monto del formulario
                    'assetCode' => 'EUR', // Moneda de la cuenta de prueba
                    'assetScale' => 2
                ]
            ]);

        if ($response->failed()) {
            throw new \Exception('Error al crear la cotización: ' . $response->body());
        }

        // Si todo sale bien, devolvemos la respuesta de la cotización
        return $response->json();
    }
}