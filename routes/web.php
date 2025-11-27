<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::get('/new-user', [App\Http\Controllers\HomeController::class, 'newUser']);

Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);
Route::get('/about', [App\Http\Controllers\HomeController::class, 'about']);
Route::get('/contact', [App\Http\Controllers\HomeController::class, 'contact']);
Route::post('/post-message', [App\Http\Controllers\HomeController::class, 'postMessage']);
Route::get('/faqs', [App\Http\Controllers\HomeController::class, 'faqs']);
Route::get('/privacy', [App\Http\Controllers\HomeController::class, 'privacy']);
Route::get('/terms-conditions', [App\Http\Controllers\HomeController::class, 'terms']);
Route::get('/disclaimer', [App\Http\Controllers\HomeController::class, 'disclaimer']);
Route::get('/refund', [App\Http\Controllers\HomeController::class, 'refund']);

Route::group(['middleware' => ['auth','prevent-back-history']], function () {
    Route::get('/my-profile', [App\Http\Controllers\UserController::class, 'myProfile']); 
    Route::get('/my-points', [App\Http\Controllers\UserController::class, 'myPoints']);
    Route::get('/my-bookings', [App\Http\Controllers\UserController::class, 'mybookings']);
    Route::get('/edit-profile', [App\Http\Controllers\UserController::class, 'editprofile']);
    Route::get('/my-visa-application/{id}', [App\Http\Controllers\UserController::class, 'myVisaApplication']);
    Route::get('/my-group-flight-booking/{id}', [App\Http\Controllers\UserController::class, 'myGroupFlightBooking']);
    Route::get('/my-hotel-booking/{id}', [App\Http\Controllers\UserController::class, 'myHotelBooking']);
    Route::get('/my-tour-booking/{id}', [App\Http\Controllers\UserController::class, 'myTourBooking']); 

    Route::get('/download-user-visa/{id}', [App\Http\Controllers\UserController::class, 'downloadVisa'])->name('download.user_visa'); 
    Route::get('/download-user-visa-rejection/{id}', [App\Http\Controllers\UserController::class, 'downloadVisaRejection'])->name('download.user_visa_rejection'); 
    Route::get('/download-user-gt/{id}', [App\Http\Controllers\UserController::class, 'downloadGT'])->name('download.user_flight_gt'); 
    Route::get('/download-user-gt-rejection/{id}', [App\Http\Controllers\UserController::class, 'downloadGTRejection'])->name('download.user_gt_rejection'); 
    Route::get('/download-user-hotel-ticket/{id}', [App\Http\Controllers\UserController::class, 'downloadHotelTicket'])->name('download.user_hotel_ticket'); 
    Route::get('/download-user-hotel-rejection/{id}', [App\Http\Controllers\UserController::class, 'downloadHotelRejection'])->name('download.user_hotel_rejection'); 
    Route::get('/download-user-tour-ticket/{id}', [App\Http\Controllers\UserController::class, 'downloadTourTicket'])->name('download.user_tour_ticket'); 
    Route::get('/download-user-tour-rejection/{id}', [App\Http\Controllers\UserController::class, 'downloadTourRejection'])->name('download.user_tour_rejection'); 
    
});



Route::get('/visa', [App\Http\Controllers\HomeController::class, 'visa']);
Route::get('/visa-select/{country_id}', [App\Http\Controllers\HomeController::class, 'visaSelect']);
Route::get('/visa-details/{visa_id}', [App\Http\Controllers\HomeController::class, 'visaDetails']);
Route::get('/services', [App\Http\Controllers\HomeController::class, 'services']);
Route::get('/service-detail/{service_id}', [App\Http\Controllers\HomeController::class, 'serviceDetails']);
Route::get('/tours', [App\Http\Controllers\HomeController::class, 'tours']);
Route::get('/tour-details/{tour_id}', [App\Http\Controllers\HomeController::class, 'tourDetails']);
Route::get('/tour-gallery/{tour_id}', [App\Http\Controllers\HomeController::class, 'tourGallery']);
Route::get('/flights', [App\Http\Controllers\HomeController::class, 'flights']);
Route::get('/book-group-flight', [App\Http\Controllers\HomeController::class, 'flights']);
Route::get('/hotels', [App\Http\Controllers\HomeController::class, 'hotels']);


