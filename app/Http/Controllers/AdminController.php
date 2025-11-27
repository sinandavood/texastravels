<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use App\Models\User;
use App\Models\Services;
use App\Models\VisaCountries;
use App\Models\VisaTypes;
use App\Models\VisaPacks;
use App\Models\TourCountries;
use App\Models\Tours;
use App\Models\TourDayActivities;
use App\Models\TourImages;
use App\Models\ContactMessages;
use App\Models\Airlines;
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
use App\Models\HotelBookingApprovals;
use App\Models\HotelBookingRejections;
use App\Models\TourBookingApprovals;
use App\Models\TourBookingRejections;
use App\Models\GtFlightBookingApprovals;
use App\Models\GtFlightBookingRejections;
use App\Models\VisaApplicationApprovals;
use App\Models\VisaApplicationRejections;
use App\Models\TermsConditions;
use App\Models\ManualPaymentDetails;
use App\Models\Banner;

use App\Models\FlightBooking;

use App\Models\FlightPassenger;

use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (auth()->check() && auth()->user()->user_type == "Admin") {
                return $next($request);
            }
            
            return redirect('/login');
        });
    }
    public function index(){
        if(auth()->user() && auth()->user()->user_type == "Admin"){
                return redirect('/admin-access/dashboard');
            }
        else{
            return redirect('/my-profile');
        }
    }
    public function dashboard(){
        return view('admin.dashboard');
    }
    public function users(){
        $users = User::Where('user_id','!=','TX_ADM_2024_001')->orderBy('id','desc')->get();
        return view('admin.users',compact('users'));
    }
    public function userDetail($id){
        $user = User::findOrFail($id);
        $user_gt_bookings = GroupTicketBookings::Where('user_id','=',$id)->select('id','booking_id','payment_status','booking_status', 'created_at', DB::raw("'FlightGT' as type"));
        $user_hotel_bookings = HotelBookings::Where('user_id','=',$id)->select('id','booking_id','payment_status','booking_status', 'created_at', DB::raw("'Hotel' as type"));
        $user_tour_bookings = TourBookings::Where('user_id','=',$id)->select('id','booking_id','payment_status','booking_status', 'created_at', DB::raw("'Tour' as type"));
        $user_visa_applications = VisaApplications::Where('user_id','=',$id)->select('id','application_id','payment_status','application_status', 'created_at', DB::raw("'Visa' as type"));
        
        $user_Bookings = $user_gt_bookings->union($user_hotel_bookings)->union($user_tour_bookings)->union($user_visa_applications)->orderBy('created_at','desc')->get();
        
        return view('admin.user-detail',compact('user','user_Bookings'));
    }
    public function services(){
        $services = Services::all();
        return view('admin.services',compact('services'));
    }
    public function addService(){
        return view('admin.add-service');
    }
    public function leads(){
        $leads = ContactMessages::latest()->get();
        return view('admin.leads',compact('leads'));
    }
    public function postService(Request $request){
        
        $image_path = $request->service_img->store('services','public');
        
        $service = Services::create([
                'title' => $request->title,
                'short_desc' => $request->s_desc,
                'description' => $request->d_desc,
                'detail_points' => $request->points,
                'image' =>$image_path,
                'status' =>'Active',	
            ]);
        
        $service->service_id = "TXSRVC_".explode(' ',$service->title)[0].$service->id.rand(1000,9999);
        $service->save();
        
        return redirect()->back()->with('success_msg','Service added succesfully');
    }
    public function editService($service_id){
        $service = Services::Where('service_id','=',$service_id)->get();
        return view('admin.edit-service',compact('service'));
    }
    public function updateService(Request $request){
        $service = Services::findOrFail($request->service_id);
        
        $service->title = $request->title ;
        $service->short_desc = $request->s_desc;
        $service->description = $request->d_desc;
        $service->detail_points = $request->points;
        
        if($request->service_img){
            $image_path = $request->service_img->store('services','public');
            $service->image = $image_path;
        }
        $service->save();
        
        return redirect()->back()->with('success_msg','Updated successfully');
    }
    public function activateService(Request $request){
        $service = Services::findOrFail($request->service_id);
        $service->status = 'Active';
        $service->save();
        
        return redirect()->back();
    }
    public function inactivateService(Request $request){
        $service = Services::findOrFail($request->service_id);
        $service->status = 'Inactive';
        $service->save();
        
        return redirect()->back();
    }
    public function deleteService($service_id){
        $service = Services::findOrFail($service_id);
        $service->delete();
        
        return redirect()->back()->with('success_msg','Service deleted successfully.');
    }
    public function visa(){
        $visa_countries = VisaCountries::all();
        $visas = VisaPacks::orderBy('visa_countries_id')->get();
        return view('admin.visa',compact('visa_countries','visas'));
    }
    public function manageVisa($id){
        $visa_country = VisaCountries::Where('country_id','=',$id)->get();
        $country_id = $visa_country[0]->id;
        $visa_types = VisaTypes::Where('visa_countries_id','=',$country_id)->get();
        return view('admin.manage-visa',compact('visa_country','visa_types'));
    }
    public function addVisaCountry(){
        $visa_countries = VisaCountries::all();
        return view('admin.add-visa-country',compact('visa_countries'));
    }
    public function editVisaCountry($id){
        $visa_country = VisaCountries::Where('country_id','=',$id)->get();
        return view('admin.edit-visa-country',compact('visa_country'));
    }
    public function selectCountry(){
        $visa_countries = VisaCountries::all();
        return view('admin.select-visa-country',compact('visa_countries'));
    }
    public function addVisaType($id){
        $visa_country = VisaCountries::Where('country_id','=',$id)->get();
        return view('admin.add-visa-type',compact('visa_country'));
    }
    public function manageVisaType($id){
        $visa_type_id = VisaTypes::Where('visa_type_id','=',$id)->get()[0]->id;
        $visa_type = VisaTypes::findOrFail($visa_type_id);
        $visa_country = VisaCountries::findOrFail($visa_type->visa_countries_id);

        return view('admin.manage-visa-type',compact('visa_type','visa_country'));
    }
    public function editVisaType($id){
        $visa_type_id = VisaTypes::Where('visa_type_id','=',$id)->get()[0]->id;
        $visa_type = VisaTypes::findOrFail($visa_type_id);
        $visa_country = VisaCountries::findOrFail($visa_type->visa_countries_id);
        
        return view('admin.edit-visa-type',compact('visa_type','visa_country'));
    }
    public function addVisaPack($id){
        // $visa_type_id = VisaTypes::Where('visa_type_id','=',$id)->get()[0]->id;
        // $visa_type = VisaTypes::findOrFail($visa_type_id);
        $visa_country_id = VisaCountries::Where('country_id','=',$id)->pluck('id')->first();
        $visa_country = VisaCountries::findOrFail($visa_country_id);
        
        return view('admin.add-visa-pack',compact('visa_country'));
    }
    public function postNewCountry(Request $request){
        
        $image_path = $request->country_img->store('visaCountry','public');
        
        if($image_path){
            
            $visa_country = VisaCountries::create([
                    'country' => $request->country_name,
                    'image' =>$image_path,
                    'status' =>'InActive',
                ]);
            $country_id = explode(' ',$visa_country->country)[0].$visa_country->id.rand(1000,9999);
            $visa_country->country_id = $country_id;
            $saved = $visa_country->save();
        }
        
        if($saved){
            return redirect()->back()->with('success_msg','Country addedd successfully.Now add visa types.');
        }
        else{
            return redirect()->back()->with('failed_msg','Failed to add new country. Try again!');
        }
    }
    public function updateCountry(Request $request){
        $visa_country = VisaCountries::findOrFail($request->country_id);
        
        $visa_country->country = $request->country_name;
        
        if($request->country_img){
            $image_path = $request->country_img->store('visaCountry','public');
            $visa_country->image = $image_path;
        }
        $visa_country->save();
        return redirect()->back()->with('success_msg','Country updated successfully.');
    }
    public function postVisaType(Request $request){
        $visa_type = VisaTypes::create([
                'visa_countries_id' => $request->country,
                'title' => $request->title,
                'description' => $request->description,
                'status' =>'InActive',
            ]);
        $visa_type_id = explode(' ',VisaCountries::findOrFail($visa_type->visa_countries_id)->country)[0].explode(' ',$visa_type->title)[0].$visa_type->id.rand(1000,9999);
        $visa_type->visa_type_id = $visa_type_id;
        $saved = $visa_type->save();
        
        if($saved){
            return redirect()->back()->with('success_msg','Visa type addedd successfully.Add corrsponding Visa Packs.');
        }
        else{
            return redirect()->back()->with('failed_msg','Failed to add new visa type. Try again!');
        }
    }
    public function activateVisaCountry(Request $request){
        $visa_country = VisaCountries::findOrFail($request->country_id);
        $visa_country->status = 'Active';
        $visa_country->save();
        
        return redirect()->back();
    }
    public function inactivateVisaCountry(Request $request){
        $visa_country = VisaCountries::findOrFail($request->country_id);
        $visa_country->status = 'InActive';
        $visa_country->save();
        
        return redirect()->back();
    }
    public function updateVisaType(Request $request){
        $visa_type = VisaTypes::findOrFail($request->visa_type_id);
        $visa_type->title = $request->title;
        $visa_type->description = $request->description;
        $visa_type->save();
        
        return redirect()->back()->with('success_msg','Updated successfully.');
    }
    public function postVisaPack(Request $request){
    
        $visa_pack = VisaPacks::create([
                'visa_countries_id' => $request->visaCountryId,
                'visa_types_id' => $request->visaTypeId,
                'title' => $request->title,
                'description' => $request->description,
                'details_points' => $request->pack_points,
                'price' => $request->price,
                'form_type' => $request->form_type,
                'terms' => $request->terms,
                'status' =>'Active',	
            ]);
        
        $visa_pack->pack_id = 'Pack'.explode(' ',VisaCountries::findOrFail($visa_pack->visa_countries_id)->country)[0].explode(' ',VisaTypes::findOrFail($visa_pack->visa_types_id)->title)[0].$visa_pack->id.rand(1000,9999);
        $visa_pack->save();
        
        $visa_type = VisaTypes::findOrFail($visa_pack->visa_types_id);
        if($visa_type->status != 'Active'){
            $visa_type->status = "Active";
            $visa_type->save();
        }
        
        $visa_country = VisaCountries::findOrFail($visa_pack->visa_countries_id);
        if($visa_country->status != 'Active'){
            $visa_country->status = "Active";
            $visa_country->save();
        }
        
        return redirect()->back()->with('success_msg','Visa pack added succesfully');
        
    }
    public function activateVisaType(Request $request){
        $visa_type = VisaTypes::findOrFail($request->visa_type_id);
        $visa_type->status = 'Active';
        $visa_type->save();
        
        return redirect()->back();
    }
    public function inactivateVisaType(Request $request){
        $visa_type = VisaTypes::findOrFail($request->visa_type_id);
        $visa_country_id = $visa_type->visa_countries_id;
        
        $visa_type->status = 'InActive';
        $visa_type->save();
        
        $visa_country = VisaCountries::findOrFail($visa_country_id);
        $visa_country_active_types_count = VisaTypes::Where('visa_countries_id','=',$visa_country_id)->Where('status','=','Active')->count();
        
        if($visa_country_active_types_count == 0){
            $visa_country->status = 'InActive';
            $visa_country->save();
        }
        
        return redirect()->back();
        
    }
    public function activateVisaPack(Request $request){
        $visa_pack = VisaPacks::findOrFail($request->pack_id);
        $visa_type_id = $visa_pack->visa_types_id;
        $visa_country_id = $visa_pack->visa_countries_id;
        
        $visa_pack->status = 'Active';
        $visa_pack->save();
        
        $visa_type = VisaTypes::findOrFail($visa_type_id);
        $visa_type_active_packs_count = VisaPacks::Where('visa_types_id','=',$visa_type_id)->Where('status','=','Active')->count();
        
        if($visa_type_active_packs_count == 1){
            $visa_type->status = "Active";
            $visa_type->save();
            
            $visa_country = VisaCountries::findOrFail($visa_country_id);
            $visa_country_active_types_count = VisaTypes::Where('visa_countries_id','=',$visa_country_id)->Where('status','=','Active')->count();
            
            if($visa_country_active_types_count == 1){
                $visa_country->status = 'Active';
                $visa_country->save();
            }
        
        }
        
        return redirect()->back();
    }
    public function inactivateVisaPack(Request $request){
        $visa_pack = VisaPacks::findOrFail($request->pack_id);
        $visa_type_id = $visa_pack->visa_types_id;
        $visa_country_id = $visa_pack->visa_countries_id;
        
        $visa_pack->status = 'InActive';
        $visa_pack->save();
        
        $visa_type = VisaTypes::findOrFail($visa_type_id);
        $visa_type_active_packs_count = VisaPacks::Where('visa_types_id','=',$visa_type_id)->Where('status','=','Active')->count();
        
        if($visa_type_active_packs_count == 0){
            $visa_type->status = "InActive";
            $visa_type->save();
            
            $visa_country = VisaCountries::findOrFail($visa_country_id);
            $visa_country_active_types_count = VisaTypes::Where('visa_countries_id','=',$visa_country_id)->Where('status','=','Active')->count();
            
            if($visa_country_active_types_count == 0){
                $visa_country->status = 'InActive';
                $visa_country->save();
            }
        
        }
        
        return redirect()->back();
    }
    public function editVisaPack($id){
        $visa_pack_id = VisaPacks::Where('pack_id','=',$id)->get()[0]->id;
        $visa_pack = VisaPacks::findOrFail($visa_pack_id);
        
        $visa_type = VisaTypes::findOrFail($visa_pack->visa_types_id);
        $visa_country = VisaCountries::findOrFail($visa_pack->visa_countries_id);
        

        return view('admin.edit-visa-pack',compact('visa_pack','visa_type','visa_country'));
    }
    public function updateVisaPack(Request $request){
        $visa_pack = VisaPacks::findOrFail($request->visaPackId);
        
        $visa_pack->title = $request->title;
        $visa_pack->description = $request->description;
        $visa_pack->details_points = $request->pack_points;
        $visa_pack->price = $request->price;
        $visa_pack->form_type = $request->form_type;
        $visa_pack->terms = $request->terms;
        
        $visa_pack->save();
        
        return redirect()->back()->with('success_msg','Updated successfully.');
    }
    public function tours(){
        $tours = Tours::latest()->get();
        return view('admin.tours',compact('tours'));
    }
    public function addTourCountry(){
        $tour_countries = TourCountries::all();
        return view('admin.tour-countries',compact('tour_countries'));
    }
    public function postTourCountry(Request $request){
        $image_path = $request->country_img->store('tourCountry','public');
        
        if($image_path){
            
            $tour_country = TourCountries::create([
                    'country' => $request->country_name,
                    'image' =>$image_path,
                    'status' =>'Active',
                ]);
            $country_id = explode(' ',$tour_country->country)[0].$tour_country->id.rand(1000,9999);
            $tour_country->country_id = $country_id;
            $saved = $tour_country->save();
        }
        
        if($saved){
            return redirect()->back()->with('success_msg','Country addedd successfully.');
        }
        else{
            return redirect()->back()->with('failed_msg','Failed to add new country. Try again!');
        }
    }
    public function addTour(){
        $tour_countries = TourCountries::all();
        return view('admin.add-tour',compact('tour_countries'));
    }
    public function postTour(Request $request){
        
        $image_path = $request->tour_img->store('tours','public');
        
        if($image_path){
            $tour = Tours::create([
                    'tour_countries_id' => $request->country,
                    'location' => $request->location,
                    'days' => $request->days,
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                    'title' => $request->title,
                    'price' => $request->price,
                    'child_price' => $request->child_price,
                    'infant_price' => $request->infant_price,
                    'description' => $request->description,
                    'activities' => $request->activities,
                    'included' => $request->includes,
                    'excluded' => $request->excludes,
                    'gmap' => '',
                    'image' =>$image_path,
                    'status' =>'Active',
                ]);
            $tour_id = "TX".substr($tour->location, 0, 3).substr($tour->title, 0, 3).$tour->id.rand(1000,9999);
            $tour->tour_id = $tour_id;
            $saved = $tour->save();
            
            if($saved){
                for($i=0; $i< count($request->day_num); $i++){
                    $tourDayActivities = TourDayActivities::create([
                        'tours_id' => $tour->id,
                        'd_num' => $i+1,
                        'day' => $request->day_num[$i],
                        'activity' => $request->day_activity[$i],
                    ]);
                }
                return redirect()->back()->with('success_msg','New Tour addedd successfully.');
            }
            else{
                return redirect()->back()->with('failed_msg','Failed to add new Tour. Try again!');
            }
        }
        else{
            return redirect()->back()->with('failed_msg','Failed to add new Tour. Try again!');
        }
    }
    
    public function activateTour(Request $request){
        $tour_id = $request->tour_id;
        $tour = Tours::findOrFail($tour_id);
        $tour->status = 'Active';
        $tour->save();
        
        return redirect()->back();
    }
    public function inactivateTour(Request $request){
        $tour_id = $request->tour_id;
        $tour = Tours::findOrFail($tour_id);
        $tour->status = 'InActive';
        $tour->save();
        
        return redirect()->back();
    }
    public function editTour($id){
        $tour_id = Tours::Where('tour_id','=',$id)->pluck('id')->first();
        $tour = Tours::findOrFail($tour_id);
        $tour_countries = TourCountries::all();
        
        return view('admin.edit-tour',compact('tour','tour_countries'));
    }
    public function manageDayActivities($id){
        $tour_id = Tours::Where('tour_id','=',$id)->pluck('id')->first();
        $tour = Tours::findOrFail($tour_id);

        return view('admin.manage-day-activities',compact('tour'));
    }
    
    public function updateTour(Request $request){
        $tour = Tours::findOrFail($request->tour_id);
        
        if($request->tour_img){
            $image_path = $request->tour_img->store('tours','public');
            $tour->image = $image_path;
        }
        
        $tour->tour_countries_id = $request->country;
        $tour->location = $request->location;
        $tour->title = $request->title;
        $tour->start_date = $request->start_date;
        $tour->end_date = $request->end_date;
        $tour->price = $request->price;
        $tour->child_price = $request->child_price;
        $tour->infant_price = $request->infant_price;
        $tour->description = $request->description;
        $tour->activities = $request->activities;
        $tour->included = $request->includes;
        $tour->excluded = $request->excludes;
        
        $tour->save();
        
        return redirect()->back()->with('success_msg','Updated successfully.');
    }
    public function updateDayActivity(Request $request){
        $tour = Tours::findOrFail($request->tour_id);
        
        for($i=0;$i<count($request->day_activity);$i++){
            $tour->tourDayActivities[$i]->activity = $request->day_activity[$i];
            $tour->tourDayActivities[$i]->save();
        }
        
        return redirect()->back()->with('success_msg','Updated successfully.');
    }
    public function deleteLastTourDay(Request $request){
        $tour = Tours::findOrFail($request->tour_id);
        
        $last_tour_day  = $tour->tourDayActivities[count($tour->tourDayActivities)-1];
        $last_tour_day->delete();
        
        $tour->days = count($tour->tourDayActivities)-1;
        $tour->save();
        
        return redirect()->back()->with('success_msg','Updated successfully.');
    }
    public function addNewDay(Request $request){
        $tour_id = $request->tour_id;
        $tour = Tours::findOrFail($tour_id);
        
        $d_num = explode(' ',$request->day_num)[1];
        
        $tourDayActivities = TourDayActivities::create([
                'tours_id' => $tour_id,
                'd_num' => $d_num,
                'day' => $request->day_num,
                'activity' => $request->day_activity,
            ]);
        
        $tour->days = $d_num;
        $tour->save();
        
        return redirect()->back()->with('success_msg','Day added successfully.');
    }
    public function editTourCountry($country_id){
        $tour_country_id = TourCountries::Where('country_id','=',$country_id)->pluck('id')->first();
        $tour_country = TourCountries::findOrFail($tour_country_id);
        return view('admin.edit-tour-country',compact('tour_country'));
    }
    public function updateTourCountry(Request $request){
        $tour_country = TourCountries::findOrFail($request->country_id);
        
        if($request->country_img){
            $image_path = $request->country_img->store('tourCountry','public');
            $tour_country->image = $image_path;
        }
        $tour_country->country = $request->country_name;
        $tour_country->save();
        
        return redirect()->back()->with('success_msg','Updated successfully.');
    }
    public function tourImages($id){
        $tour_id = Tours::Where('tour_id','=',$id)->pluck('id')->first();
        $tour = Tours::findOrFail($tour_id);
        
        $tour_images = TourImages::Where('tours_id','=',$tour_id)->get();

        return view('admin.tour-images',compact('tour','tour_images'));
    }
    public function addTourImage(Request $request){
        $tour_id = $request->tour_id;
        $image_path = $request->tour_img->store('tourImages','public');
        
        $tour_image = new TourImages;
        $tour_image->tours_id = $tour_id;
        $tour_image->image = $image_path;
        
        $tour_image->save();
        return redirect()->back()->with('success_msg','Image added successfully.');
    }
    public function deleteTourImage(Request $request){
        $tour_image = TourImages::findOrFail($request->tour_img_id);
        $tour_image->delete();
        
        return redirect()->back()->with('success_msg','Image deleted successfully.');
    }
    public function deleteMessage($msg_id){
        $msg = ContactMessages::findOrFail($msg_id);
        $msg->delete();
        
        return redirect()->back()->with('success_msg','Message deleted successfully.');
    }
    public function addGrouptickets(){
        $airlines = Airlines::all();
        return view('admin.add-group-ticket',compact('airlines'));
    }
    public function addAirlines(){
        $airlines = Airlines::all();
        return view('admin.airlines',compact('airlines'));
    }
    public function postNewAirline(Request $request){
        $image_path = $request->airline_img->store('airlines','public');
        $airline = Airlines::create([
                    'airline' => $request->airline_name,
                    'image' =>$image_path,
                    'status' =>'Active',
                ]);
        $airline_id = explode(' ',$airline->airline)[0].$airline->id.rand(1000,9999);
        $airline->airline_id = $airline_id;
        $airline->save();
        
        return redirect()->back()->with('success_msg','Airline added successfully!');
    }
    public function postNewGroupTicket(Request $request){
        														
        $group_ticket = GroupTickets::create([
                    'airlines_id' => $request->flight,
                    'flight_no' =>$request->flight_no,
                    'seats' => $request->seats,
                    'from_airport' => $request->from_dep,
                    'to_airport' => $request->to_arrival,
                    'dep_date' => $request->dep_date,
                    'arv_date' => $request->arvl_date,
                    'dep_time' => $request->dep_time,
                    'arv_time' => $request->arvl_time,
                    'stops' => $request->stops,
                    'baggage' => $request->baggage,
                    'refund_type' => $request->refund_type,
                    'price' => $request->price_bhd,
                    'infant_charge' => $request->infant_charge,
                    'status' =>'Active',
                ]);
        $group_ticket->ticket_id = "TXFL".substr($group_ticket->from_airport, 0, 3).substr($group_ticket->to_airport, 0, 3).$group_ticket->id.rand(1000,9999);
        $group_ticket->save();
        
        return redirect()->back()->with('success_msg','New Group Ticket Added Successfully!');
    }
    public function Grouptickets(){
        $group_tickets = GroupTickets::latest()->get();
        return view('admin.group-tickets',compact('group_tickets'));
    }
    public function inactivateGroupTicket(Request $request){
        $group_ticket = GroupTickets::findOrFail($request->tkt_id);
        $group_ticket->status = "InActive";
        $group_ticket->save();
        
        return redirect()->back()->with('success_msg','Updated Successfully!');
    }
    public function activateGroupTicket(Request $request){
        $group_ticket = GroupTickets::findOrFail($request->tkt_id);
        $group_ticket->status = "Active";
        $group_ticket->save();
        
        return redirect()->back()->with('success_msg','Updated Successfully!');
    }
    public function editGroupTicket($tkt_id){
        $airlines = Airlines::all();
        $group_ticket_id = GroupTickets::Where('ticket_id','=',$tkt_id)->pluck('id')->first();
        $group_ticket = GroupTickets::findOrFail($group_ticket_id);
        
        return view('admin.edit-group-ticket',compact('group_ticket','airlines'));
    }
    public function updateGroupTicket(Request $request){
        $group_ticket = GroupTickets::findOrFail($request->tkt_id);
        
        $group_ticket->airlines_id = $request->flight ;
        $group_ticket->flight_no = $request->flight_no ;
        $group_ticket->seats = $request->seats ;
        $group_ticket->from_airport = $request->from_dep ;
        $group_ticket->to_airport = $request->to_arrival ;
        $group_ticket->dep_date = $request->dep_date ;
        $group_ticket->arv_date = $request->arvl_date ;
        $group_ticket->dep_time = $request->dep_time ;
        $group_ticket->arv_time = $request->arvl_time ;
        $group_ticket->stops = $request->stops ;
        $group_ticket->baggage = $request->baggage ;
        $group_ticket->refund_type = $request->refund_type ;
        $group_ticket->price = $request->price_bhd ;
        $group_ticket->infant_charge = $request->infant_charge ;
        
        $group_ticket->save();
        
        return redirect()->back()->with('success_msg','Updated Successfully!');
    }
    public function editAirline($id){
        $airline_id = Airlines::Where('airline_id','=',$id)->pluck('id')->first();
        $airline = Airlines::findOrFail($airline_id);
        
        return view('admin.edit-airlines',compact('airline'));
    }
    public function updateAirline(Request $request){
        $airline = Airlines::findOrFail($request->airline_id);
        
        if($request->airline_img){
            $image_path = $request->airline_img->store('airlines','public');
            $airline->image = $image_path;
        }
        $airline->airline = $request->airline;
        
        $airline->save();
        
        return redirect()->back()->with('success_msg','Updated Successfully!');
    }
    public function paymentLogs(){
        $payment_logs = PaymentLogs::latest()->get();
        
        return view('admin.payment-logs',compact('payment_logs'));
    }
    public function visaApplications(){
        $visa_applications = VisaApplications::latest()->get();
        return view('admin.visa-applications',compact('visa_applications'));
    }
    public function ManageVisaApplication($application_id){
        $visa_application_id = VisaApplications::Where('application_id','=',$application_id)->pluck('id')->first();
        $visa_application = VisaApplications::findOrFail($visa_application_id);
        return view('admin.manage-visa-application',compact('visa_application'));
    }
    /*public function ManualPaymentVerification($application_id){
        $visa_application_id = VisaApplications::Where('application_id','=',$application_id)->pluck('id')->first();
        $visa_application = VisaApplications::findOrFail($visa_application_id);
        if($visa_application->payment_status == "Pending" ){
            return view('admin.manual-payment-verification',compact('visa_application'));
        }
        else{
            if(session('payment_updated')){
                return view('admin.manual-payment-verification',compact('visa_application'));
            }
            else{
                return redirect('admin-access/visa-applications');
            }
        }
        
    }*/
    public function verifyVisaPayment(Request $request){
        $visa_application = VisaApplications::findOrFail($request->visa_application_id);
        $payment_log = PaymentLogs::findOrFail($visa_application->payment_log_id);
        $manual_payment = ManualPayments::findOrFail($visa_application->manual_payment_id);
        $manual_payment->status = "Paid";
        if($manual_payment->save()){
            $payment_log->payment_status = "Paid";
        }
        if($payment_log->save()){
            $visa_application->payment_status = "Paid";
            $visa_application->application_status = "In Progress";
        }
        if($visa_application->save()){
            return redirect()->back()->with('payment_updated','Payment has verified!');
        }
    }
    public function ignoreVisaPayment(Request $request){
        $visa_application = VisaApplications::findOrFail($request->visa_application_id);
        $payment_log = PaymentLogs::findOrFail($visa_application->payment_log_id);
        $manual_payment = ManualPayments::findOrFail($visa_application->manual_payment_id);
        $manual_payment->status = "Failed";
        if($manual_payment->save()){
            $payment_log->payment_status = "Failed";
        }
        if($payment_log->save()){
            $visa_application->payment_status = "Failed";
            $visa_application->application_status = "Failed";
        }
        if($visa_application->save()){
            return redirect()->back()->with('payment_updated','Payment has Ignored!');
        }
    }
    public function gtBookings(){
        $group_bookings = GroupTicketBookings::latest()->get();
        return view('admin.gt-bookings',compact('group_bookings'));
    }
    public function ManageGroupTicketBooking($booking_id){
        $gt_booking_id = GroupTicketBookings::Where('booking_id','=',$booking_id)->pluck('id')->first();
        $gt_booking = GroupTicketBookings::findOrFail($gt_booking_id);
        return view('admin.manage-groupTicket-booking',compact('gt_booking'));
    }
    public function verifyGtPayment(Request $request){
        $gt_booking = GroupTicketBookings::findOrFail($request->gt_booking_id);
        $payment_log = PaymentLogs::findOrFail($gt_booking->payment_log_id);
        $manual_payment = ManualPayments::findOrFail($gt_booking->manual_payment_id);
        $manual_payment->status = "Paid";
        if($manual_payment->save()){
            $payment_log->payment_status = "Paid";
        }
        if($payment_log->save()){
            $gt_booking->payment_status = "Paid";
            $gt_booking->booking_status = "In Progress";
            
            $adults = $gt_booking->pax_count['adults'];
            $childs = $gt_booking->pax_count['childs'];
            $bookingSeatsCount = $adults+$childs;
            
            $group_ticket = GroupTickets::findOrFail($gt_booking->groupTicket->id);
            $group_ticket->seats = $group_ticket->seats - $bookingSeatsCount;
            $group_ticket->save();
        }
        if($gt_booking->save()){
            return redirect()->back()->with('payment_updated','Payment has verified!');
        }
    }
    public function ignoreGtPayment(Request $request){
        $gt_booking = GroupTicketBookings::findOrFail($request->gt_booking_id);
        $payment_log = PaymentLogs::findOrFail($gt_booking->payment_log_id);
        $manual_payment = ManualPayments::findOrFail($gt_booking->manual_payment_id);
        $manual_payment->status = "Failed";
        if($manual_payment->save()){
            $payment_log->payment_status = "Failed";
        }
        if($payment_log->save()){
            $gt_booking->payment_status = "Failed";
            $gt_booking->booking_status = "Failed";
        }
        if($gt_booking->save()){
            return redirect()->back()->with('payment_updated','Payment has Ignored!');
        }
    }
    public function flightSearches(){
        $flight_searches = FlightSearches::latest()->get();
        return view('admin.flight-searches',compact('flight_searches'));
    }
    public function deleteFlightSearch($id){
        $flight_search = FlightSearches::findOrFail($id);
        $flight_search->delete();
        return redirect()->back()->with('success_msg','Deleted successfully.');
    }
    public function tourEnquiries(){
        $tour_enquiries = TourCustomizeEnquiries::latest()->get();
        return view('admin.tour-enquiries',compact('tour_enquiries'));
    }
    public function deleteTourEnquiry($id){
        $tour_enquiry = TourCustomizeEnquiries::findOrFail($id);
        $tour_enquiry->delete();
        return redirect()->back()->with('success_msg','Deleted successfully.');
    }
    public function tourBookings(){
        $tour_bookings = TourBookings::latest()->get();
        return view('admin.tour-bookings',compact('tour_bookings'));
    }
    public function ManageTourBooking($booking_id){
        $tour_booking_id = TourBookings::Where('booking_id','=',$booking_id)->pluck('id')->first();
        $tour_booking = TourBookings::findOrFail($tour_booking_id);
        return view('admin.manage-tour-booking',compact('tour_booking'));
    }
    public function verifyTourPayment(Request $request){
        $tour_booking = TourBookings::findOrFail($request->tour_booking_id);
        $payment_log = PaymentLogs::findOrFail($tour_booking->payment_log_id);
        $manual_payment = ManualPayments::findOrFail($tour_booking->manual_payment_id);
        $manual_payment->status = "Paid";
        if($manual_payment->save()){
            $payment_log->payment_status = "Paid";
        }
        if($payment_log->save()){
            $tour_booking->payment_status = "Paid";
            $tour_booking->booking_status = "In Progress";
        }
        if($tour_booking->save()){
            return redirect()->back()->with('payment_updated','Payment has verified!');
        }
    }
    public function ignoreTourPayment(Request $request){
        $tour_booking = TourBookings::findOrFail($request->tour_booking_id);
        $payment_log = PaymentLogs::findOrFail($tour_booking->payment_log_id);
        $manual_payment = ManualPayments::findOrFail($tour_booking->manual_payment_id);
        $manual_payment->status = "Failed";
        if($manual_payment->save()){
            $payment_log->payment_status = "Failed";
        }
        if($payment_log->save()){
            $tour_booking->payment_status = "Failed";
            $tour_booking->booking_status = "Failed";
        }
        if($tour_booking->save()){
            return redirect()->back()->with('payment_updated','Payment has Ignored!');
        }
    }
    
    public function addHotel(){
        return view('admin.add-hotel');
    }
    public function postHotel(Request $request){
        $image_path = $request->hotel_img->store('hotels','public');
        
        if($image_path){
            $faclities = $request->facilites;
            $faclity_string = "";
            foreach($faclities as $faclity){
                $faclity_string .=  $faclity."/";
            }

            $hotel = Hotels::create([ 										
                    'title' => $request->title,
                    'location' => $request->location,
                    'address' => $request->address,
                    'facilities' => $faclity_string,
                    'price_adult' => $request->adult_price,
                    'price_child' => $request->child_price,
                    'price_infant' => $request->infant_price,
                    'image' =>$image_path,
                    'status' =>'Active',
                ]);
            $hotel_id = "TX".substr($hotel->location, 0, 3).substr($hotel->title, 0, 3).$hotel->id.rand(1000,9999);
            $hotel->hotel_id = $hotel_id;
            $saved = $hotel->save();
            
            if($saved){
                
                return redirect()->back()->with('success_msg','New Hotel addedd successfully.');
            }
            else{
                return redirect()->back()->with('failed_msg','Failed to add new Hotel. Try again!');
            }
        }
        else{
            return redirect()->back()->with('failed_msg','Failed to add new Hotel. Try again!');
        }
        
    }
    public function manageHotels(){
        $hotels = Hotels::latest()->get();
        return view('admin.hotels',compact('hotels'));
    }
    public function editHotels($id){
        $hotel = Hotels::Where('hotel_id','=',$id)->first();
        $facilities = explode("/",$hotel->facilities);
        return view('admin.edit-hotel',compact('hotel','facilities'));
    }
    public function updateHotel(Request $request){
        $hotel = Hotels::findOrFail($request->hotel_id);
        
        if($request->hotel_img){
            $image_path = $request->hotel_img->store('hotels','public');
            $hotel->image = $image_path;
        }
        
        $faclities = $request->facilites;
        $faclity_string = "";
        foreach($faclities as $faclity){
            $faclity_string .=  $faclity."/";
        }
        
        $hotel->title = $request->title;
        $hotel->location = $request->location;
        $hotel->address = $request->address;
        $hotel->facilities = $faclity_string;
        $hotel->price_adult = $request->adult_price;
        $hotel->price_child = $request->child_price;
        $hotel->price_infant = $request->infant_price;
        
        
        $hotel->save();
        
        return redirect()->back()->with('success_msg','Updated successfully.');
    }
    public function activateHotel(Request $request){
        $hotel_id = $request->hotel_id;
        $hotel = Hotels::findOrFail($hotel_id);
        $hotel->status = 'Active';
        $hotel->save();
        
        return redirect()->back();
    }
    public function inactivateHotel(Request $request){
        $hotel_id = $request->hotel_id;
        $hotel = Hotels::findOrFail($hotel_id);
        $hotel->status = 'InActive';
        $hotel->save();
        
        return redirect()->back();
    }
    public function hotelBookings(){
        $hotel_bookings = HotelBookings::latest()->get();
        return view('admin.hotel-bookings',compact('hotel_bookings'));
    }
    public function ManageHotelBooking($booking_id){
        $hotel_booking_id = HotelBookings::Where('booking_id','=',$booking_id)->pluck('id')->first();
        $hotel_booking = HotelBookings::findOrFail($hotel_booking_id);
        return view('admin.manage-hotel-booking',compact('hotel_booking'));
    }
    public function verifyHotelPayment(Request $request){
        $hotel_booking = HotelBookings::findOrFail($request->hotel_booking_id);
        $payment_log = PaymentLogs::findOrFail($hotel_booking->payment_log_id);
        $manual_payment = ManualPayments::findOrFail($hotel_booking->manual_payment_id);
        $manual_payment->status = "Paid";
        if($manual_payment->save()){
            $payment_log->payment_status = "Paid";
        }
        if($payment_log->save()){
            $hotel_booking->payment_status = "Paid";
            $hotel_booking->booking_status = "In Progress";
        }
        if($hotel_booking->save()){
            return redirect()->back()->with('payment_updated','Payment has verified!');
        }
    }
    public function ignoreHotelPayment(Request $request){
        $hotel_booking = HotelBookings::findOrFail($request->hotel_booking_id);
        $payment_log = PaymentLogs::findOrFail($hotel_booking->payment_log_id);
        $manual_payment = ManualPayments::findOrFail($hotel_booking->manual_payment_id);
        $manual_payment->status = "Failed";
        if($manual_payment->save()){
            $payment_log->payment_status = "Failed";
        }
        if($payment_log->save()){
            $hotel_booking->payment_status = "Failed";
            $hotel_booking->booking_status = "Failed";
        }
        if($hotel_booking->save()){
            return redirect()->back()->with('payment_updated','Payment has Ignored!');
        }
    }
    
    public function approveHotelBooking(Request $request){
        $booking_id = $request->booking_id;
        $hotel_booking = HotelBookings::findOrFail($booking_id);
        $doc_path = $request->booking_document->store('hotel-booking-approvals','public');
        
        if($doc_path){
            $approval = HotelBookingApprovals::create([ 												
                    'booking_id' => $booking_id,
                    'note' => $request->desc_note,
                    'document' => $doc_path,
                ]);
            if($approval){
                $hotel_booking->booking_status = 'Approved';
                $saved = $hotel_booking->save();
                
                if($saved){
                    return redirect()->back()->with('status_updated','Updated!');
                }
                else{
                    return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
                }
            }
            else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
        }
        else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
    }
    public function rejectHotelBooking(Request $request){
        $booking_id = $request->booking_id;
        $hotel_booking = HotelBookings::findOrFail($booking_id);
        $doc_path = $request->rejection_document->store('hotel-booking-rejections','public');
        
        if($doc_path){
            $rejection = HotelBookingRejections::create([ 												
                    'booking_id' => $booking_id,
                    'note' => $request->desc_note,
                    'refund_note'=> $request->refund_note,
                    'document' => $doc_path,
                ]);
            if($rejection){
                $hotel_booking->booking_status = 'Failed';
                $saved = $hotel_booking->save();
                
                if($saved){
                    return redirect()->back()->with('status_updated','Updated!');
                }
                else{
                    return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
                }
            }
            else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
        }
        else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
    }
    public function approveTourBooking(Request $request){
        $booking_id = $request->booking_id;
        $tour_booking = TourBookings::findOrFail($booking_id);
        $doc_path = $request->booking_document->store('tour-booking-approvals','public');
        
        if($doc_path){
            $approval = TourBookingApprovals::create([ 												
                    'booking_id' => $booking_id,
                    'note' => $request->desc_note,
                    'document' => $doc_path,
                ]);
            if($approval){
                $tour_booking->booking_status = 'Approved';
                $saved = $tour_booking->save();
                
                if($saved){
                    return redirect()->back()->with('status_updated','Updated!');
                }
                else{
                    return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
                }
            }
            else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
        }
        else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
    }
    public function rejectTourBooking(Request $request){
        $booking_id = $request->booking_id;
        $tour_booking = TourBookings::findOrFail($booking_id);
        $doc_path = $request->rejection_document->store('tour-booking-rejections','public');
        
        if($doc_path){
            $rejection = TourBookingRejections::create([ 												
                    'booking_id' => $booking_id,
                    'note' => $request->desc_note,
                    'refund_note'=> $request->refund_note,
                    'document' => $doc_path,
                ]);
            if($rejection){
                $tour_booking->booking_status = 'Failed';
                $saved = $tour_booking->save();
                
                if($saved){
                    return redirect()->back()->with('status_updated','Updated!');
                }
                else{
                    return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
                }
            }
            else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
        }
        else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
    }
    public function approveGtBooking(Request $request){
        $booking_id = $request->booking_id;
        $gt_booking = GroupTicketBookings::findOrFail($booking_id);
        $doc_path = $request->booking_document->store('gtFlight-booking-approvals','public');
        
        if($doc_path){
            $approval = GtFlightBookingApprovals::create([ 												
                    'booking_id' => $booking_id,
                    'note' => $request->desc_note,
                    'document' => $doc_path,
                ]);
            if($approval){
                $gt_booking->booking_status = 'Approved';
                $saved = $gt_booking->save();
                
                if($saved){
                    return redirect()->back()->with('status_updated','Updated!');
                }
                else{
                    return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
                }
            }
            else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
        }
        else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
    }
    public function rejectGtBooking(Request $request){
        $booking_id = $request->booking_id;
        $gt_booking = GroupTicketBookings::findOrFail($booking_id);
        $doc_path = $request->rejection_document->store('gtFlight-booking-rejections','public');
        
        if($doc_path){
            $rejection = GtFlightBookingRejections::create([ 												
                    'booking_id' => $booking_id,
                    'note' => $request->desc_note,
                    'refund_note'=> $request->refund_note,
                    'document' => $doc_path,
                ]);
            if($rejection){
                $gt_booking->booking_status = 'Failed';
                $saved = $gt_booking->save();
                
                if($saved){
                    return redirect()->back()->with('status_updated','Updated!');
                }
                else{
                    return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
                }
            }
            else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
        }
        else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
    }
    public function approveVisaApplication(Request $request){
        $application_id = $request->application_id;
        $visa_application = VisaApplications::findOrFail($application_id);
        $doc_path = $request->visa_document->store('visa-application-approvals','public');
        
        if($doc_path){
            $approval = VisaApplicationApprovals::create([ 												
                    'application_id' => $application_id,
                    'note' => $request->desc_note,
                    'document' => $doc_path,
                ]);
            if($approval){
                $visa_application->application_status = 'Approved';
                $saved = $visa_application->save();
                
                if($saved){
                    return redirect()->back()->with('status_updated','Updated!');
                }
                else{
                    return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
                }
            }
            else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
        }
        else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
    }
    public function rejectVisaApplication(Request $request){
        $application_id = $request->application_id;
        $visa_application = VisaApplications::findOrFail($application_id);
        $doc_path = $request->rejection_document->store('visa-application-rejections','public');
        
        if($doc_path){
            $rejection = VisaApplicationRejections::create([ 												
                    'application_id' => $application_id,
                    'note' => $request->desc_note,
                    'refund_note'=> $request->refund_note,
                    'document' => $doc_path,
                ]);
            if($rejection){
                $visa_application->application_status = 'Failed';
                $saved = $visa_application->save();
                
                if($saved){
                    return redirect()->back()->with('status_updated','Updated!');
                }
                else{
                    return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
                }
            }
            else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
        }
        else{
                return redirect()->back()->with('failed_msg','Failed to Updation. Try again!');
            }
    }
    
    public function manageTnC(){
        $visa_terms= TermsConditions::Where('service','=','visa')->first();
        $tour_terms = TermsConditions::Where('service','=','tour')->first();
        $hotel_terms = TermsConditions::Where('service','=','hotel')->first();
        $flight_terms = TermsConditions::Where('service','=','GtFlight')->first();
        
        return view('admin.manage-terms',compact('visa_terms','tour_terms','hotel_terms','flight_terms'));
    }
    
    public function updateTcs(Request $request){
        $visa_terms = $request->vs_terms;
        $tour_terms = $request->tr_terms;
        $hotel_terms = $request->ht_terms;
        $flight_terms = $request->gft_terms;
        
        $TnCs = TermsConditions::all();
        foreach($TnCs as $TnC){
            if($TnC->service == 'Visa'){
                $TnC->terms = $visa_terms;
                $TnC->save();
            }
            if($TnC->service == 'Tour'){
                $TnC->terms = $tour_terms;
                $TnC->save();
            }
            if($TnC->service == 'Hotel'){
                $TnC->terms = $hotel_terms;
                $TnC->save();
            }
            if($TnC->service == 'GtFlight'){
                $TnC->terms = $flight_terms;
                $TnC->save();
            }
        }
        return redirect()->back()->with('success_msg','Updated!');
    }
    
    public function manualPaymentSettings(){
        $paymentDetail = ManualPaymentDetails::Where('status','=','Active')->first();
        return view('admin.manual-payment-settings',compact('paymentDetail'));
    }
    public function postManualPaymentDetails(Request $request){
        
        $manual_payment_detail = ManualPaymentDetails::Where('status','=','active')->first();
        
        if($request->scn_img){
            $image_path = $request->scn_img->store('payScanners','public');
            $manual_payment_detail->scanner = $image_path;
        }
        
        if($image_path){
            $manual_payment_detail->title = $request->ben_name;
            // $manual_payment_detail->ifsc_code = $request->ifsc;
            $manual_payment_detail->iban = 	$request->iban;
            $manual_payment_detail->benifit_no = $request->benifit_no;
            $manual_payment_detail->status = 'Active';
            $manual_payment_detail->save();
        }
        
        return redirect()->back()->with('success_msg','Updated Successfully');
    }

    //--------------------------BANNER--------------------------//

    public function banners()
{
    $banners = Banner::orderBy('position','asc')->get();
    return view('admin.banners', compact('banners'));
}

