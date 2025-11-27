<!DOCTYPE html>
<html lang="en" data-theme="light">
    
    @include('admin.head')
    
    <body>
    
        @include('admin.navigator')

        <main class="dashboard-main">
            
            @include('admin.header')
            
            <div class="dashboard-main-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                    <h6 class="fw-semibold mb-0">Flight Bookings</h6>
                    <ul class="d-flex align-items-center gap-2">
                        <li class="fw-medium">
                            <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                                <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                                Dashboard
                            </a>
                        </li>
                        <li>-</li>
                        <li class="fw-medium">Flight Bookings</li>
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

                        @if($bookings->isEmpty())
                            <div class="alert alert-info">No flight bookings found.</div>
                        @else
                            <div class="card border">
                                <div class="card-body table-responsive">
                                    <table class="table table-striped table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>URN</th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Passengers</th>
                                                <th>Booked On</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($bookings as $booking)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td><strong>{{ $booking->urn ?? 'N/A' }}</strong></td>
                                                    <td>{{ $booking->email }}</td>
                                                    <td>+{{ $booking->dial_code }} {{ $booking->mobile_number }}</td>
                                                    <td>{{ number_format($booking->amount ?? 0, 2) }} BHD</td>
                                                    <td>
                                                        <span class="badge bg-{{ $booking->status === 'TICKETED' ? 'success' : 'warning' }}">
                                                            {{ strtoupper($booking->status) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $booking->passengers_count }}</td>
                                                    <td>{{ $booking->created_at->format('d M Y, H:i') }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.flight-booking.details', $booking->id) }}" 
                                                           class="btn btn-sm btn-primary">View</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <div class="mt-3">
                                        {{ $bookings->links() }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @include('admin.footer')

        </main>
    
        @include('admin.scriptcall')
        
    </body>
</html>