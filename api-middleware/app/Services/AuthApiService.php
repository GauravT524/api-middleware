<?php

namespace App\Services;

use phpseclib3\Crypt\RSA;
use Illuminate\Support\Facades\Http;

use Illuminate\Support\Str;

class AuthApiService
{
    protected $clientId;
    protected $clientSecret;
    //protected $platformPublicKey;
    protected $baseAuthUrl;
    protected $apiExecMode;
    protected $sessionKey;
    protected $sessionId;

    public function __construct()
    {
        $this->clientId = env('API_CLIENT_ID');
	$this->clientSecret = env('API_CLIENT_SECRET');
	$this->sessionKey = env('SESSION_KEY');
        $this->sessionId = env('SESSION_ID');
	$this->apiExecMode = config('services.api_exec_mode');
	$this->baseAuthUrl = config('services.'.$this->apiExecMode.'.rbih.base_auth_url'); 
    }

    public function getAccessToken()
    {
        try {
            $aesKey = Str::random(32);
            $iv = Str::random(12);
            $clientId = $this->clientId;
            $clientSecret = $this->clientSecret;
	    
	    $url = $this->baseAuthUrl."/authentication/oauth2/1.2/token";
            $ch = curl_init($url);
            // Set the options for the cURL request
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response instead of outputting
            curl_setopt($ch, CURLOPT_POST, true); // This is a POST request
            curl_setopt($ch, CURLOPT_PROXY, env('PROXY', '10.128.106.4:8080'));
            // Set headers
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'session-id: ' . $this->sessionId,
                'session-key: ' . $this->sessionKey,
                'Content-Type: application/json',
                'client-id:' . $this->clientId,
                'client-secret:' . $this->clientSecret,
            ]);
            // Execute the request and get the response
            $response = curl_exec($ch);
            // Check for any errors
            if (curl_errno($ch)) {
                $error_msg = curl_error($ch);
                dd($error_msg);
            }
	    $responseArr = json_decode($response, true);
		   return response()->json($responseArr);

        } catch (\Exception $e) {
            return [
                'error' => 'Exception: ' . $e->getMessage()
            ];
        }
    }
}
