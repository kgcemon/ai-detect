<?php

namespace App\Http\Controllers;

use App\helper\ApiResponseHelper;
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
            'type' => ['required', 'string', 'in:text,image'],
            'value' => [
                'required',
                Rule::when($request->type == 'text', [
                    'string',
                    'min:250',
                    'max:500000',
                ]),
                Rule::when($request->type === 'image', [
                    'file',
                    'mimes:jpg,jpeg,png,webp,heic,heif,tiff',
                    'max:10240',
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
        $endpoint = null;

        if ($type== 'text'){
            $data = $request->input('value');
            $endpoint = 'https://api.aiornot.com/v2/text/sync';
        }elseif ($type== 'image'){
            $endpoint = 'https://api.aiornot.com/v2/image/sync';
        }elseif ($type== 'video'){
            $endpoint = 'https://api.aiornot.com/v2/video/sync';
        }

        $multipart = [];

        if ($type === 'text') {
            $multipart[] = [
                'name' => 'text',
                'contents' => $request->input('value')
            ];
        } elseif ($type === 'image') {
            if (!$request->hasFile('value') || !$request->file('value')->isValid()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Invalid or missing image file.'
                ], 400);
            }

            $image = $request->file('value');

            $request->validate([
                'value' => 'image|max:5120', // 5MB
            ]);

            $multipart[] = [
                'name' => 'image',
                'contents' => fopen($image->getRealPath(), 'r'),
                'filename' => $image->getClientOriginalName()
            ];
        }

        try {
            $response = Http::timeout(1000)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Accept' => 'application/json',
            ])
                ->asMultipart()
                ->post($endpoint, $multipart);

            if ($response->successful()) {
                $user->decrement('credit');
                 History::create([
                     'user_id' => $user->id,
                     'type' => $type,
                     'data' => $type === 'text' ? $request->input('value') : $image->getClientOriginalName(),
                     'amount' => 1,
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
                'error' => true,
                'message' => 'Something went wrong while connecting to AI API.',
                'details' => $e->getMessage(),
            ], 500);
        }
    }

    public function history(Request $request): JsonResponse{
        $user = $request->user();
        $data = History::where('user_id', $user->id)->orderBy('created_at', 'desc')->paginate(10);
        return $this->apiResponseHelper->myCustomResponse(
            false,
            'history',
            [
                'data' => $data->items(),
                    'total' => $data->total(),
                    'current_page' => $data->currentPage(),
                    'per_page' => $data->perPage(),
                    'last_page' => $data->lastPage(),
                    'from' => $data->firstItem(),
                    'to' => $data->lastItem()
            ]
        );
    }
}
