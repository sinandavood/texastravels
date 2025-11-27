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
              <h6 class="fw-semibold mb-0">Visa Payment Verification</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Visa Payment Verification</li>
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

                                    <table class="w-100 table bordered-table mb-0">
                                        <tr>
                                            <th>Item</th>
                                            <th style="text-align:right;">Amount</th>
                                        </tr>
                                        
                                            <tr>
                                                <td style="max-width:75%;">{{$visa_application->visa_pack}}</td>
                                                <td style="text-align:right;">{{$visa_application->paymentLog->amount}}</td>
                                            </tr>
                                            
                                            <tr>
                                                <td>VAT (10%)</td>
                                                <td style="text-align:right;">{{$visa_application->paymentLog->vat}}</td>
                                            </tr>
                                            
                                            <tr>
                                                <td>Additional Charge</td>
                                                <td style="text-align:right;">{{$visa_application->paymentLog->additional_charge}}</td>
                                            </tr>
                                            
                                            <tr>
                                                <td>Total</td>
                                                <td style="text-align:right;">{{$visa_application->paymentLog->total}}</td>
                                            </tr>
                                    </table>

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
                </div>
            </div>
        </div>
        </div>

        @include('admin.footer')

    </main>
  
  @include('admin.scriptcall')
  
</body>
</html>