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
              <h6 class="fw-semibold mb-0">Edit Group Ticket</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Edit Group Ticket</li>
              </ul>
            </div>
    
            <div class="card h-100 p-0 radius-12">
                <div class="card-body p-24">
                    <div class="row justify-content-center">
                        <div class="col-xxl-12 col-xl-12 col-lg-12">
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
                            <div class="card border">
                                <div class="card-body">
                                    <form action="{{url('update-group-ticket')}}" method="post">
                                        @csrf
                                        
                                        <div class="row mb-20">
                                            <div class="col-md-4 col-6">
                                                <label for="flight" class="form-label fw-semibold text-primary-light text-sm mb-8">Select Airline<span class="text-danger-600">*</span></label>
                                                <select name="flight" class="form-select" id="flight">
                                                    <option value="{{$group_ticket->airlines->id}}">{{$group_ticket->airlines->airline}}</option>
                                                    @foreach($airlines as $airline)
                                                        <option value="{{$airline->id}}">{{$airline->airline}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <input type="hidden" name="tkt_id" value="{{$group_ticket->id}}" />
                                            <div class="col-md-2 col-6">
                                                <label for="flight_no" class="form-label fw-semibold text-primary-light text-sm mb-8">Flight No.<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="flight_no" name="flight_no" placeholder="Eg: QR-123" value="{{$group_ticket->flight_no}}" required>
                                            </div> 
                                            <div class="col-md-3 col-6">
                                                <label for="refund_type" class="form-label fw-semibold text-primary-light text-sm mb-8">Refund type<span class="text-danger-600">*</span></label>
                                                <select name="refund_type" class="form-select" id="refund_type">
                                                    <option value="{{$group_ticket->refund_type}}" selected>{{$group_ticket->refund_type}}</option>
                                                    <option value="Non Refundable">Non Refundable</option>
                                                    <option value="Partial Refundable">Partial Refundable</option>
                                                    <option value="Refundable">Refundable</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 col-6">
                                                <label for="seats" class="form-label fw-semibold text-primary-light text-sm mb-8">Available seats<span class="text-danger-600">*</span></label>
                                                <input type="number" class="form-control radius-8" id="seats" name="seats" min="1" value="{{$group_ticket->seats}}" required>
                                            </div>
                                        </div>
                                
                                        <div class=" row mb-20">
                                            <div class="col-md-3 col-6">
                                                <label for="from_dep" class="form-label fw-semibold text-primary-light text-sm mb-8">From airport<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="from_dep" name="from_dep" placeholder="Eg: Kochi(COK)" value="{{$group_ticket->from_airport}}" required>
                                            </div>
                                            <div class="col-md-3 col-6">
                                                <label for="to_arrival" class="form-label fw-semibold text-primary-light text-sm mb-8">To airport<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="to_arrival" name="to_arrival" placeholder="Eg: Dubai(DXB)" value="{{$group_ticket->to_airport}}" required>
                                            </div>
                                            <div class="col-md-3 col-6">
                                                <label for="stops" class="form-label fw-semibold text-primary-light text-sm mb-8">Stops<span class="text-danger-600">*</span></label>
                                                <select name="stops" class="form-select" id="stops">
                                                    <option value="{{$group_ticket->stops}}" selected>{{$group_ticket->stops}}</option>
                                                    <option value="Non Stop">Non Stop</option>
                                                    <option value="1 Stop">1 Stop</option>
                                                    <option value="2 Stop">2 Stop</option>
                                                    <option value="3 Stop">3 Stop</option>
                                                    <option value="Many Stops">Many Stops</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 col-6">
                                                <label for="baggage" class="form-label fw-semibold text-primary-light text-sm mb-8">Baggage Allowance<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="baggage" name="baggage" placeholder="Eg: 30kg + 7kg" value="{{$group_ticket->baggage}}" required>
                                            </div>
                                        </div>
                                        
                                        <div class=" row mb-20">
                                            <div class="col-md-6 col-6">
                                                <label for="dep_date" class="form-label fw-semibold text-primary-light text-sm mb-8">Departure date<span class="text-danger-600">*</span></label>
                                                <input type="date" class="form-control radius-8" id="dep_date" name="dep_date" value="{{$group_ticket->dep_date}}" required>
                                            </div>
                                            <div class="col-md-6 col-6">
                                                <label for="arvl_date" class="form-label fw-semibold text-primary-light text-sm mb-8">Arrival date<span class="text-danger-600">*</span></label>
                                                <input type="date" class="form-control radius-8" id="arvl_date" name="arvl_date" value="{{$group_ticket->arv_date}}" required>
                                            </div>
                                        </div>
                                        
                                        <div class=" row mb-20">
                                            <div class="col-md-6 col-6">
                                                <label for="dep_time" class="form-label fw-semibold text-primary-light text-sm mb-8">Departure time<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="dep_time" name="dep_time" placeholder="Eg: 10:00" value="{{$group_ticket->dep_time}}" required>
                                            </div>
                                            <div class="col-md-6 col-6">
                                                <label for="arvl_time" class="form-label fw-semibold text-primary-light text-sm mb-8">Arrival time<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="arvl_time" name="arvl_time" placeholder="Eg: 14:20" value="{{$group_ticket->arv_time}}" required>
                                            </div>
                                        </div>
                                        
                                        <div class=" row mb-20">
                                            <div class="col-md-4 col-6">
                                                <label for="price_bhd" class="form-label fw-semibold text-primary-light text-sm mb-8">Price (in BHD)<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="price_bhd" name="price_bhd" value="{{$group_ticket->price}}" required>
                                            </div>
                                            <div class="col-md-4 col-6">
                                                <label for="infant_charge" class="form-label fw-semibold text-primary-light text-sm mb-8">Infant charge (in BHD)<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="infant_charge" name="infant_charge" value="{{$group_ticket->infant_charge}}" required>
                                            </div>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary border border-primary-600 text-md px-56 py-12 radius-8"> 
                                            Save
                                        </button>
                                    </form>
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