// show add form
public function addBanner()
{
    return view('admin.add-banner');
}

// store
public function postBanner(Request $request)
{
    $request->validate([
        'title' => 'nullable|string|max:255',
        'subtitle' => 'nullable|string|max:255',
        'button_text' => 'nullable|string|max:50',
        'button_link' => 'nullable|url',
        'banner_img' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
    ]);

    $image_path = $request->banner_img->store('banners','public');

    $banner = Banner::create([
        'title' => $request->title,
        'subtitle' => $request->subtitle,
        'button_text' => $request->button_text,
        'button_link' => $request->button_link,
        'image' => $image_path,
        'status' => 'Active',
        'position' => Banner::max('position') + 1,
        'starts_at' => $request->starts_at,
        'ends_at' => $request->ends_at,
    ]);

    $banner->banner_id = 'TXBNR_' . $banner->id . rand(1000,9999);
    $banner->save();

    return redirect()->route('admin.banners')->with('success_msg','Banner added successfully');
}

// edit form
public function editBanner($id)
{
    $banner = Banner::findOrFail($id);
    return view('admin.edit-banner', compact('banner'));
}

// update
public function updateBanner(Request $request)
{
    $request->validate([
        'title' => 'nullable|string|max:255',
        'subtitle' => 'nullable|string|max:255',
        'button_text' => 'nullable|string|max:50',
        'button_link' => 'nullable|url',
        'banner_img' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
    ]);

    $banner = Banner::findOrFail($request->banner_id);
    $banner->title = $request->title;
    $banner->subtitle = $request->subtitle;
    $banner->button_text = $request->button_text;
    $banner->button_link = $request->button_link;
    $banner->starts_at = $request->starts_at;
    $banner->ends_at = $request->ends_at;

    if($request->hasFile('banner_img')){
        // delete old
        if($banner->image && Storage::disk('public')->exists($banner->image)){
            Storage::disk('public')->delete($banner->image);
        }
        $path = $request->banner_img->store('banners','public');
        $banner->image = $path;
    }

    $banner->save();

    return redirect()->route('admin.banners')->with('success_msg','Banner updated successfully');
}

