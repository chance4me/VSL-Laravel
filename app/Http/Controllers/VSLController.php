<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuizSubmissionRequest;
use App\Services\AstrologyService;
use App\Services\InworldService;
use App\Utils\SubtitlePersonalizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Illuminate\View\View;

class VSLController extends Controller
{
    public function __construct(
        private AstrologyService $astrologyService,
        private InworldService $inworldService
    ) {}
    
    /**
     * Show VSL player
     * Note: Session validation removed - will be implemented later
     */
    public function showPlayer(): View
    {
        // Session ID will be passed via query parameter or form data when sessions are implemented
        return view('vsl.player');
    }

    public function submitQuiz(QuizSubmissionRequest $request): JsonResponse
    {
        $userData = $request->validated();

        return response()->json([
            'success' => true,
            'message' => 'Quiz submitted successfully',
            'data' => [
                'userData' => [
                    'name' => $userData['name'],
                    'dateOfBirth' => $userData['dateOfBirth'],
                    'timeOfBirth' => $userData['timeOfBirth'],
                    'birthLocation' => $userData['birthLocation'],
                    'gender' => $userData['gender'],
                    'concern' => $userData['concern'],
                ],
            ],
        ], 201);
    }
    /**
     * Get initial VSL data
     * Note: Session processing will be implemented later
     * Currently accepts userData directly in request
     */
    public function getInitialData(Request $request): JsonResponse
    {
        try {
            Log::info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            Log::info('📥 [VSL Controller] REQUEST: getInitialData');
            Log::info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            Log::info('Request Method:', ['method' => $request->method()]);
            Log::info('Request URL:', ['url' => $request->fullUrl()]);
            Log::info('Request Headers:', $request->headers->all());
            Log::info('All Request Input:', $request->all());
            
            $userData = $request->input('userData');
            
            Log::info('Extracted User Data:', $userData ?? 'null');

            if (!$userData) {
                Log::warning('❌ [VSL Controller] Missing userData');
                return response()->json([
                    'success' => false,
                    'error' => [
                        'message' => 'User data is required',
                    ],
                ], 400);
            }

            // Validate required userData fields
            $requiredFields = ['name', 'dateOfBirth', 'timeOfBirth', 'birthLocation'];
            foreach ($requiredFields as $field) {
                if (!isset($userData[$field])) {
                    return response()->json([
                        'success' => false,
                        'error' => [
                            'message' => "Missing required field: {$field}",
                        ],
                    ], 400);
                }
            }

            // Calculate astrology data
            $birthData = [
                'day' => (int)date('d', strtotime($userData['dateOfBirth'])),
                'month' => (int)date('m', strtotime($userData['dateOfBirth'])),
                'year' => (int)date('Y', strtotime($userData['dateOfBirth'])),
                'hour' => (int)explode(':', $userData['timeOfBirth'])[0],
                'min' => (int)explode(':', $userData['timeOfBirth'])[1],
                'lat' => (float)$userData['birthLocation']['lat'],
                'lon' => (float)$userData['birthLocation']['lng'],
                'tzone' => (float)($userData['birthLocation']['timezone'] ?? -5.0),
            ];
            
            Log::info('Calculated Birth Data:', $birthData);

            $astrologyData = $this->astrologyService->getChartData($birthData);
            Log::info('Astrology Data Retrieved:', [
                'sun' => $astrologyData['sun']['sign'] ?? 'null',
                'moon' => $astrologyData['moon']['sign'] ?? 'null',
                'rising' => $astrologyData['rising']['sign'] ?? 'null',
                'moonPhase' => $astrologyData['moonPhase'] ?? 'null',
                'hasChartImageUrl' => !empty($astrologyData['chartImageUrl']),
            ]);
            
            if (!$astrologyData['chartImageUrl']) {
                Log::info('Fetching chart image URL...');
                $chartImageUrl = $this->astrologyService->getChartImage($birthData);
                $astrologyData['chartImageUrl'] = $chartImageUrl;
                Log::info('Chart Image URL Retrieved:', ['url' => $chartImageUrl]);
            }

            // Load subtitle templates
            $subtitleTemplates = require resource_path('data/subtitleTemplates.php');
            Log::info('Subtitle Templates Loaded:', ['count' => count($subtitleTemplates)]);

            // Personalize all subtitles
            $personalizedSubtitles = SubtitlePersonalizer::personalizeAllSubtitles(
                $userData,
                $astrologyData,
                $subtitleTemplates
            );
            
            Log::info('Subtitles Personalized:', [
                'sceneCount' => count($personalizedSubtitles),
                'sceneIds' => array_keys($personalizedSubtitles),
            ]);

            $responseData = [
                'success' => true,
                'data' => [
                    'name' => $userData['name'],
                    'dateOfBirth' => $userData['dateOfBirth'],
                    'sunSign' => $astrologyData['sun']['sign'] ?? null,
                    'moonSign' => $astrologyData['moon']['sign'] ?? null,
                    'risingSign' => $astrologyData['rising']['sign'] ?? null,
                    'moonPhase' => $astrologyData['moonPhase'] ?? null,
                    'chartImageUrl' => $astrologyData['chartImageUrl'] ?? null,
                    'subtitleContent' => $personalizedSubtitles,
                ],
            ];
            
            Log::info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            Log::info('📤 [VSL Controller] RESPONSE: getInitialData');
            Log::info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            Log::info('Response Data Summary:', [
                'name' => $responseData['data']['name'],
                'dateOfBirth' => $responseData['data']['dateOfBirth'],
                'sunSign' => $responseData['data']['sunSign'],
                'moonSign' => $responseData['data']['moonSign'],
                'risingSign' => $responseData['data']['risingSign'],
                'moonPhase' => $responseData['data']['moonPhase'],
                'chartImageUrl' => $responseData['data']['chartImageUrl'],
                'subtitleContentKeys' => array_keys($responseData['data']['subtitleContent'] ?? []),
            ]);
            Log::info('Full Response (truncated):', [
                'success' => $responseData['success'],
                'data_keys' => array_keys($responseData['data']),
            ]);
            Log::info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

            return response()->json($responseData);
        } catch (\Exception $e) {
            Log::error('VSL Controller error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => [
                    'message' => $e->getMessage(),
                ],
            ], 500);
        }
    }

    /**
     * Get screen audio
     */
    public function getScreenAudio(Request $request): JsonResponse
    {
        try {
            $screenKey = $request->input('sceneId') . '-' . $request->input('screenId');
            
            Log::info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            Log::info("📥 [VSL Controller] REQUEST: getScreenAudio ({$screenKey})");
            Log::info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            Log::info('Request Method:', ['method' => $request->method()]);
            Log::info('Request URL:', ['url' => $request->fullUrl()]);
            Log::info('All Request Input:', $request->all());
            
            $sceneId = $request->input('sceneId');
            $screenId = $request->input('screenId');
            $subtitleText = $request->input('subtitleText');
            $voiceId = $request->input('voiceId', 'Hades');
            
            Log::info('Extracted Parameters:', [
                'sceneId' => $sceneId,
                'screenId' => $screenId,
                'subtitleTextLength' => strlen($subtitleText ?? ''),
                'voiceId' => $voiceId,
            ]);

            if (!$sceneId || !$screenId || !$subtitleText) {
                Log::warning("❌ [VSL Controller] Missing required fields ({$screenKey})");
                return response()->json([
                    'success' => false,
                    'error' => [
                        'message' => 'Scene ID, Screen ID, and subtitle text are required',
                    ],
                ], 400);
            }

            if (strlen($subtitleText) > 2000) {
                Log::warning("❌ [VSL Controller] Subtitle text too long ({$screenKey}): " . strlen($subtitleText));
                return response()->json([
                    'success' => false,
                    'error' => [
                        'message' => 'Subtitle text must be 2000 characters or less',
                    ],
                ], 400);
            }
            
            Log::info("Generating TTS for {$screenKey}...");
            $result = $this->inworldService->generateTTSChunk($subtitleText, $voiceId, 0);
            
            Log::info("TTS Generated for {$screenKey}:", [
                'audioUrl' => $result['audioUrl'] ?? 'null',
                'duration' => $result['duration'] ?? 'null',
                'subtitleCount' => count($result['subtitles'] ?? []),
            ]);

            $responseData = [
                'success' => true,
                'data' => [
                    'sceneId' => $sceneId,
                    'screenId' => $screenId,
                    'audioUrl' => $result['audioUrl'],
                    'subtitle' => [
                        'id' => $result['subtitles'][0]['id'] ?? "subtitle-{$screenId}",
                        'text' => $subtitleText,
                        'startTime' => $result['subtitles'][0]['startTime'] ?? 0,
                        'endTime' => $result['subtitles'][0]['endTime'] ?? $result['duration'],
                        'position' => 'bottom',
                        'words' => $result['subtitles'][0]['words'] ?? [],
                    ],
                    'duration' => $result['duration'],
                ],
            ];
            
            Log::info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            Log::info("📤 [VSL Controller] RESPONSE: getScreenAudio ({$screenKey})");
            Log::info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            Log::info('Response Data:', [
                'sceneId' => $responseData['data']['sceneId'],
                'screenId' => $responseData['data']['screenId'],
                'audioUrl' => $responseData['data']['audioUrl'],
                'duration' => $responseData['data']['duration'],
                'subtitleTextPreview' => substr($responseData['data']['subtitle']['text'], 0, 100) . '...',
            ]);
            Log::info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

            return response()->json($responseData);
        } catch (\Exception $e) {
            Log::error('VSL Controller error generating screen audio: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => [
                    'message' => $e->getMessage() ?: 'Failed to generate screen audio',
                    'retriesExhausted' => true,
                ],
            ], 500);
        }
    }
}
