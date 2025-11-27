<?php

require 'vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

$client = new Client([
    'base_uri' => 'https://stg.myholidays.com/flightbook/api/', // ✅ Corrected base URL
]);

try {
    $response = $client->post('flight/airbook', [
        'headers' => [
            'Authorization' => '4:176b547380-e4ba-4f5c-8e03-e02328dd6b23',
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ],
        'json' => [
            'FSC' => '4e7dfcc4-8abb-4336-86b5-fa6dc4f4c868', // ✅ Use a fresh FSC from recent search
            'BookingRequest' => [
                'MobileNumber' => '77930700',
                'DialCode' => '974',
                'EmailAddress' => 'nilesh.karande@myholidays.com',
                'Passengers' => [
                    [
                        'PaxTitle' => 'MR',
                        'Gender' => 'M',
                        'PaxTypeID' => 1, // 1 = Adult
                        'FirstName' => 'NILESH',
                        'LastName' => 'KARANDE',
                        'DOB' => '1987-08-01',
                        
                        // 🛂 Passport Details
                        'PassportNumber' => 'P9876543',
                        'PassportExpiryDate' => '2030-12-15',
                        'PassportIssuedDate' => '2020-12-16',
                        'PassportIssueCountry' => 'IN', // ISO country code where issued
                        'PassportNationality' => 'IN',  // Passenger nationality
                        
                        // Optional extra info (use if required by airline)
                        'PassportType' => 'P', // P = Passport
                        'ResidentCountry' => 'QA'
                    ]
                ]
            ]
        ]
    ]);

    echo "✅ Success Response:\n";
    echo $response->getBody()->getContents();

} catch (ClientException $e) {
    echo "❌ Error: " . $e->getResponse()->getStatusCode() . " - " . $e->getResponse()->getReasonPhrase() . "\n";
    echo "Response:\n" . $e->getResponse()->getBody()->getContents();
}
