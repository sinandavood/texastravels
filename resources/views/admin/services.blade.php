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
              <h6 class="fw-semibold mb-0">Services</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Services</li>
              </ul>
            </div>
    
            <div class="card h-100 p-0 radius-12">
                <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center flex-wrap gap-3 justify-content-between">
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        
                        <span>{{$services->count()}} Services</span>
                        
                        <div class="navbar-search">
                            <input type="text" class="bg-base h-40-px w-auto" placeholder="Search" onkeyup="searchList2(this)">
                            <iconify-icon icon="ion:search-outline" class="icon"></iconify-icon>
                        </div>
                        
                        <select class="form-select form-select-sm w-auto ps-12 py-6 radius-12 h-40-px" onchange="sortList(this)">
                            <option>All</option>
                            <option>Active</option>
                            <option>Inactive</option>
                        </select>
                    </div>
                    <a href="{{url('/admin-access/add-service')}}" class="btn btn-primary text-sm btn-sm px-12 py-12 radius-8 d-flex align-items-center gap-2"> 
                        <iconify-icon icon="ic:baseline-plus" class="icon text-xl line-height-1"></iconify-icon>
                        Add New Service
                    </a>
                </div>
                
                <div class="card-body p-24">
                    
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
                    
                    <div class="row justify-content-center align-items-center w-100">
                        <div class="row justify-content-center align-items-center w-100 d-none" id="delete-alert-box" style="position: absolute; top:35%; z-index: 999;">
                            <div class="col-md-5">
                                <div class="alert alert-danger bg-danger-100 text-danger-600 border-danger-100 px-24 py-11 mb-0 fw-semibold text-lg radius-8" role="alert" >
                                    <div class="d-flex align-items-start justify-content-between text-lg">
                                        <div class="d-flex align-items-start gap-2">
                                            <iconify-icon icon="mingcute:delete-2-line" class="icon text-xl mt-4 flex-shrink-0"></iconify-icon>
                                            <div>
                                                Are you sure? 
                                                <p class="fw-medium text-danger-600 text-sm mt-8">Delete service - <b id="del-srvc-title"></b> !</p>
                                                <a id="del-srvc-link" class="btn rounded-pill btn-outline-danger-600 radius-8 px-20 py-11">Delete</a>
                                            </div>
                                        </div> 
                                        <button class="remove-button text-danger-600 text-xxl line-height-1" onclick="hideDeleteBox()"> <iconify-icon icon="iconamoon:sign-times-light" class="icon"></iconify-icon></button>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                  <div class="table-responsive scroll-sm">
                      <table class="table bordered-table mb-0">
                        <thead>
                            <tr>
                              <th scope="col">Service</th>
                              <th scope="col">Status </th>
                              <th scope="col">Update Status</th>
                              <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($services as $service)
                                <tr class="res_lists">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="public/storage/{{$service->image}}" alt="" class="flex-shrink-0 me-12 radius-8 me-12" style="width:42px;">
                                            <div class="flex-grow-1">
                                                <h6 class="text-md mb-0 fw-normal title">{{$service->title}}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($service->status == 'Active')
                                            <span class="badge text-sm fw-semibold text-success-600 bg-success-100 px-20 py-9 radius-4 text-white status">Active</span>
                                        @else
                                            <span class="badge text-sm fw-semibold text-danger-600 bg-danger-100 px-20 py-9 radius-4 text-white status">Inactive</span>
                                        @endif
                                    </td> 
                                    <td>
                                        @if($service->status == 'Active')
                                            <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                              <input class="form-check-input" type="checkbox" role="switch" id="switch1" checked="" onchange="inactive(this)">
                                              <form action="{{url('inactivate-service')}}" method="post">
                                                  @csrf
                                                  <input type="hidden" name="service_id" value="{{$service->id}}">
                                              </form>
                                            </div> 
                                        @else
                                            <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                <input class="form-check-input" type="checkbox" role="switch" id="switch11" onchange="active(this)">
                                                <form action="{{url('activate-service')}}" method="post">
                                                    @csrf
                                                  <input type="hidden" name="service_id" value="{{$service->id}}"> 
                                              </form>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-10 justify-content-center">
                                            <a href="{{url('edit-service',$service->service_id)}}" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                                <iconify-icon icon="lucide:edit" class="menu-icon"></iconify-icon>
                                            </a>
                                            <button type="button" class="remove-item-btn bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle" onclick="showDelete('{{$service->id}}','{{$service->title}}')"> 
                                                <iconify-icon icon="fluent:delete-24-regular" class="menu-icon"></iconify-icon>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                      </table>
                  </div>
              </div>
          
            </div>
        </div>

        @include('admin.footer')

    </main>
  
  @include('admin.scriptcall')
  
  <script>
      function active(elm){
          elm.parentElement.getElementsByTagName('form')[0].submit();
      }
      function inactive(elm){
          elm.parentElement.getElementsByTagName('form')[0].submit();
      }
      function showDelete(id,title){
        //   console.log(title);
          deleteBox = document.getElementById('delete-alert-box'); 
          document.getElementById('del-srvc-title').innerHTML = title;
          document.getElementById('del-srvc-link').setAttribute("href", "delete-service/"+id);
          deleteBox.classList.remove('d-none');
      }
      function hideDeleteBox(){
          deleteBox = document.getElementById('delete-alert-box');
          deleteBox.classList.add('d-none');
      }
  </script>
  

</body>
</html>