<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],
    'api_exec_mode' => 'uat',
    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'maha_api' => [
        'api_env'           => env('MAHA_API_ENV', 'uat'),
        'api_exec_mode'     => env('MAHA_API_EXECUTION_MODE', 'uat'),
        'maha_api_base_url' => env('MAHA_API_BASE_URL'),
        'local'             => [
            'token_generation'         => [
                'endpoint'      => env('MAHA_TOKEN_ENDPOINT', ''),
                'client_secret' => env('MAHA_CLIENT_SECRET', ''),
                'client_id'     => env('MAHA_CLIENT_ID', ''),

            ],
            'baseurl'                  => env('MAHA_API_BASE_URL', ''),
            'loan_acc_enquiry'         => [
                'endpoint' => env('MAHA_LOAN_ACC_ENQUIRY_ENDPOINT', ''),
            ],
            'disbursement_by_transfer' => [
                'endpoint' => env('MAHA_DISBURSEMENT_BY_TRANSFER_ENDPOINT', ''),
            ],
            'neft_rtgs_transfer'       => [
                'endpoint' => env('MAHA_NEFT_RTGS_TRANSFER_ENDPOINT', ''),
            ],
            'fund_transfer'            => [
                'endpoint' => env('MAHA_FUND_TRANSFER_ENDPOINT', ''),
            ],
            'payment_postings'         => [
                'endpoint' => env('MAHA_PAYMENT_POSTINGS_ENDPOINT', ''),
            ],
            'cbs_api_key'              => env('MAHA_CBS_API_KEY', ''),
            'cbs_api_iv'               => env('MAHA_CBS_API_IV', ''),

        ],
	    'uat' => [
            'token_generation' => [
                'endpoint'      => env('MAHA_TOKEN_ENDPOINT', ''),
                'client_secret' => env('MAHA_CLIENT_SECRET', ''),
                'client_id'     => env('MAHA_CLIENT_ID', ''),
            ],
            'baseurl' => env('MAHA_API_BASE_URL', ''),
            'loan_acc_enquiry' => [
                'endpoint' => env('MAHA_LOAN_ACC_ENQUIRY_ENDPOINT', ''),
            ],
            'disbursement_by_transfer' => [
                'endpoint' => env('MAHA_DISBURSEMENT_BY_TRANSFER_ENDPOINT', ''),
            ],
            'neft_rtgs_transfer'       => [
                'endpoint' => env('MAHA_NEFT_RTGS_TRANSFER_ENDPOINT', ''),
            ],
            'fund_transfer'            => [
                'endpoint' => env('MAHA_FUND_TRANSFER_ENDPOINT', ''),
            ],
            'payment_postings'         => [
                'endpoint' => env('MAHA_PAYMENT_POSTINGS_ENDPOINT', ''),
            ],
            'pan_enquiry'              => [
                'endpoint' => env('MAHA_PAN_ENQUIRY_ENDPOINT','pan-enquiry')
            ],
            'cbs_api_key'              => env('MAHA_CBS_API_KEY'),
            'cbs_api_iv'               => env('MAHA_CBS_API_IV'),
        ],
	    'prod' => [
            'token_generation'         => [
                'endpoint'      => env('MAHA_TOKEN_ENDPOINT', ''),
                'client_secret' => env('MAHA_CLIENT_SECRET', ''),
                'client_id'     => env('MAHA_CLIENT_ID', ''),
            ],
            'baseurl'                  => env('MAHA_API_BASE_URL', ''),
            'loan_acc_enquiry'         => [
                'endpoint' => env('MAHA_LOAN_ACC_ENQUIRY_ENDPOINT', ''),
            ],
            'disbursement_by_transfer' => [
                'endpoint' => env('MAHA_DISBURSEMENT_BY_TRANSFER_ENDPOINT', ''),
            ],
            'neft_rtgs_transfer'       => [
                'endpoint' => env('MAHA_NEFT_RTGS_TRANSFER_ENDPOINT', ''),
            ],
            'fund_transfer'            => [
                'endpoint' => env('MAHA_FUND_TRANSFER_ENDPOINT', ''),
            ],
            'payment_postings'         => [
                'endpoint' => env('MAHA_PAYMENT_POSTINGS_ENDPOINT', ''),
            ],
            'cbs_api_key'              => env('MAHA_CBS_API_KEY', ''),
            'cbs_api_iv'               => env('MAHA_CBS_API_IV', ''),
        ],
    ],
    'prod' => [
        'baseurl' => env('CBS_LOANTAP_BASE_URL_PROD'),
        'cbs_api_key' => env('CBS_API_KEY'),
        'cbs_api_iv' => env('CBS_IV')
    ],
    'uat' => [
        'rbih'=>[
	    'base_auth_url'=> env('RBIHUB_BASE_AUTH_URL'),
	    'base_url'=> env('RBIHUB_BASE_URL'),
            'provider' =>[
                'uttar pradesh' => '9',
                'madhya pradesh' => '23',
                'maharashtra' => '27',
                'tamil nadu' => '33',
                'odisha' => '21',
                'andhra pradesh' => '28',
                'tripura' => '16'
            ]
        ],
    ]
];
