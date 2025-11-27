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
              <h6 class="fw-semibold mb-0">Visa application</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Visa application</li>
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
                    
                @if($visa_application->payment_status == "Pending")    
                    <div class="row">
                        <div class="kanban-card bg-neutral-50 p-16 radius-8 mb-24 ui-sortable-handle" id="kanban-4">
                            <div class="row">
                                <h6 class="kanban-title text-lg fw-semibold mb-8">Manual Payment </h6>
                                <p>Payment is pending! Verify this payment</p>
                                <div class="col-md-4">
                                    <div class="radius-8 mb-12 max-h-650-px overflow-hidden">
                                        <img src="public/storage/{{$visa_application->manualPayment->proof_image}}" alt="" class="w-100 h-100 object-fit-cover">
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <!--<h6 class="kanban-title text-lg fw-semibold mb-8">{{$visa_application->manualPayment->manual_payment_id}} </h6>-->
                                    <table class="w-100 table bordered-table mb-0">
                                        <tr>
                                            <th>Item</th>
                                            <th style="text-align:right;">Amount</th>
                                        </tr>
                                        
                                            <tr>
                                                <td style="max-width:75%;">{{$visa_application->visa_pack}}</td>
                                                <td style="text-align:right;">{{$visa_application->paymentLog->amount}} BHD</td>
                                            </tr>
                                            
                                            <tr>
                                                <td>VAT (10%)</td>
                                                <td style="text-align:right;">{{$visa_application->paymentLog->vat}} BHD</td>
                                            </tr>
                                            
                                            <tr>
                                                <td>Additional Charge</td>
                                                <td style="text-align:right;">{{$visa_application->paymentLog->additional_charge}} BHD</td>
                                            </tr>
                                            
                                            <tr>
                                                <td>Total</td>
                                                <td style="text-align:right;">{{$visa_application->paymentLog->total}} BHD</td>
                                            </tr>
                                    </table>
                                    <!--<p class="kanban-desc text-secondary-light">item->short_desc</p>-->
                                    <div class="row mt-5 justify-content-center align-items-center">
                                        <div class="col-md-3 mb-3">
                                            <button type="button" class="btn btn-outline-success-600 radius-8 px-20 py-11 d-flex align-items-center gap-2 w-100" onclick="document.getElementById('verify-form').submit()"> 
                                                <iconify-icon icon="mdi:check" class="text-xl"></iconify-icon> Verify 
                                            </button>
                                            <form id="verify-form" method="post" action="{{url('verify-visa-payment')}}">
                                                @csrf
                                                <input type="hidden" name="visa_application_id" value="{{$visa_application->id}}" />
                                            </form>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <button type="button" class="btn btn-outline-danger-600 radius-8 px-20 py-11 d-flex align-items-center gap-2 w-100" onclick="document.getElementById('ignore-form').submit()"> 
                                                <iconify-icon icon="mdi:close" class="text-xl"></iconify-icon> Ignore 
                                            </button>
                                            <form id="ignore-form" method="post" action="{{url('ignore-visa-payment')}}">
                                                @csrf
                                                <input type="hidden" name="visa_application_id" value="{{$visa_application->id}}" />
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
                                <h6 class="text-lg mb-0">Application id: {{$visa_application->application_id}}</h6>
                            </div>
                            <div class="card-body p-24 pt-10">
                                <ul class="nav button-tab nav-pills mb-16" id="pills-tab-four" role="tablist">
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link d-flex align-items-center gap-2 fw-semibold text-primary-light radius-4 px-16 py-10 active" id="pills-button-icon-home-tab" data-bs-toggle="pill" data-bs-target="#pills-button-icon-home" type="button" role="tab" aria-controls="pills-button-icon-home" aria-selected="true">
                                        <iconify-icon icon="solar:home-smile-angle-outline" class="text-xl"></iconify-icon>
                                        <span class="line-height-1">Info</span>
                                      </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link d-flex align-items-center gap-2 fw-semibold text-primary-light radius-4 px-16 py-10" id="pills-button-icon-details-tab" data-bs-toggle="pill" data-bs-target="#pills-button-icon-details" type="button" role="tab" aria-controls="pills-button-icon-details" aria-selected="false" tabindex="-1">
                                        <iconify-icon icon="hugeicons:folder-details" class="text-xl"></iconify-icon>
                                        <span class="line-height-1">Visa Application</span>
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
                                                <h6 class="text-lg mb-8">{{$visa_application->visa_pack}}</h6>
                                                <h6 class="text-lg mb-8">Application date: <span class="fw-normal">{{ \Carbon\Carbon::parse($visa_application->created_at)->format('j M Y') }}</span></h6>
                                                <h6 class="text-lg mb-8">Amount: <span class="fw-normal">{{$visa_application->amount}} BHD</span></h6>
                                                <h6 class="text-lg mb-8">Mode of payment: <span class="fw-normal">{{$visa_application->payment_method}}</span></h6>
                                                <h6 class="text-lg mb-8">Payment status: <span class="fw-normal">{{$visa_application->payment_status}}</span></h6>
                                                
                                                <h6 class="text-lg mb-8">Application status: 
                                                    @if($visa_application->application_status == "Approved")
                                                        <span class="badge text-sm fw-semibold text-success-600 bg-success-100 px-20 py-9 radius-4 text-white">{{$visa_application->application_status}}</span>
                                                    @elseif($visa_application->application_status == "Failed")
                                                        <span class="badge text-sm fw-semibold text-danger-600 bg-danger-100 px-20 py-9 radius-4 text-white">{{$visa_application->application_status}}</span>
                                                    @elseif($visa_application->application_status == "In Progress")
                                                        <span class="badge text-sm fw-semibold text-primary-600 bg-primary-100 px-20 py-9 radius-4 text-white">{{$visa_application->application_status}}</span>
                                                    @elseif($visa_application->application_status == "Pending")
                                                        <span class="badge text-sm fw-semibold text-warning-600 bg-warning-100 px-20 py-9 radius-4 text-white">{{$visa_application->application_status}}</span>
                                                    @endif
                                                </h6>
                                                
                                                
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-button-icon-details" role="tabpanel" aria-labelledby="pills-button-icon-details-tab" tabindex="0">
                                              <div class="d-flex align-items-center gap-3">
                                                    
                                                    <div class="col-md-8">
                                                        <div class="flex-grow-1">
                                                            <h6 class="text-lg mb-8">First Name: <span class="fw-normal">{{$visa_application->f_name}}</span></h6>
                                                            <h6 class="text-lg mb-8">Last Name: <span class="fw-normal">{{$visa_application->l_name}}</span></h6>
                                                            <h6 class="text-lg mb-8">Gender: <span class="fw-normal">{{$visa_application->gender}}</span></h6>
                                                            <h6 class="text-lg mb-8">Date of Birth: <span class="fw-normal">{{$visa_application->dob}}</span></h6>
                                                            <h6 class="text-lg mb-8">Nationality: <span class="fw-normal">{{$visa_application->nationality}}</span></h6>
                                                            <h6 class="text-lg mb-8">Passport Number: <span class="fw-normal">{{$visa_application->passport_no}}</span></h6>
                                                            <h6 class="text-lg mb-8">Passport Expire Date: <span class="fw-normal">{{$visa_application->pp_doe}}</span></h6>
                                                            <h6 class="text-lg mb-8">Contact Number: <span class="fw-normal">{{$visa_application->contact_no}}</span></h6>
                                                            <h6 class="text-lg mb-8">Email Id: <span class="fw-normal">{{$visa_application->email_id}}</span></h6>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-md-4">
                                                        <div class="flex-shrink-0">
                                                            <h6>Documents</h6>
                                                            @if($visa_application->passport_doc != "")
                                                            <div>
                                                                <a href="public/storage/{{$visa_application->passport_doc}}" target="_blank" class="text-primary fw-bold text-sm d-flex align-items-center">Passport <iconify-icon icon="mdi:open-in-new" class="menu-icon ms-2"></iconify-icon></a>
                                                            </div>
                                                            @endif
                                                            @if($visa_application->photo_doc != "")
                                                            <div>
                                                                <a href="public/storage/{{$visa_application->photo_doc}}" target="_blank" class="text-primary fw-bold text-sm d-flex align-items-center">Photo <iconify-icon icon="mdi:open-in-new" class="menu-icon ms-2"></iconify-icon></a>
                                                            </div>
                                                            @endif
                                                            @if($visa_application->bank_doc != "")
                                                                <a href="public/storage/{{$visa_application->bank_doc}}" target="_blank" class="text-primary fw-bold text-sm d-flex align-items-center">Bank Statement <iconify-icon icon="mdi:open-in-new" class="menu-icon ms-2"></iconify-icon></a>
                                                            @endif
                                                            @if($visa_application->doc_four != "")
                                                                <a href="public/storage/{{$visa_application->doc_four}}" target="_blank" class="text-primary fw-bold text-sm d-flex align-items-center">Document X <iconify-icon icon="mdi:open-in-new" class="menu-icon ms-2"></iconify-icon></a>
                                                            @endif
                                                            @if($visa_application->doc_five != "")
                                                                <a href="public/storage/{{$visa_application->doc_five}}" target="_blank" class="text-primary fw-bold text-sm d-flex align-items-center">Document Y <iconify-icon icon="mdi:open-in-new" class="menu-icon ms-2"></iconify-icon></a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-button-icon-profile" role="tabpanel" aria-labelledby="pills-button-icon-profile-tab" tabindex="0">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="flex-grow-1">
                                                <h6 class="text-lg mb-8">User name: <span class="fw-normal">{{$visa_application->user->name}}</span></h6>
                                                <h6 class="text-lg mb-8">Email id: <span class="fw-normal">{{$visa_application->user->email}}</span></h6>
                                                <h6 class="text-lg mb-8">Mobile: <span class="fw-normal">{{$visa_application->user->country}} {{$visa_application->user->mobile}}</span></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-button-icon-settings" role="tabpanel" aria-labelledby="pills-button-icon-settings-tab" tabindex="0">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="flex-grow-1">
                                                @if($visa_application->payment_status == "Paid")
                                                    @if($visa_application->application_status == "In Progress" or $visa_application->application_status == "Pending")
                                                        @if($visa_application->application_status == "Pending")
                                                            <button type="button" class="btn btn-outline-primary-600 radius-8 px-20 py-11 d-flex align-items-center gap-2 m-3" onclick="document.getElementById('updateToProgress').submit()"> 
                                                                <iconify-icon icon="mdi:timer-outline" class="text-xl"></iconify-icon> Update to In Progress 
                                                            </button>
                                                            <form id="updateToProgress" method="post" action="{{url('update-to-progress')}}">
                                                                @csrf
                                                                <input type="hidden" name="application_id" value="{{$visa_application->id}}" />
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
                                                        <p class="text-secondary-light mb-16">Application is already closed. </p>
                                                        <h6 class="text-lg mb-8">Application status: <span class="fw-normal">{{$visa_application->application_status}}</span></h6>
                                                        @if($visa_application->application_status == "Approved")
                                                            <h6 class="text-lg mb-8">Approval Document: 
                                                                <span>
                                                                    <a href="public/storage/{{$visa_application->approval->document}}" target="_blank" class="text-primary fw-bold text-sm d-flex align-items-center">
                                                                        Document <iconify-icon icon="mdi:open-in-new" class="menu-icon ms-2"></iconify-icon>
                                                                    </a>
                                                                </span>
                                                            </h6>
                                                            <h6 class="text-lg mb-8">Approval Note: <span class="fw-normal">{{$visa_application->approval->note}}</span></h6>
                                                        @elseif($visa_application->application_status == "Failed")
                                                            <h6 class="text-lg mb-8">Rejection Document: 
                                                                <span>
                                                                    <a href="public/storage/{{$visa_application->rejection->document}}" target="_blank" class="text-primary fw-bold text-sm d-flex align-items-center">
                                                                        Document <iconify-icon icon="mdi:open-in-new" class="menu-icon ms-2"></iconify-icon>
                                                                    </a>
                                                                </span>
                                                            </h6>
                                                            <h6 class="text-lg mb-8">Rejection Note: <span class="fw-normal">{{$visa_application->rejection->note}}</span></h6>
                                                            <h6 class="text-lg mb-8">Refund Note: <span class="fw-normal">{{$visa_application->rejection->refund_note}}</span></h6>
                                                        @endif
                                                    @endif
                                                @elseif($visa_application->payment_status == "Failed")
                                                    <p class="text-secondary-light mb-16">Order payment failed (Ignored). </p>
                                                    <h6 class="text-lg mb-8">Application status: <span class="fw-normal">{{$visa_application->application_status}}</span></h6>
                                                @else
                                                    <p class="text-secondary-light mb-16">Application payment is pending. </p>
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
                        <h1 class="modal-title fs-5" id="UpdateAsApprovedLabel">Application Approval</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form method="post" action="{{url('approve-visa-application')}}" enctype="multipart/form-data">
                            @csrf
                            <div class="d-flex flex-column gap-8 align-items-center">
                                <div class="col-12">
                                    <label class="form-label" for="vs_doc" >Approved Visa </label>
                                    <input class="form-control" id="vs_doc" type="file" name="visa_document" accept=".pdf" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="note">Description note</label>
                                    <textarea name="desc_note" id="note" class="form-control" rows="4" cols="50" placeholder="Any Instruction/Note for user..."></textarea>
                                </div>
                                <input type="hidden" name="application_id" value="{{$visa_application->id}}" />
                                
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
                        <h1 class="modal-title fs-5" id="UpdateAsRejectedLabel">Application Rejection</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form method="post" action="{{url('reject-visa-application')}}" enctype="multipart/form-data">
                            @csrf
                            <div class="d-flex flex-column gap-8 align-items-center">
                                <div class="col-12">
                                    <label class="form-label" for="vsrj_doc" >Rejection Proof</label>
                                    <input class="form-control" id="vsrj_doc" type="file" name="rejection_document" accept=".pdf, .png, .jpg, .jpeg" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="note">Description note</label>
                                    <textarea name="desc_note" id="note" class="form-control" rows="4" cols="50" placeholder="Any Instruction/Note for user..."></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="refund-note">Refund note</label>
                                    <textarea name="refund_note" id="refund-note" class="form-control" rows="4" cols="50" placeholder="About Refund Amount/Policy"></textarea>
                                </div>
                                <input type="hidden" name="application_id" value="{{$visa_application->id}}" />
                                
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