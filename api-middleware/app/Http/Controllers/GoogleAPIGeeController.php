<?php

namespace App\Http\Controllers;

use App\Services\MahaApiService;
use Illuminate\Http\Request;

class GoogleAPIGeeController extends Controller
{
    protected $mahaApiService;

    public function __construct()
    {
        $this->mahaApiService = app(MahaApiService::class);
    }

    public function GoogleApiGee($vendor, $endPoint)
    {
	$data = request()->all();
	//dd($data);
//dd($endPoint);
        $apigee_endPoint = config('api_proxies.api_proxies.' . $endPoint);
      //  dd($vendor, $apigee_endPoint, $endPoint, $data);
	$response = $this->mahaApiService->GoogleApiGee($data, $apigee_endPoint, $endPoint,$vendor);
	//dd($response);
	return $response;
    }
}

