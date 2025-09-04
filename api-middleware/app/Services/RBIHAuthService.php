<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class RBIHAuthService
{
    protected string $publicKeyPath;
    protected string $baseUrl;

    public function __construct()
    {
        $this->publicKeyPath = storage_path('app/nonprod_publickey.pem');
        $this->baseUrl = config('services.rbih.base_url'); // keep env-driven
    }

    /**
     * Generate Access Token from RBIH
     */
    public function getAccessToken(): string
    {
	    dd('HELLO');
        // Load RBIH Public Key
        $publicKey = openssl_pkey_get_public(file_get_contents($this->publicKeyPath));
        if (!$publicKey) {
            throw new \Exception("Invalid RBIH public key");
        }
        // Step 1: Generate AES Session Key + IV
        $aesKey = random_bytes(32); // 256-bit key
        $iv     = random_bytes(16); // 128-bit IV

        // Step 2: Encrypt AES Key & IV with RBIH Public Key
        openssl_public_encrypt(base64_encode($aesKey), $encryptedKey, $publicKey, OPENSSL_PKCS1_PADDING);
        openssl_public_encrypt(base64_encode($iv), $encryptedIv, $publicKey, OPENSSL_PKCS1_PADDING);

        $sessionKeyHeader = base64_encode($encryptedKey);
        $sessionIdHeader  = base64_encode($encryptedIv);

        // Step 3: Encrypt client-id and client-secret with AES-GCM
        $cipher = "aes-256-gcm";
        $tagClientId = "";
        $tagClientSecret = "";

        $encryptedClientId = openssl_encrypt(
            env('API_CLIENT_ID'),
            $cipher,
            $aesKey,
            OPENSSL_RAW_DATA,
            $iv,
            $tagClientId
        );

        $encryptedClientSecret = openssl_encrypt(
            env('API_CLIENT_SECRET'),
            $cipher,
            $aesKey,
            OPENSSL_RAW_DATA,
            $iv,
            $tagClientSecret
        );

        $clientIdHeader     = base64_encode($encryptedClientId);
        $clientSecretHeader = base64_encode($encryptedClientSecret);
	//dd($this->baseUrl);
        // Step 4: Call RBIH Token API
	$ch = curl_init();

// RBIH token endpoint
$url = config('services.rbih.base_url') . '/authentication/oauth2/1.2/token';
$sessionIdHeader = "fCRhO0zkm4eZcVJdd13G3LBlD8GTZ6YtMMB6eVZKpM01X7UvolTuCq7WRAeAkzix8ctSZvY7RCe/0rkk+A9+dfY9ICOLV9G/T4qZfwk4YiVoGcCiS6fvPXmT0qworW5d0rsKI7T+qbQfnzW3ujpJBoZWR79hk9GXhZSMFJjmIqoc71RFZvRXmeyk73PIqYK/DVlCyz7MfK/HBGioMpA34qd2ye1z0nFP6l9RODCZ+iWXPCnVeeGeM0RybHZtXL9HouTuC5CxZIVXDAhUiFVHGHgwyS/os0CQCwImZBJPWJggfaLKpndSiEBDtUQJdDKrnPkdWgMhFDZHdM4/AYxp0Q==";
$sessionKeyHeader = "0rtUaw0XIDTMWW5oLj4Ih14wCBJ8K9o5XHK1L/ub44KE/0TZf7I6JUuYV4jy6HyMRj0/oXnkbwyo7rTMlZaQDVYafpZ57adxkiaPlFs4MCWiReteZDCYxLC9MSrvKFUjdpjJhkeHZw02fR7qL8tDdDcwS9QPdOP7tx3g0uaWXAYMjC7ZEzI98yn3AcfeBvgR7EBCmCgsxS+ScmeIZgp60999bpGhYlBEmDwLw/zTAlLzJaSSFQtUy7ghiyXmC1cVt6xt5wpaTBnRMbeS2zsx2aTek7Gdyf8u2GouwsxTfmO3dFwsIqjtzAxW6s+5mutgcX0XoXaHhhptCmf1nXv29A==";
$clientIdHeader = "4lS4tMYlCkp46WAIh3ccv3082j2K39h7qgdZ68qGwdxYJKxT8FUdeEP+tVE=";
$clientSecretHeader = "wn3RnL8QJFsb9HJ2rlN7wEw/xzHMovdGzitV67MBaIYZ0TKpHBX62zOG5cM=";
// Headers
$headers = [
    'session-id: '    . $sessionIdHeader,
    'session-key: '   . $sessionKeyHeader,
    'client-id: '     . $clientIdHeader,
    'client-secret: ' . $clientSecretHeader,
    'Content-Type: application/json',
];
// POST fields
$postFields = http_build_query([
    'grant_type' => 'client_credentials'
]);
    curl_setopt_array($ch, [
    CURLOPT_URL            => $url,
    CURLOPT_POST           => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => $headers,
    //CURLOPT_POSTFIELDS     => $postFields,
   
    // ✅ Proxy settings
    CURLOPT_PROXY          => env('PROXY_HOST', '10.128.106.4:8080'),
   
    // Optional debugging
    CURLOPT_VERBOSE        => true,
]);

$response = curl_exec($ch);
//dd($url,$headers,$response);
if (curl_errno($ch)) {
    throw new \Exception('cURL error: ' . curl_error($ch));
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    throw new \Exception("RBIH Auth failed: " . $response);
}
//dd($response);
$data = json_decode($response, true);

$token = $data['access_token'] ?? null;
//dd($token);
        return $response->json('access_token');
    }
}
