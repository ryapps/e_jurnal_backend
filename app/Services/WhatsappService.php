<?php

namespace App\Services;

use GuzzleHttp\Client;

class WhatsappService
{
    public function __construct(
        protected Client $client
    ){}

    public function sendMessage(string $number, string $message): array
    {
        $response = $this->client->request('GET', config('services.whatsapp.url'), [
            'query' => [
                'api_key' => config('services.whatsapp.api_key'),
                'sender'  => config('services.whatsapp.sender'),
                'number'  => $number,
                'message' => $message,
            ]
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }
}
