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
              <h6 class="fw-semibold mb-0">Group Tickets</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Group Tickets</li>
              </ul>
            </div>
    
            <div class="card h-100 p-0 radius-12">
                <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center flex-wrap gap-3 justify-content-between">
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        
                        <!--<span>{{$group_tickets->count()}} Tickets</span>-->
                        
                        <div class="navbar-search">
                            <input type="text" class="bg-base h-40-px w-auto" placeholder="Search" onkeyup="searchList2(this)">
                            <iconify-icon icon="ion:search-outline" class="icon"></iconify-icon>
                        </div>
                        
                        <select class="form-select form-select-sm w-auto ps-12 py-6 radius-12 h-40-px" onchange="sortList(this)">
                            <option>All</option>
                            <option>Active</option>
                            <option>Inactive</option>
                            <!--<option>Sold Out</option>-->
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
                                      <th scope="col">Flight </th>
                                      <th scope="col">From/To</th>
                                      <th scope="col">Departure</th>
                                      <th scope="col">Arrival</th>
                                      <th scope="col" class="text-center">Available Seats</th>
                                      <th scope="col" class="text-center">Status</th>
                                      <th scope="col">Update Status</th>
                                      <th scope="col" class="text-center">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                        @foreach($group_tickets as $group_ticket)
                                            <tr class="res_lists">
                                                <td style="max-width:200px;">
                                                    <a href="{{url('edit-group-ticket',$group_ticket->ticket_id)}}">
                                                        <div class="d-flex align-items-center">
                                                          <div class="flex-grow-1">
                                                            <h6 class="text-md mb-0 fw-medium">{{$group_ticket->airlines->airline}}</h6>
                                                            <span class="text-sm text-secondary-light fw-small">{{$group_ticket->flight_no}}</span>
                                                            <span class="d-none title">{{$group_ticket->airlines->airline}} {{$group_ticket->flight_no}} {{$group_ticket->from_airport}} {{$group_ticket->to_airport}}</span>
                                                          </div>
                                                        </div>
                                                    </a>
                                                </td>
                                                <td style="max-width:200px">
                                                    <span class="text-sm text-secondary-light fw-medium">{{$group_ticket->from_airport}}</span><br>
                                                    <span class="text-sm text-secondary-light fw-medium">{{$group_ticket->to_airport}}</span>
                                                </td>
                                                <td style="max-width:200px">
                                                    <span class="text-sm text-secondary-light fw-medium">{{ \Carbon\Carbon::parse($group_ticket->dep_date)->format('j M Y') }}</span><br>
                                                    <span class="text-sm text-secondary-light fw-medium">{{$group_ticket->dep_time}}</span>
                                                </td>
                                                <td style="max-width:200px">
                                                    <span class="text-sm text-secondary-light fw-medium">{{ \Carbon\Carbon::parse($group_ticket->arv_date)->format('j M Y') }}</span><br>
                                                    <span class="text-sm text-secondary-light fw-medium">{{$group_ticket->arv_time}}</span>
                                                </td>
                                                <td class="text-center"> 
                                                    <h6 class="text-md mb-0 fw-medium">{{$group_ticket->seats}}</h6>
                                                </td>
                                                
                                                <td class="text-center"> 
                                                    @if($group_ticket->status == "Active")
                                                        <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm status">Active</span> 
                                                    @elseif($group_ticket->status == "InActive")
                                                        <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm status">Inactive</span> 
                                                    @else
                                                        <span class="badge text-sm fw-semibold text-neutral-800 bg-neutral-300 px-20 py-9 radius-4 text-white status">Sold Out</span> 
                                                    @endif
                                                </td>
                                                
                                                <td>
                                                    @if($group_ticket->status == "Active")
                                                        <div class="form-switch switch-primary d-flex align-items-center justify-content-center gap-3">
                                                            <input class="form-check-input" type="checkbox" role="switch" id="switch1" checked="" onchange="inactive(this)">
                                                            <form action="{{url('inactivate-groupticket')}}" method="post">
                                                                @csrf
                                                                <input type="hidden" name="tkt_id" value="{{$group_ticket->id}}">
                                                            </form>
                                                        </div> 
                                                    @elseif($group_ticket->status == "InActive")
                                                        <div class="form-switch switch-primary d-flex align-items-center justify-content-center gap-3">
                                                            <input class="form-check-input" type="checkbox" role="switch" id="switch11" onchange="active(this)">
                                                            <form action="{{url('activate-groupticket')}}" method="post">
                                                                @csrf
                                                              <input type="hidden" name="tkt_id" value="{{$group_ticket->id}}"> 
                                                          </form>
                                                        </div>
                                                    @else
                                                        <div class="form-switch switch-primary d-flex align-items-center justify-content-center gap-3">
                                                            <input class="form-check-input" type="checkbox" role="switch" id="switch10" disabled="">
                                                        </div>
                                                    @endif    
                                                    
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-10 justify-content-center">
                                                        <a href="{{url('edit-group-ticket',$group_ticket->ticket_id)}}" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-32-px h-32-px d-flex justify-content-center align-items-center rounded-circle" title="Edit"> 
                                                            <iconify-icon icon="lucide:edit" class="menu-icon"></iconify-icon>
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
  </script>
  

</body>
</html>