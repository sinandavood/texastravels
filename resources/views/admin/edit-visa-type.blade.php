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
              <h6 class="fw-semibold mb-0">Edit - {{$visa_country->country}} - {{$visa_type->title}}</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Edit Visa type</li>
              </ul>
            </div>
            
            <div class="card border mb-5">
                <div class="card-body">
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
                            
                    <h6>Update </h6>
                    <form action="{{url('update-visa-type')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row justify-content-center align-items-center">
                            <div class="mb-20">
                                <label for="title" class="form-label fw-semibold text-primary-light text-sm mb-8">Visa type<span class="text-danger-600">*</span></label>
                                <input type="text" class="form-control radius-8" id="title" name="title" placeholder="Eg: Visit Visa" value="{{$visa_type->title}}" required>
                            </div>
                            <div class="mb-20">
                                <label for="desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Visa description (Seperate each paragraph with '/' slash)<span class="text-danger-600">*</span></label>
                                <textarea id="desc" name="description" class="form-control" rows="4" cols="50" placeholder="Detail description about visa" required> {{$visa_type->description}} </textarea>
                            </div>
                            <input type="hidden" name="visa_type_id" value="{{$visa_type->id}}" />
                            <div class="mb-20 col-md-4">
                                <button type="submit" class="btn btn-primary border border-primary-600 text-md px-56 py-12 radius-8"> 
                                    Save
                                </button>
                            </div>
                        </div>
                        
                        
                    </form>
                </div>
            </div>
            
        </div>

        @include('admin.footer')

    </main>
  
  @include('admin.scriptcall')
  
    

</body>
</html>