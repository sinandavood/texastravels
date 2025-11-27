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
              <h6 class="fw-semibold mb-0">Update Manual payment accept details</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Manual payment details</li>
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
                                    <form action="{{url('post-manualPaymnetDetails')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        
                                        <div class="row align-items-center justify-content-center">
                                            <div class="col-md-12">
                                                <label for="" class="form-label fw-semibold text-primary-light text-sm mb-8">Payment scanner<span class="text-danger-600">*</span></label>
                                                <div class="card-body p-24">
                                                    <div class="upload-image-wrapper d-flex align-items-center gap-3">
                                                        <div class="col-md-6">
                                                            <div class="position-relative h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 mb-3">
                                                                <img id="" class="w-100 h-100 object-fit-cover" src="public/storage/{{$paymentDetail->scanner}}" alt="image">
                                                            </div>
                                                            <label class="upload-file h-70-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file">
                                                                <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                                                <span class="fw-semibold text-secondary-light">Change</span>
                                                                <input id="upload-file" name="scn_img" type="file" hidden="" accept=".png, .jpg, .jpeg" >
                                                            </label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="uploaded-img position-relative w-100 border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 d-none">
                                                                <button type="button" class="uploaded-img__remove position-absolute top-0 end-0 z-1 text-2xxl line-height-1 me-8 mt-8 d-flex">
                                                                  <iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>
                                                                </button>
                                                                <img id="uploaded-img__preview" class="w-100 h-100 object-fit-cover" src="" alt="image">
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                           <div class="col-md-6">
                                                <div class="mb-20">
                                                    <label for="ben_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Benificiary Name<span class="text-danger-600">*</span></label>
                                                    <input type="text" class="form-control radius-8" id="ben_name" name="ben_name" placeholder="Benificiary name" value="{{$paymentDetail->title}}" required>
                                                </div>
                                                <!--<div class="mb-20">-->
                                                <!--    <label for="ifsc" class="form-label fw-semibold text-primary-light text-sm mb-8">IFSC CODE <span class="text-danger-600">*</span></label>-->
                                                <!--    <input type="text" class="form-control radius-8" id="ifsc" name="ifsc" placeholder="IFSC Code" value="{{$paymentDetail->ifsc_code}}" required>-->
                                                <!--</div>-->
                                                <div class="mb-20">
                                                    <label for="iban" class="form-label fw-semibold text-primary-light text-sm mb-8">IBAN<span class="text-danger-600">*</span></label>
                                                    <input type="text" class="form-control radius-8" id="iban" name="iban" placeholder="IBAN" value="{{$paymentDetail->iban}}" required>
                                                </div>
                                                
                                                <div class="mb-20">
                                                    <label for="benifit_no" class="form-label fw-semibold text-primary-light text-sm mb-8">Benefit No <span class="text-danger-600">*</span></label>
                                                    <input type="text" class="form-control radius-8" id="benifit_no" name="benifit_no" placeholder="Benifit Pay No." value="{{$paymentDetail->benifit_no}}" required>
                                                </div>
                                                
                                            </div>
                                        </div>   
                                        <button type="submit" class="btn btn-primary border border-primary-600 text-md px-56 py-12 radius-8"> 
                                            Save
                                        </button>
                                        </div>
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
  
    <script>
          const fileInput = document.getElementById("upload-file");
          const imagePreview = document.getElementById("uploaded-img__preview");
          const uploadedImgContainer = document.querySelector(".uploaded-img");
          const removeButton = document.querySelector(".uploaded-img__remove");
        
          fileInput.addEventListener("change", (e) => {
            if (e.target.files.length) {
              const src = URL.createObjectURL(e.target.files[0]);
              imagePreview.src = src;
              uploadedImgContainer.classList.remove('d-none');
            }
          });
          removeButton.addEventListener("click", () => {
            imagePreview.src = "";
            uploadedImgContainer.classList.add('d-none');
            fileInput.value = ""; 
          });
    </script>
  
</body>
</html>