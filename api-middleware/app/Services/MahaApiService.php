<?php

namespace App\Services;

use App\Models\ApiLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MahaApiService
{
    protected $baseUrl;
    protected $apiEnv;
    protected $apiExecutionMode;
    protected $mahaApiDecKey;
    protected $mahaApiDecKeyStmt;
    protected $cbsAPIKey;
    protected $cbsAPIIV;
    protected $mahaApiDecIV;

    public function __construct()
    {

        $this->apiEnv            = config('services.maha_api.api_env');
        $this->apiExecutionMode  = config('services.maha_api.api_exec_mode');
        $this->mahaApiDecKeyStmt = config('services.maha_api.' . $this->apiExecutionMode . '.dec_kvm_key_stmt');
        $this->mahaApiDecKey     = config('services.maha_api.' . $this->apiExecutionMode . '.dec_kvm_key');
        $this->mahaApiDecIV      = config('services.maha_api.' . $this->apiExecutionMode . '.dec_kvm_iv');
        $this->baseUrl           = config('services.maha_api.' . $this->apiExecutionMode . '.baseurl');
        $this->cbsAPIKey         = config('services.maha_api.' . $this->apiExecutionMode . '.cbs_api_key');
        $this->cbsAPIIV          = config('services.maha_api.' . $this->apiExecutionMode . '.cbs_api_iv');
        //dd($this->mahaApiDecKeyStmt, $this->mahaApiDecKey, $this->mahaApiDecIV);
    }
    protected function handleResponse($response)
    {
        if ($response->successful()) {
            return $response->json();
        }
        throw new \Exception('API request failed with status ' . $response->status());
    }
    private function logToDB($logArr = [])
    {
        $log = new ApiLog();

        $log->process_type   = $logArr['processType'];
        $log->process_owner  = '';
        $log->process_id     = $logArr['processId'];
        $log->app_id         = $logArr['appId'];
        $log->api_name       = $logArr['processType'];
        $log->vendor         = $logArr['vendor'];
        $log->api_endpoint   = $logArr['endpoint'];
        $log->request_json   = $logArr['request'];
        $log->response_json  = $logArr['response'];
        $log->api_status     = $logArr['apiStatus'];
        $log->process_status = $logArr['processStatus'];

        $logResult = $log->save();
        return $logResult;
    }
    protected function post($endpoint, $header = [], $data = [], $logArr = [])
    {
    
/*	
	 dd($this->baseUrl . $endpoint, $data,[
            'Authorization' => $header['auth'],
            'Content-Type'  => 'application/json',
            'Channel'       => $header['Channel'] ?? 'LOANTAP',
    ]);
 */	
        $response = Http::withHeaders([
            'Authorization' => $header['auth'],
            'Content-Type'  => 'application/json',
            'Channel'       => $header['Channel'] ?? 'LOANTAP',
        ])
            ->withOptions([
                'verify' => false, // This disables SSL certificate verification
            ])
            ->post($this->baseUrl . $endpoint, $data);
        $logArr['response'] = $response->body();
        $logArr['request']  = json_encode($data);
        $logArr['endpoint'] = $this->baseUrl . $endpoint;
	//dd($endpoint,$response->body());
	if ($response->body()) {
            $logArr['processStatus'] = 'completed';
        } else {
            $logArr['processStatus'] = 'failed';
        }
        if ($response->status() == 200) {
            $logArr['apiStatus'] = 'success';
        } else {
            $logArr['apiStatus'] = 'error';
        }
        //$this->logToDB($logArr);
        return $this->handleResponse($response);
    }

    protected function postAsForm($endpoint, $data = [], $logArr = [])
    {
	//dd($this->baseUrl . $endpoint, $data);
       $response = Http::asForm([
            'Content-Type' => 'application/x-www-form-urlencoded',
        ])->withOptions([
            'verify' => false, // This disables SSL certificate verification
        ])->post($this->baseUrl .'/'. $endpoint, $data);
        $logArr['response'] = $response->body();
        $logArr['request']  = json_encode($data);
        $logArr['endpoint'] = $this->baseUrl . $endpoint;
	//dd($response->body());
        if ($response->body()) {
            $logArr['processStatus'] = 'completed';
        } else {
            $logArr['processStatus'] = 'failed';
        }
        if ($response->status() == 200) {
            $logArr['apiStatus'] = 'success';
        } else {
            $logArr['apiStatus'] = 'error';
        }
        //$this->logToDB($logArr);
        return $this->handleResponse($response);
    }

    private function decryptResponse($apiResponse)
    {
        $encByteArray = base64_decode($apiResponse['encRes']);

        $secretKey = mb_substr($this->cbsAPIKey, 0, 32, '8bit'); // Ensure key is32 bytes (256 bits)
        $iv        = mb_substr($this->cbsAPIIV, 0, 16, '8bit');  // Ensure IV is 16 bytes

        $cipher  = openssl_get_cipher_methods('AES-256-CBC');
	$decrypt = openssl_decrypt($encByteArray, 'AES-256-CBC', $secretKey, OPENSSL_RAW_DATA, $iv);
        $decryptedText = utf8_decode(rtrim($decrypt,"\x00.\x1F")); // Decode UTF-8 output
	if ($decryptedText == false) {
            return ['status_code' => 401, 'status' => 'error', 'message' => 'Invalid credentials provided or somthing went wrong while process request please review details and try again'];
        } else {
            return ['status_code' => 200, 'status' => 'success', 'message' => 'response decrypted successfully.', 'data' => json_decode($decryptedText, true)];
        }
    }

    private function decryptResponseASTMT($apiResponse)
    {
        $encByteArray = base64_decode($apiResponse['encRes']);

        if ($encByteArray == false) {
            return ['status_code' => 401, 'status' => 'error', 'message' => 'Base 64 decoding failed'];
        }

        if (strlen($this->mahaApiDecIV) !== 16) {
            return ['status_code' => 401, 'status' => 'error', 'message' => 'Error: IV must be exactly 16 bytes long!'];
        }

        $decrypt = openssl_decrypt($encByteArray, 'AES-256-CBC', $this->mahaApiDecKeyStmt, OPENSSL_RAW_DATA, $this->mahaApiDecIV);
        // Decrypt data
        $decryptedText    = utf8_decode($decrypt); // Decode UTF-8 output
        $jsonStart        = strpos($decryptedText, '{');
        $receivedResponse = substr($decryptedText, $jsonStart);

        if ($decrypt == false) {
            return ['status_code' => 401, 'status' => 'error', 'message' => 'Invalid credentials provided or somthing went wrong while process request please review details and try again'];
        } else {
            return ['status_code' => 200, 'status' => 'success', 'message' => 'response decrypted successfully.', 'data' => json_decode($receivedResponse, true)];
        }
    }

    private function encryptRequest($apiRequest)
    {
        $jsonRequest      = json_encode($apiRequest);
        $encryptedResult  = openssl_encrypt($jsonRequest, "AES-256-CBC", $this->cbsAPIKey, 0, $this->cbsAPIIV);
        $encryptedRequest = ["encData" => $encryptedResult];
        if ($encryptedRequest == false) {
            return ['status_code' => 401, 'status' => 'error', 'message' => 'Invalid credentials provided or somthing went wrong while process request please review details and try again.'];
        } else {
            return ['status_code' => 200, 'status' => 'success', 'message' => 'Request encrypted successfully.', 'data' => $encryptedRequest];
        }
    }

    public function tokenGeneration($appId = null)
    {
        if ($this->apiEnv == 'uat' || $this->apiEnv == 'prod') {
            $endPoint     = config('services.maha_api.' . $this->apiExecutionMode . '.token_generation.endpoint');
            $clientSecret = config('services.maha_api.' . $this->apiExecutionMode . '.token_generation.client_secret');
            $clientId     = config('services.maha_api.' . $this->apiExecutionMode . '.token_generation.client_id');
        } else {
            $endPoint     = '';
            $clientSecret = '';
            $clientId     = '';
        }
        $arr = [
            "client_id"     => $clientId,
            "client_secret" => $clientSecret,
            "grant_type"    => "client_credentials",
        ];
        $requestId = 'req' . time();
        try {
            if ($this->apiExecutionMode == 'uat' || $this->apiExecutionMode == 'prod') {
                $logArr   = ['appId' => $appId, 'processType' => 'TokenGeneration', 'processId' => $requestId, 'vendor' => '', 'processStatus' => 'inititaed'];
                $response = $this->postAsForm($endPoint, $arr, $logArr);
            }
            if ($this->apiExecutionMode == 'local') {
                $response = config('services.maha_api.' . $this->apiExecutionMode . '.token_generation.response');
            }
            $res = response()->json($response);
        } catch (\Exception $e) {
            $res = response()->json(['error' => $e->getMessage()], 500);
        }
        return $res->getData();
    }

    /**
     * API Process
     */
    public function GoogleApiGee($data, $endPoint, $processType,$vendor)
    {
	 //dd($data, $endPoint, $processType,$vendor);   
	$requestId = $data['requestId'] ?? 'req' . time();
        $vendor = $vendor ?? 'LOANTAP';
        $appId = $data['appId'] ?? $requestId;
	
        $access_tokenResponse = $this->tokenGeneration(); // Genereting access token
       // dd($access_tokenResponse);
        if (!$access_tokenResponse->access_token) {
            return response()->json(['error' => 'Failed to generate access token'], 500);
        }
        $access_token = $access_tokenResponse->access_token;

        //$endPoint = config('services.maha_api.' . $this->apiExecutionMode . '.pan_enquiry.endpoint');
        $header   = ["auth" => $access_token, "Channel" => $vendor, "Content-Type" => "application/json"];

	$encryptedApis = ['AccountReviewRenewalEnquiryEnc','AccountEnquiryEnc','CifEnquiryEnc'.'CifLongEnquiryEnc','CollatEnquiryEnc','SearchCollateralEnc','SecurityAuthrizeEnc']; 
        try {

            if ($this->apiExecutionMode == 'uat' || $this->apiExecutionMode == 'prod') {
		    if(in_array($processType,$encryptedApis)){
			    $encryptedRequest['data'] = $data;
			    $encryptedRequest['status'] = 'success';
		    }else{
                	$encryptedRequest = $this->encryptRequest($data); // calling encryptRequest function to encrypt request data
		    }
                $requestJson = json_encode($data);

                $logArr = ['appId' => $appId, 'processType' => $processType, 'processId' => $requestId, 'request' => $requestJson, 'enc_request_json' => json_encode($encryptedRequest['data']), 'vendor' => $vendor, 'processStatus' => 'inititaed'];

		if ($encryptedRequest['status'] == 'success') {
		    //dd($endPoint);
                    $response = $this->post($endPoint, $header, $encryptedRequest['data'], $logArr);
                }
            }

            //$updateApiLog = ApiLog::where('app_id', $appId)->update(['enc_response_json' => $response]);
	     if(in_array($processType,$encryptedApis)){
	    	$decryptedResponse['data'] = $response;
		$decryptedResponse['status'] = 'success';
	    }
	    else{
	    	$decryptedResponse = $this->decryptResponse($response); // Decrypting response data
	    }
	    //dd($response,$decryptedResponse);
            $jsonResponse = json_encode($decryptedResponse['data']);
            //$updateApiLog = ApiLog::where('app_id', $appId)->update(['response_json' => $jsonResponse]);

            if ($decryptedResponse['status'] == 'success') {
                $res = response()->json($decryptedResponse['data']);
	    	//dd("RES",$res);
	    } else {
                $res = response()->json(['error' => 'Invalid credentials provided or somthing went wrong while process request please review details and try again.'], 400);
            }
        } catch (\Exception $e) {
            $res = response()->json(['error' => $e->getMessage()], 500);
        }
        return $res;
    }
}

