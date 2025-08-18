<?php

namespace App\Http\Controllers\api;

use App\helper\ApiResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\AppDashboardData;
use App\Models\Article;

class AppDashboardController extends Controller
{
    protected ApiResponseHelper $apiResponseHelper;
    public function __construct(ApiResponseHelper $apiResponseHelper){
        $this->apiResponseHelper = $apiResponseHelper;
    }

    public function index()
    {
        $data = AppDashboardData::where('status', 1)->get();
        if (count($data) > 0) {
            return $this->apiResponseHelper->myCustomResponse(
                false,
                'Data Found Successfully',
                $data,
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
