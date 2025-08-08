<?php

namespace App\Services;

use GuzzleHttp\Client;

use Illuminate\Support\Facades\Log;

class OneSignalService
{
    protected $appId;
    protected $restApiKey;
    protected $client;

    public function __construct()
    {
        $this->appId = config('services.onesignal.app_id');
        $this->restApiKey = config('services.onesignal.rest_api_key');
        $this->client = new Client([
            'base_uri' => 'https://onesignal.com/api/v1/',
            'headers' => [
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . $this->restApiKey,
            ],
        ]);
    }

    public function sendNotification(array $playerIds, string $message, array $data = [], string $url = null)
    {
        if (empty($playerIds)) {
            return false;
        }

        $payload = [
            'app_id' => $this->appId,
            'include_player_ids' => $playerIds,
            'contents' => ['en' => $message],
            'data' => $data,
        ];

        if ($url) {
            $payload['url'] = $url;
        }

        try {
            $response = $this->client->post('notifications', [
                'json' => $payload,
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            // Log the error or handle it as appropriate
            Log::error('OneSignal Notification Error: ' . $e->getMessage());
            return false;
        }
    }
}