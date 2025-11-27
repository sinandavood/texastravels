<!DOCTYPE html>
<html lang="en" data-theme="light">
    
    @include('admin.head')
    
    <body>
    
        @include('admin.navigator')

    <main class="dashboard-main">
        
        @include('admin.header')

        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
              <h6 class="fw-semibold mb-0">Hotel Bookibgs</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Hotel Bookibgs</li>
              </ul>
            </div>
    
           <div class="col-md-12">
            <div class="card h-100">
                <div class="card-body p-24">
                    <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center flex-wrap gap-3 justify-content-between">
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        <span>{{$hotel_bookings->count()}} Bookings</span>
                           <bR>
                        <span>Sort Orders</span>
                        <select class="form-select form-select-sm w-auto ps-12 py-6 radius-12 h-40-px" onchange="sortList(this)">
                            <option>All</option>
                            <option>Pending</option>
                            <option>In Progress</option>
                            <option>Failed</option>
                            <option>Approved</option>
                        </select>
                    </div>
                </div>
                    <div class="table-responsive scroll-sm">
                        <table class="table bordered-table mb-0">
                        <thead>
                            <tr>
                            <th scope="col">SL</th>
                            <th scope="col">Booking Date</th>
                            <th scope="col">User</th>
                            <th scope="col">Hotel</th>
                            <th scope="col">Passengers</th>
                            <th scope="col">Payment</th>
                            <th scope="col" class="text-center">Payment Status</th>
                            <th scope="col" class="text-center">Application Status</th>
                            <th scope="col" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $sl = 0;
                            @endphp
                            @foreach($hotel_bookings as $booking)
                                @php
                                    $sl += 1;
                                    $date1 = \Carbon\Carbon::createFromFormat('Y-m-d', $booking->check_in);
                                    $date2 = \Carbon\Carbon::createFromFormat('Y-m-d', $booking->check_out);
                                @endphp
                                <tr class="res_lists">
                                    <td>{{$sl}}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->created_at)->format('j M Y') }}</td>
                                    <td><a href="{{url('user-detail',$booking->user->id)}}">{{$booking->user->name}}</a></td>
                                    <td style="max-width:200px;">
                                        {{$booking->hotel_details['title']}}
                                        {{$booking->hotel_details['location']}} ({{ $date1->diffInDays($date2) }} Nights)
                                    </td>
                                    <td class="text-center">{{$booking->passangers->count()}}</td>
                                    <td>{{$booking->amount}} BHD<p class="text-secondary-light fw-light">{{$booking->payment_method}} </p></td>
                                    <td class="text-center"> 
                                        @if($booking->payment_status == "Paid")
                                            <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->payment_status}}</span> 
                                        @elseif($booking->payment_status == "Pending")
                                            <span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->payment_status}}</span> 
                                            <p class="fw-light text-danger" style="font-size:10px;"><a href="{{url('manage-hotel-booking',$booking->booking_id)}}">Verify payment!</a></p>
                                        @elseif($booking->payment_status == "Failed")
                                            <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->payment_status}}</span> 
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($booking->booking_status == "Approved")
                                            <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm status">{{$booking->booking_status}}</span>
                                        @elseif($booking->booking_status == "Pending")
                                            <span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm status">{{$booking->booking_status}}</span>
                                        @elseif($booking->booking_status == "In Progress")
                                            <span class="bg-light text-primary px-24 py-4 rounded-pill fw-medium text-sm status">{{$booking->booking_status}}</span>
                                        @elseif($booking->booking_status == "Failed")
                                            <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm status">{{$booking->booking_status}}</span>
                                        @endif
                                    </td>
                                    <td class="text-center"> 
                                        <div class="d-flex align-items-center gap-10 justify-content-center">
                                            <a href="{{url('manage-hotel-booking',$booking->booking_id)}}" type="button" title="Manage Booking" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                                <iconify-icon icon="mdi:eye" class="menu-icon"></iconify-icon>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                           
                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>

        @include('admin.footer')

    </main>
  
  @include('admin.scriptcall')
  
  
</body>
</html>