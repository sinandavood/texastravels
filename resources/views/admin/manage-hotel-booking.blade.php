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
              <h6 class="fw-semibold mb-0">Hotel booking</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Hotel booking</li>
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
                    @if(session('status_updated'))
                        <div class="alert alert-success alert-dismissable bg-success-100 text-success-600 border-success-100 px-24 py-11 mb-0 fw-semibold text-lg radius-8 d-flex align-items-center justify-content-between mb-3" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <iconify-icon icon="akar-icons:double-check" class="icon text-xl"></iconify-icon>
                                {{session('status_updated')}}
                            </div>
                            <button class="remove-button text-success-600 text-xxl line-height-1 close" data-dismiss="alert" aria-label="close" onclick='this.parentElement.classList.add("alert-hide");'>
                                 <iconify-icon icon="iconamoon:sign-times-light" class="icon"></iconify-icon>
                            </button>
                        </div>
                    @endif
                    @if(session('failed_msg'))
                        <div class="alert alert-danger alert-dismissable bg-danger-100 text-danger-600 border-danger-100 px-24 py-11 mb-0 fw-semibold text-lg radius-8 d-flex align-items-center justify-content-between mb-3" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <iconify-icon icon="mdi:alert-circle-outline" class="icon text-xl"></iconify-icon>
                               {{session('failed_msg')}}
                            </div>
                            <button class="remove-button text-danger-600 text-xxl line-height-1 close" data-dismiss="alert" aria-label="close" onclick='this.parentElement.classList.add("alert-hide");'>
                                 <iconify-icon icon="iconamoon:sign-times-light" class="icon"></iconify-icon>
                            </button>
                        </div>
                    @endif
                    
                    @php
                        $date1 = \Carbon\Carbon::createFromFormat('Y-m-d', $hotel_booking->check_in);
                        $date2 = \Carbon\Carbon::createFromFormat('Y-m-d', $hotel_booking->check_out);
                    @endphp
                    
                @if($hotel_booking->payment_status == "Pending")    
                    <div class="row">
                        <div class="kanban-card bg-neutral-50 p-16 radius-8 mb-24 ui-sortable-handle" id="kanban-4">
                            <div class="row">
                                <h6 class="kanban-title text-lg fw-semibold mb-8">Manual Payment </h6>
                                <p>Payment is pending! Verify this payment</p>
                                <div class="col-md-4">
                                    <div class="radius-8 mb-12 max-h-650-px overflow-hidden">
                                        <img src="public/storage/{{$hotel_booking->manualPayment->proof_image}}" alt="" class="w-100 h-100 object-fit-cover">
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <table class="w-100 table bordered-table mb-0">
                                        <tr>
                                            <th>Item</th>
                                            <th style="text-align:right;">Amount</th>
                                        </tr>
                                        
                                            <tr>
                                                <p></p>
                                                <td style="max-width:75%;">
                                                    {{ $hotel_booking->hotel_details['title'] }} <br>
                                                    {{ $hotel_booking->hotel_details['location'] }} <br>
                                                    {{ $date1->diffInDays($date2) }} Nights<br>
                                                    Adults x{{ $hotel_booking->pax_count['adults'] }}<br>
                                                    Childs x{{ $hotel_booking->pax_count['childs'] }}<br>
                                                    Infants x{{ $hotel_booking->pax_count['infants'] }}<br>
                                                </td>
                                                <td style="text-align:right;">{{$hotel_booking->paymentLog->amount}} BHD</td>
                                            </tr>
                                            
                                            <tr>
                                                <td>VAT (10%)</td>
                                                <td style="text-align:right;">{{$hotel_booking->paymentLog->vat}} BHD</td>
                                            </tr>
                                            
                                            <tr>
                                                <td>Additional Charge</td>
                                                <td style="text-align:right;">{{$hotel_booking->paymentLog->additional_charge}} BHD</td>
                                            </tr>
                                            
                                            <tr>
                                                <td>Total</td>
                                                <td style="text-align:right;">{{$hotel_booking->paymentLog->total}} BHD</td>
                                            </tr>
                                    </table>
                                    
                                    <div class="row mt-5 justify-content-center align-items-center">
                                        <div class="col-md-3 mb-3">
                                            <button type="button" class="btn btn-outline-success-600 radius-8 px-20 py-11 d-flex align-items-center gap-2 w-100" onclick="document.getElementById('verify-form').submit()"> 
                                                <iconify-icon icon="mdi:check" class="text-xl"></iconify-icon> Verify 
                                            </button>
                                            <form id="verify-form" method="post" action="{{url('verify-hotel-payment')}}">
                                                @csrf
                                                <input type="hidden" name="hotel_booking_id" value="{{$hotel_booking->id}}" />
                                            </form>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <button type="button" class="btn btn-outline-danger-600 radius-8 px-20 py-11 d-flex align-items-center gap-2 w-100" onclick="document.getElementById('ignore-form').submit()"> 
                                                <iconify-icon icon="mdi:close" class="text-xl"></iconify-icon> Ignore 
                                            </button>
                                            <form id="ignore-form" method="post" action="{{url('ignore-hotel-payment')}}">
                                                @csrf
                                                <input type="hidden" name="hotel_booking_id" value="{{$hotel_booking->id}}" />
                                            </form>
                                        </div>
                                    </div>
                                                        
                                </div>
                            </div>
                            
                        </div>
                    </div>
                @endif   
                    <div class="">
                        <div class="card p-0 overflow-hidden position-relative radius-12 h-100">
                            <div class="card-header py-16 px-24 bg-base border border-end-0 border-start-0 border-top-0">
                                <h6 class="text-lg mb-0">Booking id: {{$hotel_booking->booking_id}}</h6>
                            </div>
                            <div class="card-body p-24 pt-10">
                                <ul class="nav button-tab nav-pills mb-16" id="pills-tab-four" role="tablist">
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link d-flex align-items-center gap-2 fw-semibold text-primary-light radius-4 px-16 py-10 active" id="pills-button-icon-home-tab" data-bs-toggle="pill" data-bs-target="#pills-button-icon-home" type="button" role="tab" aria-controls="pills-button-icon-home" aria-selected="true">
                                        <iconify-icon icon="solar:home-smile-angle-outline" class="text-xl"></iconify-icon>
                                        <span class="line-height-1">Booking Info</span>
                                      </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link d-flex align-items-center gap-2 fw-semibold text-primary-light radius-4 px-16 py-10" id="pills-button-icon-details-tab" data-bs-toggle="pill" data-bs-target="#pills-button-icon-details" type="button" role="tab" aria-controls="pills-button-icon-details" aria-selected="false" tabindex="-1">
                                        <iconify-icon icon="hugeicons:folder-details" class="text-xl"></iconify-icon>
                                        <span class="line-height-1">Passengers Info</span>
                                      </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link d-flex align-items-center gap-2 fw-semibold text-primary-light radius-4 px-16 py-10" id="pills-button-icon-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-button-icon-profile" type="button" role="tab" aria-controls="pills-button-icon-profile" aria-selected="false" tabindex="-1">
                                        <iconify-icon icon="iconamoon:profile" class="text-xl"></iconify-icon>
                                        <span class="line-height-1">User Info</span>
                                      </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link d-flex align-items-center gap-2 fw-semibold text-primary-light radius-4 px-16 py-10" id="pills-button-icon-settings-tab" data-bs-toggle="pill" data-bs-target="#pills-button-icon-settings" type="button" role="tab" aria-controls="pills-button-icon-settings" aria-selected="false" tabindex="-1">
                                        <iconify-icon icon="uil:setting" class="text-xl"></iconify-icon>
                                        <span class="line-height-1">Settings</span>
                                      </button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="pills-tab-fourContent">
                                    <div class="tab-pane fade active show" id="pills-button-icon-home" role="tabpanel" aria-labelledby="pills-button-icon-home-tab" tabindex="0">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="flex-grow-1">
                                                <h6 class="text-lg mb-8">
                                                    {{ $hotel_booking->hotel_details['title'] }}
                                                </h6>
                                                <h6 class="text-lg mb-8">
                                                    {{ $hotel_booking->hotel_details['location'] }}
                                                </h6>
                                                <h6 class="text-lg mb-8">
                                                   {{ \Carbon\Carbon::parse($hotel_booking->check_in)->format('j M Y') }} - {{ \Carbon\Carbon::parse($hotel_booking->check_out)->format('j M Y') }}  <span class="fw-normal">[{{ $date1->diffInDays($date2) }} Nights]</span>
                                                </h6>
                                                
                                                
                                                <h6 class="text-lg mb-8">Booking date: <span class="fw-normal">{{ \Carbon\Carbon::parse($hotel_booking->created_at)->format('j M Y') }}</span></h6>
                                                <h6 class="text-lg mb-8">Amount: <span class="fw-normal">{{$hotel_booking->amount}} BHD</span></h6>
                                                <h6 class="text-lg mb-8">Mode of payment: <span class="fw-normal">{{$hotel_booking->payment_method}}</span></h6>
                                                <h6 class="text-lg mb-8">Payment status: <span class="fw-normal">{{$hotel_booking->payment_status}}</span></h6>
                                                
                                                <h6 class="text-lg mb-8">Booking status: 
                                                    @if($hotel_booking->booking_status == "Approved")
                                                        <span class="badge text-sm fw-semibold text-success-600 bg-success-100 px-20 py-9 radius-4 text-white">{{$hotel_booking->booking_status}}</span>
                                                    @elseif($hotel_booking->booking_status == "Failed")
                                                        <span class="badge text-sm fw-semibold text-danger-600 bg-danger-100 px-20 py-9 radius-4 text-white">{{$hotel_booking->booking_status}}</span>
                                                    @elseif($hotel_booking->booking_status == "In Progress")
                                                        <span class="badge text-sm fw-semibold text-primary-600 bg-primary-100 px-20 py-9 radius-4 text-white">{{$hotel_booking->booking_status}}</span>
                                                    @elseif($hotel_booking->booking_status == "Pending")
                                                        <span class="badge text-sm fw-semibold text-warning-600 bg-warning-100 px-20 py-9 radius-4 text-white">{{$hotel_booking->booking_status}}</span>
                                                    @endif
                                                </h6>
                                                
                                                
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-button-icon-details" role="tabpanel" aria-labelledby="pills-button-icon-details-tab" tabindex="0">
                                              <div class="d-flex align-items-center gap-3">
                                                    
                                                    <div class="col-md-8">
                                                        @foreach($hotel_booking->passangers as $passengers)
                                                        <div class="flex-grow-1">
                                                            <span class="fw-normal">{{$passengers->pax_type}}</span>
                                                            <h6 class="text-lg mb-8">First Name: <span class="fw-normal">{{$passengers->f_name}}</span></h6>
                                                            <h6 class="text-lg mb-8">Last Name: <span class="fw-normal">{{$passengers->l_name}}</span></h6>
                                                            <h6 class="text-lg mb-8">Gender: <span class="fw-normal">{{$passengers->gender}}</span></h6>
                                                            
                                                            
                                                            <a href="public/storage/{{$passengers->passport_doc}}" target="_blank" class="text-primary fw-bold text-sm d-flex align-items-center">
                                                                Passport <iconify-icon icon="mdi:open-in-new" class="menu-icon ms-2"></iconify-icon>
                                                            </a>
                                                        </div><hr class="mb-20">
                                                        @endforeach
                                                        <div class="flex-grow-1">
                                                            <h6 class="text-lg mb-8">Contact Number: <span class="fw-normal">{{$hotel_booking->contact_no}}</span></h6>
                                                            <h6 class="text-lg mb-8">Email Id: <span class="fw-normal">{{$hotel_booking->email_id}}</span></h6>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-button-icon-profile" role="tabpanel" aria-labelledby="pills-button-icon-profile-tab" tabindex="0">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="flex-grow-1">
                                                <h6 class="text-lg mb-8">User name: <span class="fw-normal">{{$hotel_booking->user->name}}</span></h6>
                                                <h6 class="text-lg mb-8">Email id: <span class="fw-normal">{{$hotel_booking->user->email}}</span></h6>
                                                <h6 class="text-lg mb-8">Mobile: <span class="fw-normal">{{$hotel_booking->user->country}} {{$hotel_booking->user->mobile}}</span></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-button-icon-settings" role="tabpanel" aria-labelledby="pills-button-icon-settings-tab" tabindex="0">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="flex-grow-1">
                                                @if($hotel_booking->payment_status == "Paid")
                                                    @if($hotel_booking->booking_status == "In Progress" or $hotel_booking->booking_status == "Pending")
                                                        @if($hotel_booking->booking_status == "Pending")
                                                            <button type="button" class="btn btn-outline-primary-600 radius-8 px-20 py-11 d-flex align-items-center gap-2 m-3" onclick="document.getElementById('updateToProgress').submit()"> 
                                                                <iconify-icon icon="mdi:timer-outline" class="text-xl"></iconify-icon> Update to In Progress 
                                                            </button>
                                                            <form id="updateToProgress" method="post" action="#">
                                                                @csrf
                                                                <input type="hidden" name="booking_id" value="{{$hotel_booking->id}}" />
                                                            </form>
                                                        @endif
                                                        <div class="row judtify-content-center">
                                                            <div class="col-md-4">
                                                                <span class="btn btn-outline-success-600 radius-8 px-20 py-11 d-flex align-items-center gap-2 m-3" data-bs-toggle="modal" role="button" data-bs-target="#UpdateAsApproved"> 
                                                                    <iconify-icon icon="mdi:check" class="text-xl"></iconify-icon> Update as Approved
                                                                </span>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <span class="btn btn-outline-danger-600 radius-8 px-20 py-11 d-flex align-items-center gap-2 m-3" data-bs-toggle="modal" role="button" data-bs-target="#UpdateAsRejected"> 
                                                                    <iconify-icon icon="mdi:close" class="text-xl"></iconify-icon> Update as Rejected 
                                                                </span>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <p class="text-secondary-light mb-16">Booking is already closed. </p>
                                                        <h6 class="text-lg mb-8">Booking status: <span class="fw-normal">{{$hotel_booking->booking_status}}</span></h6>
                                                        @if($hotel_booking->booking_status == "Approved")
                                                            <h6 class="text-lg mb-8">Approval Document: 
                                                                <span>
                                                                    <a href="public/storage/{{$hotel_booking->approval->document}}" target="_blank" class="text-primary fw-bold text-sm d-flex align-items-center">
                                                                        Document <iconify-icon icon="mdi:open-in-new" class="menu-icon ms-2"></iconify-icon>
                                                                    </a>
                                                                </span>
                                                            </h6>
                                                            <h6 class="text-lg mb-8">Approval Note: <span class="fw-normal">{{$hotel_booking->approval->note}}</span></h6>
                                                        @elseif($hotel_booking->booking_status == "Failed")
                                                            <h6 class="text-lg mb-8">Rejection Document: 
                                                                <span>
                                                                    <a href="public/storage/{{$hotel_booking->rejection->document}}" target="_blank" class="text-primary fw-bold text-sm d-flex align-items-center">
                                                                        Document <iconify-icon icon="mdi:open-in-new" class="menu-icon ms-2"></iconify-icon>
                                                                    </a>
                                                                </span>
                                                            </h6>
                                                            <h6 class="text-lg mb-8">Rejection Note: <span class="fw-normal">{{$hotel_booking->rejection->note}}</span></h6>
                                                            <h6 class="text-lg mb-8">Refund Note: <span class="fw-normal">{{$hotel_booking->rejection->refund_note}}</span></h6>
                                                        @endif
                                                    @endif
                                                @elseif($hotel_booking->payment_status == "Failed")
                                                    <p class="text-secondary-light mb-16">Booking payment failed (Ignored). </p>
                                                    <h6 class="text-lg mb-8">Booking status: <span class="fw-normal">{{$hotel_booking->booking_status}}</span></h6>
                                                @else
                                                    <p class="text-secondary-light mb-16">Booking payment is pending. </p>
                                                @endif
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
        
        <div class="modal fade" id="UpdateAsApproved" tabindex="-1" aria-labelledby="UpdateAsApprovedLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="UpdateAsApprovedLabel">Booking Approval</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form method="post" action="{{url('approve-hotel-booking')}}" enctype="multipart/form-data">
                            @csrf
                            <div class="d-flex flex-column gap-8 align-items-center">
                                <div class="col-12">
                                    <label class="form-label" for="htbk_doc" >Hotel Ticket/Booking Receipt</label>
                                    <input class="form-control" id="htbk_doc" type="file" name="booking_document" accept=".pdf" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="note">Description note</label>
                                    <textarea name="desc_note" id="note" class="form-control" rows="4" cols="50" placeholder="Any Instruction/Note for user..."></textarea>
                                </div>
                                <input type="hidden" name="booking_id" value="{{$hotel_booking->id}}" />
                                
                                <button type="submit" class="btn btn-primary border border-primary-600 text-md px-56 py-12 radius-8"> 
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="UpdateAsRejected" tabindex="-1" aria-labelledby="UpdateAsRejectedLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="UpdateAsRejectedLabel">Booking Rejection</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form method="post" action="{{url('reject-hotel-booking')}}" enctype="multipart/form-data">
                            @csrf
                            <div class="d-flex flex-column gap-8 align-items-center">
                                <div class="col-12">
                                    <label class="form-label" for="htbkrj_doc" >Rejection Proof</label>
                                    <input class="form-control" id="htbkrj_doc" type="file" name="rejection_document" accept=".pdf, .png, .jpg, .jpeg" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="note">Description note</label>
                                    <textarea name="desc_note" id="note" class="form-control" rows="4" cols="50" placeholder="Any Instruction/Note for user..."></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="refund-note">Refund note</label>
                                    <textarea name="refund_note" id="refund-note" class="form-control" rows="4" cols="50" placeholder="About Refund Amount/Policy"></textarea>
                                </div>
                                <input type="hidden" name="booking_id" value="{{$hotel_booking->id}}" />
                                
                                <button type="submit" class="btn btn-primary border border-primary-600 text-md px-56 py-12 radius-8"> 
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.footer')

    </main>
  
  @include('admin.scriptcall')
  
</body>
</html>