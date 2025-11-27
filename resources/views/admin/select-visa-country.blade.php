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
              <h6 class="fw-semibold mb-0">Select Country</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Select country</li>
              </ul>
            </div>
    

            <div class="col-xl-12">
                <div class="card h-100">
                    <div class="card-body p-24">
                        <div class="table-responsive scroll-sm">
                            <table class="table bordered-table sm-table mb-0">
                              <thead>
                                <tr>
                                  <th scope="col">Visa Country</th>
                                  <th scope="col">Visa Types</th>
                                  <th scope="col" class="text-center"></th>
                                </tr>
                              </thead>
                              <tbody>
                                    @foreach($visa_countries as $visa_country)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                  <img src="public/storage/{{$visa_country->image}}" alt="" class="flex-shrink-0 me-12 radius-8 me-12" style="width:42px;">
                                                  <div class="flex-grow-1">
                                                    <h6 class="text-md mb-0 fw-medium">{{$visa_country->country}}</h6>
                                                  </div>
                                                </div>
                                            </td>
                                            <td style="max-width:200px">
                                                @if($visa_country->visaTypes->count() > 0)
                                                    @php
                                                        $active = false;
                                                    @endphp
                                                        <span class="text-sm text-secondary-light fw-medium">
                                                            @foreach($visa_country->visaTypes as $visaType)
                                                                {{$visaType->title}} | 
                                                                @php
                                                                    if($visaType->status == 'Active'){
                                                                        $active = true;
                                                                    }
                                                                @endphp
                                                            @endforeach
                                                            <a href="{{url('add-visa-type',$visa_country->country_id)}}" class="text-primary">Add one more type</a>
                                                        </span>
                                                        <!--@if(!$active)-->
                                                        <!--    <br><small class="text-danger">All visa types are Inactive!</small>-->
                                                        <!--@endif-->
                                                @else
                                                    <span class="text-sm text-danger fw-medium">Not added any visa types</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($visa_country->visaTypes->count() > 0)
                                                    <div class="d-flex align-items-center gap-10 justify-content-center">
                                                        <a href="{{url('add-visa-pack',$visa_country->country_id)}}" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium px-3 d-flex justify-content-center align-items-center radius-4" title="Select country"> 
                                                            Select
                                                        </a>
                                                    </div>
                                                @else
                                                    <span class="text-sm text-danger fw-medium"><a href="{{url('add-visa-type',$visa_country->country_id)}}" class="text-primary">Add visa type</a></span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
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