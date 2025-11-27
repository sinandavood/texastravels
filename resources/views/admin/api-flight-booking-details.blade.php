<!DOCTYPE html>
<html lang="en" data-theme="light">
    
    @include('admin.head')
    
    <body>
    
        @include('admin.navigator')

        <main class="dashboard-main">
            
            @include('admin.header')
            
            <div class="dashboard-main-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                    <h6 class="fw-semibold mb-0">Flight Booking Details</h6>
                    <ul class="d-flex align-items-center gap-2">
                        <li class="fw-medium">
                            <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                                <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                                Dashboard
                            </a>
                        </li>
                        <li>-</li>
                        <li class="fw-medium">
                            <a href="{{ route('admin.flight-bookings') }}" class="hover-text-primary">Flight Bookings</a>
                        </li>
                        <li>-</li>
                        <li class="fw-medium">Details</li>
                    </ul>
                </div>

                <div class="card h-100 p-0 radius-12">
                    <div class="card-body p-24">
                        @if(session('success_msg'))
                            <div class="alert alert-success alert-dismissable bg-success-100 text-success-600 border-success-100 px-24 py-11 mb-0 fw-semibold text-lg radius-8 d-flex align-items-center justify-content-between mb-3" role="alert">
                                <div class="d-flex align-items-center gap-2">
                                    <iconify-icon icon="akar-icons:double-check" class="icon text-xl"></iconify-icon>
                                    {{session('success_msg')}}
                                </div>
                                <button class="remove-button text-success-600 text-xxl line-height-1 close" data-dismiss="alert" aria-label="close" onclick='this.parentElement.classList.add("alert-hide");'>
                                    <iconify-icon icon="iconamoon:sign-times-light" class="icon"></iconify-icon>
                                </button>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="card border">
                                    <div class="card-body">
                                        <h5 class="fw-semibold mb-3">✈️ Booking Information</h5>
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="40%">URN:</th>
                                                <td><strong>{{ $booking->urn ?? 'N/A' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th>Email:</th>
                                                <td>{{ $booking->email }}</td>
                                            </tr>
                                            <tr>
                                                <th>Mobile:</th>
                                                <td>+{{ $booking->dial_code }} {{ $booking->mobile_number }}</td>
                                            </tr>
                                            <tr>
                                                <th>Amount:</th>
                                                <td><strong>{{ number_format($booking->amount ?? 0, 2) }} BHD</strong></td>
                                            </tr>
                                            <tr>
                                                <th>Status:</th>
                                                <td>
                                                    <span class="badge bg-{{ $booking->status === 'TICKETED' ? 'success' : 'warning' }}">
                                                        {{ strtoupper($booking->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Booked On:</th>
                                                <td>{{ $booking->created_at->format('d M Y, H:i') }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <div class="card border">
                                    <div class="card-body">
                                        <h5 class="fw-semibold mb-3">👥 Passengers ({{ $booking->passengers->count() }})</h5>
                                        @if($booking->passengers->isNotEmpty())
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover align-middle">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Name</th>
                                                            <th>Type</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($booking->passengers as $passenger)
                                                            <tr>
                                                                <td>{{ $loop->iteration }}</td>
                                                                <td>{{ $passenger->first_name }} {{ $passenger->last_name }}</td>
                                                                <td>
                                                                    <span class="badge bg-info">{{ ucfirst($passenger->type) }}</span>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <div class="alert alert-warning">No passengers found for this booking.</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <a href="{{ route('admin.flight-bookings') }}" class="btn btn-secondary border border-secondary-600 text-md px-24 py-12 radius-8">
                                <iconify-icon icon="ep:back" class="icon text-xl"></iconify-icon>
                                Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @include('admin.footer')

        </main>
    
        @include('admin.scriptcall')
        
    </body>
</html>