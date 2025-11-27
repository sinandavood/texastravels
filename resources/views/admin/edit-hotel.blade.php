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
              <h6 class="fw-semibold mb-0">Edit Hotel</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Edit Hotel</li>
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
                                    <form action="{{url('update-hotel')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        
                                        <div class=" row mb-20">
                                            <div class="col-md-12">
                                                <label for="title" class="form-label fw-semibold text-primary-light text-sm mb-8">Hotel Name<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="title" name="title" placeholder="Hotel Name" value="{{$hotel->title}}" required>
                                            </div>
                                        </div>
                                        <input type="hidden" name="hotel_id" value="{{$hotel->id}}" />
                                        
                                        <div class="row mb-20">
                                            <div class="col-md-6">
                                                <label for="location" class="form-label fw-semibold text-primary-light text-sm mb-8">Location/City<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="location" name="location" value="{{$hotel->location}}" placeholder="Eg: Ao Nang, Thailand" required>
                                            </div> 
                                            <div class="col-md-6">
                                                <label for="address" class="form-label fw-semibold text-primary-light text-sm mb-8">Address<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="address" name="address" value="{{$hotel->address}}" placeholder="Local Address" required>
                                            </div> 
                                        </div>
                                        
                                        <div class="row mb-20">
                                            
                                            <div class="col-md-4">
                                                <input type="checkbox" class="" id="facility1" name="facilites[]" value="Free Wifi" style="appearance: auto;" {{ in_array('Free Wifi', $facilities)? 'checked': ''}}>
                                                <label for="facility1" class="form-label fw-semibold text-primary-light text-sm mb-8">Free Wifi</label>
                                            </div> 
                                            <div class="col-md-4">
                                                <input type="checkbox" class="" id="facility2" name="facilites[]" value="Air conditioning" style="appearance: auto;" {{ in_array('Air conditioning', $facilities)? 'checked': ''}}>
                                                <label for="facility2" class="form-label fw-semibold text-primary-light text-sm mb-8">Air conditioning</label>
                                            </div> 
                                            <div class="col-md-4">
                                                <input type="checkbox" class="" id="facility3" name="facilites[]" value="Family Rooms" style="appearance: auto;" {{ in_array('Family Rooms', $facilities)? 'checked': ''}}>
                                                <label for="facility3" class="fw-semibold text-primary-light text-sm mb-8">Family Rooms</label>
                                            </div> 
                                            <div class="col-md-4">
                                                <input type="checkbox" class="" id="facility4" name="facilites[]" value="Parking" style="appearance: auto;" {{ in_array('Parking', $facilities)? 'checked': ''}}>
                                                <label for="facility4" class="form-label fw-semibold text-primary-light text-sm mb-8">Parking</label>
                                            </div> 
                                            <div class="col-md-4">
                                                <input type="checkbox" class="" id="facility5" name="facilites[]" value="Media & Technology" style="appearance: auto;" {{ in_array('Media & Technology', $facilities)? 'checked': ''}}>
                                                <label for="facility5" class="form-label fw-semibold text-primary-light text-sm mb-8">Media & Technology</label>
                                            </div> 
                                            <div class="col-md-4">
                                                <input type="checkbox" class="" id="facility6" name="facilites[]" value="Cleaning Services" style="appearance: auto;" {{ in_array('Cleaning Services', $facilities)? 'checked': ''}}>
                                                <label for="facility6" class="form-label fw-semibold text-primary-light text-sm mb-8">Cleaning Services</label>
                                            </div> 
                                            <div class="col-md-4">
                                                <input type="checkbox" class="" id="facility7" name="facilites[]" value="Swimming Pool" style="appearance: auto;" {{ in_array('Swimming Pool', $facilities)? 'checked': ''}}>
                                                <label for="facility7" class="form-label fw-semibold text-primary-light text-sm mb-8">Swimming Pool</label>
                                            </div> 
                                        </div>
                                        
                                        <div class=" row mb-20">
                                            <div class="col-md-4">
                                                <label for="adult_price" class="form-label fw-semibold text-primary-light text-sm mb-8">Adult Price/Night (in BHD )<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="adult_price" name="adult_price" placeholder="Eg: 300" value="{{$hotel->price_adult}}" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="child_price" class="form-label fw-semibold text-primary-light text-sm mb-8">Child Price/Night (in BHD )<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="child_price" name="child_price" placeholder="Eg: 300" value="{{$hotel->price_child}}" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="infant_price" class="form-label fw-semibold text-primary-light text-sm mb-8">Infant Price/Night (in BHD )<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="infant_price" name="infant_price" placeholder="Eg: 300" value="{{$hotel->price_infant}}" value="{{$hotel->address}}" required>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="row">
                                            <label for="upload-file" class="form-label fw-semibold text-primary-light text-sm mb-8">Hotel image<span class="text-danger-600">*</span></label>
                                            <div class="col-md-4">
                                                <div class="card-body p-24">
                                                    <div class="upload-image-wrapper d-flex align-items-center gap-3">
                                                      <div class="uploaded-img position-relative h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 d-none">
                                                        <button type="button" class="uploaded-img__remove position-absolute top-0 end-0 z-1 text-2xxl line-height-1 me-8 mt-8 d-flex">
                                                          <iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>
                                                        </button>
                                                        <img id="uploaded-img__preview" class="w-100 h-100 object-fit-cover" src="" alt="image">
                                                      </div>
                                    
                                                      <label class="upload-file h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file" style="background:url('public/storage/{{$hotel->image}}');background-size:cover;">
                                                        <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                                        <span class="fw-semibold text-secondary-light">Change</span>
                                                        <input id="upload-file" name="hotel_img" type="file" hidden="" accept=".png, .jpg, .jpeg" >
                                                      </label>
                                                    </div>
                                                </div>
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