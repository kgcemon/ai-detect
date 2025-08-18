<?php

namespace App\Http\Controllers\api;

use App\helper\ApiResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\History;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HistoryController extends Controller
{

    protected ApiResponseHelper $apiResponseHelper;

    public function __construct(ApiResponseHelper $apiResponseHelper){
        $this->apiResponseHelper = $apiResponseHelper;
    }


    public function history(Request $request): JsonResponse
    {
        $type = $request->input('type');
        $user = $request->user();

        $query = History::where('user_id', $user->id);

        if (!is_null($type)) {
            $query->where('type', $type);
        }

        $data = $query->orderBy('created_at', 'desc')->paginate(10);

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

    public function lastHistory(Request $request): JsonResponse
    {
        $user = $request->user();
        $data = History::where('user_id', $user->id)->orderBy('created_at', 'desc')->first();
        if ($data) {
            return $this->apiResponseHelper->myCustomResponse(
                false,
                'history',
                $data
            );
        }else{
            return $this->apiResponseHelper->myCustomResponse(
                true,
                'No history Found',
                $data
            );
        }
    }
}
