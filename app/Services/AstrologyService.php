<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AstrologyService
{
    private const CACHE_TTL = 24 * 60 * 60; // 24 hours
    private const IMAGE_CACHE_TTL = 7 * 24 * 60 * 60; // 7 days

    // Note: SIGNS constant removed - API returns sign names directly as strings

    /**
     * Get chart data from Astrology API
     */
    public function getChartData(array $birthData): array
    {
        $cacheKey = $this->generateCacheKey($birthData);
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($birthData) {
            return $this->fetchChartData($birthData);
        });
    }

    /**
     * Get raw API response for debugging
     * Use this in tinker to inspect the actual response structure
     */
    public function getRawResponse(array $birthData): array
    {
        $this->validateCredentials();

        $requestBody = [
            'day' => (int)$birthData['day'],
            'month' => (int)$birthData['month'],
            'year' => (int)$birthData['year'],
            'hour' => (int)$birthData['hour'],
            'min' => (int)$birthData['min'],
            'lat' => (float)$birthData['lat'],
            'lon' => (float)$birthData['lon'],
            'tzone' => (float)$birthData['tzone'],
            'house_type' => 'placidus',
        ];

        $baseUrl = config('services.astrology.base_url', 'https://json.astrologyapi.com/v1');
        $authHeader = $this->getAuthHeader();

        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => $authHeader,
                'Content-Type' => 'application/json',
                'Accept-Language' => 'en',
            ])
            ->post("{$baseUrl}/western_chart_data", $requestBody);

        if (!$response->successful()) {
            $this->handleApiError($response);
        }

        return $response->json();
    }

    /**
     * Get chart image from Astrology API
     * Note: sessionId parameter removed - will be implemented later
     */
    public function getChartImage(array $birthData): string
    {
        $imageCacheKey = $this->generateImageCacheKey($birthData);
        
        return Cache::remember($imageCacheKey, self::IMAGE_CACHE_TTL, function () use ($birthData) {
            return $this->fetchChartImage($birthData);
        });
    }

    /**
     * Fetch chart data from API
     */
    private function fetchChartData(array $birthData): array
    {
        $this->validateCredentials();

        $requestBody = [
            'day' => (int)$birthData['day'],
            'month' => (int)$birthData['month'],
            'year' => (int)$birthData['year'],
            'hour' => (int)$birthData['hour'],
            'min' => (int)$birthData['min'],
            'lat' => (float)$birthData['lat'],
            'lon' => (float)$birthData['lon'],
            'tzone' => (float)$birthData['tzone'],
            'house_type' => 'placidus',
        ];

        $baseUrl = config('services.astrology.base_url', 'https://json.astrologyapi.com/v1');
        $authHeader = $this->getAuthHeader();

        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => $authHeader,
                    'Content-Type' => 'application/json',
                    'Accept-Language' => 'en',
                ])
                ->post("{$baseUrl}/western_chart_data", $requestBody);

            if (!$response->successful()) {
                $this->handleApiError($response);
            }

            $chartData = $response->json();
            if (!$chartData) {
                throw new \Exception('Invalid response from Astrology API');
            }

            // Debug: Dump response structure for inspection
            $houses = $chartData['houses'] ?? [];

            // Flatten all planets from all houses (planets nested in houses)
            $allPlanets = [];
            foreach ($houses as $house) {
                if (isset($house['planets']) && is_array($house['planets'])) {
                    $allPlanets = array_merge($allPlanets, $house['planets']);
                }
            }

            // Extract Sun and Moon from flattened planets
            $sun = $this->extractPlanetData($allPlanets, 'Sun') ?? ['sign' => 'Unknown', 'degree' => 0];
            $moon = $this->extractPlanetData($allPlanets, 'Moon') ?? ['sign' => 'Unknown', 'degree' => 0];
            
            // Extract Rising sign from House 1
            $rising = $this->extractAscendant($houses) ?? ['sign' => 'Unknown', 'degree' => 0];

            // Derive elements (fallback to helper if API does not provide them)
            $sunElement = $this->getElement($sun['sign'] ?? '');
            $moonElement = $this->getElement($moon['sign'] ?? '');
            $risingElement = $this->getElement($rising['sign'] ?? '');

            // Get moon phase from lunar_metrics endpoint
            $moonPhase = $this->getMoonPhase($birthData);
            // Attach elements to planet data
            $sun['element'] = $sunElement;
            $moon['element'] = $moonElement;
            if ($moonPhase) {
                $moon['phase'] = $moonPhase;
            }
            $rising['element'] = $risingElement;

            return [
                'sun' => $sun,
                'rising' => $rising,
                'moon' => $moon,
                'moonPhase' => $moonPhase,
                'chartImageUrl' => null,
            ];
        } catch (\Exception $e) {
            Log::error('Astrology API error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Fetch chart image from API
     * API returns JSON with chart_url field containing the image URL
     */
    private function fetchChartImage(array $birthData): string
    {
        $this->validateCredentials();

        $requestBody = [
            'day' => (int)$birthData['day'],
            'month' => (int)$birthData['month'],
            'year' => (int)$birthData['year'],
            'hour' => (int)$birthData['hour'],
            'min' => (int)$birthData['min'],
            'lat' => (float)$birthData['lat'],
            'lon' => (float)$birthData['lon'],
            'tzone' => (float)$birthData['tzone'],
        ];

        $baseUrl = config('services.astrology.base_url', 'https://json.astrologyapi.com/v1');
        $authHeader = $this->getAuthHeader();

        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => $authHeader,
                    'Content-Type' => 'application/json',
                ])
                ->post("{$baseUrl}/natal_wheel_chart", $requestBody);

            if (!$response->successful()) {
                $this->handleApiError($response);
            }

            $responseData = $response->json();
            if (!$responseData) {
                throw new \Exception('Invalid response from Astrology API');
            }

            $chartUrl = $responseData['chart_url'] ?? null;
            if (!$chartUrl) {
                Log::error('Astrology API chart image response', ['response' => $responseData]);
                throw new \Exception('Chart URL not returned from Astrology API');
            }

            return $chartUrl;
        } catch (\Exception $e) {
            Log::error('Astrology API image error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get moon phase from Astrology API lunar_metrics endpoint
     * Docs: https://astrologyapi.com/western-api-docs/api-ref/143/lunar_metrics
     */
    private function getMoonPhase(array $birthData): ?string
    {
        $this->validateCredentials();

        $requestBody = [
            'day' => (int)$birthData['day'],
            'month' => (int)$birthData['month'],
            'year' => (int)$birthData['year'],
            'hour' => (int)$birthData['hour'],
            'min' => (int)$birthData['min'],
            'lat' => (float)$birthData['lat'],
            'lon' => (float)$birthData['lon'],
            'tzone' => (float)$birthData['tzone'],
        ];

        $baseUrl = config('services.astrology.base_url', 'https://json.astrologyapi.com/v1');
        $authHeader = $this->getAuthHeader();

        try {
            Log::info('🌙 [AstrologyService] Fetching moon phase from lunar_metrics API', [
                'endpoint' => "{$baseUrl}/lunar_metrics",
                'requestBody' => $requestBody,
            ]);

            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => $authHeader,
                    'Content-Type' => 'application/json',
                    'Accept-Language' => 'en',
                ])
                ->post("{$baseUrl}/lunar_metrics", $requestBody);

            if (!$response->successful()) {
                Log::error('🌙 [AstrologyService] lunar_metrics API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                $this->handleApiError($response);
            }

            $data = $response->json();
            if (!$data || !is_array($data)) {
                Log::error('🌙 [AstrologyService] Invalid lunar_metrics response', [
                    'response' => $response->body(),
                ]);
                throw new \Exception('Invalid response from Astrology API (lunar_metrics)');
            }

            $moonPhase = $data['moon_phase'] ?? null;
            
            if ($moonPhase) {
                Log::info('🌙 [AstrologyService] Moon phase retrieved successfully', [
                    'moonPhase' => $moonPhase,
                ]);
            } else {
                Log::warning('🌙 [AstrologyService] moon_phase not found in response', [
                    'responseKeys' => array_keys($data),
                    'responseSample' => json_encode($data),
                ]);
            }

            return $moonPhase;
        } catch (\Exception $e) {
            Log::error('🌙 [AstrologyService] Moon phase error: ' . $e->getMessage(), [
                'exception' => get_class($e),
                'trace' => $e->getTraceAsString(),
            ]);
            // Do not fail the whole chart fetch if moon phase is unavailable
            return null;
        }
    }

    /**
     * Extract planet data from planets array
     * Planets are nested inside houses, so we pass flattened planets array
     */
    private function extractPlanetData(array $planets, string $planetName): ?array
    {
        foreach ($planets as $planet) {
            // Try multiple possible name fields
            $name = strtolower(
                $planet['name'] ?? 
                $planet['full_name'] ?? 
                $planet['planet_name'] ?? 
                $planet['planet'] ?? 
                ''
            );
            
            if ($name === strtolower($planetName)) {
                // Sign is already a string (e.g., 'Leo', 'Scorpio')
                $sign = $planet['sign'] ?? null;
                
                // Try multiple possible degree fields (API uses 'full_degree')
                $degree = $planet['full_degree'] ?? 
                         $planet['normDegree'] ?? 
                         $planet['degree'] ?? 
                         $planet['longitude'] ?? 
                         $planet['long'] ?? 
                         0;
                
                if (!$sign) {
                    return null;
                }
                
                return [
                    'sign' => $sign,
                    'degree' => round((float)$degree, 2),
                ];
            }
        }
        
        return null;
    }

    /**
     * Extract ascendant (rising sign) from houses
     * Rising sign = House 1 sign
     */
    private function extractAscendant(array $houses): ?array
    {
        if (empty($houses)) {
            return null;
        }

        // Find house with house_id === 1
        $firstHouse = null;
        foreach ($houses as $house) {
            $houseId = $house['house_id'] ?? null;
            
            if ($houseId === 1 || $houseId === '1') {
                $firstHouse = $house;
                break;
            }
        }
        
        // Fallback to first house if house_id not found
        if (!$firstHouse && !empty($houses)) {
            $firstHouse = $houses[0];
        }

        if (!$firstHouse) {
            return null;
        }

        // Sign is already a string (e.g., 'Virgo')
        $sign = $firstHouse['sign'] ?? null;
        
        // Try multiple possible degree fields (API uses 'start_degree' for houses)
        $degree = $firstHouse['start_degree'] ?? 
                 $firstHouse['degree'] ?? 
                 $firstHouse['longitude'] ?? 
                 $firstHouse['long'] ?? 
                 0;

        if (!$sign) {
            return null;
        }

        return [
            'sign' => $sign,
            'degree' => round((float)$degree, 2),
        ];
    }

    /**
     * Derive element (Fire, Earth, Air, Water) from a zodiac sign
     * This is a fallback in case the Astrology API does not explicitly provide the element.
     */
    private function getElement(string $sign): string
    {
        $sign = ucfirst(strtolower($sign));

        $fireSigns = ['Aries', 'Leo', 'Sagittarius'];
        $earthSigns = ['Taurus', 'Virgo', 'Capricorn'];
        $airSigns = ['Gemini', 'Libra', 'Aquarius'];
        $waterSigns = ['Cancer', 'Scorpio', 'Pisces'];

        if (in_array($sign, $fireSigns, true)) {
            return 'Fire';
        }
        if (in_array($sign, $earthSigns, true)) {
            return 'Earth';
        }
        if (in_array($sign, $airSigns, true)) {
            return 'Air';
        }
        if (in_array($sign, $waterSigns, true)) {
            return 'Water';
        }

        // Default fallback
        return 'Fire';
    }

    /**
     * Generate cache key for chart data
     */
    private function generateCacheKey(array $birthData): string
    {
        $day = $birthData['day'];
        $month = $birthData['month'];
        $year = $birthData['year'];
        $hour = $birthData['hour'];
        $min = $birthData['min'];
        $lat = $birthData['lat'];
        $lon = $birthData['lon'];
        $tzone = $birthData['tzone'];
        
        return "astrology:{$day}:{$month}:{$year}:{$hour}:{$min}:{$lat}:{$lon}:{$tzone}";
    }

    /**
     * Generate cache key for chart image
     */
    private function generateImageCacheKey(array $birthData): string
    {
        $day = $birthData['day'];
        $month = $birthData['month'];
        $year = $birthData['year'];
        $hour = $birthData['hour'];
        $min = $birthData['min'];
        $lat = $birthData['lat'];
        $lon = $birthData['lon'];
        $tzone = $birthData['tzone'];
        
        return "chart-image:{$day}:{$month}:{$year}:{$hour}:{$min}:{$lat}:{$lon}:{$tzone}";
    }

    /**
     * Get authentication header
     */
    private function getAuthHeader(): string
    {
        $userId = config('services.astrology.user_id');
        $apiKey = config('services.astrology.api_key');
        
        if (!$userId || !$apiKey) {
            throw new \Exception('Astrology API credentials not configured');
        }
        
        $auth = base64_encode("{$userId}:{$apiKey}");
        return "Basic {$auth}";
    }

    /**
     * Validate API credentials
     */
    private function validateCredentials(): void
    {
        $userId = config('services.astrology.user_id');
        $apiKey = config('services.astrology.api_key');
        
        if (!$userId || !$apiKey) {
            throw new \Exception('Astrology API credentials not configured. Please set ASTROLOGY_API_USER_ID and ASTROLOGY_API_KEY.');
        }
    }

    /**
     * Handle API errors
     */
    private function handleApiError($response): void
    {
        $status = $response->status();
        $data = $response->json();
        $message = $data['message'] ?? $data['error'] ?? 'Astrology API error';

        if ($status === 401) {
            throw new \Exception('Invalid Astrology API credentials');
        } elseif ($status === 400) {
            throw new \Exception("Invalid birth data: {$message}");
        } elseif ($status === 429) {
            throw new \Exception('Astrology API rate limit exceeded');
        } elseif ($status >= 500) {
            throw new \Exception('Astrology API server error');
        } else {
            throw new \Exception("Astrology API error: {$message}");
        }
    }
}
