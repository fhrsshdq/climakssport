<?php

$whatsappNumber = preg_replace('/\D+/', '', (string) env('WHATSAPP_NUMBER', '6289529156550'));
if (str_starts_with($whatsappNumber, '0')) {
    $whatsappNumber = '62' . substr($whatsappNumber, 1);
}
$whatsappLocalNumber = str_starts_with($whatsappNumber, '62')
    ? '0' . substr($whatsappNumber, 2)
    : $whatsappNumber;
$whatsappNationalNumber = str_starts_with($whatsappNumber, '62')
    ? substr($whatsappNumber, 2)
    : ltrim($whatsappNumber, '0');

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

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'whatsapp' => [
        'number' => $whatsappNumber,
        'local_number' => $whatsappLocalNumber,
        'national_number' => $whatsappNationalNumber,
    ],

];
