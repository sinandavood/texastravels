{{-- resources/views/home/flight-booking-error.blade.php --}}
<!DOCTYPE html>
<html lang="en">
@include('home.head')

<body>
<div class="page-wrapper bg-light min-vh-100 d-flex flex-column">
    @include('home.header')

    <section class="flex-grow-1 d-flex align-items-center justify-content-center">
        <div class="container text-center py-5">

            {{-- ❌ Main Error Message --}}
            <div class="card shadow-sm border-0 mx-auto" style="max-width: 600px; border-radius: 15px;">
                <div class="card-body py-5">
                    <div class="display-5 mb-3">❌</div>
                    <h2 class="fw-bold text-danger mb-2">Booking Failed</h2>
                    <p class="text-muted mb-4">We couldn't complete your flight booking. Please try again in a moment.</p>

                    {{-- 🧾 Error Details --}}
                    @if(!empty($error['Errors']))
                        <div class="alert alert-danger text-start mx-auto" style="max-width: 500px;">
                            <strong>⚠️ Error Details:</strong>
                            <ul class="mt-2 mb-0 small">
                                @foreach($error['Errors'] as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- 🧠 Debug info (development only) --}}
                    @if(config('app.debug'))
                        <div class="bg-light border rounded text-start mx-auto mt-3 p-3 small" style="max-width: 500px;">
                            <strong class="text-secondary d-block mb-2">Debug Information:</strong>
                            <pre class="mb-0 text-secondary" style="white-space: pre-wrap; word-break: break-word;">
{{ json_encode($error, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}
                            </pre>
                        </div>
                    @endif

                    {{-- 🔁 Action Buttons --}}
                    <div class="mt-4 d-flex justify-content-center gap-2">
                        <a href="{{ route('flight.showBooking', ['fsc' => request()->get('fsc')]) }}" class="btn btn-danger px-4">
                            <i class="fal fa-redo me-2"></i>Try Again
                        </a>
                        <a href="{{ url('/') }}" class="btn btn-outline-secondary px-4">
                            <i class="fal fa-home me-2"></i>Home
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    @include('home.footer')
</div>

@include('home.scripts')
</body>
</html>
