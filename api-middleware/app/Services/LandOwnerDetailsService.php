<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class LandOwnerDetailsService
{
	protected $token;
	protected $baseUrl;
        protected $apiExecMode;

    public function __construct($token)
    {
	    $this->token = $token; // JWT Token from Authentication API
	    $this->apiExecMode = config('services.api_exec_mode');
	    $this->baseUrl = config('services.'.$this->apiExecMode.'.rbih.base_url');
    }

    /**
     * Call Land Owner Details API.
     */

    public function getOwnerDetails(array $params)
    {

     try {
        $url = $this->baseUrl.'/landownerdetails/1.5/en';
        $ch = curl_init($url);

        // Set the options for the cURL request
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response
        curl_setopt($ch, CURLOPT_PROXY, env('PROXY', '10.128.106.4:8080')); // Proxy

        // Prepare headers
        $headers = [
            'Authorization: Bearer ' . $this->token,
            'ts: ' . now()->setTimezone('Asia/Kolkata')->format('Y-m-d\TH:i:sO'),
            'client-id: ' . base64_encode(env('NON_ENC_API_CLIENT_ID')),
            'txncode: ' . $params['txncode'],
            'provider: ' . $params['provider'],
            'scope: ' . ($params['scope'] ?? '1'),
            'consent-id: ' . $params['consent_id'],
            'x-env-route: /sb',
    ];
//	dd($headers);

        // Add state-specific headers
        foreach ($params['state_headers'] ?? [] as $key => $value) {
            $headers[] = "{$key}: {$value}";
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        // Execute the request
        $response = curl_exec($ch);
        // Error handling
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return response()->json(['error' => $error_msg]);
        }

        curl_close($ch);

	$responseArr = json_decode($response, true);
        return response()->json($responseArr);

    	} catch (\Exception $e) {
            return response()->json([
            	'error' => 'Exception: ' . $e->getMessage()
       	    ]);
    	}
    }     
}
