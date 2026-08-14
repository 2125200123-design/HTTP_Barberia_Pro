<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaypalController extends Controller
{
    private function getAccessToken()
    {
        $response = Http::asForm()
            ->withBasicAuth(
                env('PAYPAL_CLIENT_ID'),
                env('PAYPAL_CLIENT_SECRET')
            )
            ->post($this->paypalUrl() . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials'
            ]);

        if (!$response->successful()) {
            throw new \Exception('No se pudo autenticar con PayPal.');
        }

        return $response->json()['access_token'];
    }


    private function paypalUrl()
    {
        return env('PAYPAL_MODE') === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }


    public function createOrder(Request $request)
    {
        try {

            $token = $this->getAccessToken();


            $response = Http::withToken($token)
                ->post(
                    $this->paypalUrl() . '/v2/checkout/orders',
                    [

                        'intent' => 'CAPTURE',

                        'purchase_units' => [
                            [
                                'amount' => [
                                    'currency_code' => 'MXN',
                                    'value' => number_format(
                                        $request->total,
                                        2,
                                        '.',
                                        ''
                                    )
                                ]
                            ]
                        ]

                    ]
                );


            if (!$response->successful()) {

                return response()->json([

                    'error' => 'No se pudo crear la orden',

                    'paypal' => $response->json()

                ],500);

            }


            return response()->json(
                $response->json()
            );


        } catch(\Exception $e) {


            return response()->json([

                'error' => $e->getMessage()

            ],500);


        }
    }

    public function captureOrder(Request $request)
{
    try {

        $token = $this->getAccessToken();

        $orderId = $request->input('orderID');

        if (!$orderId) {
            return response()->json([
                'error' => 'No se recibió el ID de la orden de PayPal.'
            ], 400);
        }

        $response = Http::withToken($token)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])
            ->send(
                'POST',
                $this->paypalUrl() .
                "/v2/checkout/orders/{$orderId}/capture",
                [
                    'body' => '{}'
                ]
            );


        if (!$response->successful()) {

            return response()->json([
                'error' => 'No se pudo capturar el pago.',
                'status' => $response->status(),
                'paypal' => $response->json(),
                'body' => $response->body()
            ], 500);
        }


        $data = $response->json();


        $captureId =
            $data['purchase_units'][0]['payments']['captures'][0]['id']
            ?? null;


        return response()->json([

            'success' => true,

            'order_id' => $orderId,

            'capture_id' => $captureId

        ]);


    } catch (\Exception $e) {

        return response()->json([

            'error' => $e->getMessage()

        ], 500);
    }
}
}