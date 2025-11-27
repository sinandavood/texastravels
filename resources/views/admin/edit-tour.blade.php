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
              <h6 class="fw-semibold mb-0">Edit Tour</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Edit Tour</li>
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
                                    <form action="{{url('update-tour')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        
                                        <div class="row mb-20">
                                            <div class="col-md-6">
                                                <label for="country" class="form-label fw-semibold text-primary-light text-sm mb-8">Select Country<span class="text-danger-600">*</span></label>
                                                <select name="country" class="form-select" id="country">
                                                        <option value="{{$tour->tourCountries->id}}">{{$tour->tourCountries->country}}</option>
                                                    @foreach($tour_countries as $tour_country)
                                                        <option value="{{$tour_country->id}}">{{$tour_country->country}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="location" class="form-label fw-semibold text-primary-light text-sm mb-8">Location/City<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="location" name="location" placeholder="Eg: Ao Nang, Thailand" value="{{$tour->location}}" required>
                                            </div> 
                                        </div>
                                        
                                        <div class="row mb-20">
                                            <div class="col-md-4">
                                                <label for="days" class="form-label fw-semibold text-primary-light text-sm mb-8">No.of tour days<span class="text-danger-600">*</span></label>
                                                <input type="number" class="form-control radius-8" id="days" min="1" name="days" placeholder="No.of Days" value="{{$tour->days}}" required readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="start_date" class="form-label fw-semibold text-primary-light text-sm mb-8">Tour Start Date<span class="text-danger-600">*</span></label>
                                                <input type="date" class="form-control radius-8" id="start_date"  name="start_date" value="{{$tour->start_date}}" required >
                                            </div>
                                            <div class="col-md-4">
                                                <label for="end_date" class="form-label fw-semibold text-primary-light text-sm mb-8">Tour End Date<span class="text-danger-600">*</span></label>
                                                <input type="date" class="form-control radius-8" id="end_date"  name="end_date" value="{{$tour->end_date}}" required>
                                            </div>
                                        </div>
                                
                                        <div class=" row mb-20">
                                            <div class="col-md-12">
                                                <label for="title" class="form-label fw-semibold text-primary-light text-sm mb-8">Tour title<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="title" name="title" placeholder="Tour title" value="{{$tour->title}}" required>
                                            </div>
                                        </div>
                                        
                                        <div class=" row mb-20">
                                            <div class="col-md-4">
                                                <label for="price" class="form-label fw-semibold text-primary-light text-sm mb-8">Adult Price (in BHD )<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="price" name="price" value="{{$tour->price}}" placeholder="Eg: 300" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="child_price" class="form-label fw-semibold text-primary-light text-sm mb-8">Child Price (in BHD )<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="child_price" name="child_price" value="{{$tour->child_price}}" placeholder="Eg: 300" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="infant_price" class="form-label fw-semibold text-primary-light text-sm mb-8">Infant Price (in BHD )<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="infant_price" name="infant_price" value="{{$tour->infant_price}}" placeholder="Eg: 300" required>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-20">
                                            <label for="desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Description about tour (Seperate each paragraph with '/' slash)<span class="text-danger-600">*</span></label>
                                            <textarea id="desc" name="description" class="form-control" rows="4" cols="50" placeholder="Detail description about tour" required>{{$tour->description}}</textarea>
                                        </div>
                                        <div class="mb-20">
                                            <label for="activities" class="form-label fw-semibold text-primary-light text-sm mb-8">Tour activities (Seperate each activity with '/' slash)<span class="text-danger-600">*</span></label>
                                            <textarea id="activities" name="activities" class="form-control" rows="4" cols="50" placeholder="Eg: Trucking/ Cycling/ Campfire ..." required>{{$tour->activities}}</textarea>
                                        </div>
                                        
                                        <div class="row mb-20">
                                            <div class="col-md-6">
                                                <label for="includes" class="form-label fw-semibold text-primary-light text-sm mb-8">Tour Includings (Seperate each points with '/' slash)<span class="text-danger-600">*</span></label>
                                                <textarea id="includes" name="includes" class="form-control" rows="4" cols="50" placeholder="Eg: Breakfast and dinner/ Night stay rooms/ ..." required>{{$tour->included}}</textarea>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="excludes" class="form-label fw-semibold text-primary-light text-sm mb-8">Tour Excludings (Seperate each points with '/' slash)<span class="text-danger-600">*</span></label>
                                                <textarea id="excludes" name="excludes" class="form-control" rows="4" cols="50" placeholder="Eg: Lunch / Ac rooms/ Alcohols and drugs ..." required>{{$tour->excluded}}</textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label for="upload-file" class="form-label fw-semibold text-primary-light text-sm mb-8">Tour primary image<span class="text-danger-600">*</span></label>
                                            <div class="col-md-4">
                                                <div class="card-body p-24">
                                                    <div class="upload-image-wrapper d-flex align-items-center gap-3">
                                                      <div class="uploaded-img position-relative h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 d-none">
                                                        <button type="button" class="uploaded-img__remove position-absolute top-0 end-0 z-1 text-2xxl line-height-1 me-8 mt-8 d-flex">
                                                          <iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>
                                                        </button>
                                                        <img id="uploaded-img__preview" class="w-100 h-100 object-fit-cover" src="" alt="image">
                                                      </div>
                                    
                                                      <label class="upload-file h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file" style="background:url('public/storage/{{$tour->image}}');background-size:cover;">
                                                        <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                                        <span class="fw-semibold text-secondary-light">Change</span>
                                                        <input id="upload-file" name="tour_img" type="file" hidden="" accept=".png, .jpg, .jpeg" >
                                                      </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="tour_id" value="{{$tour->id}}" readonly required/>
                                        <div class="row mb-20 justify-content-center" id="daysFeed">
                                            @foreach($tour->tourDayActivities as $dayActivity)
                                                <div class="tourDay row mb-20">
                                                    <div class="col-md-2">
                                                        <input type="text" class="form-control radius-8" name="day_num[]" value="{{$dayActivity->day}}" readonly>
                                                    </div>
                                                    <div class="col-md-10">
                                                        <input type="text" class="form-control radius-8" name="day_activity[]" placeholder="Day 1 Activity" value="{{$dayActivity->activity}}" readonly required>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-md-5">
                                                <a href="{{url('manage-day-activities',$tour->tour_id)}}" class="btn btn-danger border border-danger-600 text-md px-56 py-12 radius-8"> 
                                                    Manage Day Activities
                                                </a>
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
    
    <script>
        function acceptDays(elm){
            const days = elm.value;
            var DaysDetailsDiv = document.getElementById('daysFeed');
            
            if(days < 1){
                elm.value="1";
            }
            else{
            
                if(days < DaysDetailsDiv.getElementsByClassName('tourDay').length){
                    for(var i=DaysDetailsDiv.getElementsByClassName('tourDay').length;i>days;i--){
                        DaysDetailsDiv.getElementsByClassName('tourDay')[i-1].remove();
                    }
                }
                
                else{
                    for(var i=2;i<=days;i++){
                        if(i <= DaysDetailsDiv.getElementsByClassName('tourDay').length){
                            continue;
                        }
                        DaysDetailsDiv.innerHTML +=
                        `<div class="tourDay row mb-20">
                            <div class="col-md-2">
                                <input type="text" class="form-control radius-8" name="day_num[]" value="Day ${i}" readonly>
                            </div>
                            <div class="col-md-10">
                                <input type="text" class="form-control radius-8" name="day_activity[]" placeholder="Day ${i} Activity" required>
                            </div>
                        </div>`;
                    }
                }
            
            }
            
        }
    </script>
</body>
</html>