<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthApiService;
use App\Services\LandOwnerDetailsService;
use Illuminate\Support\Str;

class LandOwnerDetailsController extends Controller
{
    protected $apiEnv;
    protected $apiExecutionMode;

    public function __construct(AuthApiService $authApiService )
    {
	    $this->apiEnv = config('services.api.env');
	    $this->authApiService = $authApiService;
            $this->apiExecutionMode = config('services.api_exec_mode');
    }


    public function getOwnerDetails(Request $request, AuthApiService $authApiService)
    {
        // Step 1: Get fresh JWT token
	    $authResponse = $this->authApiService->getAccessToken();
	    
	    $authRes = json_decode($authResponse->getContent(), true);
	    if (!isset($authRes['access_token'])) {
            return response()->json(['error' => 'Failed to get JWT token', 'details' => $authResponse], 500);
        }
	    $token = $authRes['access_token'];
	    //dd($token);
        // Step 2: Call LRS API with token
	$service = new LandOwnerDetailsService($token);
        if($request->has('provider')){
           /**Get Provider Code */
		$provider = $this->getProviderCode($request->input('provider'));
	//$provider = '27';
	}else{
            return response()->json(['error' => 'Failed to get provider'], 421);
        }

        if($request->has('scope')){
            $scope = $request->input('scope', '1');
        }else{
             return response()->json(['error' => 'Failed to get scope'], 422);
        }

        //Get State Header MAP 
        $headerMap = $this->getStateHeaderMap();
        if (!isset($headerMap[$provider])) {
            return response()->json(['error' => 'Invalid provider code'], 423);
        }

        //Get Statewise Header MAP 
        $requiredHeaders = $headerMap[$provider];
        $stateHeaders = [];

        //Create State Header with value
        foreach ($requiredHeaders as $key) {
            $value = $request->input($key);
            if (!$value) {
                return response()->json(['error' => "Missing required parameter: $key"], 422);
            }
            $stateHeaders[$key] = $value;
        }

        $response = $service->getOwnerDetails([
            'txncode' => $this->generateUniqueKey('14'),
            'provider' => $provider,
            'scope' => $scope,
            'consent_id' => $request->input('consent_id'),
            'state_headers' => $stateHeaders
        ]);

        return response()->json($response);
    }

    public function generateUniqueKey()
    {
        // Get current datetime parts
        $dateTime = now()->format('ymdHis'); // Example: 250725113456 → 12 digits

        // Get day of week as a letter (Mon=1 → A, Tue=2 → B, ..., Sun=7 → G)
        $dayLetter = chr(64 + now()->dayOfWeekIso); // ISO: 1=Mon, 7=Sun

        // Add 1 random uppercase letter or digit
        $randomChar = Str::upper(Str::random(1));

        // Combine → 12 (datetime) + 1 (day letter) + 1 (random)
        $uniqueKey = $dateTime . $dayLetter . $randomChar;

        return $uniqueKey; // Example: 250725113456BA
    }

    protected function getProviderCode($stateName){
	$providerArr = config('services.'.$this->apiExecutionMode.'.rbih.provider');
	return $provider = $providerArr[strtolower($stateName)];
    }

    protected function getStateHeaderMap()
    {
        return [
            // provider => required header keys
            '23' => ['surveynum', 'distid', 'subdistid'],           // MP
            '9'  => ['villageid', 'ulpin'],                         // UP
            '27' => ['distid', 'subdistid', 'villageid', 'khatanum'], // Maharashtra
            '33' => ['distid', 'subdistid', 'villageid', 'surveynum', 'subdivnum'], // TN
            '21' => ['distid', 'subdistid', 'villageid', 'subdivnum', 'khatanum'],  // Odisha
            '28' => ['villageid', 'surveynum'],                     // Andhra Pradesh
            '16' => ['villageid', 'subdivnum'],                     // Tripura
            '8'  => ['distid', 'subdistid', 'villageid', 'surveynum'], // Rajasthan
        ];
    }
}
