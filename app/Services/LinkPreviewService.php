<?php
namespace App\Services;

use GuzzleHttp\Client;

class LinkPreviewService
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 10,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (LinkPreviewBot)',
                'Accept' => 'text/html,application/xhtml+xml',
            ],
        ]);
    }

// Mengambil gambar, judul, dan deskripsi dari URL
    public function getPreview(string $url): array
    {
        $response = $this->client->get($url);

        $html = (string) $response->getBody();

        $meta = $this->parseOpenGraph($html);

        return [
            'url' => $url,
            'title' => $meta['og:title'] ?? $meta['title'] ?? null,
            'image' => $meta['og:image'] ?? null,
            'description' => $meta['og:description'] ?? null,
            'site_name' => $meta['og:site_name'] ?? null,
        ];
    }

    // Mengambil data metadata dari HTML halaman.
    private function parseOpenGraph(string $html): array
    {
        $dom = new \DOMDocument();

        @$dom->loadHTML($html);

        $result = [];

        foreach ($dom->getElementsByTagName('meta') as $meta) {
            $property = $meta->getAttribute('property') ?: $meta->getAttribute('name');
            $content  = $meta->getAttribute('content');

            if ($property && $content) {
                $result[$property] = $content;
            }
        }

        $titles = $dom->getElementsByTagName('title');
        if ($titles->length > 0) {
            $result['title'] = $titles->item(0)->textContent;
        }

        return $result;
    }
}
