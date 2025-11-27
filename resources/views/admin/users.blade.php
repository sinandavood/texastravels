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
              <h6 class="fw-semibold mb-0">Users</h6>
              <ul class="d-flex align-items-center gap-2">
                <li class="fw-medium">
                  <a href="{{url('admin-access/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                  </a>
                </li>
                <li>-</li>
                <li class="fw-medium">Users</li>
              </ul>
            </div>
    
            <div class="card h-100 p-0 radius-12">
                <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center flex-wrap gap-3 justify-content-between">
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        
                        <span>{{$users->count()}} Users</span>
                        
                        <div class="navbar-search">
                            <input type="text" class="bg-base h-40-px w-auto" placeholder="Search User Id/Email" onkeyup="searchList(this)">
                            <iconify-icon icon="ion:search-outline" class="icon"></iconify-icon>
                        </div>
                        
                    </div>
                    
                </div>
                <div class="card-body p-24">
                    <div class="table-responsive scroll-sm">
                        <table class="table bordered-table sm-table mb-0">
                          <thead>
                            <tr>
                              
                              <th scope="col">Join Date</th>
                              <th scope="col">Name</th>
                              <th scope="col">User Id</th>
                              <th scope="col">Email</th>
                              <th scope="col">Mobile</th>
                              <th scope="col">Country</th>
                              <!--<th scope="col" class="text-center">Status</th>-->
                              <th scope="col" class="text-center">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                              @foreach($users as $user)
                                <tr class="res_lists">
                                    <td>{{ \Carbon\Carbon::parse($user->created_at)->format('j M Y') }}</td>
                                  <td>
                                    <div class="d-flex align-items-center">
                                      <div class="flex-grow-1">
                                        <span class="text-md mb-0 fw-normal text-secondary-light">{{$user->name}}</span>
                                      </div>
                                    </div>
                                  </td>
                                  <td><span class="text-md mb-0 fw-normal text-secondary-light name">{{$user->user_id}}</span></td>
                                  <td><span class="text-md mb-0 fw-normal text-secondary-light email">{{$user->email}}</span></td>
                                  <td>{{$user->mobile}}</td>
                                  <td>{{$user->country}}</td>
                                  <td class="text-center"> 
                                    <div class="d-flex align-items-center gap-10 justify-content-center">
                                        <a href="{{url('user-detail',$user->id)}}" class="bg-info-focus bg-hover-info-200 text-info-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                            <iconify-icon icon="majesticons:eye-line" class="icon text-xl"></iconify-icon>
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

        @include('admin.footer')

    </main>
  
  @include('admin.scriptcall')
  

</body>
</html>