Route::get('/visa-apply/{visa_pack_id}', [App\Http\Controllers\BookingController::class, 'visaApply']);
Route::post('/book-group-flight', [App\Http\Controllers\BookingController::class, 'bookGroupFlight']);
Route::post('/flight-booking', [App\Http\Controllers\BookingController::class, 'flightBooking']);
Route::post('/visa-application-submit', [App\Http\Controllers\BookingController::class, 'visaApplicationSubmit']);
Route::get('/visa-manual-payment', [App\Http\Controllers\BookingController::class, 'visaManualPayment']);
Route::post('/post-manual-visa-application', [App\Http\Controllers\BookingController::class, 'postVisaManualPayment']);
Route::get('/visa-application-success/{application_id}', [App\Http\Controllers\BookingController::class, 'visaApplicationSuccess']);
Route::get('/flight-manual-payment', [App\Http\Controllers\BookingController::class, 'flightManualPayment']);
Route::post('/post-manual-flight-booking', [App\Http\Controllers\BookingController::class, 'postFlightManualPayment']);
Route::get('/flight-booking-success/{booking_id}', [App\Http\Controllers\BookingController::class, 'flightBookingSuccess']);
Route::get('/flight-search', [App\Http\Controllers\BookingController::class, 'flightSearch']);
Route::post('/post_flight_search', [App\Http\Controllers\BookingController::class, 'postFlightSearch']);
Route::get('/customize-tour/{tour_id}', [App\Http\Controllers\BookingController::class, 'customizeTour']);
Route::post('/customize-tour-package', [App\Http\Controllers\BookingController::class, 'customizeTourPacakage']);
Route::post('/book-tour', [App\Http\Controllers\BookingController::class, 'bookTour']);
Route::post('/tour-booking', [App\Http\Controllers\BookingController::class, 'tourBooking']);
Route::get('/tour-manual-payment', [App\Http\Controllers\BookingController::class, 'tourManualPayment']);
Route::post('/post-manual-tour-booking', [App\Http\Controllers\BookingController::class, 'postTourManualPayment']);
Route::get('/tour-booking-success/{booking_id}', [App\Http\Controllers\BookingController::class, 'tourBookingSuccess']);
Route::post('/book-hotel', [App\Http\Controllers\BookingController::class, 'bookHotel']);
Route::post('/hotel-booking', [App\Http\Controllers\BookingController::class, 'hotelBooking']);
Route::get('/hotel-manual-payment', [App\Http\Controllers\BookingController::class, 'hotelManualPayment']);
Route::post('/post-manual-hotel-booking', [App\Http\Controllers\BookingController::class, 'postHotelManualPayment']);
Route::get('/hotel-booking-success/{booking_id}', [App\Http\Controllers\BookingController::class, 'hotelBookingSuccess']);
    
use App\Http\Controllers\FlightController;

Route::controller(FlightController::class)->group(function () {
    Route::post('flight-search', 'flightSearch')->name('flight.search');
    Route::post('flight/revalidate', 'flightReValidate')->name('flight.reValidate');
    Route::get('book-flight', 'showBookingPage')->name('flight.showBooking');
    Route::post('flight/book', 'bookFlight')->name('flight.book');
    Route::get('flight/fare-rule', 'flightFareRule')->name('flight.fareRule');
    
});

Route::get('/agent/dashboard', [App\Http\Controllers\HomeController::class, 'agentdashboard']);

use App\Http\Controllers\AdminController;

Route::prefix('admin-access')->group(function(){
    Route::get('/banners', [AdminController::class,'banners'])->name('admin.banners');
    Route::get('/add-banner', [AdminController::class,'addBanner'])->name('admin.addBanner');
    Route::post('/post-banner', [AdminController::class,'postBanner'])->name('admin.postBanner');
    Route::get('/edit-banner/{id}', [AdminController::class,'editBanner'])->name('admin.editBanner');
    Route::post('/update-banner', [AdminController::class,'updateBanner'])->name('admin.updateBanner');
    Route::get('/delete-banner/{id}', [AdminController::class,'deleteBanner'])->name('admin.deleteBanner');
    Route::post('/activate-banner', [AdminController::class,'activateBanner'])->name('admin.activateBanner');
    Route::post('/inactivate-banner', [AdminController::class,'inactivateBanner'])->name('admin.inactivateBanner');
    Route::post('/reorder-banners', [AdminController::class,'reorderBanners'])->name('admin.reorderBanners');
});



