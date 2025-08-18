<?php

namespace App\Http\Controllers\api;

use App\helper\ApiResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\History;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

class AiRequestController extends Controller
{
    protected ApiResponseHelper $apiResponseHelper;

    public function __construct(ApiResponseHelper $apiResponseHelper){
        $this->apiResponseHelper = $apiResponseHelper;
    }

    public function checkAiOrNot(Request $request): JsonResponse
    {
        $request->validate([
            'type' => ['required', 'string', 'in:text,image,video,audio'],
            'value' => [
                'required',
                Rule::when($request->type === 'text', [
                    'string',
                    'min:250',
                    'max:500000',
                ]),
                Rule::when($request->type === 'image', [
                    'file',
                    'mimes:jpg,jpeg,png,webp,heic,heif,tiff',
                    'max:10240', // 10MB
                ]),
                Rule::when($request->type === 'video', [
                    'file',
                    'mimes:mp4,mov,avi,mkv,webm',
                    'max:51200', // 50MB
                ]),
                Rule::when($request->type === 'audio', [
                    'file',
                    'mimes:mp3,wav,aac,flac,ogg',
                    'max:5120', // 5MB
                ]),
            ],
        ]);

        $user = $request->user();
        if ($user->credit <= 0) {
            return response()->json([
                'error' => true,
                'message' => 'You do not have enough credits. Please buy credits.',
            ], 403);
        }

        $type = $request->input('type');
        $apiKey = config('services.aiornot.key');

        $endpointMap = [
            'text'  => 'https://api.aiornot.com/v2/text/sync',
            'image' => 'https://api.aiornot.com/v2/image/sync',
            'video' => 'https://api.aiornot.com/v2/video/sync',
            'audio' => 'https://api.aiornot.com/v2/music/sync',
        ];

        $endpoint = $endpointMap[$type] ?? null;
        $multipart = [];
        $creditsToDeduct = 1;

        if ($type === 'text') {
            $multipart[] = [
                'name'     => 'text',
                'contents' => $request->input('value')
            ];
        } else {
            if (!$request->hasFile('value') || !$request->file('value')->isValid()) {
                return response()->json([
                    'error' => true,
                    'message' => "Invalid or missing {$type} file."
                ], 400);
            }

            $file = $request->file('value');

            $filePath = $file->store("uploads/{$type}", 'public');

            if ($type === 'video') {
                if ($user->credit < $creditsToDeduct) {
                    return response()->json([
                        'error' => true,
                        'message' => "You do not have enough credits for this video. Required: {$creditsToDeduct} credits."
                    ], 403);
                }
            }

            $multipart[] = [
                'name'     => $type,
                'contents' => fopen(storage_path("app/public/{$filePath}"), 'r'),
                'filename' => $file->getClientOriginalName()
            ];
        }

        try {
            $timeout = in_array($type, ['video', 'audio']) ? 120 : 60;

            $response = Http::timeout($timeout)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Accept'        => 'application/json',
                ])
                ->asMultipart()
                ->post($endpoint, $multipart);

            if ($response->successful()) {
                $user->decrement('credit', $creditsToDeduct);

                History::create([
                    'user_id' => $user->id,
                    'type'    => $type,
                    'data'    => $type === 'text' ? $request->input('value') : $filePath,
                    'amount'  => $creditsToDeduct,
                    'response'=> json_encode($response->json())
                ]);

                return $this->apiResponseHelper->myCustomResponse(
                    false,
                    'Success',
                    $response->json()
                );
            }

            return $this->apiResponseHelper->myCustomResponse(
                true,
                'External API error',
                $response->json(),
                $response->status()
            );
        } catch (\Exception $e) {
            return response()->json([
                'error'   => true,
                'message' => 'Something went wrong while connecting to AI API.',
                'details' => $e->getMessage(),
            ], 500);
        }
    }


}
