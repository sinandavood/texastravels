
<!DOCTYPE html>
<html lang="en">
<head>
<style>
.banner-slider-section {
    position: relative;
    overflow: hidden;
    padding: 40px 0 0px;
}

.banner-tes {
    overflow: visible !important;
    padding-bottom: 60px;
}

.banner-tes .swiper-wrapper {
    align-items: center;
    transition-timing-function: ease-in-out;
}

.banner-tes .swiper-slide {
    transition: all 0.5s ease;
    opacity: 0.4;
    transform: scale(0.75);
    filter: blur(8px);
}

.banner-tes .swiper-slide-active {
    opacity: 1;
    transform: scale(1);
    filter: blur(0);
    z-index: 10;
}

.banner-tes .swiper-slide img {
    width: 100%;
    height: auto;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.5s ease;
}

.banner-tes .swiper-slide-active img {
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

/* Navigation buttons styling */
.banner-tes .swiper-button-next,
.banner-tes .swiper-button-prev {
    color: #fff;
    background: rgba(0, 0, 0, 0.5);
    width: 45px;
    height: 45px;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.banner-tes .swiper-button-next:hover,
.banner-tes .swiper-button-prev:hover {
    background: rgba(0, 0, 0, 0.8);
    transform: scale(1.1);
}

.banner-tes .swiper-button-next::after,
.banner-tes .swiper-button-prev::after {
    font-size: 20px;
}

/* Pagination styling - Only 5 dots */
.banner-tes .swiper-pagination {
    bottom: 10px !important;
    position: absolute !important;
    text-align: center;
    width: 100%;
}

.banner-tes .swiper-pagination-bullet {
    width: 12px;
    height: 12px;
    background: #ccc;
    opacity: 0.5;
    transition: all 0.3s ease;
    margin: 0 8px !important;
    cursor: pointer;
}

.banner-tes .swiper-pagination-bullet-active {
    background: #007bff;
    opacity: 1;
    transform: scale(1.3);
}

/* Mobile specific - Clear visibility */
@media (max-width: 768px) {
    .banner-slider-section {
        padding: 30px 0 70px;
    }

    .banner-tes {
        padding-bottom: 50px;
    }

    .banner-tes .swiper-slide {
        transform: scale(0.85);
        filter: blur(0) !important;
        opacity: 0.7;
    }

    .banner-tes .swiper-slide-active {
        transform: scale(1);
        opacity: 1;
        filter: blur(0);
    }
    
    .banner-tes .swiper-button-next,
    .banner-tes .swiper-button-prev {
        width: 35px;
        height: 35px;
    }

    .banner-tes .swiper-pagination {
        bottom: 5px !important;
    }

    .banner-tes .swiper-pagination-bullet {
        width: 10px;
        height: 10px;
        margin: 0 6px !important;
    }
}

@media (max-width: 480px) {
    .banner-tes .swiper-slide {
        transform: scale(0.9);
        opacity: 0.7;
    }

    .banner-tes .swiper-slide-active {
        transform: scale(1);
        opacity: 1;
    }
}
</style>
</head>

@include('userpanel.head')

<body>
    <div class="page-wrapper">
        @include('home.header')
            <div class="row justify-content-center align-items-center mb-5">
                <div class="tf-container">
                    <div class="app-header">
                        <div class="tf-container">
                            <div class="tf-topbar d-flex justify-content-between align-items-center">
                                <a class="user-info d-flex justify-content-between align-items-center" href="">
                                    <img src="assets/images/default-user.png" alt="image">
                
                                    <div class="content">
                                        <h4 class="white_color">{{ auth()->user()->name }}</h4>
                                        <p class="white_color fw_4">{{ auth()->user()->email }}</p>
                                    </div>
                                </a>
                                
                                <div class="d-flex align-items-center gap-4">
                                    <a href="#" id="btn-popup-up" class="icon-notification1"><span>2</span></a>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                
                
                
                    <div class="card-secton">
                        <div class="tf-container">
                                <div class="tf-balance-box">
                                    <div class="balance">
                                        <div class="row">
                                            <div class="col-6 br-right">
                                                <div class="inner-left">
                                                    <p>Your Invite Id:</p>
                                                    <h3>{{ auth()->user()->user_id }}</h3>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="inner-right">
                                                    <p>Reward</p>
                                                    <h3>
                                                        <ul class="icon-gift-box">
                                                            <li class="path1"></li>
                                                            <li class="path2"></li>
                                                            <li class="path3"></li>
                                                            <li class="path4"></li>
                                                            <li class="path5"></li>
                                                            <li class="path6"></li>
                                                            <li class="path7"></li>
                                                            <li class="path8"></li>
                                                            <li class="path9"></li>
                                                            <li class="path10"></li>
                                                        </ul>
                                                        307
                                                        <span>Point</span>
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row justify-content-center align-items-center">
                                        <div class="col-md-8">
                                            <div class="wallet-footer">
                                                <ul class="d-flex justify-content-between align-items-center">
                                                    <li class="wallet-card-item">
                                                        <a href="/my-bookings" class="fw_6 text-center" id="btn-popup-down">
                                                            <ul class="icon icon-group-transfers">
                                                                <li class="path1"></li>
                                                                <li class="path2"></li>
                                                                <li class="path3"></li>
                                                            </ul>
                                                            My Bookings
                                                        </a>
                                                    </li>
                                                    <li class="wallet-card-item"><a class="fw_6" href="/my-points">
                                                            <ul class="icon icon-topup">
                                                                <li class="path1"></li>
                                                                <li class="path2"></li>
                                                                <li class="path3"></li>
                                                                <li class="path4"></li>
                                                            </ul>
                                                            My Points
                                                        </a></li>
                                                    <li class="wallet-card-item"><a class="fw_6 btn-card-popup" href="edit-profile">
                                                            <ul class="icon icon-group-credit-card">
                                                                <li class="path1"></li>
                                                                <li class="path2"></li>
                                                                <li class="path3"></li>
                                                            </ul>
                                                            My Profile
                                                        </a></li>
                                                   <!-- <li class="wallet-card-item"><a class="fw_6" href="40_qr-code.html">
                                                            <ul class="icon icon-my-qr">
                                                                <li class="path1"></li>
                                                                <li class="path2"></li>
                                                                <li class="path3"></li>
                                                                <li class="path4"></li>
                                                                <li class="path5"></li>
                                                                <li class="path6"></li>
                                                                <li class="path7"></li>
                                                            </ul>
                                                            My Activities
                                                        </a></li>-->
                                                </ul>
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                    
                   <section class="features-tour-area banner-slider-section pt-25 rel z-1">
    <div class="mt-5">
        <div class="tf-container">
            <div class="mt-5">
                <div class="swiper-container banner-tes" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="userpanel/images/banner/TEXAS-Post1.png" alt="Texas Tour 1">
                        </div>
                        <div class="swiper-slide">
                            <img src="userpanel/images/banner/TEXAS-Post2.png" alt="Texas Tour 2">
                        </div>
                        <div class="swiper-slide">
                            <img src="userpanel/images/banner/TEXAS-Post5.png" alt="Texas Tour 5">
                        </div>
                        <div class="swiper-slide">
                            <img src="userpanel/images/banner/TEXAS-Post4.png" alt="Texas Tour 4">
                        </div>
                        <div class="swiper-slide">
                            <img src="userpanel/images/banner/TEXAS-Post6.png" alt="Texas Tour 6">
                        </div>
                    </div>
                    <!-- Add Pagination -->
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </div>
</section>


                    
                    
                    <div class="row justify-content-center align-items-center mt-5">
                        <div class="col-md-12">
                            <div class="mt-5">
                                <div class="tf-container">
                                    <ul class="box-service mt-3">
                                        <li>
                                            <a href="tours">
                                            <div class="icon-box bg_color_1">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M4.12146 3.3103H5.77663V7.03444H4.12146V3.3103Z" fill="#95A5A5"></path>
                                                    <path d="M9.91455 3.3103H11.5697V7.03444H9.91455V3.3103Z" fill="#95A5A5"></path>
                                                    <path d="M6.19052 1.65527V3.72424C6.19052 3.95277 6.00526 4.13803 5.77673 4.13803H4.12156C3.89303 4.13803 3.70776 3.95277 3.70776 3.72424V1.65527H6.19052Z" fill="#35495E"></path>
                                                    <path d="M11.9836 1.65527V3.72424C11.9836 3.95277 11.7984 4.13803 11.5698 4.13803H9.91465C9.68612 4.13803 9.50085 3.95277 9.50085 3.72424V1.65527H11.9836Z" fill="#35495E"></path>
                                                    <path d="M13.2249 1.03448C13.2258 1.30911 13.1171 1.57275 12.9229 1.76695C12.7287 1.96114 12.4651 2.06985 12.1904 2.06897H3.50079C2.92946 2.06897 2.46631 1.60581 2.46631 1.03448C2.46631 0.463154 2.92946 0 3.50079 0H12.1904C12.7618 0 13.2249 0.463154 13.2249 1.03448Z" fill="#3F5C6C"></path>
                                                    <path d="M15.5918 10.3861C15.9974 8.49506 15.2732 8.8261 15.2732 7.78334C15.2732 7.71713 15.2774 7.65506 15.2815 7.59713C15.3224 7.24544 15.2118 6.89295 14.9773 6.62766C14.7428 6.36238 14.4066 6.20935 14.0525 6.20679H1.63874C1.28427 6.2091 0.947475 6.36189 0.712268 6.62709C0.477061 6.89229 0.365593 7.24493 0.405639 7.59713C0.409777 7.65506 0.413915 7.71713 0.413915 7.78334C0.413915 8.56955 0.00012207 8.56955 0.00012207 9.35575C0.00012207 10.142 0.413915 10.142 0.413915 10.9282C0.413915 11.7144 0.00012207 11.7144 0.00012207 12.5006C0.00012207 13.2868 0.413915 13.2868 0.413915 14.073C0.413915 14.8592 0.00012207 14.8592 0.00012207 15.6454C0.00012207 16.4316 0.413915 16.4316 0.413915 17.2178C0.413915 18.004 0.00012207 18.004 0.00012207 18.7902C0.00012207 19.5764 0.413915 19.5764 0.413915 20.3585C0.413915 20.4247 0.409777 20.4826 0.405639 20.5364C0.364867 20.8892 0.47595 21.2427 0.711187 21.5087C0.946424 21.7747 1.28364 21.9282 1.63874 21.9309H4.13805L16.5518 16.5516L15.5918 10.3861Z" fill="#2980BA"></path>
                                                    <path d="M13.6387 11.1723V16.5516H11.9835V11.1723C11.9835 10.7152 12.354 10.3447 12.8111 10.3447C13.2668 10.3481 13.6353 10.7167 13.6387 11.1723Z" fill="#3B97D3"></path>
                                                    <path d="M10.3284 11.1723V16.5516H8.67322V11.1723C8.67322 10.7152 9.04374 10.3447 9.5008 10.3447C9.95646 10.3481 10.325 10.7167 10.3284 11.1723Z" fill="#3B97D3"></path>
                                                    <path d="M7.01809 11.1723V16.5516H5.36292V11.1723C5.36292 10.7152 5.73344 10.3447 6.1905 10.3447C6.64616 10.3481 7.01471 10.7167 7.01809 11.1723Z" fill="#3B97D3"></path>
                                                    <path d="M3.7077 11.1724V19.0344C3.70634 19.4909 3.33661 19.8607 2.88011 19.862C2.42446 19.8587 2.05591 19.4901 2.05253 19.0344V11.2179C2.0441 10.7782 2.36916 10.4031 2.80563 10.3489C3.0367 10.3293 3.26546 10.4071 3.43673 10.5634C3.608 10.7197 3.70622 10.9405 3.7077 11.1724Z" fill="#3B97D3"></path>
                                                    <path d="M11.9819 9.51723C11.7534 9.51723 11.5681 9.33197 11.5681 9.10344V8.27585C11.5681 8.04732 11.7534 7.86206 11.9819 7.86206C12.2104 7.86206 12.3957 8.04732 12.3957 8.27585V9.10344C12.3957 9.33197 12.2104 9.51723 11.9819 9.51723Z" fill="#35495E"></path>
                                                    <path d="M12.8096 8.68965H2.87851C2.64998 8.68965 2.46472 8.50439 2.46472 8.27585C2.46472 8.04732 2.64998 7.86206 2.87851 7.86206H12.8096C13.0381 7.86206 13.2233 8.04732 13.2233 8.27585C13.2233 8.50439 13.0381 8.68965 12.8096 8.68965Z" fill="#95A5A5"></path>
                                                    <path d="M21.9312 10.3448C21.7027 10.3448 21.5174 10.1595 21.5174 9.931V9.10341C21.5174 8.64635 21.1469 8.27583 20.6898 8.27583H18.6209C18.1638 8.27583 17.7933 8.64635 17.7933 9.10341V9.931C17.7933 10.1595 17.608 10.3448 17.3795 10.3448C17.151 10.3448 16.9657 10.1595 16.9657 9.931V9.10341C16.9657 8.18929 17.7067 7.44824 18.6209 7.44824H20.6898C21.604 7.44824 22.345 8.18929 22.345 9.10341V9.931C22.345 10.1595 22.1597 10.3448 21.9312 10.3448Z" fill="#E57E25"></path>
                                                    <path d="M5.37948 24.0001H2.46638C2.00932 24.0001 1.63879 23.6296 1.63879 23.1725V21.9312H4.5519V23.1725C4.55326 23.629 4.92299 23.9988 5.37948 24.0001Z" fill="#3F5C6C"></path>
                                                    <path d="M24.0001 11.1725V15.3105C24.0001 15.9961 23.4443 16.5518 22.7587 16.5518H16.5518C15.8662 16.5518 15.3104 15.9961 15.3104 15.3105V11.1725C15.3113 10.8859 15.4106 10.6084 15.5918 10.3863C15.827 10.0979 16.1796 9.93071 16.5518 9.93115H22.7587C23.4443 9.93115 24.0001 10.4869 24.0001 11.1725Z" fill="#F29C1F"></path>
                                                    <path d="M21.5173 13.2413C21.2888 13.2413 21.1035 13.0561 21.1035 12.8275V11.5862C21.1035 11.3576 21.2888 11.1724 21.5173 11.1724C21.7458 11.1724 21.9311 11.3576 21.9311 11.5862V12.8275C21.9311 13.0561 21.7458 13.2413 21.5173 13.2413Z" fill="#802F34"></path>
                                                    <path d="M22.345 11.9999H16.9657C16.7371 11.9999 16.5519 11.8147 16.5519 11.5862C16.5519 11.3576 16.7371 11.1724 16.9657 11.1724H22.345C22.5735 11.1724 22.7588 11.3576 22.7588 11.5862C22.7588 11.8147 22.5735 11.9999 22.345 11.9999Z" fill="#C03A2B"></path>
                                                    <path d="M23.1725 16.5518H4.96565C4.50915 16.5531 4.13942 16.9228 4.13806 17.3793V23.1724C4.13942 23.6289 4.50915 23.9987 4.96565 24H23.1725C23.629 23.9987 23.9988 23.6289 24.0001 23.1724V17.3793C23.9988 16.9228 23.629 16.5531 23.1725 16.5518Z" fill="#A56A43"></path>
                                                    <path d="M24.0001 20.2759V21.5173C22.6289 21.5173 21.5174 22.6288 21.5174 24H6.62082C6.62082 22.6288 5.50925 21.5173 4.13806 21.5173V20.2759H7.03461V21.1035C7.03461 21.332 7.21987 21.5173 7.44841 21.5173H8.27599C8.50452 21.5173 8.68979 21.332 8.68979 21.1035V20.2759H10.345C10.345 21.19 11.086 21.9311 12.0001 21.9311H16.1381C17.0522 21.9311 17.7932 21.19 17.7932 20.2759H19.4484V21.1035C19.4484 21.332 19.6337 21.5173 19.8622 21.5173H20.6898C20.9183 21.5173 21.1036 21.332 21.1036 21.1035V20.2759H24.0001Z" fill="#805333"></path>
                                                    <path d="M6.62082 16.5518C6.62082 17.9229 5.50925 19.0345 4.13806 19.0345V17.3793C4.13942 16.9228 4.50915 16.5531 4.96565 16.5518H6.62082Z" fill="#F3D55B"></path>
                                                    <path d="M6.62082 24.0001H4.96565C4.50915 23.9987 4.13942 23.629 4.13806 23.1725V21.5173C5.50925 21.5173 6.62082 22.6289 6.62082 24.0001Z" fill="#F3D55B"></path>
                                                    <path d="M24.0001 17.3793V19.0345C22.6289 19.0345 21.5173 17.9229 21.5173 16.5518H23.1725C23.629 16.5531 23.9987 16.9228 24.0001 17.3793Z" fill="#F3D55B"></path>
                                                    <path d="M24.0001 21.5173V23.1725C23.9987 23.629 23.629 23.9987 23.1725 24.0001H21.5173C21.5173 23.3416 21.7789 22.7101 22.2445 22.2445C22.7101 21.7789 23.3416 21.5173 24.0001 21.5173Z" fill="#F3D55B"></path>
                                                    <path d="M17.7932 19.4482V20.2758C17.7932 21.1899 17.0522 21.9309 16.1381 21.9309H12.0001C11.086 21.9309 10.345 21.1899 10.345 20.2758V19.4482C10.345 18.9911 10.7155 18.6206 11.1726 18.6206C11.6296 18.6206 12.0001 18.9911 12.0001 19.4482V20.2758H16.1381V19.4482C16.1381 18.9911 16.5086 18.6206 16.9657 18.6206C17.4227 18.6206 17.7932 18.9911 17.7932 19.4482Z" fill="#F3D55B"></path>
                                                    <path d="M8.27593 19.0344H7.44834C7.21981 19.0344 7.03455 19.2197 7.03455 19.4482V21.1034C7.03455 21.3319 7.21981 21.5172 7.44834 21.5172H8.27593C8.50446 21.5172 8.68972 21.3319 8.68972 21.1034V19.4482C8.68972 19.2197 8.50446 19.0344 8.27593 19.0344Z" fill="#BDC3C7"></path>
                                                    <path d="M20.6897 19.0344H19.8622C19.6336 19.0344 19.4484 19.2197 19.4484 19.4482V21.1034C19.4484 21.3319 19.6336 21.5172 19.8622 21.5172H20.6897C20.9183 21.5172 21.1035 21.3319 21.1035 21.1034V19.4482C21.1035 19.2197 20.9183 19.0344 20.6897 19.0344Z" fill="#BDC3C7"></path>
                                                </svg>
                                            </div>
                                            Tours
                                            </a> 
                                        </li>
                                        <li>
                                            <a href="flight-search">
                                            <div class="icon-box bg_color_2">
                                                <i class="fa fa-plane" aria-hidden="true" style="color:#7bdbce;font-size:20px;"></i>
                                            </div>
                                            Flights  
                                            </a> 
                                        </li>
                                        <li>
                                            <a href="hotels">
                                                <div class="icon-box bg_color_3">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="25px" height="25px" viewBox="0 0 576 512"><path fill="#8252e9" d="M560 64c8.84 0 16-7.16 16-16V16c0-8.84-7.16-16-16-16H16C7.16 0 0 7.16 0 16v32c0 8.84 7.16 16 16 16h15.98v384H16c-8.84 0-16 7.16-16 16v32c0 8.84 7.16 16 16 16h240v-80c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v80h240c8.84 0 16-7.16 16-16v-32c0-8.84-7.16-16-16-16h-16V64zm-304 44.8c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8zm0 96c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8zm-128-96c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8zM179.2 256h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4c0 6.4-6.4 12.8-12.8 12.8M192 384c0-53.02 42.98-96 96-96s96 42.98 96 96zm256-140.8c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8zm0-96c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8z"></path></svg>
                                                   
                                                </div>
                                                Hotels  
                                            </a> 
                                        </li>
                                        <li>
                                            <a href="visa">
                                            <div class="icon-box bg_color_4">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="25px" height="25px" viewBox="0 0 576 512"><path fill="#45b369" d="M528 32H48C21.5 32 0 53.5 0 80v16h576V80c0-26.5-21.5-48-48-48M0 432c0 26.5 21.5 48 48 48h480c26.5 0 48-21.5 48-48V128H0zm352-232c0-4.4 3.6-8 8-8h144c4.4 0 8 3.6 8 8v16c0 4.4-3.6 8-8 8H360c-4.4 0-8-3.6-8-8zm0 64c0-4.4 3.6-8 8-8h144c4.4 0 8 3.6 8 8v16c0 4.4-3.6 8-8 8H360c-4.4 0-8-3.6-8-8zm0 64c0-4.4 3.6-8 8-8h144c4.4 0 8 3.6 8 8v16c0 4.4-3.6 8-8 8H360c-4.4 0-8-3.6-8-8zM176 192c35.3 0 64 28.7 64 64s-28.7 64-64 64s-64-28.7-64-64s28.7-64 64-64M67.1 396.2C75.5 370.5 99.6 352 128 352h8.2c12.3 5.1 25.7 8 39.8 8s27.6-2.9 39.8-8h8.2c28.4 0 52.5 18.5 60.9 44.2c3.2 9.9-5.2 19.8-15.6 19.8H82.7c-10.4 0-18.8-10-15.6-19.8"></path></svg>
                                            </div>
                                            Visa   
                                            </a> 
                                        </li>
                                         
                                    </ul>
                                </div>
                            </div> 
                        </div>
                    </div>
                    
                    
                    
                </div>
            </div>
            
            <!-- Features Tours Area start -->
            <section class="features-tour-area banner-slider-section pt-25 rel z-1">
    <div class="mt-5">
        <div class="tf-container">
            <div class="mt-5">
                <div class="swiper-container banner-tes" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <div class="swiper-wrapper">
                        @forelse($banners ?? [] as $banner)
                            <div class="swiper-slide">
                                <img src="{{ asset('storage/'.$banner->image) }}" alt="{{ $banner->title ?? 'Banner' }}">
                                {{-- Optional overlay:
                                <div class="banner-caption">
                                    <h2>{{ $banner->title }}</h2>
                                    <p>{{ $banner->subtitle }}</p>
                                    @if($banner->button_text)
                                        <a href="{{ $banner->button_link ?? '#' }}" class="theme-btn">{{ $banner->button_text }}</a>
                                    @endif
                                </div>
                                --}}
                            </div>
                        @empty
                            <!-- Fallback slides -->
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/hero/hero-three-bg.jpg') }}" alt="Fallback Banner">
                            </div>
                        @endforelse
                    </div>
                    <!-- Add Pagination -->
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </div>
</section>
            <!-- Features Tours Area end -->
            
            <div class="tf-panel up">
                <div class="panel-box panel-up panel-noti">
                    <div class="header is-fixed">
                        <div class="tf-container">
                            <div class="tf-statusbar d-flex justify-content-center align-items-center">
                                <a href="#" class="clear-panel"> <i class="icon-left"></i> </a>
                                <h3>Notification</h3>
                            </div>
                        </div>
                    </div>
                    <div id="app-wrap" class="style1">
                        <div class="tf-container">
                            <div class="tf-tab mt-3">
                                <div class="swiper-container tes-noti">
                                    <ul class="swiper-wrapper menu-tabs">
                                        <li class="swiper-slide nav-tab active "><a href="#">All Notification</a></li>
                                        <li class=" swiper-slide nav-tab "><a href="#">Remind</a></li>
                                        <li class="swiper-slide nav-tab"><a href="#"> Transaction</a></li>
                                        <li class="swiper-slide nav-tab "><a href="#">Promotion</a></li>
                                    </ul>
                                </div>
                                <div class="content-tab mt-5">
                                    <div class="noti-box">
                                        <div class="noti-list">
                                            <div class="icon-box bg_service-4">
                                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.99995 14.7062C12.0609 14.7062 15.353 11.4141 15.353 7.35309C15.353 3.29209 12.0609 0 7.99995 0C3.93894 0 0.646851 3.29209 0.646851 7.35309C0.646851 11.4141 3.93894 14.7062 7.99995 14.7062Z" fill="#F7B239"/>
                                                    <path d="M7.99997 12.1931C10.673 12.1931 12.8399 10.0261 12.8399 7.35312C12.8399 4.6801 10.673 2.51318 7.99997 2.51318C5.32695 2.51318 3.16003 4.6801 3.16003 7.35312C3.16003 10.0261 5.32695 12.1931 7.99997 12.1931Z" fill="#E09B2D"/>
                                                    <path d="M14.6157 15.1809C14.6307 15.2373 14.638 15.294 14.638 15.3495C14.638 15.637 14.4463 15.8997 14.1558 15.9776C13.8089 16.0706 13.4521 15.8646 13.3591 15.5178L12.2661 11.4386C12.1731 11.0918 12.3791 10.7349 12.726 10.6419C13.0732 10.549 13.4297 10.755 13.5227 11.1022L14.6157 15.1809Z" fill="#F24C8F"/>
                                                    <path d="M2.4596 11.5182L3.01855 11.668L4.49394 6.16149L3.93499 6.01173L2.4596 11.5182Z" fill="#CCCCCC"/>
                                                    <path d="M11.6446 7.71971L12.4469 10.7156L13.0059 10.5659L12.2036 7.57L11.6446 7.71971Z" fill="#CCCCCC"/>
                                                    <path d="M5.26403 2.1712C6.18881 2.41888 6.60972 3.8456 6.20463 5.3572C5.79953 6.86917 4.88478 7.28545 3.96 7.03776C3.03559 6.79007 2.4515 5.97217 2.85659 4.4602C3.26169 2.94823 4.33963 1.92351 5.26403 2.1712Z" fill="#E6E6E6"/>
                                                    <path d="M2.9944 10.642C3.34162 10.7349 3.54727 11.0918 3.45427 11.4386L2.36168 15.5178C2.28374 15.8083 2.02099 16 1.73359 16C1.67802 16 1.6213 15.9927 1.56499 15.9776C1.21777 15.8847 1.01174 15.5278 1.10471 15.181L2.19771 11.1022C2.29068 10.755 2.64755 10.549 2.9944 10.642Z" fill="#F24C8F"/>
                                                    <path d="M13.0658 6.02202L12.141 2.57046C12.1045 2.4344 11.9629 2.35446 11.8268 2.39515C11.6951 2.43455 11.6237 2.57771 11.6592 2.71046L12.3966 5.46168C12.4517 5.66743 12.3296 5.87893 12.1239 5.93408L12.1235 5.93415C11.9177 5.98937 11.7061 5.86721 11.651 5.66143L10.911 2.89987C10.8745 2.76371 10.7327 2.6838 10.5967 2.72458C10.465 2.76405 10.3937 2.90718 10.4293 3.0399L11.1666 5.79137C11.2217 5.99715 11.0996 6.20865 10.8938 6.26383C10.688 6.31896 10.4766 6.19687 10.4214 5.99108L9.68139 3.22937C9.64493 3.09324 9.5033 3.01337 9.36721 3.05405C9.23552 3.09346 9.16408 3.23658 9.19964 3.36933L10.1216 6.81049C10.2269 7.20383 10.479 7.53255 10.8316 7.73615C11.0665 7.87177 11.327 7.94102 11.5912 7.94102C11.7236 7.94102 11.857 7.92358 11.9883 7.8884C12.6534 7.71015 13.1178 7.10524 13.1178 6.4174C13.1178 6.28349 13.1003 6.15027 13.0658 6.02202Z" fill="#E6E6E6"/>
                                                </svg>
                                                    
                                            </div>
                                            <div class="content-right">
                                                <div class="title">
                                                    <h3 class="fw_6">Restaurant</h3>
                                                    <span class="fw_6 on_surface_color">5 Min Ago</span>
                                                </div>
                                                <div class="desc">
                                                    <p class="on_surface_color fw_4">Alipay gives you 20% offcoupon for all bills, applicable for bills paid through Alipay wallet!</p>
                                                    <i class="dot"></i>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <!-- 2 -->
                                    <div class="noti-box">
                                        <div class="noti-list">
                                            <div class="icon-box bg_service-4">
                                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.99995 14.7062C12.0609 14.7062 15.353 11.4141 15.353 7.35309C15.353 3.29209 12.0609 0 7.99995 0C3.93894 0 0.646851 3.29209 0.646851 7.35309C0.646851 11.4141 3.93894 14.7062 7.99995 14.7062Z" fill="#F7B239"/>
                                                    <path d="M7.99997 12.1931C10.673 12.1931 12.8399 10.0261 12.8399 7.35312C12.8399 4.6801 10.673 2.51318 7.99997 2.51318C5.32695 2.51318 3.16003 4.6801 3.16003 7.35312C3.16003 10.0261 5.32695 12.1931 7.99997 12.1931Z" fill="#E09B2D"/>
                                                    <path d="M14.6157 15.1809C14.6307 15.2373 14.638 15.294 14.638 15.3495C14.638 15.637 14.4463 15.8997 14.1558 15.9776C13.8089 16.0706 13.4521 15.8646 13.3591 15.5178L12.2661 11.4386C12.1731 11.0918 12.3791 10.7349 12.726 10.6419C13.0732 10.549 13.4297 10.755 13.5227 11.1022L14.6157 15.1809Z" fill="#F24C8F"/>
                                                    <path d="M2.4596 11.5182L3.01855 11.668L4.49394 6.16149L3.93499 6.01173L2.4596 11.5182Z" fill="#CCCCCC"/>
                                                    <path d="M11.6446 7.71971L12.4469 10.7156L13.0059 10.5659L12.2036 7.57L11.6446 7.71971Z" fill="#CCCCCC"/>
                                                    <path d="M5.26403 2.1712C6.18881 2.41888 6.60972 3.8456 6.20463 5.3572C5.79953 6.86917 4.88478 7.28545 3.96 7.03776C3.03559 6.79007 2.4515 5.97217 2.85659 4.4602C3.26169 2.94823 4.33963 1.92351 5.26403 2.1712Z" fill="#E6E6E6"/>
                                                    <path d="M2.9944 10.642C3.34162 10.7349 3.54727 11.0918 3.45427 11.4386L2.36168 15.5178C2.28374 15.8083 2.02099 16 1.73359 16C1.67802 16 1.6213 15.9927 1.56499 15.9776C1.21777 15.8847 1.01174 15.5278 1.10471 15.181L2.19771 11.1022C2.29068 10.755 2.64755 10.549 2.9944 10.642Z" fill="#F24C8F"/>
                                                    <path d="M13.0658 6.02202L12.141 2.57046C12.1045 2.4344 11.9629 2.35446 11.8268 2.39515C11.6951 2.43455 11.6237 2.57771 11.6592 2.71046L12.3966 5.46168C12.4517 5.66743 12.3296 5.87893 12.1239 5.93408L12.1235 5.93415C11.9177 5.98937 11.7061 5.86721 11.651 5.66143L10.911 2.89987C10.8745 2.76371 10.7327 2.6838 10.5967 2.72458C10.465 2.76405 10.3937 2.90718 10.4293 3.0399L11.1666 5.79137C11.2217 5.99715 11.0996 6.20865 10.8938 6.26383C10.688 6.31896 10.4766 6.19687 10.4214 5.99108L9.68139 3.22937C9.64493 3.09324 9.5033 3.01337 9.36721 3.05405C9.23552 3.09346 9.16408 3.23658 9.19964 3.36933L10.1216 6.81049C10.2269 7.20383 10.479 7.53255 10.8316 7.73615C11.0665 7.87177 11.327 7.94102 11.5912 7.94102C11.7236 7.94102 11.857 7.92358 11.9883 7.8884C12.6534 7.71015 13.1178 7.10524 13.1178 6.4174C13.1178 6.28349 13.1003 6.15027 13.0658 6.02202Z" fill="#E6E6E6"/>
                                                </svg>
                                                    
                                            </div>
                                            <div class="content-right">
                                                <div class="title">
                                                    <h3 class="fw_6">Restaurant</h3>
                                                    <span class="fw_6 on_surface_color">5 Min Ago</span>
                                                </div>
                                                <div class="desc">
                                                    <p class="on_surface_color fw_4">Alipay gives you 20% offcoupon for all bills, applicable for bills paid through Alipay wallet!</p>
                                                    <i class="dot"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- 3 -->
                                    <div class="noti-box">
                                        <div class="noti-list">
                                            <div class="icon-box bg_service-4">
                                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.99995 14.7062C12.0609 14.7062 15.353 11.4141 15.353 7.35309C15.353 3.29209 12.0609 0 7.99995 0C3.93894 0 0.646851 3.29209 0.646851 7.35309C0.646851 11.4141 3.93894 14.7062 7.99995 14.7062Z" fill="#F7B239"/>
                                                    <path d="M7.99997 12.1931C10.673 12.1931 12.8399 10.0261 12.8399 7.35312C12.8399 4.6801 10.673 2.51318 7.99997 2.51318C5.32695 2.51318 3.16003 4.6801 3.16003 7.35312C3.16003 10.0261 5.32695 12.1931 7.99997 12.1931Z" fill="#E09B2D"/>
                                                    <path d="M14.6157 15.1809C14.6307 15.2373 14.638 15.294 14.638 15.3495C14.638 15.637 14.4463 15.8997 14.1558 15.9776C13.8089 16.0706 13.4521 15.8646 13.3591 15.5178L12.2661 11.4386C12.1731 11.0918 12.3791 10.7349 12.726 10.6419C13.0732 10.549 13.4297 10.755 13.5227 11.1022L14.6157 15.1809Z" fill="#F24C8F"/>
                                                    <path d="M2.4596 11.5182L3.01855 11.668L4.49394 6.16149L3.93499 6.01173L2.4596 11.5182Z" fill="#CCCCCC"/>
                                                    <path d="M11.6446 7.71971L12.4469 10.7156L13.0059 10.5659L12.2036 7.57L11.6446 7.71971Z" fill="#CCCCCC"/>
                                                    <path d="M5.26403 2.1712C6.18881 2.41888 6.60972 3.8456 6.20463 5.3572C5.79953 6.86917 4.88478 7.28545 3.96 7.03776C3.03559 6.79007 2.4515 5.97217 2.85659 4.4602C3.26169 2.94823 4.33963 1.92351 5.26403 2.1712Z" fill="#E6E6E6"/>
                                                    <path d="M2.9944 10.642C3.34162 10.7349 3.54727 11.0918 3.45427 11.4386L2.36168 15.5178C2.28374 15.8083 2.02099 16 1.73359 16C1.67802 16 1.6213 15.9927 1.56499 15.9776C1.21777 15.8847 1.01174 15.5278 1.10471 15.181L2.19771 11.1022C2.29068 10.755 2.64755 10.549 2.9944 10.642Z" fill="#F24C8F"/>
                                                    <path d="M13.0658 6.02202L12.141 2.57046C12.1045 2.4344 11.9629 2.35446 11.8268 2.39515C11.6951 2.43455 11.6237 2.57771 11.6592 2.71046L12.3966 5.46168C12.4517 5.66743 12.3296 5.87893 12.1239 5.93408L12.1235 5.93415C11.9177 5.98937 11.7061 5.86721 11.651 5.66143L10.911 2.89987C10.8745 2.76371 10.7327 2.6838 10.5967 2.72458C10.465 2.76405 10.3937 2.90718 10.4293 3.0399L11.1666 5.79137C11.2217 5.99715 11.0996 6.20865 10.8938 6.26383C10.688 6.31896 10.4766 6.19687 10.4214 5.99108L9.68139 3.22937C9.64493 3.09324 9.5033 3.01337 9.36721 3.05405C9.23552 3.09346 9.16408 3.23658 9.19964 3.36933L10.1216 6.81049C10.2269 7.20383 10.479 7.53255 10.8316 7.73615C11.0665 7.87177 11.327 7.94102 11.5912 7.94102C11.7236 7.94102 11.857 7.92358 11.9883 7.8884C12.6534 7.71015 13.1178 7.10524 13.1178 6.4174C13.1178 6.28349 13.1003 6.15027 13.0658 6.02202Z" fill="#E6E6E6"/>
                                                </svg>
                                                    
                                            </div>
                                            <div class="content-right">
                                                <div class="title">
                                                    <h3 class="fw_6">Restaurant</h3>
                                                    <span class="fw_6 on_surface_color">5 Min Ago</span>
                                                </div>
                                                <div class="desc">
                                                    <p class="on_surface_color fw_4">Alipay gives you 20% offcoupon for all bills, applicable for bills paid through Alipay wallet!</p>
                                                    <i class="dot"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- 4 -->
                                    <div class="noti-box">
                                        <div class="noti-list">
                                            <div class="icon-box bg_service-4">
                                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.99995 14.7062C12.0609 14.7062 15.353 11.4141 15.353 7.35309C15.353 3.29209 12.0609 0 7.99995 0C3.93894 0 0.646851 3.29209 0.646851 7.35309C0.646851 11.4141 3.93894 14.7062 7.99995 14.7062Z" fill="#F7B239"/>
                                                    <path d="M7.99997 12.1931C10.673 12.1931 12.8399 10.0261 12.8399 7.35312C12.8399 4.6801 10.673 2.51318 7.99997 2.51318C5.32695 2.51318 3.16003 4.6801 3.16003 7.35312C3.16003 10.0261 5.32695 12.1931 7.99997 12.1931Z" fill="#E09B2D"/>
                                                    <path d="M14.6157 15.1809C14.6307 15.2373 14.638 15.294 14.638 15.3495C14.638 15.637 14.4463 15.8997 14.1558 15.9776C13.8089 16.0706 13.4521 15.8646 13.3591 15.5178L12.2661 11.4386C12.1731 11.0918 12.3791 10.7349 12.726 10.6419C13.0732 10.549 13.4297 10.755 13.5227 11.1022L14.6157 15.1809Z" fill="#F24C8F"/>
                                                    <path d="M2.4596 11.5182L3.01855 11.668L4.49394 6.16149L3.93499 6.01173L2.4596 11.5182Z" fill="#CCCCCC"/>
                                                    <path d="M11.6446 7.71971L12.4469 10.7156L13.0059 10.5659L12.2036 7.57L11.6446 7.71971Z" fill="#CCCCCC"/>
                                                    <path d="M5.26403 2.1712C6.18881 2.41888 6.60972 3.8456 6.20463 5.3572C5.79953 6.86917 4.88478 7.28545 3.96 7.03776C3.03559 6.79007 2.4515 5.97217 2.85659 4.4602C3.26169 2.94823 4.33963 1.92351 5.26403 2.1712Z" fill="#E6E6E6"/>
                                                    <path d="M2.9944 10.642C3.34162 10.7349 3.54727 11.0918 3.45427 11.4386L2.36168 15.5178C2.28374 15.8083 2.02099 16 1.73359 16C1.67802 16 1.6213 15.9927 1.56499 15.9776C1.21777 15.8847 1.01174 15.5278 1.10471 15.181L2.19771 11.1022C2.29068 10.755 2.64755 10.549 2.9944 10.642Z" fill="#F24C8F"/>
                                                    <path d="M13.0658 6.02202L12.141 2.57046C12.1045 2.4344 11.9629 2.35446 11.8268 2.39515C11.6951 2.43455 11.6237 2.57771 11.6592 2.71046L12.3966 5.46168C12.4517 5.66743 12.3296 5.87893 12.1239 5.93408L12.1235 5.93415C11.9177 5.98937 11.7061 5.86721 11.651 5.66143L10.911 2.89987C10.8745 2.76371 10.7327 2.6838 10.5967 2.72458C10.465 2.76405 10.3937 2.90718 10.4293 3.0399L11.1666 5.79137C11.2217 5.99715 11.0996 6.20865 10.8938 6.26383C10.688 6.31896 10.4766 6.19687 10.4214 5.99108L9.68139 3.22937C9.64493 3.09324 9.5033 3.01337 9.36721 3.05405C9.23552 3.09346 9.16408 3.23658 9.19964 3.36933L10.1216 6.81049C10.2269 7.20383 10.479 7.53255 10.8316 7.73615C11.0665 7.87177 11.327 7.94102 11.5912 7.94102C11.7236 7.94102 11.857 7.92358 11.9883 7.8884C12.6534 7.71015 13.1178 7.10524 13.1178 6.4174C13.1178 6.28349 13.1003 6.15027 13.0658 6.02202Z" fill="#E6E6E6"/>
                                                </svg>
                                                    
                                            </div>
                                            <div class="content-right">
                                                <div class="title">
                                                    <h3 class="fw_6">Restaurant</h3>
                                                    <span class="fw_6 on_surface_color">5 Min Ago</span>
                                                </div>
                                                <div class="desc">
                                                    <p class="on_surface_color fw_4">Alipay gives you 20% offcoupon for all bills, applicable for bills paid through Alipay wallet!</p>
                                                    <i class="dot"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                
                                </div>
                            </div>
                        </div>
                    </div>
                

                
                </div>
                
            </div>
            
        @include('home.footer') 
        
    </div>
    
    @include('userpanel.scripts')
<!-- ensure Swiper script included before this code -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const wrapperSelector = '.banner-tes .swiper-wrapper';
    const realSlidesSelector = '.banner-tes .swiper-wrapper .swiper-slide';
    const paginationSelector = '.banner-tes .swiper-pagination';

    // count slides present in DOM (before Swiper duplicates anything)
    const initialSlidesCount = document.querySelectorAll(realSlidesSelector).length || 1;

    // initialize Swiper with loopedSlides equal to slides count
    const bannerSwiper = new Swiper('.banner-tes', {
        effect: 'coverflow',
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: 'auto',
        loop: true,
        loopedSlides: initialSlidesCount, // important for looping behavior
        speed: 700,
        coverflowEffect: {
            rotate: 0,
            stretch: 0,
            depth: 200,
            modifier: 1,
            slideShadows: false,
        },
        autoplay: {
            delay: 2000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        touchEventsTarget: 'container',
        simulateTouch: true,
        allowTouchMove: true,
        touchRatio: 1,
        touchAngle: 45,
        resistance: true,
        resistanceRatio: 0.85,
        freeMode: false,
        freeModeSticky: false,
        slideToClickedSlide: true,
        pagination: {
            el: paginationSelector,
            clickable: false,
            renderBullet: function () { return ''; }, // we'll render custom bullets
        },
        on: {
            init: function() {
                // small timeout to ensure DOM updated by Swiper
                setTimeout(() => {
                    createCustomBullets(this);
                    updateActiveBullet(this);
                }, 50);
            },
            slideChange: function () {
                updateActiveBullet(this);
            },
            slideChangeTransitionEnd: function() {
                updateActiveBullet(this);
            },
            touchEnd: function() {
                this.update();
            },
        },
        breakpoints: {
            320: { slidesPerView: 1, spaceBetween: 20 },
            640: { slidesPerView: 1.5, spaceBetween: 30 },
            768: { slidesPerView: 2, spaceBetween: 40 },
            1024:{ slidesPerView: 2.5, spaceBetween: 50 },
            1280:{ slidesPerView: 3, spaceBetween: 60 }
        }
    });

    // Create bullets equal to number of *real* slides (ignores duplicate slides Swiper adds for loop)
    function createCustomBullets(swiper) {
        const paginationEl = document.querySelector(paginationSelector);
        if (!paginationEl) return;

        // compute real slide count: slides not having 'swiper-slide-duplicate' class
        const realSlides = document.querySelectorAll('.banner-tes .swiper-wrapper .swiper-slide:not(.swiper-slide-duplicate)');
        const slidesCount = realSlides.length || 1;

        paginationEl.innerHTML = ''; // clear

        for (let i = 0; i < slidesCount; i++) {
            const bullet = document.createElement('span');
            bullet.className = 'swiper-pagination-bullet';
            bullet.setAttribute('data-index', i);

            // click navigates to the looped slide that corresponds to that index
            bullet.addEventListener('click', function() {
                const idx = parseInt(this.getAttribute('data-index'), 10);
                swiper.slideToLoop(idx); // slideToLoop handles loop offsets
            });

            paginationEl.appendChild(bullet);
        }
    }

    // update active bullet to match current realIndex (0..N-1)
    function updateActiveBullet(swiper) {
        const bullets = document.querySelectorAll(paginationSelector + ' .swiper-pagination-bullet');
        if (!bullets.length) return;

        // swiper.realIndex is already the real slide index when using loop:true
        const realIndex = swiper.realIndex % bullets.length;

        bullets.forEach((bullet, idx) => {
            bullet.classList.toggle('swiper-pagination-bullet-active', idx === realIndex);
        });
    }

    // Pause autoplay on mouseenter / resume on leave
    const swiperContainer = document.querySelector('.banner-tes');
    if (swiperContainer) {
        swiperContainer.addEventListener('mouseenter', () => bannerSwiper.autoplay.stop());
        swiperContainer.addEventListener('mouseleave', () => bannerSwiper.autoplay.start());
    }
});
</script>


</body>
</html>
