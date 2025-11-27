<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use App\Models\User;
use App\Models\Services;
use App\Models\ContactMessages;
use App\Models\VisaCountries;
use App\Models\VisaTypes;
use App\Models\VisaPacks;
use App\Models\TourCountries;
use App\Models\Tours;
use App\Models\TourDayActivities;
use App\Models\TourImages;
use App\Models\GroupTickets;
use App\Models\PaymentLogs;
use App\Models\ManualPayments;
use App\Models\VisaApplications;
use App\Models\GroupTicketBookings;
use App\Models\GroupTicketPassangers;
use App\Models\FlightSearches;
use App\Models\TourCustomizeEnquiries;
use App\Models\TourBookings;
use App\Models\TourPassengers;
use App\Models\Hotels;
use App\Models\HotelBookings;
use App\Models\HotelPassengers;
use App\Models\TermsConditions;

use Illuminate\Support\Collection;
use App\Models\Banner;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check() && auth()->user()->user_type == "User") {
                return $next($request);
            }
            
            return redirect('/login');
        });
    }
    
   public function myProfile()
{
    $banners = Banner::active()
        ->orderBy('position', 'asc')
        ->get();

    return view('userpanel.my-profile', compact('banners'));
}
    public function myPoints(){
        return view('userpanel.my-points');
    }
    public function mybookings(){
        $visa_applications = VisaApplications::where('user_id', auth()->id())
                                ->select('id','application_id as booking_id', 'application_status as booking_status', 'created_at')
                                ->addSelect(DB::raw("'visa' as type"))
                                ->get();
        $group_ticket_bookings = GroupTicketBookings::where('user_id', auth()->id())
                                    ->select('id','booking_id', 'booking_status', 'created_at')
                                    ->addSelect(DB::raw("'flight_sp' as type"))
                                    ->get();
        $hotel_bookings = HotelBookings::where('user_id', auth()->id())
                            ->select('id','booking_id', 'booking_status', 'created_at')
                            ->addSelect(DB::raw("'hotel' as type"))
                            ->get();
        $tour_bookings = TourBookings::where('user_id', auth()->id())
                            ->select('id','booking_id', 'booking_status', 'created_at')
                            ->addSelect(DB::raw("'tour' as type"))
                            ->get();

        $all_bookings = collect()
                        ->merge($visa_applications)
                        ->merge($group_ticket_bookings)
                        ->merge($hotel_bookings)
                        ->merge($tour_bookings)
                        ->sortByDesc('created_at')
                        ->values();

        return view('userpanel.my-bookings', compact('all_bookings'));
    }
    public function editprofile(){
        return view('userpanel.edit-profile');
    }
    public function myVisaApplication($id){
        $visa_application = VisaApplications::findOrFail($id);
        return view('userpanel.visa-application', compact('visa_application'));
    }
    public function myGroupFlightBooking($id){
        $flight_booking = GroupTicketBookings::findOrFail($id);
        return view('userpanel.group-ticket-booking', compact('flight_booking'));
    }
    public function myHotelBooking($id){
        $hotel_booking = HotelBookings::findOrFail($id);
        return view('userpanel.hotel-booking', compact('hotel_booking'));
    }
    public function myTourBooking($id){
        $tour_booking = TourBookings::findOrFail($id);
        return view('userpanel.tour-booking', compact('tour_booking'));
    }

    public function downloadVisa($id){
        $visa_application = VisaApplications::findOrFail($id);
        if($visa_application->approval && $visa_application->approval->document){
            if (Storage::disk('public')->exists($visa_application->approval->document)) {
                return Storage::disk('public')->download($visa_application->approval->document);
            }
            abort(404, 'File not found.');
        }else{
            abort(404, 'File not found.');
        }        
    }
    public function downloadVisaRejection($id){
        $visa_application = VisaApplications::findOrFail($id);
        if($visa_application->rejection && $visa_application->rejection->document){
            if (Storage::disk('public')->exists($visa_application->rejection->document)) {
                return Storage::disk('public')->download($visa_application->rejection->document);
            }
            abort(404, 'File not found.');
        }else{
            abort(404, 'File not found.');
        }       
    }

    public function downloadGT($id){
        $gt_booking = GroupTicketBookings::findOrFail($id);
        if($gt_booking->approval && $gt_booking->approval->document){
            if (Storage::disk('public')->exists($gt_booking->approval->document)) {
                return Storage::disk('public')->download($gt_booking->approval->document);
            }
            abort(404, 'File not found.');
        }else{
            abort(404, 'File not found.');
        }        
    }
    public function downloadGTRejection($id){
        $gt_booking = GroupTicketBookings::findOrFail($id);
        if($gt_booking->rejection && $gt_booking->rejection->document){
            if (Storage::disk('public')->exists($gt_booking->rejection->document)) {
                return Storage::disk('public')->download($gt_booking->rejection->document);
            }
            abort(404, 'File not found.');
        }else{
            abort(404, 'File not found.');
        }       
    }

    public function downloadHotelTicket($id){
        $hotel_booking = HotelBookings::findOrFail($id);
        if($hotel_booking->approval && $hotel_booking->approval->document){
            if (Storage::disk('public')->exists($hotel_booking->approval->document)) {
                return Storage::disk('public')->download($hotel_booking->approval->document);
            }
            abort(404, 'File not found.');
        }else{
            abort(404, 'File not found.');
        }        
    }
    public function downloadHotelRejection($id){
        $hotel_booking = HotelBookings::findOrFail($id);
        if($hotel_booking->rejection && $hotel_booking->rejection->document){
            if (Storage::disk('public')->exists($hotel_booking->rejection->document)) {
                return Storage::disk('public')->download($hotel_booking->rejection->document);
            }
            abort(404, 'File not found.');
        }else{
            abort(404, 'File not found.');
        }       
    }

    public function downloadTourTicket($id){
        $tour_booking = TourBookings::findOrFail($id);
        if($tour_booking->approval && $tour_booking->approval->document){
            if (Storage::disk('public')->exists($tour_booking->approval->document)) {
                return Storage::disk('public')->download($tour_booking->approval->document);
            }
            abort(404, 'File not found.');
        }else{
            abort(404, 'File not found.');
        }        
    }
    public function downloadTourRejection($id){
        $tour_booking = TourBookings::findOrFail($id);
        if($tour_booking->rejection && $tour_booking->rejection->document){
            if (Storage::disk('public')->exists($tour_booking->rejection->document)) {
                return Storage::disk('public')->download($tour_booking->rejection->document);
            }
            abort(404, 'File not found.');
        }else{
            abort(404, 'File not found.');
        }       
    }
    
}