Route::group(['middleware' => ['auth','prevent-back-history']], function () {
    Route::get('/admin-access', [App\Http\Controllers\AdminController::class, 'index']);
    Route::get('/admin-access/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard']);
    Route::get('/admin-access/users', [App\Http\Controllers\AdminController::class, 'users']);
    Route::get('/user-detail/{user_id}', [App\Http\Controllers\AdminController::class, 'userDetail']);
    Route::get('/admin-access/leads', [App\Http\Controllers\AdminController::class, 'leads']);
    Route::get('/admin-access/services', [App\Http\Controllers\AdminController::class, 'services']);
    Route::get('/admin-access/add-service', [App\Http\Controllers\AdminController::class, 'addService']);
    Route::get('/delete-service/{service_id}', [App\Http\Controllers\AdminController::class, 'deleteService']);
    Route::get('/admin-access/visa', [App\Http\Controllers\AdminController::class, 'visa']);
    Route::get('/manage-visa-country/{id}', [App\Http\Controllers\AdminController::class, 'manageVisa']);
    Route::get('/manage-visa-type/{id}', [App\Http\Controllers\AdminController::class, 'manageVisaType']);
    Route::post('/post-new-service', [App\Http\Controllers\AdminController::class, 'postService']);
    Route::get('/edit-service/{service_id}', [App\Http\Controllers\AdminController::class, 'editService']);
    Route::post('/activate-service', [App\Http\Controllers\AdminController::class, 'activateService']);
    Route::post('/inactivate-service', [App\Http\Controllers\AdminController::class, 'inactivateService']);
    Route::post('/activate-visa-country', [App\Http\Controllers\AdminController::class, 'activateVisaCountry']);
    Route::post('/inactivate-visa-country', [App\Http\Controllers\AdminController::class, 'inactivateVisaCountry']);
    Route::post('/activate-visa-type', [App\Http\Controllers\AdminController::class, 'activateVisaType']);
    Route::post('/inactivate-visa-type', [App\Http\Controllers\AdminController::class, 'inactivateVisaType']);
    Route::post('/activate-visa-pack', [App\Http\Controllers\AdminController::class, 'activateVisaPack']);
    Route::post('/inactivate-visa-pack', [App\Http\Controllers\AdminController::class, 'inactivateVisaPack']);
    Route::post('/update-service', [App\Http\Controllers\AdminController::class, 'updateService']);
    Route::get('/edit-visa-country/{id}', [App\Http\Controllers\AdminController::class, 'editVisaCountry']);
    Route::get('/admin-access/add-visa-country', [App\Http\Controllers\AdminController::class, 'addVisaCountry']);
    Route::get('/admin-access/select-country', [App\Http\Controllers\AdminController::class, 'selectCountry']);
    Route::get('/add-visa-type/{id}', [App\Http\Controllers\AdminController::class, 'addVisaType']);
    Route::get('/edit-visa-type/{id}', [App\Http\Controllers\AdminController::class, 'editVisaType']);
    Route::get('/add-visa-pack/{id}', [App\Http\Controllers\AdminController::class, 'addVisaPack']);
    Route::post('/post-new-country', [App\Http\Controllers\AdminController::class, 'postNewCountry']);
    Route::post('/update-country', [App\Http\Controllers\AdminController::class, 'updateCountry']);
    Route::post('/post-new-visatype', [App\Http\Controllers\AdminController::class, 'postVisaType']);
    Route::post('/update-visa-type', [App\Http\Controllers\AdminController::class, 'updateVisaType']);
    Route::post('/post-new-visapack', [App\Http\Controllers\AdminController::class, 'postVisaPack']);
    Route::get('/edit-visa-pack/{id}', [App\Http\Controllers\AdminController::class, 'editVisaPack']);
    Route::post('/update-visapack', [App\Http\Controllers\AdminController::class, 'updateVisaPack']);
    Route::get('/admin-access/tours', [App\Http\Controllers\AdminController::class, 'tours']);
    Route::get('/admin-access/add-tour-country', [App\Http\Controllers\AdminController::class, 'addTourCountry']);
    Route::post('/post-new-tour-country', [App\Http\Controllers\AdminController::class, 'postTourCountry']);
    Route::get('/admin-access/add-tour', [App\Http\Controllers\AdminController::class, 'addTour']);
    Route::post('/post-new-tour', [App\Http\Controllers\AdminController::class, 'postTour']);
    Route::post('/activate-tour', [App\Http\Controllers\AdminController::class, 'activateTour']);
    Route::post('/inactivate-tour', [App\Http\Controllers\AdminController::class, 'inactivateTour']);
    Route::get('/edit-tour/{tour_id}',[App\Http\Controllers\AdminController::class, 'editTour']);
    Route::post('/update-tour', [App\Http\Controllers\AdminController::class, 'updateTour']);
    Route::get('/manage-day-activities/{tour_id}',[App\Http\Controllers\AdminController::class, 'manageDayActivities']);
    Route::post('/update-day-activity', [App\Http\Controllers\AdminController::class, 'updateDayActivity']);
    Route::post('/remove-last-tour-day', [App\Http\Controllers\AdminController::class, 'deleteLastTourDay']);
    Route::post('/add-new-day', [App\Http\Controllers\AdminController::class, 'addNewDay']);
    Route::get('/edit-tour-country/{country_id}',[App\Http\Controllers\AdminController::class,'editTourCountry']);
    Route::post('/update-tour-country', [App\Http\Controllers\AdminController::class, 'updateTourCountry']);
    Route::get('/tour-images/{tour_id}',[App\Http\Controllers\AdminController::class, 'tourImages']);
    Route::post('/add-tour-image', [App\Http\Controllers\AdminController::class, 'addTourImage']);
    Route::post('/delete-tour-image', [App\Http\Controllers\AdminController::class, 'deleteTourImage']);
    Route::get('/delete-message/{msg_id}', [App\Http\Controllers\AdminController::class, 'deleteMessage']);
    Route::get('/admin-access/add-group-tickets', [App\Http\Controllers\AdminController::class, 'addGrouptickets']);
    Route::get('/admin-access/add-airlines', [App\Http\Controllers\AdminController::class, 'addAirlines']);
    Route::post('/post-new-airline', [App\Http\Controllers\AdminController::class, 'postNewAirline']);
    Route::post('/post-new-group-ticket', [App\Http\Controllers\AdminController::class, 'postNewGroupTicket']);
    Route::get('/admin-access/group-tickets', [App\Http\Controllers\AdminController::class, 'Grouptickets']);
    Route::post('/inactivate-groupticket', [App\Http\Controllers\AdminController::class, 'inactivateGroupTicket']);
    Route::post('/activate-groupticket', [App\Http\Controllers\AdminController::class, 'activateGroupTicket']);
    Route::get('/edit-group-ticket/{tkt_id}',[App\Http\Controllers\AdminController::class,'editGroupTicket']);
    Route::post('/update-group-ticket', [App\Http\Controllers\AdminController::class, 'updateGroupTicket']);
    Route::get('/edit-airline/{airline_id}',[App\Http\Controllers\AdminController::class,'editAirline']);
    Route::post('/update-airline', [App\Http\Controllers\AdminController::class, 'updateAirline']);
    Route::get('/admin-access/payment-logs', [App\Http\Controllers\AdminController::class, 'paymentLogs']);
    Route::get('/admin-access/visa-applications', [App\Http\Controllers\AdminController::class, 'visaApplications']);
    Route::get('/manage-visa-application/{application_id}', [App\Http\Controllers\AdminController::class, 'ManageVisaApplication']);
    // Route::get('/manual-payment-verification/{application_id}', [App\Http\Controllers\AdminController::class, 'ManualPaymentVerification']);
    Route::post('/verify-visa-payment', [App\Http\Controllers\AdminController::class, 'verifyVisaPayment']);
    Route::post('/ignore-visa-payment', [App\Http\Controllers\AdminController::class, 'ignoreVisaPayment']);
    Route::get('/admin-access/groupTicket-bookings', [App\Http\Controllers\AdminController::class, 'gtBookings']);
    Route::get('/manage-group-ticket-booking/{booking_id}', [App\Http\Controllers\AdminController::class, 'ManageGroupTicketBooking']);
    Route::post('/verify-gt-payment', [App\Http\Controllers\AdminController::class, 'verifyGtPayment']);
    Route::post('/ignore-gt-payment', [App\Http\Controllers\AdminController::class, 'ignoreGtPayment']);
    Route::get('admin-access/flight-searches', [App\Http\Controllers\AdminController::class, 'flightSearches']);
    Route::get('delete-flight-search/{search_id}', [App\Http\Controllers\AdminController::class, 'deleteFlightSearch']);
    Route::get('admin-access/tour-enquiries', [App\Http\Controllers\AdminController::class, 'tourEnquiries']);
    Route::get('delete-tour-enquiry/{enq_id}', [App\Http\Controllers\AdminController::class, 'deleteTourEnquiry']);
    Route::get('/admin-access/tour-bookings', [App\Http\Controllers\AdminController::class, 'tourBookings']);
    Route::get('/manage-tour-booking/{booking_id}', [App\Http\Controllers\AdminController::class, 'ManageTourBooking']);
    Route::post('/verify-tour-payment', [App\Http\Controllers\AdminController::class, 'verifyTourPayment']);
    Route::post('/ignore-tour-payment', [App\Http\Controllers\AdminController::class, 'ignoreTourPayment']);
    Route::get('/admin-access/add-hotel', [App\Http\Controllers\AdminController::class, 'addHotel']);
    Route::post('/post-new-hotel', [App\Http\Controllers\AdminController::class, 'postHotel']);
    Route::get('/admin-access/hotels', [App\Http\Controllers\AdminController::class, 'manageHotels']);
    Route::get('/edit-hotel/{hotel_id}', [App\Http\Controllers\AdminController::class, 'editHotels']);
    Route::post('/update-hotel', [App\Http\Controllers\AdminController::class, 'updateHotel']);
    Route::post('/activate-hotel', [App\Http\Controllers\AdminController::class, 'activateHotel']);
    Route::post('/inactivate-hotel', [App\Http\Controllers\AdminController::class, 'inactivateHotel']);
    Route::get('/manage-hotel-booking/{booking_id}', [App\Http\Controllers\AdminController::class, 'ManageHotelBooking']);
    Route::post('/verify-hotel-payment', [App\Http\Controllers\AdminController::class, 'verifyHotelPayment']);
    Route::post('/ignore-hotel-payment', [App\Http\Controllers\AdminController::class, 'ignoreHotelPayment']);
    Route::get('/admin-access/hotel-bookings', [App\Http\Controllers\AdminController::class, 'hotelBookings']);
    Route::post('/approve-hotel-booking', [App\Http\Controllers\AdminController::class, 'approveHotelBooking']);
    Route::post('/reject-hotel-booking', [App\Http\Controllers\AdminController::class, 'rejectHotelBooking']);
    Route::post('/approve-tour-booking', [App\Http\Controllers\AdminController::class, 'approveTourBooking']);
    Route::post('/reject-tour-booking', [App\Http\Controllers\AdminController::class, 'rejectTourBooking']);
    Route::post('/approve-gt-booking', [App\Http\Controllers\AdminController::class, 'approveGtBooking']);
    Route::post('/reject-gt-booking', [App\Http\Controllers\AdminController::class, 'rejectGtBooking']);
    Route::post('/approve-visa-application', [App\Http\Controllers\AdminController::class, 'approveVisaApplication']);
    Route::post('/reject-visa-application', [App\Http\Controllers\AdminController::class, 'rejectVisaApplication']);
    Route::get('/admin-access/terms-conditions', [App\Http\Controllers\AdminController::class, 'manageTnC']);
    Route::post('/update-tcs', [App\Http\Controllers\AdminController::class, 'updateTcs']);
    Route::get('/admin-access/manual-payment-settings', [App\Http\Controllers\AdminController::class, 'manualPaymentSettings']);
    Route::post('/post-manualPaymnetDetails', [App\Http\Controllers\AdminController::class, 'postManualPaymentDetails']);
    Route::get('/admin-access/api-flight-bookings', [App\Http\Controllers\AdminController::class, 'flightBookings'])
    ->name('admin.flight-bookings');
Route::get('/manage-flight-booking/{id}', [App\Http\Controllers\AdminController::class, 'flightBookingDetails'])
    ->name('admin.flight-booking.details');
});

Route::get('search-airport', [App\Http\Controllers\HomeController::class, 'searchAirports'])->name('airports.search');


