<aside class="sidebar">
      <button type="button" class="sidebar-close-btn">
        <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
      </button>
      <div>
        <a href="/" class="sidebar-logo">
          <img src="admin/assets/images/texas-adminlogo.png" alt="site logo" class="light-logo">
          <img src="admin/assets/images/logo-light.png" alt="site logo" class="dark-logo">
          <img src="admin/assets/images/logo-icon.png" alt="site logo" class="logo-icon">
        </a>
      </div>
      <div class="sidebar-menu-area">
        <ul class="sidebar-menu" id="sidebar-menu">
            
            <li class="">
                <a href="{{url('admin-access/dashboard')}}">
                  <iconify-icon icon="solar:home-smile-angle-outline" class="menu-icon"></iconify-icon>
                  <span>Dashboard</span></a>
            </li>
            <li class="">
                <a href="{{url('admin-access/users')}}">
                  <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
                  <span>Users</span></a>
            </li>
            <li class="">
                <a href="{{url('admin-access/leads')}}">
                  <iconify-icon icon="mingcute:storage-line" class="menu-icon"></iconify-icon>
                  <span>Leads</span>
                </a>
            </li>
            <li class="">
                <a href="{{url('admin-access/services')}}">
                    <iconify-icon icon="mdi:handshake-outline" class="menu-icon"></iconify-icon>
                    <span>Services</span>
                </a>
            </li> 
            <li class="">
                <a href="{{url('admin-access/banners')}}">
                    <iconify-icon icon="mdi:image-multiple-outline" class="menu-icon"></iconify-icon>
                    <span>Manage Banners</span>
                </a>
            </li>  
            
            <li class="dropdown">
                <a href="javascript:void(0)">
                    <iconify-icon icon="heroicons:document" class="menu-icon"></iconify-icon>
                    <span>Visa</span>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ url('admin-access/visa-applications') }}">
            		        <i class="ri-circle-fill circle-icon text-success-600 w-auto"></i>
                                <span>Applications</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/visa') }}">
            		        <i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>
                                <span>Manage Visa</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/select-country') }}">
            		        <i class="ri-circle-fill circle-icon text-warning-main w-auto"></i>
                                <span>Add Visa</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/add-visa-country') }}">
            		        <i class="ri-circle-fill circle-icon text-danger-main w-auto"></i>
                                <span>Visa Countries</span> 
            		    </a>
                    </li>
                </ul>
            </li>
            
            <li class="dropdown">
                <a href="javascript:void(0)">
                    <iconify-icon icon="mdi:airplane" class="menu-icon"></iconify-icon>
                    <span>Flights</span>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ url('admin-access/flight-searches') }}">
            		        <i class="ri-circle-fill circle-icon text-info-600 w-auto"></i>
                                <span>Flight Searches</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/groupTicket-bookings') }}">
            		        <i class="ri-circle-fill circle-icon text-success-600 w-auto"></i>
                                <span>Group Bookings</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/group-tickets') }}">
            		        <i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>
                                <span>Group Tickets</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/add-group-tickets') }}">
            		        <i class="ri-circle-fill circle-icon text-warning-main w-auto"></i>
                                <span>Add Group Ticket</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/add-airlines') }}">
            		        <i class="ri-circle-fill circle-icon text-danger-main w-auto"></i>
                                <span>Airlines</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/api-flight-bookings') }}">
            		        <i class="ri-circle-fill circle-icon text-danger-main w-auto"></i>
                                <span>Api ticket bookings</span> 
            		    </a>
                    </li>
                </ul>
            </li>
            
            <li class="dropdown">
                <a href="javascript:void(0)">
                    <iconify-icon icon="mdi:hotel" class="menu-icon"></iconify-icon>
                    <span>Hotels</span>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ url('admin-access/hotel-bookings') }}">
            		        <i class="ri-circle-fill circle-icon text-success-600 w-auto"></i>
                                <span>Hotel Bookings</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/hotels') }}">
            		        <i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>
                                <span>Manage Hotels</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/add-hotel') }}">
            		        <i class="ri-circle-fill circle-icon text-warning-main w-auto"></i>
                                <span>Add Hotel</span> 
            		    </a>
                    </li>
                </ul>
            </li>
            
            <li class="dropdown">
                <a href="javascript:void(0)">
                    <iconify-icon icon="fa-solid:suitcase-rolling" class="menu-icon"></iconify-icon>
                    <span>Tours</span>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ url('admin-access/tour-enquiries') }}">
            		        <i class="ri-circle-fill circle-icon text-info-600 w-auto"></i>
                                <span>Tour Enquiries</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/tour-bookings') }}">
            		        <i class="ri-circle-fill circle-icon text-success-600 w-auto"></i>
                                <span>Tour Bookings</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/tours') }}">
            		        <i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>
                                <span>Manage Tours</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/add-tour') }}">
            		        <i class="ri-circle-fill circle-icon text-warning-main w-auto"></i>
                                <span>Add Tour</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/add-tour-country') }}">
            		        <i class="ri-circle-fill circle-icon text-danger-main w-auto"></i>
                                <span>Tour Countries</span> 
            		    </a>
                    </li>
                    
                </ul>
            </li>
            
            <li class="dropdown">
                <a href="javascript:void(0)">
                  <iconify-icon icon="mdi:currency-usd" class="menu-icon"></iconify-icon>
                  <span>Payments</span> 
                  
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ url('admin-access/payment-logs') }}">
            		        <i class="ri-circle-fill circle-icon text-success-600 w-auto"></i>
                                <span>Payment Logs</span> 
            		    </a>
                    </li>
                    <li>
                        <a href="{{ url('admin-access/manual-payment-settings') }}">
            		        <i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>
                                <span>Manual Payment</span> 
            		    </a>
                    </li>
                </ul>
            </li>
          
          <!--
            <li class="">
                <a href="{{url('admin-access/orders')}}">
                  <iconify-icon icon="hugeicons:invoice-03" class="menu-icon"></iconify-icon>
                  <span>Shop Orders</span> 
                </a>
            </li>
          
            <li class="">
                <a href="{{url('admin-access/cart')}}">
                  <iconify-icon icon="hugeicons:shopping-cart-01" class="menu-icon"></iconify-icon>
                  <span>Cart Items</span> 
                </a>
            </li>
          
            <li class="">
                <a href="{{url('admin-access/reviews')}}">
                  <iconify-icon icon="hugeicons:comment-01" class="menu-icon"></iconify-icon>
                  <span>Reviews</span> 
                </a>
            </li>
            
            <li class="dropdown">
                <a href="javascript:void(0)">
                  <iconify-icon icon="mdi:currency-usd" class="menu-icon"></iconify-icon>
                  <span>Payments</span> 
                  
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ url('admin-access/manual-payment-settings') }}">
            		        <iconify-icon icon="mdi:wallet-outline" class="menu-icon"></iconify-icon>
                                <span>Manual Payment</span> 
            		    </a>
                    </li>
                </ul>
            </li>
            
            <li class="dropdown">
                <a href="{{url('admin-access/visa')}}">
                    <iconify-icon icon="heroicons:document" class="menu-icon"></iconify-icon>
                    <span>Visa</span>
                </a>
                <ul class="sidebar-submenu">
                    
                    <li>
                     <a href="{{ route('password.request') }}">
        		        <iconify-icon icon="mdi:lock-outline" class="menu-icon"></iconify-icon>
                            <span>Reset Password</span> 
        		    </a>
        		    </ul>
            </li>
            
            
            
            -->
            <li class="dropdown">
                <a href="javascript:void(0)">
                  <iconify-icon icon="icon-park-outline:setting-two" class="menu-icon"></iconify-icon>
                  <span>Settings</span> 
                </a>
                
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ url('admin-access/terms-conditions') }}">
        		            <iconify-icon icon="mdi:information-outline" class="menu-icon"></iconify-icon>
                            <span>T&C's</span> 
        		         </a>
                    </li>
                    <li>
                        <a href="{{ route('password.request') }}">
        		            <iconify-icon icon="mdi:lock-outline" class="menu-icon"></iconify-icon>
                            <span>Reset Password</span> 
        		         </a>
                    </li>
                    <li>
                        <a href="javascript:void(0)" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        		            <iconify-icon icon="hugeicons:logout-01" class="menu-icon"></iconify-icon>
                            <span>Logout</span> 
        		        </a>
        		        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                             @csrf
                        </form>
                    </li>
                </ul>
        </div>
    </aside>