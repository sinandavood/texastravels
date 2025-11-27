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
              <h6 class="fw-semibold mb-0">Add Visa Pack - {{$visa_country->country}}</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Add Visa Pack</li>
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
                                    <form action="{{url('post-new-visapack')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="visaCountryId" value="{{$visa_country->id}}" />

                                        <div class=" row mb-20">
                                            <div class="col-md-4">
                                                <label for="visa_type" class="form-label fw-semibold text-primary-light text-sm mb-8">Visa Type<span class="text-danger-600">*</span></label>
                                                <select name="visaTypeId" class="form-select" id="visa_type">
                                                    @foreach($visa_country->visaTypes as $visaType)
                                                        <option value="{{$visaType->id}}">{{$visaType->title}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="title" class="form-label fw-semibold text-primary-light text-sm mb-8">Visa Pack Title/Validity<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="title" name="title" placeholder="Eg: 30 Days" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="price" class="form-label fw-semibold text-primary-light text-sm mb-8">Price in BHD<span class="text-danger-600">*</span></label>
                                                <input type="text" class="form-control radius-8" id="price" name="price" placeholder="Eg: 300" required>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-20">
                                            <label for="desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Visa pack description (Seperate each paragraph with '/' slash)<span class="text-danger-600">*</span></label>
                                            <textarea id="desc" name="description" class="form-control" rows="4" cols="50" placeholder="Detail description about visa" required></textarea>
                                        </div>
                                        
                                        <div class="mb-20">
                                            <label for="pack-points" class="form-label fw-semibold text-primary-light text-sm mb-8">Visa Pack Features/Details (Seperate each points with '/' slash)<span class="text-danger-600">*</span></label>
                                            <textarea id="pack-points" name="pack_points" class="form-control" rows="4" cols="50" placeholder="Points by details about visa" required></textarea>
                                        </div>
                                        
                                        <div class="col-md-6 mb-20">
                                            <select name="form_type" class="form-select">
                                                <option value="form1" selected>Form1[Documents: Only Passport]</option>
                                                <option value="form2">Form2[Documents: Passport & Photo]</option>
                                                <option value="form3">Form3[Documents: Passport & Bank]</option>
                                                <option value="form4">Form4[Documents: Passport, Photo & Bank]</option>
                                            </select>
                                        </div>
                                        
                                        <div class="mb-20">
                                            <label for="tnc" class="form-label fw-semibold text-primary-light text-sm mb-8">Terms and conditions<span class="text-danger-600">*</span></label>
                                            <textarea id="tnc" name="terms" class="form-control" rows="4" cols="50" placeholder="Terms and conditions for applying this visa" required></textarea>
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
      console.log(document.getElementById('formType2').value);
  </script>
</body>
</html>