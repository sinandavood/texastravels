<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\FlightService;
use App\Models\FlightBooking;
use App\Models\FlightPassenger;

class FlightController extends Controller
{
    protected FlightService $flightService;

    public function __construct(FlightService $flightService)
    {
        $this->flightService = $flightService;
    }

    /**
     * Handle flight search.
     */
   public function flightSearch(Request $request)
{
    $data = [
        "from" => $request->input('from_dep'),
        "to" => $request->input('to_arv'),
        "travel_type" => $request->input('travel_type') === "one-way" ? 1 : 2,
        "travel_date" => $request->input('travel_date'),
        "return_date" => $request->input('return_date'),

        "adults" => (int) $request->input('adults', 1),
        "childs" => (int) $request->input('childs', 0),
        "infants" => (int) $request->input('infants', 0),

        "travel_class" => (int) $request->input('travel_class', 0),
    ];

    $flight_search_response = $this->flightService->searchFlight($data);

    return view('home.flights-list', [
        'flight_search_response' => $flight_search_response,
        'adults' => $data['adults'],
        'childs' => $data['childs'],
        'infants' => $data['infants'],
        'travel_class' => $data['travel_class']
    ]);
}


    /**
     * Revalidate flight fare and availability.
     */
    public function flightReValidate(Request $request)
    {
        $data = ["FSC" => $request->fsc];
        $flight_validate = $this->flightService->revalidateFlight($data);
        return response()->json($flight_validate);
    }

    /**
     * Show booking page (after selecting flight).
     */
public function showBookingPage(Request $request)
{
    $fsc = $request->query('fsc');

    if (!$fsc) {
        abort(404);
    }

    // Call revalidate API
    $revalidate = $this->flightService->revalidateFlight(['FSC' => $fsc]);

    if (!($revalidate['ReturnStatus'] ?? false)) {
        return back()->withErrors(['msg' => 'Flight unavailable. Try again.']);
    }

    // Convert API response
    $revalidateData = json_decode(json_encode($revalidate['Response'] ?? []), true);

    // Extract passenger counts (from API, from the original search)
    $adults   = $revalidateData['PriceSummary']['Adults']   ?? 1;
    $children = $revalidateData['PriceSummary']['Children'] ?? 0;
    $infants  = $revalidateData['PriceSummary']['Infants']  ?? 0;

    $totalPassengers = $adults + $children + $infants;

    // Send everything to blade
    return view('home.flight-book', compact(
        'fsc',
        'revalidateData',
        'adults',
        'children',
        'infants',
        'totalPassengers'
    ));
}



    /**
     * Handle flight booking request.
     */
public function bookFlight(Request $request)
{
    // 1️⃣ Validate
    $request->validate([
        'fsc' => 'required|string',
        'BookingRequest.DialCode' => 'required|string',
        'BookingRequest.MobileNumber' => 'required|string',
        'BookingRequest.EmailAddress' => 'required|email',
        'Passengers' => 'required|array|min:1',
    ]);

    // 2️⃣ Prepare payload
    $fsc = $request->input('fsc');
    $bookingRequest = [
        'DialCode' => $request->input('BookingRequest.DialCode'),
        'MobileNumber' => $request->input('BookingRequest.MobileNumber'),
        'EmailAddress' => $request->input('BookingRequest.EmailAddress'),
        'Passengers' => array_values($request->input('Passengers', []))
    ];

    $payload = [
        'FSC' => $fsc,
        'BookingRequest' => $bookingRequest
    ];

    Log::info('FlightController bookFlight - Payload ready', ['payload' => $payload]);

    // 3️⃣ Call API
    $response = $this->flightService->airBook($payload);
    Log::info('FlightController bookFlight - Response received', ['response' => $response]);

    // 4️⃣ Success case
    if (is_array($response) && ($response['ReturnStatus'] ?? true) === true) {
        $data = $response;
        $responseData = $data['Response'] ?? []; // Extract the Response object

        // ✅ Save booking in DB
        $booking = FlightBooking::create([
            'fsc' => $fsc,
            'email' => $bookingRequest['EmailAddress'],
            'dial_code' => $bookingRequest['DialCode'],
            'mobile_number' => $bookingRequest['MobileNumber'],
            'urn' => $responseData['URN'] ?? null, // ✅ Changed from $data['URN']
            'amount' => $responseData['Amount'] ?? null, // ✅ Changed from $data['Amount']
            'status' => $responseData['Status'] ?? 'BOOKED', // ✅ Changed from $data['Status']
            'is_air_payment_required' => $responseData['IsAirPaymentRequired'] ?? false, // ✅ Changed
            'raw_response' => $data, // Keep full response
        ]);

        // ✅ Save passengers
        foreach ($bookingRequest['Passengers'] as $pax) {
            $paxInfo = $pax['PassportInfo'] ?? [];
            FlightPassenger::create([
                'flight_booking_id' => $booking->id,
                'pax_title' => $pax['PaxTitle'] ?? '',
                'first_name' => $pax['FirstName'] ?? '',
                'last_name' => $pax['LastName'] ?? '',
                'gender' => $pax['Gender'] ?? null,
                'pax_type_id' => $pax['PaxTypeID'] ?? null,
                'dob' => $pax['DOB'] ?? null,
                'nationality' => $pax['Nationality'] ?? null,
                'residence_country' => $pax['CountryOfResidenceCode'] ?? null,
                'passport_number' => $paxInfo['Number'] ?? null,
                'issue_country' => $paxInfo['IssueCountryCode'] ?? null,
                'issue_city' => $paxInfo['IssueCity'] ?? null,
                'issue_date' => $paxInfo['IssueDate'] ?? null,
                'expiry_date' => $paxInfo['ExipryDate'] ?? $paxInfo['ExpiryDate'] ?? null,
            ]);
        }

        Log::info('FlightController bookFlight - Booking saved', ['booking_id' => $booking->id, 'urn' => $responseData['URN'] ?? 'NULL']);

        // ✅ Return success view - pass Response data
        return view('home.flight-booking-success', ['bookingResponse' => $responseData]);
    }

    // 5️⃣ Failure case
    $errorPayload = $response ?? [
        'Response' => null,
        'ReturnStatus' => false,
        'Errors' => ['Unknown error']
    ];

    return view('home.flight-booking-error', ['error' => $errorPayload]);
}

    /**
     * Retrieve fare rule for flight.
     */
    public function flightFareRule(Request $request)
    {
        $fsc = $request->query('fsc');
        if (!$fsc) {
            return response()->json(['error' => 'Missing FSC parameter'], 400);
        }

        $data = ['FSC' => $fsc];
        $fareRuleResponse = $this->flightService->getFareRule($data);

        if ($fareRuleResponse['ReturnStatus'] ?? false) {
            return view('home.flight-fare-rule', [
                'fareRule' => $fareRuleResponse['Response']
            ]);
        }

        return back()->withErrors(['msg' => 'Could not fetch fare rules']);
    }
}
