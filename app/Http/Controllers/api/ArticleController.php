<?php

namespace App\Http\Controllers\api;

use App\helper\ApiResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\Article;

class ArticleController extends Controller
{
    protected ApiResponseHelper $apiResponseHelper;
    public function __construct(ApiResponseHelper $apiResponseHelper){
        $this->apiResponseHelper = $apiResponseHelper;
    }

    public function index()
    {
        $data = Article::where('status', 1)->paginate(10);
        if (count($data->items()) > 0) {
            return $this->apiResponseHelper->myCustomResponse(
                false,
                'Data Found Successfully',
                [
                    'data' => $data->items(),
                    'total' => $data->total(),
                    'current_page' => $data->currentPage(),
                    'last_page' => $data->lastPage(),
                    'per_page' => $data->perPage(),
                    'total_page' => $data->lastPage()
                ]
            );
        }else{
            return $this->apiResponseHelper->myCustomResponse(
                true,
                'No Data Found',
                null
            );
        }
    }
}
