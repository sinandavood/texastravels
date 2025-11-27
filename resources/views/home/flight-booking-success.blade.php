{{-- resources/views/home/flight-booking-success.blade.php --}}
<!DOCTYPE html>
<html lang="zxx">
    <head>
@include('home.head')
    <style>
        /* ================================
           FLIGHT BOOKING SUCCESS PAGE
        ================================ */

        /* Success Animation Keyframes */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Page banner styling */
        .page-banner-two {
            background: url('/assets/images/banner/flight-book-banner.jpg') center/cover no-repeat;
            position: relative;
            padding: 70px 0 40px;
            color: white;
        }

        .page-banner-two::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0, 123, 255, 0.7), rgba(108, 99, 255, 0.7));
            z-index: 0;
        }

        .page-banner-two .container,
        .page-banner-two .container-fluid {
            position: relative;
            z-index: 1;
        }

        .page-banner-two .breadcrumb-item a {
            color: #ffffff;
            opacity: 0.9;
            transition: opacity 0.3s ease;
            text-decoration: none;
        }

        .page-banner-two .breadcrumb-item a:hover {
            opacity: 1;
        }

        .page-banner-two .breadcrumb-item.active {
            color: #ffffff;
            font-weight: 600;
        }

        /* Tour Details Page */
        .tour-details-page {
            padding-top: 60px;
            animation: fadeIn 0.6s ease-out;
        }

        /* Success Header Styling */
        .tour-details-page .text-center.mb-3 {
            animation: slideDown 0.6s ease-out;
        }

        .tour-details-page h6.text-success {
            font-size: 28px;
            font-weight: 700;
            color: #28a745 !important;
            margin-bottom: 12px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .tour-details-page h6.text-success i {
            font-size: 32px;
            animation: scaleIn 0.6s ease-out 0.2s both;
        }

        .tour-details-page .text-center h5 {
            font-size: 20px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .tour-details-page .text-center p {
            font-size: 16px;
            color: #718096;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Widget (Main Card) */
        .tour-sidebar .widget {
            border: none !important;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: scaleIn 0.6s ease-out 0.3s both;
            padding: 0 !important;
        }

        /* Add a gradient header to the widget */
        .tour-sidebar .widget::before {
            content: '';
            display: block;
            height: 8px;
            background: linear-gradient(90deg, var(--primary-color, #007bff), var(--secondary-color, #6c63ff));
        }

        /* Widget Content Padding */
        .tour-sidebar .widget > .p-3 {
            padding: 32px !important;
        }

        /* Booking Summary Title */
        .tour-sidebar .widget h5.mb-3 {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 24px !important;
            padding-bottom: 16px;
            border-bottom: 3px solid #f1f5f9;
            position: relative;
        }

        .tour-sidebar .widget h5.mb-3::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color, #007bff), var(--secondary-color, #6c63ff));
        }

        /* Paragraph Styling */
        .tour-sidebar .widget p {
            font-size: 15px;
            color: #4a5568;
            margin-bottom: 16px;
            line-height: 1.7;
            padding: 12px 16px;
            background: #f8fafc;
            border-radius: 8px;
            border-left: 3px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .tour-sidebar .widget p:hover {
            background: #f1f5f9;
            border-left-color: var(--primary-color, #007bff);
            transform: translateX(4px);
        }

        .tour-sidebar .widget p strong {
            color: #2d3748;
            font-weight: 700;
            margin-right: 8px;
            display: inline-block;
            min-width: 140px;
        }

        /* Passenger List Styling */
        .tour-sidebar .widget p:has(ul) {
            background: transparent;
            border: none;
            padding: 0;
        }

        .tour-sidebar .widget ul {
            list-style: none;
            padding: 0;
            margin: 12px 0 0 0;
            background: #f8fafc;
            border-radius: 12px;
            padding: 16px;
            border: 1px solid #e2e8f0;
        }

        .tour-sidebar .widget ul li {
            padding: 14px 16px;
            font-size: 15px;
            color: #2d3748;
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .tour-sidebar .widget ul li:hover {
            background: white;
            padding-left: 20px;
            border-radius: 8px;
        }

        .tour-sidebar .widget ul li:last-child {
            border-bottom: none;
        }

        /* Add icon before passenger names */
        .tour-sidebar .widget ul li::before {
            content: '👤';
            font-size: 18px;
            opacity: 0.7;
        }

        /* Buttons Container */
        .tour-sidebar .widget .mt-3 {
            margin-top: 32px !important;
            padding-top: 24px;
            border-top: 2px solid #f1f5f9;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Button Styling */
        .tour-sidebar .widget .btn {
            padding: 14px 28px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
            text-decoration: none;
            border: none;
            flex: 1;
            min-width: 160px;
        }

        .tour-sidebar .widget .btn-primary {
            background: linear-gradient(135deg, var(--primary-color, #007bff), var(--secondary-color, #6c63ff)) !important;
            color: white !important;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
            border: none !important;
        }

        .tour-sidebar .widget .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
        }

        .tour-sidebar .widget .btn-secondary {
            background: white !important;
            color: var(--primary-color, #007bff) !important;
            border: 2px solid var(--primary-color, #007bff) !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .tour-sidebar .widget .btn-secondary:hover {
            background: var(--primary-color, #007bff) !important;
            color: white !important;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3);
        }

        /* Debug Card Styling */
        .card.mt-3 {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border-bottom: 2px solid #e2e8f0;
            padding: 12px 20px;
            font-weight: 600;
            color: #2d3748;
            font-size: 14px;
        }

        .card-body {
            padding: 20px;
            background: #ffffff;
        }

        .card-body h6 {
            color: #2d3748;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .card-body pre {
            background: #1e293b;
            color: #e2e8f0;
            padding: 16px;
            border-radius: 8px;
            font-size: 12px;
            overflow-x: auto;
            margin: 0;
            max-height: 400px;
            font-family: 'Courier New', monospace;
        }

        /* Alert Warning (No Booking Data) */
        .alert.alert-warning {
            background: linear-gradient(135deg, #fff8e6, #fffbf0);
            border: 2px solid #f59e0b;
            border-left: 5px solid #f59e0b;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.15);
        }

        .alert-warning h5 {
            color: #2d3748;
            font-weight: 700;
            margin-bottom: 16px;
            font-size: 20px;
        }

        .alert-warning p {
            color: #4a5568;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .alert-warning .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
        }

        /* Add subtle background pattern */
        .tour-details-page {
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(0, 123, 255, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(108, 99, 255, 0.03) 0%, transparent 50%);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-banner-two {
                padding: 50px 0 30px;
            }

            .tour-details-page h6.text-success {
                font-size: 22px;
            }

            .tour-details-page h6.text-success i {
                font-size: 26px;
            }

            .tour-sidebar .widget > .p-3 {
                padding: 24px !important;
            }

            .tour-sidebar .widget h5.mb-3 {
                font-size: 20px;
            }

            .tour-sidebar .widget p strong {
                display: block;
                margin-bottom: 4px;
                min-width: auto;
            }

            .tour-sidebar .widget .mt-3 {
                flex-direction: column;
            }

            .tour-sidebar .widget .btn {
                width: 100%;
                min-width: auto;
            }

            .alert-warning {
                padding: 24px;
            }
        }

        /* Print Styles */
        @media print {
            .page-banner-two,
            .tour-sidebar .widget .btn,
            .card.mt-3 {
                display: none;
            }

            .tour-sidebar .widget {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
</head>

<body>
<div class="page-wrapper">
    <section class="page-banner-two rel z-1">
        <div class="container-fluid">
            <hr class="mt-0">
            <div class="container">
                <div class="banner-inner pt-15 pb-25">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-20">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                            <li class="breadcrumb-item active">Flight Booking Success</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- Normalize booking variable names so view never errors --}}
    @php
        // controller might pass $GT_booking or $bookingResponse or $booking
        $bookingRaw = $GT_booking ?? $bookingResponse ?? $booking ?? null;

        // Some APIs wrap response inside 'Response' or 'response'
        if (is_array($bookingRaw) && isset($bookingRaw['Response']) && is_array($bookingRaw['Response'])) {
            $booking = $bookingRaw['Response'];
        } elseif (is_array($bookingRaw) && isset($bookingRaw['response']) && is_array($bookingRaw['response'])) {
            $booking = $bookingRaw['response'];
        } else {
            $booking = $bookingRaw;
        }

        // helper getters with fallbacks
        $flight = $booking['flight'] ?? $booking['Flight'] ?? $booking['flight_details'] ?? null;

        // passengers may be in different keys / shapes
        $passengers = $booking['passangers'] ?? $booking['passengers'] ?? $booking['Passengers'] ?? $booking['passengerList'] ?? [];
        // ensure array
        if (!is_array($passengers)) {
            $passengers = [];
        }
    @endphp

    <section class="tour-details-page pb-100">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                @if(!$booking)
                    <div class="col-12 text-center">
                        <div class="alert alert-warning">
                            <h5 class="mb-2">Booking processed — but we couldn't find booking details to display.</h5>
                            <p class="mb-2">If you were charged, please contact support with your transaction details.</p>
                            <a href="{{ url('/') }}" class="btn btn-secondary">Return Home</a>
                        </div>

                        @if(config('app.debug'))
                            <div class="card mt-3">
                                <div class="card-body">
                                    <h6>Debug: booking data was empty</h6>
                                    <pre>{{ json_encode($bookingRaw, JSON_PRETTY_PRINT) }}</pre>
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="col-12 text-center mb-3">
                        <h6 class="text-success"><i class="far fa-check-circle"></i> Group ticket booking success!</h6>
                        <h5>Your payment is pending verification</h5>
                        <p>We will verify your payment within 24 hours and update the booking status.</p>
                    </div>

                    <div class="col-lg-6 col-md-8">
                        <div class="blog-sidebar tour-sidebar">
                            <div class="widget p-3 border rounded bg-white">
                                <h5 class="mb-3">Booking summary</h5>

                                <p><strong>Flight:</strong>
                                    {{
                                        $flight['airline'] ?? $flight['Airline'] ??
                                        ($flight['airline_name'] ?? 'N/A')
                                    }}
                                    -
                                    {{ $flight['flight_no'] ?? $flight['flightNumber'] ?? ($flight['flight_no'] ?? 'N/A') }}
                                </p>

                                <p><strong>Departure:</strong>
                                    {{ $flight['from'] ?? $flight['origin'] ?? 'N/A' }}
                                    -
                                    {{ $flight['dep'] ?? $flight['departure'] ?? 'N/A' }}
                                </p>

                                <p><strong>Arrival:</strong>
                                    {{ $flight['to'] ?? $flight['destination'] ?? 'N/A' }}
                                    -
                                    {{ $flight['arv'] ?? $flight['arrival'] ?? 'N/A' }}
                                </p>

                                <p>
                                    <strong>Passengers:</strong>
                                    @if(count($passengers))
                                        <ul class="mb-0" style="list-style: none; padding-left: 0;">
                                            @foreach($passengers as $p)
                                                @php
                                                    // try multiple possible field names
                                                    $pfname = $p['FirstName'] ?? $p['f_name'] ?? $p['first_name'] ?? ($p['Name'] ?? null);
                                                    $plname = $p['LastName'] ?? $p['l_name'] ?? $p['last_name'] ?? null;
                                                    $ptype  = $p['PaxTypeID'] ?? $p['pax_type'] ?? $p['PaxType'] ?? null;
                                                    $paxTypeLabel = match($ptype) {
                                                        1, '1', 'ADT', 'Adult' => 'Adult',
                                                        2, '2', 'CHD', 'Child' => 'Child',
                                                        3, '3', 'INF', 'Infant' => 'Infant',
                                                        default => ($p['pax_type'] ?? 'Passenger')
                                                    };
                                                @endphp
                                                <li>
                                                    {{ ($pfname ? strtoupper($pfname) : '') }}
                                                    {{ ($plname ? strtoupper($plname) : '') }}
                                                    ({{ $paxTypeLabel }})
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span>N/A</span>
                                    @endif
                                </p>

                                <p><strong>Payment Mode:</strong> {{ $booking['payment_method'] ?? $booking['PaymentMode'] ?? 'N/A' }}</p>
                                <p><strong>Payment Status:</strong> {{ $booking['payment_status'] ?? $booking['PaymentStatus'] ?? 'N/A' }}</p>
                                <p><strong>Booking Status:</strong> {{ $booking['booking_status'] ?? $booking['BookingStatus'] ?? 'N/A' }}</p>

                                <div class="mt-3">
                                    <a href="{{ url('/') }}" class="btn btn-secondary me-2">Home</a>
                                    @if(!empty($booking['urn']) || !empty($booking['URN']) || !empty($booking['reservation_no']))
                                        <a href="#" class="btn btn-primary">Save Booking ({{ $booking['urn'] ?? $booking['URN'] ?? $booking['reservation_no'] }})</a>
                                    @endif
                                </div>
                            </div>

                            @if(config('app.debug'))
                                <div class="card mt-3">
                                    <div class="card-header">Raw response (debug)</div>
                                    <div class="card-body">
                                        <pre>{{ json_encode($bookingRaw, JSON_PRETTY_PRINT) }}</pre>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

</div>

@include('home.scripts')
</body>
</html>