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
              <h6 class="fw-semibold mb-0">{{$visa_country[0]->country}} Visa</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">{{$visa_country[0]->country}} Visa</li>
              </ul>
            </div>
            
            <div class="card h-100 p-0 radius-12">
                <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center flex-wrap gap-3 justify-content-between">
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        
                        <span>{{$visa_types->count()}} Visa types</span>
                        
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
                    <a href="{{url('/add-visa-type',$visa_country[0]->country_id)}}" class="btn btn-primary text-sm btn-sm px-12 py-12 radius-8 d-flex align-items-center gap-2"> 
                        <iconify-icon icon="ic:baseline-plus" class="icon text-xl line-height-1"></iconify-icon>
                        Add New Type
                    </a>
                </div>
                
                <div class="col-xxl-9 col-xl-12">
                    <div class="card h-100">
                        <div class="card-body p-24">
                            <div class="table-responsive scroll-sm">
                                <table class="table bordered-table sm-table mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">Visa Type </th>
                                            <th scope="col">Visa Packs</th>
                                            <th scope="col" class="text-center">Status</th>
                                            <th scope="col">Update Status</th>
                                            <th scope="col" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                <tbody>
                                    @foreach($visa_types as $visa_type)
                                        <tr>
                                            <td>
                                                <a href="{{url('manage-visa-type',$visa_type->visa_type_id)}}">
                                                    <h6 class="text-md mb-0 fw-medium">{{$visa_type->title}}</h6>
                                                </a>
                                            </td>
                                            <td style="max-width:200px">
                                                @if($visa_type->visaPacks->count() > 0)
                                                    @php
                                                        $active = false;
                                                    @endphp
                                                    <span class="text-sm text-secondary-light fw-medium">
                                                        @foreach($visa_type->visaPacks as $visa_pack)
                                                            {{$visa_pack->title}} | 
                                                            @php
                                                                if($visa_pack->status == 'Active'){
                                                                    $active = true;
                                                                }
                                                            @endphp
                                                        @endforeach
                                                    </span>
                                                    @if(!$active)
                                                        <br><small class="text-danger">All visa types are Inactive!</small>
                                                    @endif
                                                @else
                                                    <span class="text-sm text-danger fw-medium">Not added any visa packs</span>
                                                @endif
                            
                                            </td>
                                            @if($visa_type->status == 'Active')
                                                <td class="text-center"> 
                                                    <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">{{$visa_type->status}}</span> 
                                                </td>
                                            @else
                                                <td class="text-center"> 
                                                    <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">{{$visa_type->status}}</span> 
                                                </td>
                                            @endif
                                            <td>
                                                @if($visa_type->visaPacks->count() > 0)
                                                    @if(!$active)
                                                        <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                            <input class="form-check-input" type="checkbox" role="switch" id="switch10" disabled="">
                                                        </div>
                                                    @else
                                                        @if($visa_type->status == 'Active')
                                                            <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                              <input class="form-check-input" type="checkbox" role="switch" id="switch1" checked="" onchange="inactive(this)">
                                                              <form action="{{url('inactivate-visa-type')}}" method="post">
                                                                  @csrf
                                                                  <input type="hidden" name="visa_type_id" value="{{$visa_type->id}}">
                                                              </form>
                                                            </div> 
                                                        @else
                                                            <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                                <input class="form-check-input" type="checkbox" role="switch" id="switch11" onchange="active(this)">
                                                                <form action="{{url('activate-visa-type')}}" method="post">
                                                                    @csrf
                                                                  <input type="hidden" name="visa_type_id" value="{{$visa_type->id}}"> 
                                                              </form>
                                                            </div>
                                                        @endif
                                                    @endif
                                                @else
                                                    <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                        <input class="form-check-input" type="checkbox" role="switch" id="switch10" disabled="">
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-10 justify-content-center">
                                                    <a href="{{url('edit-visa-type',$visa_type->visa_type_id)}}" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-32-px h-32-px d-flex justify-content-center align-items-center rounded-circle" title="Edit"> 
                                                        <iconify-icon icon="lucide:edit" class="menu-icon"></iconify-icon>
                                                    </a>
                                                    <a href="{{url('manage-visa-type',$visa_type->visa_type_id)}}" class="w-32-px h-32-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center" title="Manage">
                                                        <iconify-icon icon="iconamoon:eye-light"></iconify-icon>
                                                    </a>
                                                    <a href="{{url('add-visa-pack',$visa_type->visa_type_id)}}" class="bg-success-focus text-warning-600 bg-hover-warning-200 fw-medium w-32-px h-32-px d-flex justify-content-center align-items-center rounded-circle" title="Add new pack for this visa"> 
                                                        <iconify-icon icon="lucide:plus" class="menu-icon"></iconify-icon>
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