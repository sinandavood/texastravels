<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
use App\Models\ManualPaymentDetails;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Exception;

class BookingController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (auth()->check() && auth()->user()->user_type == "User") {
                return $next($request);
            }
            
            return redirect('/login');
        });
    }
    
    private function countryCodeSetter(){
        try {
            // Fetch data from the API
            $response = Http::get('https://restcountries.com/v3.1/all');
        
            // Check if the response is successful
            if ($response->successful()) {
                $countries = collect($response->json());
        
                // Sort the countries by `cca2` (country code)
                $sortedCountries = $countries->sortBy(function ($country) {
                    return $country['cca2'];
                });
            } else {
                throw new Exception('Something Went Wrond! CC.');
            }
        } catch (\Exception $e) {
            // Provide default countries with fallback data
            $defaultCountries = [
                [
                    'cca2' => 'BH',
                    'idd' => ['root' => '+973', 'suffixes' => ['']],
                ],
                [
                    'cca2' => 'QA',
                    'idd' => ['root' => '+974', 'suffixes' => ['']],
                ],
                [
                    'cca2' => 'SA',
                    'idd' => ['root' => '+966', 'suffixes' => ['']],
                ],
                [
                    'cca2' => 'AE',
                    'idd' => ['root' => '+971', 'suffixes' => ['']],
                ],
                [
                    'cca2' => 'OM',
                    'idd' => ['root' => '+968', 'suffixes' => ['']],
                ],
                [
                    'cca2' => 'KW',
                    'idd' => ['root' => '+965', 'suffixes' => ['']],
                ],
                [
                    'cca2' => 'IN',
                    'idd' => ['root' => '+91', 'suffixes' => ['']],
                ],
                [
                    'cca2' => 'PK',
                    'idd' => ['root' => '+92', 'suffixes' => ['']],
                ],
            ];
        
            // Create a collection from default countries
            $sortedCountries = collect($defaultCountries)->sortBy('cca2');
        }
        
        return $sortedCountries;
    }
    
    public function flightSearch(){
        

        $sortedCountries = $this->countryCodeSetter();
        
        $userCountryCode = explode(" ",auth()->user()->country)[0];
        
        return view('home.flight-search',compact('sortedCountries','userCountryCode'));
    }
    
    public function visaApply($pack_id){
        
        $sortedCountries = $this->countryCodeSetter();
        
        $userCountryCode = explode(" ",auth()->user()->country)[0]; 
            
        $visa_pack_id =  VisaPacks::Where('pack_id','=',$pack_id)->pluck('id')->first();
        $visa_pack = VisaPacks::findOrFail($visa_pack_id);
        $visa_type = VisaTypes::findOrFail($visa_pack->visa_types_id);
        $visa_country = VisaCountries::findOrFail($visa_pack->visa_countries_id);
        return view('home.visa-apply',compact('visa_pack','visa_type','visa_country','sortedCountries','userCountryCode'));
    }
    
    public function visaApplicationSubmit(Request $request){
        if ($request->hasFile('pp_doc')) {
            $pp_doc_Path = $request->file('pp_doc')->store('temp','public'); 
            session(['pp_doc_path' => $pp_doc_Path]);
        }
        if ($request->hasFile('photo_doc')) {
            $photo_doc_Path = $request->file('photo_doc')->store('temp','public'); 
            session(['photo_doc_path' => $photo_doc_Path]);
        }
        if ($request->hasFile('bank_doc')) {
            $bank_doc_Path = $request->file('bank_doc')->store('temp','public'); 
            session(['bank_doc_path' => $bank_doc_Path]);  
        }
    
        // Store form data in session, except file
        session(['visa_application_data' => $request->except(['pp_doc','photo_doc','bank_doc'])]);
        
        $visa_application_data = session('visa_application_data');
        
        
        $visa_pack_id = $request->visa_pack_id;
        $visa_pack = VisaPacks::findOrFail($visa_pack_id);

        // dd($visa_application_data['gender']);
        
        return view('home.visa-application-review', compact('visa_pack','visa_application_data'));

    }
    public function visaManualPayment(){
        if(session('visa_application_data')){
            $visa_application_data = session('visa_application_data');
            $visa_pack_id = $visa_application_data['visa_pack_id'];
            $visa_pack = VisaPacks::findOrFail($visa_pack_id);
            
            $manual_payment_detail = ManualPaymentDetails::Where('status','=','active')->first();
            
            return view('home.visa-manual-payment', compact('visa_pack','visa_application_data','manual_payment_detail'));
        }
        return redirect('visa');
    }
    public function postVisaManualPayment(Request $request){
        
        $visa_application_data = session('visa_application_data');
        
        $user_id = auth()->user()->id;
        $user = User::findOrFail($user_id);
        
        $visa_pack_id = $visa_application_data['visa_pack_id'];
        $visa_pack = VisaPacks::findOrFail($visa_pack_id);
        $amount = $visa_pack->price;
        $vat = $amount/10;
        $additional_charge = 0;
        $total_amount = $amount+$vat+$additional_charge;
        $service = "visa";
        $visa_pack_name = $visa_pack->visaCountry->country."-".$visa_pack->visaType->title."-".$visa_pack->title;
        $f_name = $visa_application_data['f_name'];
        $l_name = $visa_application_data['l_name'];
        $gender = $visa_application_data['gender'];
        $dob = $visa_application_data['dob'];
        $nationality = $visa_application_data['nationality'];
        $pp_no = $visa_application_data['pp_no'];
        $doe = $visa_application_data['doe'];
        $contact_no = $visa_application_data['country_code']." ".$visa_application_data['mobile'];
        $email_id = $visa_application_data['email'];
        
        if(session('pp_doc_path')){ 
            $PP_Path = session('pp_doc_path');
        }else{ $PP_Path =""; }
        if(session('photo_doc_path')){
            $PH_Path = session('photo_doc_path');
        }else{$PH_Path ="";}
        if(session('bank_doc_path')){
            $BK_Path = session('bank_doc_path');
        }else{ $BK_Path ="";}
        
        if(!($user->mobile)){
            $user->country = $visa_application_data['country_code'];
            $user->mobile = $visa_application_data['mobile'];
            $user->save();
        }
        
        $proof_image_path = $request->payment_proof_img->store('manualPayments','public');
        
        if($proof_image_path){
            
            $manual_payment = ManualPayments::create([  
                    'amount' => $total_amount,
                    'proof_id' => '',
                    'proof_image' => $proof_image_path,
                    'status' => 'Pending',
                    'service' =>$service,	
                ]);
            $manual_payment->manual_payment_id = "TXMNPY".$manual_payment->id.$user_id.rand(100,999);
            $manual_payment->save();
        
            $payment_log = PaymentLogs::create([
                    'user_id' => $user_id,
                    'amount' => $amount,
                    'vat' => $vat,
                    'additional_charge' => $additional_charge,
                    'total' => $total_amount,
                    'payment_mode' => 'Manual Payment',
                    'payment_status' => 'Pending',
                    'service' =>$service,	
                ]);
            $payment_log->payment_id = "TXPY".$payment_log->id.$user_id.rand(1000,9999);
            $payment_log->save();
            

            if($PP_Path != ""){
                $pp_filename = basename($PP_Path); 
                $new_PP_Path = 'visa-applications/'.$pp_filename;

                if(Storage::disk('public')->exists($PP_Path)) {
                    $PP_moved = Storage::disk('public')->move($PP_Path, $new_PP_Path);
                    if($PP_moved){
                        Storage::disk('public')->delete($PP_Path);
                        $PP_Path = $new_PP_Path;
                    }
                    else {
                        $PP_Path = "";
                    }
                } else {
                    $PP_Path = "";
                }
            }
            
            if($PH_Path != ""){
                $ph_filename = basename($PH_Path); 
                $new_PH_Path = 'visa-applications/'.$ph_filename;
                if (Storage::disk('public')->exists($PH_Path)) {
                    $PH_moved = Storage::disk('public')->move($PH_Path, $new_PH_Path);
                    if($PH_moved){
                        Storage::disk('public')->delete($PH_Path);
                        $PH_Path = $new_PH_Path;
                    }
                    else{
                        $PH_Path = "";
                    }
                } 
                else{
                    $PH_Path = "";
                }
            }
            if($BK_Path != ""){
                $bk_filename = basename($BK_Path); 
                $new_BK_Path = 'visa-applications/'.$bk_filename;
                if (Storage::disk('public')->exists($BK_Path)) {
                    $BK_moved = Storage::disk('public')->move($BK_Path, $new_BK_Path);
                    if($BK_moved){
                        Storage::disk('public')->delete($BK_Path);
                        $BK_Path = $new_BK_Path;
                    }
                    else{
                        $BK_Path = "";
                    }
                } 
                else{
                    $BK_Path = "";
                }
            }
            
            
            $visa_application = VisaApplications::create([
                    'user_id' => $user_id,
                    'visa_pack_id' => $visa_pack_id,
                    'visa_pack' => $visa_pack_name,
                    'amount' => $amount,
                    'f_name' => $f_name,
                    'l_name' => $l_name,
                    'gender' => $gender,
                    'dob' => $dob,
                    'nationality' => $nationality,
                    'passport_no' => $pp_no,
                    'pp_doe' => $doe,
                    'passport_doc' => $PP_Path,
                    'photo_doc' => $PH_Path,
                    'bank_doc' => $BK_Path,
                    'doc_four' => '',
                    'doc_five' => '',
                    'contact_no' => $contact_no,
                    'email_id' => $email_id,
                    'payment_method' => 'Manual Payment',
                    'manual_payment_id' => $manual_payment->id,
                    'payment_reference' => $manual_payment->manual_payment_id,
                    'payment_status' => 'Pending',
                    'application_status' => 'Pending',
                    'payment_log_id' => $payment_log->id,
                ]);
            $visa_application->application_id = "TXVSA".$visa_application->id.$user_id.rand(1000,9999);
            $visa_application->save();
            
            session()->forget('visa_application_data');
            session()->forget('pp_doc_path');
            session()->forget('photo_doc_path');
            session()->forget('bank_doc_path');
            
            return redirect('visa-application-success/'.$visa_application->application_id)->with('success','Visa Application Submitted Successfully!');
        }
    }
    
    public function visaApplicationSuccess($application_id){
        
        $visa_application_id = VisaApplications::Where('application_id','=',$application_id)->pluck('id')->first();
        $visa_application = VisaApplications::findOrFail($visa_application_id);
        if($visa_application->user_id == auth()->user()->id){
            return view('home.visa-application-success',compact('visa_application'));
        }
        else{
            return redirect()->back();
        }
    }
    
    public function bookGroupFlight(Request $request){
        $adults = $request->adults;
        $childs = $request->childs;
        $infants = $request->infants;
        $ticket_id = $request->group_ticket_id;
        
        // dd("Adults: ".$adults."| Childs: ".$childs."| Infants: ".$infants);
        
        $group_ticket = GroupTickets::findOrFail($ticket_id);
        
        $sortedCountries = $this->countryCodeSetter();
        
        $userCountryCode = explode(" ",auth()->user()->country)[0]; 
        
        return view('home.flight-booking', compact('group_ticket','adults','childs','infants','sortedCountries','userCountryCode'));
    }
    public function flightBooking(Request $request){
        
        $group_ticket_id = $request->groupTicketId;
        $groupTicket = GroupTickets::findOrFail($group_ticket_id);
        
        session()->forget('flight_adult_pp_doc'); 
        session()->forget('flight_child_pp_doc');
        session()->forget('flight_inf_pp_doc');
        session()->forget('flight_booking_data');
        session()->forget('f_adult_count');
        session()->forget('f_child_count');
        session()->forget('f_infant_count');
        
        if ($request->hasFile('adult_pp_doc')) {
            
            $adult_pp_doc = session()->get('flight_adult_pp_doc', []);
            foreach ($request->file('adult_pp_doc') as $ad_pp) {
                if ($ad_pp->isValid()) {
                    $pp_doc_Path = $ad_pp->store('temp','public'); 
                    $adult_pp_doc[] = $pp_doc_Path;
                }
            }
            session()->put('flight_adult_pp_doc', $adult_pp_doc);
        }
        
        if ($request->hasFile('child_pp_doc')) {
            
            $child_pp_doc = session()->get('flight_child_pp_doc', []);
            foreach ($request->file('child_pp_doc') as $ch_pp) {
                if ($ch_pp->isValid()) {
                    $pp_doc_Path = $ch_pp->store('temp','public'); 
                    $child_pp_doc[] = $pp_doc_Path;
                }
            }
            session()->put('flight_child_pp_doc', $child_pp_doc);
        }
        
        if ($request->hasFile('infant_pp_doc')) {
            
            $infant_pp_doc = session()->get('flight_inf_pp_doc', []);
            foreach ($request->file('infant_pp_doc') as $inf_pp) {
                if ($inf_pp->isValid()) {
                    $pp_doc_Path = $inf_pp->store('temp','public'); 
                    $infant_pp_doc[] = $pp_doc_Path;
                }
            }
            session()->put('flight_inf_pp_doc', $infant_pp_doc);
        }
        
        session(['flight_booking_data' => $request->except(['adult_pp_doc','child_pp_doc','infant_pp_doc'])]);
        
        $flight_booking_data = session('flight_booking_data');
        

        if($request->adult_gender){
            $adult_count = count($request->adult_gender);
        }else{$adult_count = 0;}
        if($request->child_gender){
            $child_count = count($request->child_gender);
        }else{$child_count = 0; }
        if($request->infant_gender){
            $infant_count = count($request->infant_gender);
        }else{$infant_count = 0; }
        
        session(['f_adult_count' =>$adult_count,'f_child_count' =>$child_count,'f_infant_count' =>$infant_count]);
        
        $TnC = TermsConditions::Where('service','=','GtFlight')->first();

        return view('home.flight-booking-review', compact('groupTicket','flight_booking_data','adult_count','child_count','infant_count','TnC'));
        
    }
    public function flightManualPayment(){

        if(session('flight_booking_data')){
            $flight_booking_data = session('flight_booking_data');
            $group_ticket_id = $flight_booking_data['groupTicketId'];
            $groupTicket = GroupTickets::findOrFail($group_ticket_id);
            
            $adult_count = session('f_adult_count');
            $child_count = session('f_child_count'); 
            $infant_count = session('f_infant_count');
            
            $manual_payment_detail = ManualPaymentDetails::Where('status','=','active')->first();
            
            return view('home.flight-manual-payment', compact('groupTicket','flight_booking_data','adult_count','child_count','infant_count','manual_payment_detail'));
        }
        return redirect('flights'); 
    }
    
    public function postFlightManualPayment(Request $request){
        
        $user_id = auth()->user()->id;
        $user = User::findOrFail($user_id);
        
        $flight_booking_data = session('flight_booking_data');
        
        $adults_count = session('f_adult_count');
        $childs_count = session('f_child_count');
        $infants_count = session('f_infant_count');
        $total_pax = $adults_count+$childs_count+$infants_count;
        
        $group_ticket_id = $flight_booking_data['groupTicketId'];
        $groupTicket = GroupTickets::findOrFail($group_ticket_id);
        
        $contact_no = $flight_booking_data['country_code']." ".$flight_booking_data['mobile'];
        $email_id = $flight_booking_data['email'];
        
        $price = $groupTicket->price;
        $infant_charge = $groupTicket->infant_charge;
        
        $amount = ($adults_count*$price)+($childs_count*$price)+($infants_count*$infant_charge);
        $vat = $amount/10;
        $additional_charge = 0;
        $total_amount = $amount+$vat+$additional_charge;
        $service = "GroupTicket";
        
        if(!($user->mobile)){
            $user->country = $flight_booking_data['country_code'];
            $user->mobile = $flight_booking_data['mobile'];
            $user->save();
        }
        
        $proof_image_path = $request->payment_proof_img->store('manualPayments','public');
        
        if($proof_image_path){
            
            $manual_payment = ManualPayments::create([  
                    'amount' => $total_amount,
                    'proof_id' => '',
                    'proof_image' => $proof_image_path,
                    'status' => 'Pending',
                    'service' =>$service,	
                ]);
            $manual_payment->manual_payment_id = "TXMNPY".$manual_payment->id.$user_id.rand(100,999);
            $manual_payment->save();
        
            $payment_log = PaymentLogs::create([
                    'user_id' => $user_id,
                    'amount' => $amount,
                    'vat' => $vat,
                    'additional_charge' => $additional_charge,
                    'total' => $total_amount,
                    'payment_mode' => 'Manual Payment',
                    'payment_status' => 'Pending',
                    'service' =>$service,	
                ]);
            $payment_log->payment_id = "TXPY".$payment_log->id.$user_id.rand(1000,9999);
            $payment_log->save();
            
            $pax_count = ['adults' => $adults_count, 'childs' => $childs_count, 'infants' => $infants_count];
            $flight_details = ['airline' => $groupTicket->airlines->airline,
                                'flight_no' => $groupTicket->flight_no,
                                'from' => $groupTicket->from_airport,
                                'to' => $groupTicket->to_airport,
                                'dep' => \Carbon\Carbon::parse($groupTicket->dep_date)->format('j M Y')." - ".$groupTicket->dep_time,
                                'arv' => \Carbon\Carbon::parse($groupTicket->arv_date)->format('j M Y')." - ".$groupTicket->arv_time];

            $group_booking = GroupTicketBookings::create([ 													
                    'user_id' => $user_id,
                    'group_ticket_id' => $group_ticket_id,
                    'amount' => $amount,
                    'payment_method' => 'Manual Payment',
                    'manual_payment_id' => $manual_payment->id,
                    'payment_reference' => $manual_payment->manual_payment_id,
                    'payment_status' => 'Pending',
                    'booking_status' => 'Pending',
                    'payment_log_id' => $payment_log->id,
                    'contact_no' => $contact_no,
                    'email_id' => $email_id,
                ]);
                
            $group_booking->booking_id = "TXFGT".$group_booking->id.$user_id.rand(1000,9999);
            $group_booking->flight = $flight_details;
            $group_booking->pax_count = $pax_count; 
            $group_booking->save();
            
            for($i=0;$i<$adults_count;$i++){
                if(session('flight_adult_pp_doc')[$i]){ 
                    $PP_Path = session('flight_adult_pp_doc')[$i];
                }else{ $PP_Path =""; }
                
                if($PP_Path != ""){
                    $pp_filename = basename($PP_Path); 
                    $new_PP_Path = 'flight-bookings/'.$pp_filename;
    
                    if(Storage::disk('public')->exists($PP_Path)) {
                        $PP_moved = Storage::disk('public')->move($PP_Path, $new_PP_Path);
                        if($PP_moved){
                            Storage::disk('public')->delete($PP_Path);
                            $PP_Path = $new_PP_Path;
                        }
                        else {
                            $PP_Path = "";
                        }
                    } else {
                        $PP_Path = "";
                    }
                }
        
                $adultPax = GroupTicketPassangers::create([ 										
                    'booking_id' => $group_booking->id,
                    'pax_type' => "Adult",
                    'f_name' => $flight_booking_data['adult_f_name'][$i],
                    'l_name' => $flight_booking_data['adult_l_name'][$i],
                    'gender' => $flight_booking_data['adult_gender'][$i],
                    'dob' => $flight_booking_data['adult_dob'][$i],
                    'nationality' => $flight_booking_data['adult_nationality'][$i],
                    'passport_no' => $flight_booking_data['adult_pp_no'][$i],
                    'pp_doe' => $flight_booking_data['adult_doe'][$i],
                    'passport_doc' => $PP_Path,
                ]);
            }
            
            for($i=0;$i<$childs_count;$i++){
                if(session('flight_child_pp_doc')[$i]){ 
                    $PP_Path = session('flight_child_pp_doc')[$i];
                }else{ $PP_Path =""; }
                
                if($PP_Path != ""){
                    $pp_filename = basename($PP_Path); 
                    $new_PP_Path = 'flight-bookings/'.$pp_filename;
    
                    if(Storage::disk('public')->exists($PP_Path)) {
                        $PP_moved = Storage::disk('public')->move($PP_Path, $new_PP_Path);
                        if($PP_moved){
                            Storage::disk('public')->delete($PP_Path);
                            $PP_Path = $new_PP_Path;
                        }
                        else {
                            $PP_Path = "";
                        }
                    } else {
                        $PP_Path = "";
                    }
                }
        
                $childPax = GroupTicketPassangers::create([ 										
                    'booking_id' => $group_booking->id,
                    'pax_type' => "Child",
                    'f_name' => $flight_booking_data['child_f_name'][$i],
                    'l_name' => $flight_booking_data['child_l_name'][$i],
                    'gender' => $flight_booking_data['child_gender'][$i],
                    'dob' => $flight_booking_data['child_dob'][$i],
                    'nationality' => $flight_booking_data['child_nationality'][$i],
                    'passport_no' => $flight_booking_data['child_pp_no'][$i],
                    'pp_doe' => $flight_booking_data['child_doe'][$i],
                    'passport_doc' => $PP_Path,
                ]);
            }
            
            for($i=0;$i<$infants_count;$i++){
                if(session('flight_inf_pp_doc')[$i]){ 
                    $PP_Path = session('flight_inf_pp_doc')[$i];
                }else{ $PP_Path =""; }
                
                if($PP_Path != ""){
                    $pp_filename = basename($PP_Path); 
                    $new_PP_Path = 'flight-bookings/'.$pp_filename;
    
                    if(Storage::disk('public')->exists($PP_Path)) {
                        $PP_moved = Storage::disk('public')->move($PP_Path, $new_PP_Path);
                        if($PP_moved){
                            Storage::disk('public')->delete($PP_Path);
                            $PP_Path = $new_PP_Path;
                        }
                        else {
                            $PP_Path = "";
                        }
                    } else {
                        $PP_Path = "";
                    }
                }
        
                $infantPax = GroupTicketPassangers::create([ 										
                    'booking_id' => $group_booking->id,
                    'pax_type' => "Infant",
                    'f_name' => $flight_booking_data['infant_f_name'][$i],
                    'l_name' => $flight_booking_data['infant_l_name'][$i],
                    'gender' => $flight_booking_data['infant_gender'][$i],
                    'dob' => $flight_booking_data['infant_dob'][$i],
                    'nationality' => $flight_booking_data['infant_nationality'][$i],
                    'passport_no' => $flight_booking_data['infant_pp_no'][$i],
                    'pp_doe' => $flight_booking_data['infant_doe'][$i],
                    'passport_doc' => $PP_Path,
                ]);
            }
            
            session()->forget('flight_booking_data');
            session()->forget('f_adult_count');
            session()->forget('f_child_count');
            session()->forget('f_infant_count');
            session()->forget('flight_adult_pp_doc');
            session()->forget('flight_child_pp_doc');
            session()->forget('flight_inf_pp_doc');
            
            return redirect('flight-booking-success/'.$group_booking->booking_id)->with('success','Flight Booking Success!');
            
        }
    }
    
    public function flightBookingSuccess($booking_id){
        $GT_booking_id = GroupTicketBookings::Where('booking_id','=',$booking_id)->pluck('id')->first();
        $GT_booking = GroupTicketBookings::findOrFail($GT_booking_id);
        if($GT_booking->user_id == auth()->user()->id){
            return view('home.flight-booking-success',compact('GT_booking'));
        }
        else{
            return redirect()->back();
        }
    }
    
    public function postFlightSearch(Request $request){
        
        /*$user_id = auth()->user()->id;
        $from = $request->from_dep;
        $to = $request->to_arv;
        $date = $request->travel_date;
        $adult = $request->adults;
        $child = $request->childs;
        $infant = $request->infants;
        
        $passengers = ['adults' => $adult, 'childs' => $child, 'infants' => $infant];
        
        $contact_no = $request->country_code." ".$request->mobile;
        
        $flight_search = FlightSearches::create([  						
                    'user_id' => $user_id,
                    'from' => $from,
                    'to' => $to,
                    'date' => $date,
                    'passengers' => $passengers,
                    'contact_no' => $contact_no
                ]);
        
        return redirect()->back()->with('serach_success','We will find it for you and get back you soon!');*/
        // dd($from." - ".$to." - ".$date." - ".$adult."/".$child."/".$infant);

        dd($request);
    }
    
    public function customizeTour($tour_id){
        
        $id = Tours::Where('tour_id','=',$tour_id)->pluck('id')->first();
        $tour = Tours::findOrFail($id);
        
        $sortedCountries = $this->countryCodeSetter();
        
        $userCountryCode = explode(" ",auth()->user()->country)[0];
        

        return view('home.customize-tour',compact('tour','sortedCountries','userCountryCode'));
    }
    
    public function customizeTourPacakage(Request $request){
        
        $contact_no = $request->country_code." ".$request->mobile;
        $email_id = $request->email;
        
        $adult = $request->adults;
        $child = $request->childs;
        $infant = $request->infants;
        
        $passengers = ['adults' => $adult, 'childs' => $child, 'infants' => $infant];
        
        $tour_enquiry = TourCustomizeEnquiries::create([
                    'user_id' => auth()->user()->id,
                    'tour_id' => $request->tour_id,
                    'no_of_days' => $request->days,
                    'travel_date' => $request->travel_date,
                    'passengers' => $passengers,
                    'instruction' => $request->instruction,
                    'contact_no' => $contact_no,
                    'email_id' => $email_id,
                ]);
        return redirect()->back()->with('success_msg','We will get back you soon!');
    }
    
    public function bookTour(Request $request){
        $adults = $request->adults;
        $childs = $request->childs;
        $infants = $request->infants;
        $tour_id = $request->tour_id;
        


        $sortedCountries = $this->countryCodeSetter();
        
        $userCountryCode = explode(" ",auth()->user()->country)[0]; 
        
        return view('home.tour-booking', compact('tour_id','adults','childs','infants','sortedCountries','userCountryCode'));
    }
    
    public function tourBooking(Request $request){
        
        $tour_id = $request->tour_id;
        $tour = Tours::findOrFail($tour_id);
        
        session()->forget('tour_adult_pp_doc'); 
        session()->forget('tour_child_pp_doc');
        session()->forget('tour_inf_pp_doc');
        session()->forget('tour_booking_data');
        session()->forget('t_adult_count');
        session()->forget('t_child_count');
        session()->forget('t_infant_count');
        
        if ($request->hasFile('adult_pp_doc')) {
            
            $adult_pp_doc = session()->get('tour_adult_pp_doc', []);
            foreach ($request->file('adult_pp_doc') as $ad_pp) {
                if ($ad_pp->isValid()) {
                    $pp_doc_Path = $ad_pp->store('temp','public'); 
                    $adult_pp_doc[] = $pp_doc_Path;
                }
            }
            session()->put('tour_adult_pp_doc', $adult_pp_doc);
        }
        
        if ($request->hasFile('child_pp_doc')) {
            
            $child_pp_doc = session()->get('tour_child_pp_doc', []);
            foreach ($request->file('child_pp_doc') as $ch_pp) {
                if ($ch_pp->isValid()) {
                    $pp_doc_Path = $ch_pp->store('temp','public'); 
                    $child_pp_doc[] = $pp_doc_Path;
                }
            }
            session()->put('tour_child_pp_doc', $child_pp_doc);
        }
        
        if ($request->hasFile('infant_pp_doc')) {
            
            $infant_pp_doc = session()->get('tour_inf_pp_doc', []);
            foreach ($request->file('infant_pp_doc') as $inf_pp) {
                if ($inf_pp->isValid()) {
                    $pp_doc_Path = $inf_pp->store('temp','public'); 
                    $infant_pp_doc[] = $pp_doc_Path;
                }
            }
            session()->put('tour_inf_pp_doc', $infant_pp_doc);
        }
        
        session(['tour_booking_data' => $request->except(['adult_pp_doc','child_pp_doc','infant_pp_doc'])]);
        
        $tour_booking_data = session('tour_booking_data');
        

        if($request->adult_gender){
            $adult_count = count($request->adult_gender);
        }else{$adult_count = 0;}
        if($request->child_gender){
            $child_count = count($request->child_gender);
        }else{$child_count = 0; }
        if($request->infant_gender){
            $infant_count = count($request->infant_gender);
        }else{$infant_count = 0; }
        
        session(['t_adult_count' =>$adult_count,'t_child_count' =>$child_count,'t_infant_count' =>$infant_count]);
        
        $TnC = TermsConditions::Where('service','=','Tour')->first();

        return view('home.tour-booking-review', compact('tour','tour_booking_data','adult_count','child_count','infant_count','TnC'));
    }
    
    public function tourManualPayment(){
        if(session('tour_booking_data')){
            $tour_booking_data = session('tour_booking_data');
            $tour_id = $tour_booking_data['tour_id'];
            $tour = Tours::findOrFail($tour_id);
            
            $adult_count = session('t_adult_count');
            $child_count = session('t_child_count'); 
            $infant_count = session('t_infant_count');
            
            $manual_payment_detail = ManualPaymentDetails::Where('status','=','active')->first();
            
            return view('home.tour-manual-payment', compact('tour','tour_booking_data','adult_count','child_count','infant_count','manual_payment_detail'));
        }
        return redirect('tours'); 
        
    }
    
    public function postTourManualPayment(Request $request){
        $user_id = auth()->user()->id;
        $user = User::findOrFail($user_id);
        
        $tour_booking_data = session('tour_booking_data');
        
        $adults_count = session('t_adult_count');
        $childs_count = session('t_child_count');
        $infants_count = session('t_infant_count');
        $total_pax = $adults_count+$childs_count+$infants_count;
        
        $tour_id = $tour_booking_data['tour_id'];
        $tour = Tours::findOrFail($tour_id);
        
        $contact_no = $tour_booking_data['country_code']." ".$tour_booking_data['mobile'];
        $email_id = $tour_booking_data['email'];
        
        $adult_price = $tour->price;
        $child_price = $tour->child_price;
        $infant_price = $tour->infant_price;
        
        $amount = ($adults_count*$adult_price)+($childs_count*$child_price)+($infants_count*$infant_price);
        $vat = $amount/10;
        $additional_charge = 0;
        $total_amount = $amount+$vat+$additional_charge;
        $service = "Tour";
        
        if(!($user->mobile)){
            $user->country = $tour_booking_data['country_code'];
            $user->mobile = $tour_booking_data['mobile'];
            $user->save();
        }
        
        $proof_image_path = $request->payment_proof_img->store('manualPayments','public');
        
        if($proof_image_path){
            
            $manual_payment = ManualPayments::create([  
                    'amount' => $total_amount,
                    'proof_id' => '',
                    'proof_image' => $proof_image_path,
                    'status' => 'Pending',
                    'service' =>$service,	
                ]);
            $manual_payment->manual_payment_id = "TXMNPY".$manual_payment->id.$user_id.rand(100,999);
            $manual_payment->save();
        
            $payment_log = PaymentLogs::create([
                    'user_id' => $user_id,
                    'amount' => $amount,
                    'vat' => $vat,
                    'additional_charge' => $additional_charge,
                    'total' => $total_amount,
                    'payment_mode' => 'Manual Payment',
                    'payment_status' => 'Pending',
                    'service' =>$service,	
                ]);
            $payment_log->payment_id = "TXPY".$payment_log->id.$user_id.rand(1000,9999);
            $payment_log->save();
            
            $pax_count = ['adults' => $adults_count, 'childs' => $childs_count, 'infants' => $infants_count];
            $tour_details = [
                                'title' => $tour->title,
                                'location' => $tour->location,
                                'start_date' => $tour->start_date,
                                'days' => $tour->days,
                            ];

            $tour_booking = TourBookings::create([ 													
                    'user_id' => $user_id,
                    'tour_id' => $tour_id,
                    'amount' => $amount,
                    'payment_method' => 'Manual Payment',
                    'manual_payment_id' => $manual_payment->id,
                    'payment_reference' => $manual_payment->manual_payment_id,
                    'payment_status' => 'Pending',
                    'booking_status' => 'Pending',
                    'payment_log_id' => $payment_log->id,
                    'contact_no' => $contact_no,
                    'email_id' => $email_id,
                ]);
                
            $tour_booking->booking_id = "TXTR".$tour_booking->id.$user_id.rand(1000,9999);
            $tour_booking->tour_details = $tour_details;
            $tour_booking->pax_count = $pax_count; 
            $tour_booking->save();
            
            for($i=0;$i<$adults_count;$i++){
                if(session('tour_adult_pp_doc')[$i]){ 
                    $PP_Path = session('tour_adult_pp_doc')[$i];
                }else{ $PP_Path =""; }
                
                if($PP_Path != ""){
                    $pp_filename = basename($PP_Path); 
                    $new_PP_Path = 'tour-bookings/'.$pp_filename;
    
                    if(Storage::disk('public')->exists($PP_Path)) {
                        $PP_moved = Storage::disk('public')->move($PP_Path, $new_PP_Path);
                        if($PP_moved){
                            Storage::disk('public')->delete($PP_Path);
                            $PP_Path = $new_PP_Path;
                        }
                        else {
                            $PP_Path = "";
                        }
                    } else {
                        $PP_Path = "";
                    }
                }
        
                $adultPax = TourPassengers::create([ 										
                    'booking_id' => $tour_booking->id,
                    'pax_type' => "Adult",
                    'f_name' => $tour_booking_data['adult_f_name'][$i],
                    'l_name' => $tour_booking_data['adult_l_name'][$i],
                    'gender' => $tour_booking_data['adult_gender'][$i],
                    'passport_doc' => $PP_Path,
                ]);
            }
            
            for($i=0;$i<$childs_count;$i++){
                if(session('tour_child_pp_doc')[$i]){ 
                    $PP_Path = session('tour_child_pp_doc')[$i];
                }else{ $PP_Path =""; }
                
                if($PP_Path != ""){
                    $pp_filename = basename($PP_Path); 
                    $new_PP_Path = 'tour-bookings/'.$pp_filename;
    
                    if(Storage::disk('public')->exists($PP_Path)) {
                        $PP_moved = Storage::disk('public')->move($PP_Path, $new_PP_Path);
                        if($PP_moved){
                            Storage::disk('public')->delete($PP_Path);
                            $PP_Path = $new_PP_Path;
                        }
                        else {
                            $PP_Path = "";
                        }
                    } else {
                        $PP_Path = "";
                    }
                }
        
                $childPax = TourPassengers::create([ 										
                    'booking_id' => $tour_booking->id,
                    'pax_type' => "Child",
                    'f_name' => $tour_booking_data['child_f_name'][$i],
                    'l_name' => $tour_booking_data['child_l_name'][$i],
                    'gender' => $tour_booking_data['child_gender'][$i],
                    'passport_doc' => $PP_Path,
                ]);
            }
            
            for($i=0;$i<$infants_count;$i++){
                if(session('tour_inf_pp_doc')[$i]){ 
                    $PP_Path = session('tour_inf_pp_doc')[$i];
                }else{ $PP_Path =""; }
                
                if($PP_Path != ""){
                    $pp_filename = basename($PP_Path); 
                    $new_PP_Path = 'tour-bookings/'.$pp_filename;
    
                    if(Storage::disk('public')->exists($PP_Path)) {
                        $PP_moved = Storage::disk('public')->move($PP_Path, $new_PP_Path);
                        if($PP_moved){
                            Storage::disk('public')->delete($PP_Path);
                            $PP_Path = $new_PP_Path;
                        }
                        else {
                            $PP_Path = "";
                        }
                    } else {
                        $PP_Path = "";
                    }
                }
        
                $childPax = TourPassengers::create([ 										
                    'booking_id' => $tour_booking->id,
                    'pax_type' => "Infant",
                    'f_name' => $tour_booking_data['infant_f_name'][$i],
                    'l_name' => $tour_booking_data['infant_l_name'][$i],
                    'gender' => $tour_booking_data['infant_gender'][$i],
                    'passport_doc' => $PP_Path,
                ]);
            }
            
            session()->forget('tour_booking_data');
            session()->forget('t_adult_count');
            session()->forget('t_child_count');
            session()->forget('t_infant_count');
            session()->forget('tour_adult_pp_doc');
            session()->forget('tour_child_pp_doc');
            session()->forget('tour_inf_pp_doc');
            
            return redirect('tour-booking-success/'.$tour_booking->booking_id)->with('success','Tour Booking Success!');
        }
    }
    
    public function tourBookingSuccess($booking_id){
        $tour_booking_id = TourBookings::Where('booking_id','=',$booking_id)->pluck('id')->first();
        $tour_booking = TourBookings::findOrFail($tour_booking_id);
        if($tour_booking->user_id == auth()->user()->id){
            return view('home.tour-booking-success',compact('tour_booking'));
        }
        else{
            return redirect()->back();
        }
    }
    
    public function bookHotel(Request $request){
        $adults = $request->adults;
        $childs = $request->childs;
        $infants = $request->infants;
        $hotel_id = $request->hotel_id;
        
        $checkIn = $request->checkin;
        $checkOut = $request->checkout;
        
        $hotel = Hotels::findOrFail($hotel_id);

        $sortedCountries = $this->countryCodeSetter();
        
        $userCountryCode = explode(" ",auth()->user()->country)[0]; 
        
        return view('home.hotel-booking', compact('hotel','hotel_id','adults','childs','infants','checkIn','checkOut','sortedCountries','userCountryCode'));
    }
    public function hotelBooking(Request $request){
        
        $hotel_id = $request->hotel_id;
        $hotel = Hotels::findOrFail($hotel_id);
        
        $check_in = $request->check_in;
        $check_out = $request->check_out;
        
        $date1 = \Carbon\Carbon::createFromFormat('Y-m-d', $check_in);
        $date2 = \Carbon\Carbon::createFromFormat('Y-m-d', $check_out);
        $total_nights =  $date1->diffInDays($date2);
        
        session()->forget('hotel_adult_pp_doc'); 
        session()->forget('hotel_child_pp_doc');
        session()->forget('hotel_inf_pp_doc');
        session()->forget('hotel_booking_data');
        session()->forget('h_adult_count');
        session()->forget('h_child_count');
        session()->forget('h_infant_count');
        
        if ($request->hasFile('adult_pp_doc')) {
            
            $adult_pp_doc = session()->get('hotel_adult_pp_doc', []);
            foreach ($request->file('adult_pp_doc') as $ad_pp) {
                if ($ad_pp->isValid()) {
                    $pp_doc_Path = $ad_pp->store('temp','public'); 
                    $adult_pp_doc[] = $pp_doc_Path;
                }
            }
            session()->put('hotel_adult_pp_doc', $adult_pp_doc);
        }
        
        if ($request->hasFile('child_pp_doc')) {
            
            $child_pp_doc = session()->get('hotel_child_pp_doc', []);
            foreach ($request->file('child_pp_doc') as $ch_pp) {
                if ($ch_pp->isValid()) {
                    $pp_doc_Path = $ch_pp->store('temp','public'); 
                    $child_pp_doc[] = $pp_doc_Path;
                }
            }
            session()->put('hotel_child_pp_doc', $child_pp_doc);
        }
        
        if ($request->hasFile('infant_pp_doc')) {
            
            $infant_pp_doc = session()->get('hotel_inf_pp_doc', []);
            foreach ($request->file('infant_pp_doc') as $inf_pp) {
                if ($inf_pp->isValid()) {
                    $pp_doc_Path = $inf_pp->store('temp','public'); 
                    $infant_pp_doc[] = $pp_doc_Path;
                }
            }
            session()->put('hotel_inf_pp_doc', $infant_pp_doc);
        }
        
        session(['hotel_booking_data' => $request->except(['adult_pp_doc','child_pp_doc','infant_pp_doc'])]);
        
        $total_nights_data = ['totalNights' => $total_nights];

        
        
        
        $hotel_booking_data = session('hotel_booking_data');
        $updated_hotel_bookingData = array_merge($hotel_booking_data, $total_nights_data);
        
        session(['hotel_booking_data' => $updated_hotel_bookingData]);
        
        $hotel_booking_data = session('hotel_booking_data');
        
        if($request->adult_gender){
            $adult_count = count($request->adult_gender);
        }else{$adult_count = 0;}
        if($request->child_gender){
            $child_count = count($request->child_gender);
        }else{$child_count = 0; }
        if($request->infant_gender){
            $infant_count = count($request->infant_gender);
        }else{$infant_count = 0; }
        
        session(['h_adult_count' =>$adult_count,'h_child_count' =>$child_count,'h_infant_count' =>$infant_count]);
        
        $TnC = TermsConditions::Where('service','=','Hotel')->first();

        return view('home.hotel-booking-review', compact('hotel','hotel_booking_data','total_nights','adult_count','child_count','infant_count','TnC'));
    }
    
    public function hotelManualPayment(){
        if(session('hotel_booking_data')){
            $hotel_booking_data = session('hotel_booking_data');
            $hotel_id = $hotel_booking_data['hotel_id'];
            $hotel = Hotels::findOrFail($hotel_id);

            $total_nights =  $hotel_booking_data['totalNights'];
        
            $adult_count = session('h_adult_count');
            $child_count = session('h_child_count'); 
            $infant_count = session('h_infant_count');
            
            $manual_payment_detail = ManualPaymentDetails::Where('status','=','active')->first();
            
            return view('home.hotel-manual-payment', compact('hotel','hotel_booking_data','adult_count','child_count','infant_count','total_nights','manual_payment_detail'));
        }
        return redirect('hotels'); 
    }
    
    public function postHotelManualPayment(Request $request){
        $user_id = auth()->user()->id;
        $user = User::findOrFail($user_id);
        
        $hotel_booking_data = session('hotel_booking_data');
        
        $adults_count = session('h_adult_count');
        $childs_count = session('h_child_count');
        $infants_count = session('h_infant_count');
        $total_pax = $adults_count+$childs_count+$infants_count;
        
        $hotel_id = $hotel_booking_data['hotel_id'];
        $hotel = Hotels::findOrFail($hotel_id);
        
        $check_in_date = $hotel_booking_data['check_in'];
        $check_out_date = $hotel_booking_data['check_out'];
        $total_nights =  $hotel_booking_data['totalNights'];
        
        $contact_no = $hotel_booking_data['country_code']." ".$hotel_booking_data['mobile'];
        $email_id = $hotel_booking_data['email'];
        
        $adult_price = $hotel->price_adult;
        $child_price = $hotel->price_child;
        $infant_price = $hotel->price_infant;
        
        $amount = ($adults_count*$adult_price*$total_nights)+($childs_count*$child_price*$total_nights)+($infants_count*$infant_price*$total_nights);
        $vat = $amount/10;
        $additional_charge = 0;
        $total_amount = $amount+$vat+$additional_charge;
        $service = "Hotel";
        
        if(!($user->mobile)){
            $user->country = $hotel_booking_data['country_code'];
            $user->mobile = $hotel_booking_data['mobile'];
            $user->save();
        }
        
        $proof_image_path = $request->payment_proof_img->store('manualPayments','public');
        
        if($proof_image_path){
            
            $manual_payment = ManualPayments::create([  
                    'amount' => $total_amount,
                    'proof_id' => '',
                    'proof_image' => $proof_image_path,
                    'status' => 'Pending',
                    'service' =>$service,	
                ]);
            $manual_payment->manual_payment_id = "TXMNPY".$manual_payment->id.$user_id.rand(100,999);
            $manual_payment->save();
        
            $payment_log = PaymentLogs::create([
                    'user_id' => $user_id,
                    'amount' => $amount,
                    'vat' => $vat,
                    'additional_charge' => $additional_charge,
                    'total' => $total_amount,
                    'payment_mode' => 'Manual Payment',
                    'payment_status' => 'Pending',
                    'service' =>$service,	
                ]);
            $payment_log->payment_id = "TXPY".$payment_log->id.$user_id.rand(1000,9999);
            $payment_log->save();
            
            $pax_count = ['adults' => $adults_count, 'childs' => $childs_count, 'infants' => $infants_count];
            $hotel_details = [
                                'title' => $hotel->title,
                                'location' => $hotel->location,
                                'address' => $hotel->address,
                            ];

            $hotel_booking = HotelBookings::create([ 													
                    'user_id' => $user_id,
                    'hotel_id' => $hotel_id,
                    'check_in' => $check_in_date,
                    'check_out' => $check_out_date,
                    'amount' => $amount,
                    'payment_method' => 'Manual Payment',
                    'manual_payment_id' => $manual_payment->id,
                    'payment_reference' => $manual_payment->manual_payment_id,
                    'payment_status' => 'Pending',
                    'booking_status' => 'Pending',
                    'payment_log_id' => $payment_log->id,
                    'contact_no' => $contact_no,
                    'email_id' => $email_id,
                ]);
                
            $hotel_booking->booking_id = "TXHT".$hotel_booking->id.$user_id.rand(1000,9999);
            $hotel_booking->hotel_details = $hotel_details;
            $hotel_booking->pax_count = $pax_count; 
            $hotel_booking->save();
            
            for($i=0;$i<$adults_count;$i++){
                if(session('hotel_adult_pp_doc')[$i]){ 
                    $PP_Path = session('hotel_adult_pp_doc')[$i];
                }else{ $PP_Path =""; }
                
                if($PP_Path != ""){
                    $pp_filename = basename($PP_Path); 
                    $new_PP_Path = 'hotel-bookings/'.$pp_filename;
    
                    if(Storage::disk('public')->exists($PP_Path)) {
                        $PP_moved = Storage::disk('public')->move($PP_Path, $new_PP_Path);
                        if($PP_moved){
                            Storage::disk('public')->delete($PP_Path);
                            $PP_Path = $new_PP_Path;
                        }
                        else {
                            $PP_Path = "";
                        }
                    } else {
                        $PP_Path = "";
                    }
                }
        
                $adultPax = HotelPassengers::create([ 										
                    'booking_id' => $hotel_booking->id,
                    'pax_type' => "Adult",
                    'f_name' => $hotel_booking_data['adult_f_name'][$i],
                    'l_name' => $hotel_booking_data['adult_l_name'][$i],
                    'gender' => $hotel_booking_data['adult_gender'][$i],
                    'passport_doc' => $PP_Path,
                ]);
            }
            
            for($i=0;$i<$childs_count;$i++){
                if(session('hotel_child_pp_doc')[$i]){ 
                    $PP_Path = session('hotel_child_pp_doc')[$i];
                }else{ $PP_Path =""; }
                
                if($PP_Path != ""){
                    $pp_filename = basename($PP_Path); 
                    $new_PP_Path = 'hotel-bookings/'.$pp_filename;
    
                    if(Storage::disk('public')->exists($PP_Path)) {
                        $PP_moved = Storage::disk('public')->move($PP_Path, $new_PP_Path);
                        if($PP_moved){
                            Storage::disk('public')->delete($PP_Path);
                            $PP_Path = $new_PP_Path;
                        }
                        else {
                            $PP_Path = "";
                        }
                    } else {
                        $PP_Path = "";
                    }
                }
        
                $childPax = HotelPassengers::create([ 										
                    'booking_id' => $hotel_booking->id,
                    'pax_type' => "Child",
                    'f_name' => $hotel_booking_data['child_f_name'][$i],
                    'l_name' => $hotel_booking_data['child_l_name'][$i],
                    'gender' => $hotel_booking_data['child_gender'][$i],
                    'passport_doc' => $PP_Path,
                ]);
            }
            
            for($i=0;$i<$infants_count;$i++){
                if(session('hotel_inf_pp_doc')[$i]){ 
                    $PP_Path = session('hotel_inf_pp_doc')[$i];
                }else{ $PP_Path =""; }
                
                if($PP_Path != ""){
                    $pp_filename = basename($PP_Path); 
                    $new_PP_Path = 'hotel-bookings/'.$pp_filename;
    
                    if(Storage::disk('public')->exists($PP_Path)) {
                        $PP_moved = Storage::disk('public')->move($PP_Path, $new_PP_Path);
                        if($PP_moved){
                            Storage::disk('public')->delete($PP_Path);
                            $PP_Path = $new_PP_Path;
                        }
                        else {
                            $PP_Path = "";
                        }
                    } else {
                        $PP_Path = "";
                    }
                }
        
                $childPax = HotelPassengers::create([ 										
                    'booking_id' => $hotel_booking->id,
                    'pax_type' => "Infant",
                    'f_name' => $hotel_booking_data['infant_f_name'][$i],
                    'l_name' => $hotel_booking_data['infant_l_name'][$i],
                    'gender' => $hotel_booking_data['infant_gender'][$i],
                    'passport_doc' => $PP_Path,
                ]);
            }
            
            session()->forget('hotel_booking');
            session()->forget('h_adult_count');
            session()->forget('h_child_count');
            session()->forget('h_infant_count');
            session()->forget('hotel_adult_pp_doc');
            session()->forget('hotel_child_pp_doc');
            session()->forget('hotel_inf_pp_doc');
            
            return redirect('hotel-booking-success/'.$hotel_booking->booking_id)->with('success','Hotel Booking Success!');
        }
    }
    
    public function hotelBookingSuccess($booking_id){
        $hotel_booking_id = HotelBookings::Where('booking_id','=',$booking_id)->pluck('id')->first();
        $hotel_booking = HotelBookings::findOrFail($hotel_booking_id);
        if($hotel_booking->user_id == auth()->user()->id){
            return view('home.hotel-booking-success',compact('hotel_booking'));
        }
        else{
            return redirect()->back();
        }
    }

}
