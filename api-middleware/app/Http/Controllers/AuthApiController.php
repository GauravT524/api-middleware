<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthApiService;
use App\Services\RBIHAuthService;

class AuthApiController extends Controller
{
    protected $authApiService;

    public function __construct(AuthApiService $authApiService)
    {
	    $this->authApiService = $authApiService;

    }

    public function getToken(RBIHAuthService $rbih)
    {
        //$response = $this->authApiService->getAccessToken();
	$token = $rbih->getAccessToken();
        return response()->json($response);
    }
}
