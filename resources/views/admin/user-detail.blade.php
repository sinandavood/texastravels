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
              <h6 class="fw-semibold mb-0">User details</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">User details</li>
              </ul>
            </div>
    
           <div class="col-md-12">
            <div class="card h-100">
                <div class="card-body p-24">
                    @if(session('payment_updated'))
                        <div class="alert alert-success alert-dismissable bg-success-100 text-success-600 border-success-100 px-24 py-11 mb-0 fw-semibold text-lg radius-8 d-flex align-items-center justify-content-between mb-3" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <iconify-icon icon="akar-icons:double-check" class="icon text-xl"></iconify-icon>
                                {{session('payment_updated')}}
                            </div>
                            <button class="remove-button text-success-600 text-xxl line-height-1 close" data-dismiss="alert" aria-label="close" onclick='this.parentElement.classList.add("alert-hide");'>
                                 <iconify-icon icon="iconamoon:sign-times-light" class="icon"></iconify-icon>
                            </button>
                        </div>
                    @endif
                    
                   
                    <div class="col-xxl-6">
                        <div class="card p-0 overflow-hidden position-relative radius-12 h-100">
                            <div class="card-header py-16 px-24 bg-base border border-end-0 border-start-0 border-top-0">
                                <h6 class="text-lg mb-0">{{$user->name}}</h6>
                            </div>
                            <div class="card-body p-24 pt-10">
                                <ul class="nav button-tab nav-pills mb-16" id="pills-tab-four" role="tablist">
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link d-flex align-items-center gap-2 fw-semibold text-primary-light radius-4 px-16 py-10 active" id="pills-button-icon-home-tab" data-bs-toggle="pill" data-bs-target="#pills-button-icon-home" type="button" role="tab" aria-controls="pills-button-icon-home" aria-selected="true">
                                        <iconify-icon icon="iconamoon:profile" class="text-xl"></iconify-icon>
                                        <span class="line-height-1">User Info</span>
                                      </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link d-flex align-items-center gap-2 fw-semibold text-primary-light radius-4 px-16 py-10" id="pills-button-icon-details-tab" data-bs-toggle="pill" data-bs-target="#pills-button-icon-details" type="button" role="tab" aria-controls="pills-button-icon-details" aria-selected="false" tabindex="-1">
                                        <iconify-icon icon="hugeicons:folder-details" class="text-xl"></iconify-icon>
                                        <span class="line-height-1">Bookings/Applications</span>
                                      </button>
                                    </li>
                                    <!--
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link d-flex align-items-center gap-2 fw-semibold text-primary-light radius-4 px-16 py-10" id="pills-button-icon-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-button-icon-profile" type="button" role="tab" aria-controls="pills-button-icon-profile" aria-selected="false" tabindex="-1">
                                        <iconify-icon icon="hugeicons:shopping-cart-01" class="text-xl"></iconify-icon>
                                        <span class="line-height-1">Cart</span>
                                      </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link d-flex align-items-center gap-2 fw-semibold text-primary-light radius-4 px-16 py-10" id="pills-button-icon-settings-tab" data-bs-toggle="pill" data-bs-target="#pills-button-icon-settings" type="button" role="tab" aria-controls="pills-button-icon-settings" aria-selected="false" tabindex="-1">
                                        <iconify-icon icon="uil:setting" class="text-xl"></iconify-icon>
                                        <span class="line-height-1">Settings</span>
                                      </button>
                                    </li>-->
                                </ul>
                                <div class="tab-content" id="pills-tab-fourContent">
                                    <div class="tab-pane fade active show" id="pills-button-icon-home" role="tabpanel" aria-labelledby="pills-button-icon-home-tab" tabindex="0">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="flex-grow-1">
                                                <h6 class="text-lg mb-8">User name: <span class="fw-normal">{{$user->name}}</span></h6>
                                                <h6 class="text-lg mb-8">Email id: <span class="fw-normal">{{$user->email}}</span></h6>
                                                <h6 class="text-lg mb-8">Mobile: <span class="fw-normal">{{$user->country}} {{$user->mobile}}</span></h6>
                                                
                                                <h6 class="text-lg mb-8">Joined date: <span class="fw-normal">{{$user->created_at}}</span></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-button-icon-details" role="tabpanel" aria-labelledby="pills-button-icon-details-tab" tabindex="0">
                                        <div class="d-flex align-items-center gap-3">
                                            @if($user_Bookings->count() > 0)
                                                <div class="table-responsive scroll-sm w-100">
                                                    <table class="table bordered-table mb-0">
                                                        <thead>
                                                            <tr>
                                                            <th scope="col">SL</th>
                                                            <th scope="col">Booking</th>
                                                            <th scope="col">Booking Date</th>
                                                            <th scope="col" class="text-center">Payment Status</th>
                                                            <th scope="col" class="text-center">Booking/Application Status</th>
                                                            <th scope="col" class="text-center">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php
                                                                $sl = 0;
                                                            @endphp
                                                            @foreach($user_Bookings as $booking)
                                                                @php
                                                                    $sl += 1;
                                                                @endphp
                                                                @if($booking->type == 'FlightGT')
                                                                <tr>
                                                                    <td>{{$sl}}</td>
                                                                    <td style="max-width:280px;">{{$booking->booking_id}} <p class="text-secondary-light fw-light">Flight Group Ticket</p></td>
                                                                    <td>{{ \Carbon\Carbon::parse($booking->created_at)->format('j M Y') }}</td>
                                                                    <td class="text-center"> 
                                                                        @if($booking->payment_status == "Paid")
                                                                            <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->payment_status}}</span> 
                                                                        @elseif($booking->payment_status == "Pending")
                                                                            <span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->payment_status}}</span> 
                                                                            <p class="fw-light text-danger" style="font-size:10px;"><a href="{{url('manage-group-ticket-booking',$booking->booking_id)}}">Verify payment!</a></p>
                                                                        @elseif($booking->payment_status == "Failed")
                                                                            <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->payment_status}}</span> 
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center">
                                                                        @if($booking->booking_status == "Approved")
                                                                            <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @elseif($booking->booking_status == "Pending")
                                                                            <span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @elseif($booking->booking_status == "In Progress")
                                                                            <span class="bg-primary-focus text-primary-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @elseif($booking->booking_status == "Failed")
                                                                            <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center"> 
                                                                        <div class="d-flex align-items-center gap-10 justify-content-center">
                                                                            <a href="{{url('manage-group-ticket-booking',$booking->booking_id)}}" type="button" title="Manage Booking" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                                                                <iconify-icon icon="lucide:eye" class="menu-icon"></iconify-icon>
                                                                            </a>
                                                                        </div>
                                                                      </td>
                                                                </tr>
                                                                @elseif($booking->type == 'Hotel') 
                                                                <tr>
                                                                    <td>{{$sl}}</td>
                                                                    <td style="max-width:280px;">{{$booking->booking_id}} <p class="text-secondary-light fw-light">Hotel</p></td>
                                                                    <td>{{ \Carbon\Carbon::parse($booking->created_at)->format('j M Y') }}</td>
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
                                                                            <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @elseif($booking->booking_status == "Pending")
                                                                            <span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @elseif($booking->booking_status == "In Progress")
                                                                            <span class="bg-primary-focus text-primary-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @elseif($booking->booking_status == "Failed")
                                                                            <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center"> 
                                                                        <div class="d-flex align-items-center gap-10 justify-content-center">
                                                                            <a href="{{url('manage-hotel-booking',$booking->booking_id)}}" type="button" title="Manage Booking" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                                                                <iconify-icon icon="lucide:eye" class="menu-icon"></iconify-icon>
                                                                            </a>
                                                                        </div>
                                                                      </td>
                                                                </tr>
                                                                @elseif($booking->type == 'Tour') 
                                                                <tr>
                                                                    <td>{{$sl}}</td>
                                                                    <td style="max-width:280px;">{{$booking->booking_id}} <p class="text-secondary-light fw-light">Tour</p></td>
                                                                    <td>{{ \Carbon\Carbon::parse($booking->created_at)->format('j M Y') }}</td>
                                                                    <td class="text-center"> 
                                                                        @if($booking->payment_status == "Paid")
                                                                            <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->payment_status}}</span> 
                                                                        @elseif($booking->payment_status == "Pending")
                                                                            <span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->payment_status}}</span> 
                                                                            <p class="fw-light text-danger" style="font-size:10px;"><a href="{{url('manage-tour-booking',$booking->booking_id)}}">Verify payment!</a></p>
                                                                        @elseif($booking->payment_status == "Failed")
                                                                            <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->payment_status}}</span> 
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center">
                                                                        @if($booking->booking_status == "Approved")
                                                                            <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @elseif($booking->booking_status == "Pending")
                                                                            <span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @elseif($booking->booking_status == "In Progress")
                                                                            <span class="bg-primary-focus text-primary-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @elseif($booking->booking_status == "Failed")
                                                                            <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center"> 
                                                                        <div class="d-flex align-items-center gap-10 justify-content-center">
                                                                            <a href="{{url('manage-tour-booking',$booking->booking_id)}}" type="button" title="Manage Booking" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                                                                <iconify-icon icon="lucide:eye" class="menu-icon"></iconify-icon>
                                                                            </a>
                                                                        </div>
                                                                      </td>
                                                                </tr>
                                                                @elseif($booking->type == 'Visa') 
                                                                <tr>
                                                                    <td>{{$sl}}</td>
                                                                    <td style="max-width:280px;">{{$booking->booking_id}} <p class="text-secondary-light fw-light">Visa</p></td>
                                                                    <td>{{ \Carbon\Carbon::parse($booking->created_at)->format('j M Y') }}</td>
                                                                    <td class="text-center"> 
                                                                        @if($booking->payment_status == "Paid")
                                                                            <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->payment_status}}</span> 
                                                                        @elseif($booking->payment_status == "Pending")
                                                                            <span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->payment_status}}</span> 
                                                                            <p class="fw-light text-danger" style="font-size:10px;"><a href="{{url('manage-visa-application',$booking->booking_id)}}">Verify payment!</a></p>
                                                                        @elseif($booking->payment_status == "Failed")
                                                                            <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->payment_status}}</span> 
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center">
                                                                        @if($booking->booking_status == "Approved")
                                                                            <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @elseif($booking->booking_status == "Pending")
                                                                            <span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @elseif($booking->booking_status == "In Progress")
                                                                            <span class="bg-primary-focus text-primary-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->booking_status}}</span>
                                                                        @elseif($booking->booking_status == "Failed")
                                                                            <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">{{$booking->application_status}}</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center"> 
                                                                        <div class="d-flex align-items-center gap-10 justify-content-center">
                                                                            <a href="{{url('manage-visa-application',$booking->booking_id)}}" type="button" title="Manage Application" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                                                                <iconify-icon icon="lucide:eye" class="menu-icon"></iconify-icon>
                                                                            </a>
                                                                        </div>
                                                                      </td>
                                                                </tr>
                                                                @endif
                                                                
                                                                
                                                            @endforeach
                                                           
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <p class="text-secondary-light mb-16">No Bookings/Applications by {{$user->name}}. </p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-button-icon-profile" role="tabpanel" aria-labelledby="pills-button-icon-profile-tab" tabindex="0">
                                        
                                    </div>
                                    <div class="tab-pane fade" id="pills-button-icon-settings" role="tabpanel" aria-labelledby="pills-button-icon-settings-tab" tabindex="0">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="flex-grow-1">
                                                <!-- user actions  -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>  
                        </div>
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