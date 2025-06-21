<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GoogleToken;
use App\Traits\ApiResponse;
use Google\Client as Google_Client;
use Illuminate\Http\Request;

class GoogleCalenderController extends Controller
{
    use ApiResponse;
    public function redirectToGoogle()
    {
        $client = new Google_Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->addScope('https://www.googleapis.com/auth/calendar');
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        $authUrl = $client->createAuthUrl();

        return $this->success(['auth_url' => $authUrl], 'Redirect to Google Calendar for authentication', 200);

    }

    public function handleGoogleCallback(Request $request)
    {
        $client = new Google_Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->addScope('https://www.googleapis.com/auth/calendar');
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        GoogleToken::updateOrCreate(['id' => 1], [
            'access_token'  => $token['access_token'],
            'refresh_token' => $token['refresh_token'],
            'expires_at'    => now()->addSeconds($token['expires_in']),
        ]);

        return response()->json(['message' => 'Google Calendar Connected Successfully']);
    }
}
