<!DOCTYPE html>
<html lang="en" data-theme="light">
    
    @include('admin.head')
    
    <body>
    
        @include('admin.navigator')

    <main class="dashboard-main">
        
        @include('admin.header')

        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
              <h6 class="fw-semibold mb-0">Tour Enquiries</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Tour Enquiries</li>
              </ul>
            </div>
    
           <div class="col-md-12">
            <div class="card h-100">
                <div class="card-body p-24">
                    <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center flex-wrap gap-3 justify-content-between">
                        <div class="d-flex align-items-center flex-wrap gap-3">
                            <span>{{$tour_enquiries->count()}} Enquiries</span>
                               <bR>
                            
                        </div>
                    </div>
                    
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
                                                <p class="fw-medium text-danger-600 text-sm mt-8">Delete this enquiry!</p>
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
                            <th scope="col">SL</th>
                            <th scope="col">Date</th>
                            <th scope="col">User</th>
                            <th scope="col">No.of days</th>
                            <th scope="col">Prefer tour Date</th>
                            <th scope="col">Passengers</th>
                            <th scope="col">Instruction</th>
                            <th scope="col">Contact</th>
                            
                            <th scope="col" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $sl = 0;
                            @endphp
                            @foreach($tour_enquiries as $tour_enquiry)
                                @php
                                    $sl += 1;
                                @endphp
                                <tr class="res_lists">
                                    <td>{{$sl}}</td>
                                    <td>{{ \Carbon\Carbon::parse($tour_enquiry->created_at)->format('j M Y') }}</td>
                                    <td><a href="{{url('user-detail',$tour_enquiry->user->id)}}">{{$tour_enquiry->user->name}}</a></td>
                                    <td style="max-width:200px;">{{$tour_enquiry->no_of_days}}</td>
                                    <td>{{ \Carbon\Carbon::parse($tour_enquiry->travel_date)->format('j M Y') }}</td>
                                    <td class="text-center">
                                        <p>{{$tour_enquiry->passengers['adults']}} - Adults</p>
                                        <p>{{$tour_enquiry->passengers['childs']}} - Childs</p>
                                        <p>{{$tour_enquiry->passengers['infants']}} - Infants</p>
                                    </td>
                                    <td style="max-width:200px;">
                                        <p>{{$tour_enquiry->instruction}}</p>
                                    </td>
                                    <td>
                                        <p>{{$tour_enquiry->contact_no}}</p>
                                        <p>{{$tour_enquiry->email_id}}</p>
                                    </td>
                                    
                                    <td class="text-center"> 
                                        <div class="d-flex align-items-center gap-10 justify-content-center">
                                            <button type="button" title="Delete" class="bg-danger-focus text-danger-600 bg-hover-danger-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle" onclick="showDelete('{{$tour_enquiry->id}}')"> 
                                                <iconify-icon icon="mdi:trash" class="menu-icon"></iconify-icon>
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
        </div>

        @include('admin.footer')

    </main>
  
  @include('admin.scriptcall')
  
  <script>
      function showDelete(id){
          deleteBox = document.getElementById('delete-alert-box'); 
          document.getElementById('del-srvc-link').setAttribute("href", "delete-tour-enquiry/"+id);
          deleteBox.classList.remove('d-none');
      }
      function hideDeleteBox(){
          deleteBox = document.getElementById('delete-alert-box');
          deleteBox.classList.add('d-none');
      }
  </script>
  
  
</body>
</html>