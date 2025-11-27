<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en" data-theme="light">
    
    @include('admin.head')
    
    <body>
    
        @include('admin.navigator')

    <main class="dashboard-main">
        
        @include('admin.header')

        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
              <h6 class="fw-semibold mb-0">Payment Logs</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Payment Logs</li>
              </ul>
            </div>
    
           <div class="col-md-12">
            <div class="card h-100">
                <div class="card-body p-24">
                    <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center flex-wrap gap-3 justify-content-between">
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        <span>{{$payment_logs->count()}} Total Payment Logs</span>
                           <bR>
                        <span>Sort Payments</span>
                        <select class="form-select form-select-sm w-auto ps-12 py-6 radius-12 h-40-px" onchange="sortList(this)">
                            <option>All</option>
                            <option>Pending</option>
                            <option>Paid</option>
                            <option>Failed</option>
                        </select>
                    </div>
                </div>
                    <div class="table-responsive scroll-sm">
                        <table class="table bordered-table mb-0">
                        <thead>
                            <tr>
                            <th scope="col">SL</th>
                            <th scope="col">Date</th>
                            <th scope="col">User</th>
                            <th scope="col" class="text-center">Bookings</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Vat</th>
                            <th scope="col">Additional</th>
                            <th scope="col">Total</th>
                            <th scope="col">Payment Mode</th>
                            <th scope="col" class="text-center">Payment Status</th>
                        </tr>
                        </thead>
                        <tbody>
                            @php
                                $sl = 0;
                            @endphp
                            @foreach($payment_logs as $payment_log)
                                @php
                                    $sl += 1;
                                @endphp
                                <tr class="res_lists">
                                    <td>{{$sl}}</td>
                                    <td>{{ \Carbon\Carbon::parse($payment_log->created_at)->format('j M Y') }}</td>
                                    <td><a href="{{url('user-detail',$payment_log->user->id)}}">{{$payment_log->user->name}}</a></td>
                                    <td style="max-width:280px;" class="text-center">
                                        @if($payment_log->service == 'visa')
                                            <a href="{{url('manage-visa-application',$payment_log->visaApplication->application_id)}}" class="text-primary fw-bold text-sm">{{$payment_log->visaApplication->application_id}}</a><br>
                                             <p class="fw-light" style="font-size:10px;">VISA</p>
                                        @elseif($payment_log->service == 'GroupTicket')
                                            <a href="{{url('manage-group-ticket-booking',$payment_log->groupTicketBooking->booking_id)}}" class="text-primary fw-bold text-sm">{{$payment_log->groupTicketBooking->booking_id}}</a><br>
                                            <p class="fw-light" style="font-size:10px;">GROUP TICKET</p>
                                        @elseif($payment_log->service == 'Tour')
                                            <a href="{{url('manage-tour-booking',$payment_log->tourBooking->booking_id)}}" class="text-primary fw-bold text-sm">{{$payment_log->tourBooking->booking_id}}</a><br>
                                            <p class="fw-light" style="font-size:10px;">TOUR</p>
                                        @elseif($payment_log->service == 'Hotel')
                                            <a href="{{url('manage-hotel-booking',$payment_log->hotelBooking->booking_id)}}" class="text-primary fw-bold text-sm">{{$payment_log->hotelBooking->booking_id}}</a><br>
                                            <p class="fw-light" style="font-size:10px;">HOTEL</p>
                                        @endif
                                    </td>
                                    <td class="text-center">{{$payment_log->amount}}</td>
                                    <td class="text-center">{{$payment_log->vat}}</td>
                                    <td class="text-center">{{$payment_log->additional_charge}}</td>
                                    <td class="text-center">{{$payment_log->total}}</td>
                                    <td>{{$payment_log->payment_mode}}</td>
                                    <td class="text-center"> 
                                        @if($payment_log->payment_status == "Paid")
                                        <div class="d-flex">
                                            <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm status">{{$payment_log->payment_status}}</span> 
                                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                                <a href="{{url('download-invoice',$payment_log->payment_id)}}" type="button" title="Download Invoice" class="text-success-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                                    <iconify-icon icon="lucide:download" class="menu-icon"></iconify-icon>
                                                </a>
                                            </div>
                                        </div>
                                        
                                        @elseif($payment_log->payment_status == "Pending")
                                            <span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm status">{{$payment_log->payment_status}}</span> 
                                            @if($payment_log->service == 'visa')
                                                <p class="fw-light text-danger" style="font-size:10px;"><a href="{{url('manage-visa-application',$payment_log->visaApplication->application_id)}}">Verify payment!</a></p>
                                            @elseif($payment_log->service == 'GroupTicket')
                                                <p class="fw-light text-danger" style="font-size:10px;"><a href="{{url('manage-group-ticket-booking',$payment_log->groupTicketBooking->booking_id)}}">Verify payment!</a></p>
                                            @elseif($payment_log->service == 'Tour')
                                                <p class="fw-light text-danger" style="font-size:10px;"><a href="{{url('manage-tour-booking',$payment_log->tourBooking->booking_id)}}">Verify payment!</a></p>
                                            @elseif($payment_log->service == 'Hotel')
                                                <p class="fw-light text-danger" style="font-size:10px;"><a href="{{url('manage-hotel-booking',$payment_log->hotelBooking->booking_id)}}">Verify payment!</a></p>
                                            @endif
                                        @elseif($payment_log->payment_status == "Failed")
                                            <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm status">{{$payment_log->payment_status}}</span> 
                                        @endif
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