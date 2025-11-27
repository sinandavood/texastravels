<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FlightService
{
    protected $baseUrl;
    protected $apiToken;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('TRIPNDEAL_URL', 'https://stg.myholidays.com'), '/');
        $this->apiToken = env('TRIPNDEAL_KEY');
    }

    private function get($endpoint, $params = [])
    {
        try {
            $response = Http::withToken($this->apiToken)
                ->acceptJson()
                ->baseUrl($this->baseUrl)
                ->get($endpoint, $params);

            return $response->json();
        } catch (\Exception $e) {
            Log::error("FlightService GET Error", ['message' => $e->getMessage()]);
            return ['ReturnStatus' => false, 'Errors' => [$e->getMessage()]];
        }
    }

    private function post($endpoint, $data = [])
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => $this->apiToken,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
                ->baseUrl($this->baseUrl)
                ->post($endpoint, $data);

            return $response->json();
        } catch (\Exception $e) {
            Log::error("FlightService POST Error", ['message' => $e->getMessage()]);
            return ['ReturnStatus' => false, 'Errors' => [$e->getMessage()]];
        }
    }

    public function searchFlight($data)
    {
        Log::info('FlightService searchFlight - Sending data', ['payload' => $data]);

        $segment = $data['travel_type'] == 2
            ? [
                [
                    "Origin" => $data['from'],
                    "Destination" => $data['to'],
                    "DepartureDate" => $data['travel_date'],
                ],
                [
                    "Origin" => $data['to'],
                    "Destination" => $data['from'],
                    "DepartureDate" => $data['return_date'],
                ],
            ]
            : [
                [
                    "Origin" => $data['from'],
                    "Destination" => $data['to'],
                    "DepartureDate" => $data['travel_date'],
                ]
            ];

        $payload = [
            "NumberOfAdults" => (int) $data['adults'],
            "NumberOfChildren" => (int) $data['childs'],
            "NumberOfInfants" => (int) $data['infants'],
            "FlightClass" => (int) $data['travel_class'],
            "TypeOfTrip" => $data['travel_type'],
            "IsDateFlexible" => false,
            "NoOfStops" => 0,
            "IsNoOfStopSearchEnable" => false,
            "MaxSectorStopOver" => 1,
            "IsRefundableOnly" => false,
            "Currency" => "BHD",
            "Segment" => $segment,
        ];

        $response = $this->post('/airsearch/api/flight/airsearch', $payload);

        Log::info('FlightService searchFlight - Response', ['response' => $response]);
        return $response;
    }

    public function revalidateFlight($data)
    {
        Log::info('FlightService revalidateFlight - Sending data', ['payload' => $data]);

        $response = $this->post('/airbook/api/flight/airrevalidate', $data);

        Log::info('FlightService revalidateFlight - Response', ['response' => $response]);
        return $response;
    }

    public function getFareRule($data)
    {
        Log::info('FlightService getFareRule - Sending data', ['payload' => $data]);

        $response = $this->post('/airbook/api/flight/airrule', $data);

        Log::info('FlightService getFareRule - Response', ['response' => $response]);
        return $response;
    }

   public function airBook($payload)
{
    Log::info('FlightService airBook - Sending data', ['payload' => $payload]);

    try {
        // Decode if payload is a JSON string
        if (is_string($payload)) {
            $payload = json_decode($payload, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('FlightService airBook - Invalid JSON payload', [
                    'error' => json_last_error_msg()
                ]);
                return [
                    'ReturnStatus' => false,
                    'Errors' => ['Invalid JSON payload: ' . json_last_error_msg()],
                ];
            }
        }

        $response = Http::withHeaders([
            'Authorization' => $this->apiToken,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])
            ->baseUrl($this->baseUrl)
            ->post('/airbook/api/flight/airbook', $payload);

        $status = $response->status();

        if ($response->failed()) {
            $body = $response->body();
            $decoded = json_decode($body, true);

            $errorMessage = $decoded['message']
                ?? ($decoded['Errors'][0] ?? 'API returned an error (HTTP ' . $status . ')');

            Log::error('FlightService airBook - API HTTP error', [
                'status' => $status,
                'response' => $decoded ?: $body,
            ]);

            return [
                'ReturnStatus' => false,
                'Errors' => [$errorMessage],
                'HttpStatus' => $status,
            ];
        }

        $data = $response->json();

        Log::info('FlightService airBook - Response received', ['response' => $data]);

        if (!is_array($data) || empty($data)) {
            Log::warning('FlightService airBook - Invalid or empty response', ['response' => $data]);
            return [
                'ReturnStatus' => false,
                'Errors' => ['Invalid or empty API response'],
            ];
        }

        if (isset($data['ReturnStatus']) && $data['ReturnStatus'] === false) {
            $errorMessage = $data['Errors'][0] ?? 'Booking failed due to API-side issue.';
            return [
                'ReturnStatus' => false,
                'Errors' => [$errorMessage],
                'Response' => $data,
            ];
        }

        return $data;
    } catch (\Exception $e) {
        Log::error('FlightService airBook - Exception', ['error' => $e->getMessage()]);

        return [
            'ReturnStatus' => false,
            'Errors' => ['Exception occurred: ' . $e->getMessage()],
        ];
    }
}
}
