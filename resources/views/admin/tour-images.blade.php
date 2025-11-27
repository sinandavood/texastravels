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
              <h6 class="fw-semibold mb-0">Tour Images</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Tour Images</li>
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
                                    <h6 class="fw-semibold mb-5">{{$tour->title}} - {{$tour->location}}</h6>
                                    
                                    <div class="row mb-20 align-items-center">
                                        
                                        <div class="col-md-2 d-flex flex-column align-items-center">
                                            <div class="card-body p-24">
                                                <label class="upload-file h-120-px w-120-px border input-form-light radius-8 overflow-hidden bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file" style="background:url('public/storage/{{$tour->image}}');background-size:cover;"></label>
                                            </div>
                                            <span>Primary Image</span>
                                        </div>
                                        
                                        @foreach($tour_images as $tour_image)
                                            <div class="col-md-2 d-flex flex-column align-items-center">
                                                <div class="card-body p-24">
                                                    <label class="upload-file h-120-px w-120-px border input-form-light radius-8 overflow-hidden bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file" style="background:url('public/storage/{{$tour_image->image}}');background-size:cover;"></label>
                                                </div>
                                                <div class="row justify-content-center align-items-end w-100">
                                                    <div class="row justify-content-center align-items-center tour_img_dlt_Box w-100 d-none" style="position: absolute;z-index: 999;">
                                                        <div class="col-md-3">
                                                            <div class="alert alert-danger bg-danger-100 text-danger-600 border-danger-100 px-24 py-11 mb-0 fw-semibold text-center radius-8" role="alert">
                                                                <div class="d-flex align-items-start justify-content-between text-lg">
                                                                    <div class="d-flex align-items-start gap-2 w-100">
                                                                        <iconify-icon icon="mingcute:delete-2-line" class="icon text-xl mt-4 flex-shrink-0"></iconify-icon>
                                                                        <div class="w-100 text-center">
                                                                           <p> Are you sure? </p> 
                                                                            <button id="del-srvc-link" class="btn rounded-pill btn-outline-danger-600 radius-8 px-20 py-11 mt-3" onclick="this.parentElement.getElementsByTagName('form')[0].submit()">Delete</button>
                                                                            <form action="{{url('delete-tour-image')}}" method="post">
                                                                                @csrf
                                                                                <input type="hidden" name="tour_img_id" value="{{$tour_image->id}}" />
                                                                            </form>
                                                                        </div>
                                                                    </div> 
                                                                    <button class="remove-button text-danger-600 text-xxl line-height-1" onclick="hideTourImgDeleteBox()"> <iconify-icon icon="iconamoon:sign-times-light" class="icon"></iconify-icon></button>
                                                                </div>
                                                            </div>
                                                        </div> 
                                                    </div>
                                                </div>
                                                <button type="button" class="remove-item-btn text-danger-600 fw-medium w-30-px h-30-px d-flex justify-content-center align-items-center rounded-circle" onclick="showTourImgDeleteBox(this)"> 
                                                    <iconify-icon icon="fluent:delete-24-regular" class="menu-icon"></iconify-icon>
                                                </button>
                                            </div>
                                        @endforeach
                                        
                                    </div>
                                    
                                    <hr class="w-100" />
                                    
                                    <div class="row m-20 align-items-center">
                                        <h6 class="fw-semibold mb-3">Add new photo</h6>
                                        <form action="{{url('add-tour-image')}}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row mb-20 align-items-center ">
                                                <div class="col-md-4">
                                                    <div class="card-body p-24">
                                                        <div class="upload-image-wrapper d-flex align-items-center gap-3">
                                                          <div class="uploaded-img position-relative h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 d-none">
                                                            <button type="button" class="uploaded-img__remove position-absolute top-0 end-0 z-1 text-2xxl line-height-1 me-8 mt-8 d-flex">
                                                              <iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>
                                                            </button>
                                                            <img id="uploaded-img__preview" class="w-100 h-100 object-fit-cover" src="" alt="image">
                                                          </div>
                                        
                                                          <label class="upload-file h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file" >
                                                            <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light bg-white radius-4"></iconify-icon>
                                                            <span class="fw-semibold text-secondary-light bg-white radius-4">Upload</span>
                                                            <input id="upload-file" name="tour_img" type="file" hidden="" accept=".png, .jpg, .jpeg" required>
                                                          </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="tour_id" value="{{$tour->id}}" />
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <button type="submit" class="btn btn-primary border border-primary-600 text-md px-56 py-12 radius-8"> 
                                                            Add
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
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
    
    <script>
        function showTourImgDeleteBox(elm){
            for(i=0;i<document.getElementsByClassName('tour_img_dlt_Box').length;i++){
                document.getElementsByClassName('tour_img_dlt_Box')[i].classList.add('d-none');
            }
            elm.parentElement.getElementsByClassName('tour_img_dlt_Box')[0].classList.remove('d-none');
        }
        function hideTourImgDeleteBox(){
            for(i=0;i<document.getElementsByClassName('tour_img_dlt_Box').length;i++){
                document.getElementsByClassName('tour_img_dlt_Box')[i].classList.add('d-none');
            }
        }
    </script>
  
</body>
</html>