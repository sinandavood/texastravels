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
              <h6 class="fw-semibold mb-0">Contact Form Data</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="/" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Contact Form</li>
              </ul>
            </div>
    
            <div class="card h-100 p-0 radius-12">
                <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center flex-wrap gap-3 justify-content-between">
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        <span>{{$leads->count()}} Total Leads</span>
                    </div>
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
                
                <div class="table-responsive scroll-sm w-100">
                    <table class="table bordered-table mb-0">
                        <thead>
                            <tr>
                              <th scope="col">SL</th>
                              <th scope="col">Name</th>
                              <th scope="col">Contact No</th>
                              <th scope="col">Email Id</th>
                              <th scope="col">Message</th>
                              <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $sl = 0;
                            @endphp
                            @foreach($leads as $lead)
                                @php
                                    $sl += 1;
                                @endphp
                                <tr>
                                    <td>{{$sl}}</td>
                                    <td>
                                        <p class="text-sm fw-medium mb-0">{{$lead->name}}</p>
                                        <span class="text-sm text-secondary-light fw-medium">{{ \Carbon\Carbon::parse($lead->created_at)->format('j M Y') }}</span>
                                    </td>
                                    <td>{{$lead->mobile}}</td>
                                    <td>{{$lead->email}}</td>
                                    <td style="max-width:150px;">
                                      {{$lead->message}}
                                    </td>
                                    
                                    <td style="position:relative;">
                                        <div class="my-tooltip text-center shadow delete-popup" style="display:none;">
                                            <p class="text-center">Delete! Are you sure?</p>
                                                <a href="{{url('delete-message',$lead->id)}}" class="btn btn-danger radius-8 me-2"> Yes</a>
                                                <button type="button" class="btn btn-primary radius-8 ms-2" onclick="hideDeleteConfirm(this)">Cancel</button>
                                            </div>
                                        </div>
                                        <a href="javascript:void(0)" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center" onclick="showDeleteConfirm(this)">
                                          <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                                        </a>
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
        function showDeleteConfirm(elm){
          var deleteboxes = document.getElementsByClassName('delete-popup');
          for (var i = 0; i < deleteboxes.length; i++) {
              deleteboxes[i].style.display = "none";
            }
          var show_element = elm.parentElement.getElementsByClassName('delete-popup')[0];
          show_element.style.display="block";
        }
        
        function hideDeleteConfirm(elm){
          var hide_element = elm.parentElement;
          hide_element.style.display="none";
        }
    </script>

</body>
</html>