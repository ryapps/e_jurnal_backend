<?php

namespace App\Services;

use GuzzleHttp\Client;

class FonnteService
{
    public static function sendMessage($target, $message)
    {
        $client = new Client([
            'verify' => false,
            'timeout' => 20,
        ]);

        $response = $client->post(config('services.fonnte.url'), [
            'headers' => [
                'Authorization' => config('services.fonnte.token'),
            ],
            'form_params' => [
                'target' => $target,
                'message' => $message,
            ],
        ]);

        return json_decode($response->getBody(), true);
    }
}
