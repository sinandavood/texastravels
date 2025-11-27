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
                                    <h6>{{$tour->title}}</h6>
                                    <h6>{{$tour->location}}</h6><br>
                                    <b>Make changes (Edit the text content) and save!</b><br><br>
                                    
                                    <div class="row justify-content-center align-items-center w-100">
                                        <div class="row justify-content-center align-items-center w-100 d-none" id="delete-alert-box" style="position: absolute; top:35%; z-index: 999;">
                                            <div class="col-md-5">
                                                <div class="alert alert-danger bg-danger-100 text-danger-600 border-danger-100 px-24 py-11 mb-0 fw-semibold text-lg radius-8" role="alert" >
                                                    <div class="d-flex align-items-start justify-content-between text-lg">
                                                        <div class="d-flex align-items-start gap-2">
                                                            <iconify-icon icon="mingcute:delete-2-line" class="icon text-xl mt-4 flex-shrink-0"></iconify-icon>
                                                            <div>
                                                                Are you sure? 
                                                                <p class="fw-medium text-danger-600 text-sm mt-8">Remove <b id="del-srvc-title"></b>th day!</p>
                                                                <button id="del-srvc-link" class="btn rounded-pill btn-outline-danger-600 radius-8 px-20 py-11" onclick="document.getElementById('removeLastday').submit();">Yes Remove</button>
                                                            </div>
                                                        </div> 
                                                        <button class="remove-button text-danger-600 text-xxl line-height-1" onclick="hideDeleteBox()"> <iconify-icon icon="iconamoon:sign-times-light" class="icon"></iconify-icon></button>
                                                    </div>
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                    
                                    <form action="{{url('update-day-activity')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="tour_id" value="{{$tour->id}}" readonly required/>
                                        <div class="row mb-20 justify-content-end" id="daysFeed">
                                            @foreach($tour->tourDayActivities as $dayActivity)
                                                <div class="tourDay row mb-20">
                                                    <div class="col-md-2">
                                                        <input type="text" class="form-control radius-8" name="day_num[]" value="{{$dayActivity->day}}" readonly>
                                                    </div>
                                                    <div class="col-md-10">
                                                        <input type="text" class="form-control radius-8" name="day_activity[]" placeholder="Day 1 Activity" value="{{$dayActivity->activity}}" required>
                                                    </div>
                                                </div>
                                            @endforeach
                                            
                                            <div class="col-md-3">
                                                <button type="button" class="btn btn-success-600 radius-8 px-20 py-11 d-flex align-items-center gap-2" onclick="showAddBox()"> 
                                                    Add day <iconify-icon icon="mingcute:plus" class="text-xl"></iconify-icon> 
                                                </button>
                                            </div>
                                            <div class="col-md-3">
                                                <button type="button" class="btn btn-danger-600 radius-8 px-20 py-11 d-flex align-items-center gap-2" onclick="showDelete('{{count($tour->tourDayActivities)}}')"> 
                                                    Remove last day <iconify-icon icon="mingcute:trash" class="text-xl"></iconify-icon> 
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary border border-primary-600 text-md px-56 py-12 radius-8"> 
                                            Save
                                        </button>
                                    </form>
                                    
                                    
                                    <div class="row justify-content-center align-items-center w-100">
                                        <div class="row justify-content-center align-items-center w-100 d-none" id="add-day-box" style="position: absolute; top:35%; z-index: 999;">
                                            <div class="col-md-9">
                                                <div class="alert bg-white  px-24 py-11 mb-0 fw-semibold text-lg radius-8" role="alert" style="box-shadow: 0px 0px 16px 3px;">
                                                     <h6 class="pb-5 text-center">Add a day</h6>
                                                    <div class="d-flex align-items-start justify-content-between text-lg">
                                                        <form method="post" action="{{url('add-new-day')}}" class="w-100">
                                                            @csrf
                                                            <div class="tourDay row mb-20 w-100 justify-content-center">
                                                                <input type="hidden" name="tour_id" value="{{$tour->id}}" />
                                                                <div class="col-md-2 mb-5">
                                                                    <input type="text" class="form-control radius-8" name="day_num"  value="Day {{count($tour->tourDayActivities)+1}}" readonly>
                                                                </div>
                                                                <div class="col-md-10 mb-5">
                                                                    <input type="text" class="form-control radius-8" name="day_activity" placeholder="Activity" required>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <button type="submit" class="btn btn-primary border border-primary-600 text-md px-56 py-12 radius-8"> 
                                                                        Add
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                        <button class="remove-button text-danger-600 text-xxl line-height-1" onclick="hideAddBox()"> <iconify-icon icon="iconamoon:sign-times-light" class="icon"></iconify-icon></button>
                                                    </div>
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                    
                                    <form id="removeLastday" method="post" action="{{url('remove-last-tour-day')}}">
                                        @csrf
                                        <input type="hidden" name="tour_id" value="{{$tour->id}}" />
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
    
        function showDelete(title){
            deleteBox = document.getElementById('delete-alert-box'); 
            document.getElementById('del-srvc-title').innerHTML = title;
            deleteBox.classList.remove('d-none');
        }
        function hideDeleteBox(){
            deleteBox = document.getElementById('delete-alert-box');
            deleteBox.classList.add('d-none');
        }
        function showAddBox(){
            deleteBox = document.getElementById('add-day-box');
            deleteBox.classList.remove('d-none');
        }
        function hideAddBox(){
            deleteBox = document.getElementById('add-day-box');
            deleteBox.classList.add('d-none');
        }
          
          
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