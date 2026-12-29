<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class SchoolLocationService
{
    public function prepareFromGoogleMapsUrl(string $url): array
    {
        $url = trim($url);
        $coordinates = $this->extractCoordinates($url);

        if (! $coordinates) {
            throw ValidationException::withMessages([
                'school_maps_url' => 'Tautan Google Maps tidak valid atau tidak memuat koordinat lokasi. Gunakan tautan lokasi yang berisi titik sekolah.',
            ]);
        }

        return [
            'school_maps_url' => $url,
            'school_latitude' => $coordinates['latitude'],
            'school_longitude' => $coordinates['longitude'],
            'maps_embed' => 'https://www.google.com/maps?q='
                . $coordinates['latitude'] . ',' . $coordinates['longitude']
                . '&output=embed',
        ];
    }

    private function extractCoordinates(string $url): ?array
    {
        $host = strtolower(rtrim((string) parse_url($url, PHP_URL_HOST), '.'));
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        if ($scheme !== 'https' || ! $this->isGoogleMapsHost($host)) {
            return null;
        }

        $coordinates = $this->parseCoordinates($url);

        if (! $coordinates && in_array($host, ['maps.app.goo.gl', 'goo.gl'], true)) {
            $coordinates = $this->resolveShortUrlCoordinates($url);
        }

        return $coordinates;
    }

    private function resolveShortUrlCoordinates(string $url): ?array
    {
        try {
            $response = Http::timeout(10)
                ->withOptions(['allow_redirects' => true])
                ->get($url);

            $resolvedUrl = (string) ($response->handlerStats()['url'] ?? $url);

            return $this->parseCoordinates($resolvedUrl);
        } catch (\Throwable) {
            return null;
        }
    }

    private function isGoogleMapsHost(string $host): bool
    {
        return $host === 'maps.app.goo.gl'
            || $host === 'goo.gl'
            || $host === 'google.com'
            || str_ends_with($host, '.google.com')
            || $host === 'google.co.id'
            || str_ends_with($host, '.google.co.id');
    }

    private function parseCoordinates(string $url): ?array
    {
        $decodedUrl = urldecode($url);
        $patterns = [
            '/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/',
            '/(?:[?&](?:q|ll|sll)=)(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/',
            '/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/',
        ];

        foreach ($patterns as $pattern) {
            if (! preg_match($pattern, $decodedUrl, $matches)) {
                continue;
            }

            $latitude = (float) $matches[1];
            $longitude = (float) $matches[2];

            if (abs($latitude) <= 90 && abs($longitude) <= 180) {
                return [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                ];
            }
        }

        return null;
    }
}
