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
              <h6 class="fw-semibold mb-0">Tours</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Tours</li>
              </ul>
            </div>
    
            <div class="card h-100 p-0 radius-12">
                <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center flex-wrap gap-3 justify-content-between">
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        
                        <span>{{$tours->count()}} Tours</span>
                        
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
                    <!--
                        <a href="{{url('/admin-access/add-tour-country')}}" class="btn btn-primary text-sm btn-sm px-12 py-12 radius-8 d-flex align-items-center gap-2"> 
                            <iconify-icon icon="ic:baseline-plus" class="icon text-xl line-height-1"></iconify-icon>
                            Add Tour Country
                        </a>
                        <a href="{{url('/admin-access/add-tour')}}" class="btn btn-primary text-sm btn-sm px-12 py-12 radius-8 d-flex align-items-center gap-2"> 
                            <iconify-icon icon="ic:baseline-plus" class="icon text-xl line-height-1"></iconify-icon>
                            Add New Tour
                        </a>
                    -->
                </div>
                
                <div class="col-xl-12">
                    <div class="card h-100">
                        <div class="card-body p-24">
                            <div class="table-responsive scroll-sm">
                                <table class="table bordered-table sm-table mb-0">
                                  <thead>
                                    <tr>
                                      <th scope="col">Tour </th>
                                      <th scope="col">Country</th>
                                      <th scope="col" class="text-center">Status</th>
                                      <th scope="col">Update Status</th>
                                      <th scope="col" class="text-center">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                        @foreach($tours as $tour)
                                            <tr class="res_lists">
                                                <td style="max-width:200px;">
                                                    <a href="{{url('edit-tour',$tour->tour_id)}}">
                                                        <div class="d-flex align-items-center">
                                                          <img src="public/storage/{{$tour->image}}" alt="" class="flex-shrink-0 me-12 radius-8 me-12" style="width:42px;">
                                                          <div class="flex-grow-1">
                                                            <h6 class="text-md mb-0 fw-medium">{{$tour->title}}</h6>
                                                            <span class="text-sm text-secondary-light fw-small">{{$tour->location}}</span>
                                                            <span class="d-none title">{{$tour->title}} {{$tour->location}}</span>
                                                          </div>
                                                        </div>
                                                    </a>
                                                </td>
                                                <td style="max-width:200px">
                                                    <span class="text-sm text-secondary-light fw-medium">{{$tour->tourCountries->country}}</span>
                                                </td>
                                                
                                                <td class="text-center"> 
                                                    @if($tour->status == "Active")
                                                        <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm status">Active</span> 
                                                    @else
                                                        <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm status">Inactive</span> 
                                                    @endif
                                                </td>
                                                
                                                <td>
                                                    @if($tour->status == "Active")
                                                        <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                            <input class="form-check-input" type="checkbox" role="switch" id="switch1" checked="" onchange="inactive(this)">
                                                            <form action="{{url('inactivate-tour')}}" method="post">
                                                                @csrf
                                                                <input type="hidden" name="tour_id" value="{{$tour->id}}">
                                                            </form>
                                                        </div> 
                                                    @else
                                                        <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                            <input class="form-check-input" type="checkbox" role="switch" id="switch11" onchange="active(this)">
                                                            <form action="{{url('activate-tour')}}" method="post">
                                                                @csrf
                                                              <input type="hidden" name="tour_id" value="{{$tour->id}}"> 
                                                          </form>
                                                        </div>
                                                    @endif    
                                                    
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-10 justify-content-center">
                                                        <a href="{{url('edit-tour',$tour->tour_id)}}" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-32-px h-32-px d-flex justify-content-center align-items-center rounded-circle" title="Edit"> 
                                                            <iconify-icon icon="lucide:edit" class="menu-icon"></iconify-icon>
                                                        </a>
                                                        <a href="{{url('tour-images',$tour->tour_id)}}" class="bg-success-focus text-primary-600 bg-hover-primary-200 fw-medium w-32-px h-32-px d-flex justify-content-center align-items-center rounded-circle" title="Tour Photos"> 
                                                            <iconify-icon icon="lucide:images" class="menu-icon"></iconify-icon> 
                                                        </a>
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