// delete
public function deleteBanner($id)
{
    $banner = Banner::findOrFail($id);
    if($banner->image && Storage::disk('public')->exists($banner->image)){
        Storage::disk('public')->delete($banner->image);
    }
    $banner->delete();

    // optionally re-normalize positions:
    Banner::orderBy('position','asc')->get()->each(function($b,$i){
        $b->position = $i+1;
        $b->save();
    });

    return redirect()->route('admin.banners')->with('success_msg','Banner deleted successfully');
}

// activate/inactivate
public function activateBanner(Request $request)
{
    $b = Banner::findOrFail($request->banner_id);
    $b->status = 'Active'; $b->save();
    return back();
}
public function inactivateBanner(Request $request)
{
    $b = Banner::findOrFail($request->banner_id);
    $b->status = 'Inactive'; $b->save();
    return back();
}

// reorder endpoint (expects JSON: {positions: [{id:1,pos:0}, ...]})
public function reorderBanners(Request $request)
{
    $request->validate(['positions' => 'required|array']);
    foreach($request->positions as $item){
        Banner::where('id',$item['id'])->update(['position' => (int)$item['pos']]);
    }
    return response()->json(['status'=>'ok']);
}

//----------------------------------------FLIGHT BOOKING DETAILS-----------------------/

public function flightBookings()
{
    try {
        $bookings = FlightBooking::withCount('passengers')->latest()->paginate(20);
        return view('admin.api-flight-bookings', compact('bookings')); // Changed this line
    } catch (\Exception $e) {
        Log::error('AdminController flightBookings error: ' . $e->getMessage());
        return back()->withErrors(['msg' => 'Failed to load flight bookings']);
    }
}

public function flightBookingDetails($id)
{
    try {
        $booking = FlightBooking::with('passengers')->findOrFail($id);
        return view('admin.api-flight-booking-details', compact('booking')); // Changed this line
    } catch (\Exception $e) {
        Log::error('AdminController flightBookingDetails error: ' . $e->getMessage());
        return back()->withErrors(['msg' => 'Booking not found']);
    }
}


}
