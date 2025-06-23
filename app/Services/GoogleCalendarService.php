<?php

namespace App\Services;

use App\Models\GoogleToken;
use Google\Client as Google_Client;
use Google\Service\Calendar as Google_Service_Calendar;
use Google\Service\Calendar\Event as Google_Service_Calendar_Event;
use Google\Service\Calendar\Channel as Google_Service_Calendar_Channel;
use Illuminate\Support\Facades\Log;

class GoogleCalendarService{
    // This class will handle interactions with Google Calendar API
    // You can implement methods to create, update, delete, and retrieve calendar events

    public function __construct() {
        // Initialize any required properties or dependencies here
    }

    public function client($token = null){

        $client = new Google_Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        //callback URL
        $client->addScope(Google_Service_Calendar::CALENDAR);
        $client->setAccessType('offline');

        $googleToken = GoogleToken::first();
        if ($googleToken) {
            $expiresAt = $googleToken->expires_at;
            if (is_string($expiresAt)) {
                $expiresAt = \Carbon\Carbon::parse($expiresAt);
            }
            $client->setAccessToken([
                'access_token'  => $googleToken->access_token,
                'refresh_token' => $googleToken->refresh_token,
                'expires_in'    => $expiresAt->diffInSeconds(now()),
            ]);
        }

        return $client;
    }

    public function refreshTokenIfNeeded($client)
    {
        if ($client->isAccessTokenExpired()) {
            $googleToken = GoogleToken::first();
            $newToken = $client->fetchAccessTokenWithRefreshToken($googleToken->refresh_token);

            $googleToken->update([
                'access_token' => $newToken['access_token'],
                'expires_at'   => now()->addSeconds($newToken['expires_in']),
            ]);

            $client->setAccessToken($newToken);
        }
    }

       public function createEvent(string $flightDate){
            try {
                $client = $this->client();
                $this->refreshTokenIfNeeded($client);

                $service = new Google_Service_Calendar($client);

                $event = new Google_Service_Calendar_Event([
                    'summary' => 'Flight Scheduled',
                    'start' => ['date' => $flightDate], // all day event
                    'end' => ['date' => $flightDate],   // all day event
                ]);

                $createdEvent = $service->events->insert('primary', $event);

                if ($createdEvent->getId()) {
                    return [
                        'event_id' => $createdEvent->getId(),
                        'event_link' => $createdEvent->getHtmlLink()
                    ];
                } else {
                    return [
                        'event_id' => null,
                        'event_link' => null
                    ];
                }
            } catch (\Exception $e) {
                Log::error('Google Calendar Event Creation Failed: ' . $e->getMessage());
                return [
                    'event_id' => null,
                    'event_link' => null
                ];
            }
        }

    // public function updateEvent($eventId, $eventData) {
    //     // Logic to update an existing event in Google Calendar
    // }

    // public function deleteEvent($eventId) {
    //     // Logic to delete an event from Google Calendar
    // }

    // public function getEvents($calendarId) {
    //     // Logic to retrieve events from a specific calendar
    // }
}
