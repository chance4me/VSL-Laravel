<?php

namespace App\Services;

use App\Utils\TextChunker;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InworldService
{
    private const TTS_CACHE_TTL = 30 * 24 * 60 * 60; // 30 days

    /**
     * Generate TTS for text
     */
    public function generateTTS(string $text, string $voiceId = 'Hades'): array
    {
        if (empty(trim($text))) {
            throw new \Exception('Text is required');
        }

        $chunks = TextChunker::chunkText($text, 2000);
        if (empty($chunks)) {
            throw new \Exception('Text is required');
        }

        if (count($chunks) === 1) {
            return $this->generateSingleChunkTTS($chunks[0], $voiceId);
        }

        return $this->generateMultiChunkTTS($chunks, $voiceId);
    }

    /**
     * Generate TTS for a single chunk
     */
    public function generateTTSChunk(string $chunkText, string $voiceId = 'Hades', int $chunkIndex = 0): array
    {
        if (empty(trim($chunkText))) {
            throw new \Exception('Chunk text is required');
        }

        if (strlen($chunkText) > 2000) {
            throw new \Exception('Chunk text must be 2000 characters or less');
        }

        $cacheKey = $this->generateCacheKey($chunkText, $voiceId);
        
        return Cache::remember($cacheKey, self::TTS_CACHE_TTL, function () use ($chunkText, $voiceId) {
            return $this->fetchTTS($chunkText, $voiceId);
        }) + ['chunkIndex' => $chunkIndex];
    }

    /**
     * Generate TTS for single chunk
     */
    private function generateSingleChunkTTS(string $text, string $voiceId): array
    {
        $cacheKey = $this->generateCacheKey($text, $voiceId);
        
        return Cache::remember($cacheKey, self::TTS_CACHE_TTL, function () use ($text, $voiceId) {
            return $this->fetchTTS($text, $voiceId);
        });
    }

    /**
     * Generate TTS for multiple chunks
     */
    private function generateMultiChunkTTS(array $chunks, string $voiceId): array
    {
        $cacheKey = $this->generateCacheKey(implode(' ', $chunks), $voiceId);
        
        return Cache::remember($cacheKey, self::TTS_CACHE_TTL, function () use ($chunks, $voiceId) {
            $allSubtitles = [];
            $audioChunks = [];
            $currentTime = 0;

            foreach ($chunks as $index => $chunk) {
                $chunkResult = $this->fetchTTS($chunk, $voiceId);
                
                // Extract base64 audio from data URL
                $base64Audio = explode(',', $chunkResult['audioUrl'])[1] ?? '';
                if ($base64Audio) {
                    $audioChunks[] = base64_decode($base64Audio);
                }

                // Adjust subtitle timings
                foreach ($chunkResult['subtitles'] as $subtitle) {
                    $allSubtitles[] = [
                        'id' => ($index + 1) . '_' . ($subtitle['id'] ?? '1'),
                        'text' => $subtitle['text'] ?? '',
                        'startTime' => ($subtitle['startTime'] ?? 0) + $currentTime,
                        'endTime' => ($subtitle['endTime'] ?? 0) + $currentTime,
                        'words' => array_map(function($word) use ($currentTime) {
                            return [
                                'text' => $word['text'] ?? '',
                                'startTime' => ($word['startTime'] ?? 0) + $currentTime,
                                'endTime' => ($word['endTime'] ?? 0) + $currentTime,
                            ];
                        }, $subtitle['words'] ?? []),
                    ];
                }

                $currentTime += $chunkResult['duration'];
            }

            // Combine audio chunks
            $combinedAudio = implode('', $audioChunks);
            $base64Audio = base64_encode($combinedAudio);
            $audioDataUrl = "data:audio/mp3;base64,{$base64Audio}";

            return [
                'audioUrl' => $audioDataUrl,
                'subtitles' => $allSubtitles,
                'duration' => $currentTime,
                'voiceId' => $voiceId,
                'chunks' => count($chunks),
            ];
        });
    }

    /**
     * Fetch TTS from Inworld API
     */
    private function fetchTTS(string $text, string $voiceId): array
    {
        $this->validateCredentials();

        $baseUrl = config('services.inworld.base_url', 'https://api.inworld.ai');
        $authHeader = $this->getAuthHeader();

        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => $authHeader,
                    'Content-Type' => 'application/json',
                ])
                ->post("{$baseUrl}/tts/v1/voice", [
                    'text' => trim($text),
                    'voice_id' => $voiceId,
                    'model_id' => 'inworld-tts-1.5-mini',
                    'timestamp_type' => 'WORD',
                    'audio_config' => [
                        'audio_encoding' => 'MP3',
                    ],
                ]);

            if (!$response->successful()) {
                $this->handleApiError($response);
            }

            $responseData = $response->json();
            return $this->parseInworldResponse($responseData, $text, $voiceId);
        } catch (\Exception $e) {
            Log::error('Inworld API error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Parse Inworld API response
     */
    private function parseInworldResponse(array $responseData, string $text, string $voiceId): array
    {
        if (!isset($responseData['audioContent'])) {
            throw new \Exception('Invalid response from Inworld API');
        }

        $audioContent = $responseData['audioContent'];
        $audioDataUrl = "data:audio/mp3;base64,{$audioContent}";

        $timestampInfo = $responseData['timestampInfo'] ?? [];
        $subtitles = [];
        $estimatedDuration = strlen($text) / 10;

        if (isset($timestampInfo['wordAlignment'])) {
            $wordAlignment = $timestampInfo['wordAlignment'];
            $words = $wordAlignment['words'] ?? [];
            $wordStartTimes = $wordAlignment['wordStartTimeSeconds'] ?? [];
            $wordEndTimes = $wordAlignment['wordEndTimeSeconds'] ?? [];

            if (!empty($words) && !empty($wordStartTimes) && !empty($wordEndTimes)) {
                $wordSubtitles = [];
                foreach ($words as $index => $word) {
                    $wordSubtitles[] = [
                        'text' => $word,
                        'startTime' => $wordStartTimes[$index] ?? 0,
                        'endTime' => $wordEndTimes[$index] ?? 0,
                    ];
                }

                $subtitles = [[
                    'id' => '1',
                    'text' => implode(' ', $words),
                    'startTime' => $wordStartTimes[0] ?? 0,
                    'endTime' => end($wordEndTimes) ?: $estimatedDuration,
                    'words' => $wordSubtitles,
                ]];

                $estimatedDuration = end($wordEndTimes) ?: $estimatedDuration;
            }
        }

        if (empty($subtitles)) {
            $subtitles = [[
                'id' => '1',
                'text' => substr($text, 0, min(100, strlen($text))),
                'startTime' => 0.0,
                'endTime' => $estimatedDuration,
            ]];
        }

        return [
            'audioUrl' => $audioDataUrl,
            'subtitles' => $subtitles,
            'duration' => $estimatedDuration,
            'voiceId' => $voiceId,
        ];
    }

    /**
     * Generate cache key
     */
    private function generateCacheKey(string $text, string $voiceId): string
    {
        $textHash = substr(md5($text), 0, 20);
        return "tts:{$textHash}:{$voiceId}";
    }

    /**
     * Get authentication header
     */
    private function getAuthHeader(): string
    {
        $apiKey = config('services.inworld.api_key');
        
        if (!$apiKey) {
            throw new \Exception('Inworld API key not configured');
        }
        
        return "Basic {$apiKey}";
    }

    /**
     * Validate API credentials
     */
    private function validateCredentials(): void
    {
        $apiKey = config('services.inworld.api_key');
        
        if (!$apiKey) {
            throw new \Exception('Inworld API credentials not configured. Please set INWORLD_API_KEY.');
        }
    }

    /**
     * Handle API errors
     */
    private function handleApiError($response): void
    {
        $status = $response->status();
        $data = $response->json();
        $message = $data['message'] ?? $data['error'] ?? 'Inworld API error';

        if ($status === 401) {
            throw new \Exception('Invalid Inworld API credentials');
        } elseif ($status === 400) {
            throw new \Exception("Invalid request: {$message}");
        } elseif ($status === 429) {
            throw new \Exception('Inworld API rate limit exceeded');
        } elseif ($status >= 500) {
            throw new \Exception('Inworld API server error');
        } else {
            throw new \Exception("Inworld API error: {$message}");
        }
    }
}
