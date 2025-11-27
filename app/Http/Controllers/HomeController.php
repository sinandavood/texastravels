<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
use App\Models\Hotels;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
     
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
     
    public function newUser(){
        $user = auth()->user();
        
        if($user->user_id == ""){
            $user->user_id = "TX".strtoupper($user->name[0]).strtoupper($user->name[-1]).rand(100,999).$user->id.rand(100,999);
            $user->user_type = "User";
            $user->status = "1";
            $user->save();
            
            return redirect('/');
        }
    }
    
    public function index()
    {
        if(auth()->user()){
            if (auth()->user()->user_type == "Admin"){
                return redirect('/admin-access/dashboard');
            }
            else{
                return redirect('/my-profile');
            }
        }
        return view('home.home');
    }
    public function about(){
        return view('home.about');
    }
    public function contact(){
        return view('home.contact');
    }
    public function faqs(){
        return view('home.faqs');
    }
    public function terms(){
        return view('home.terms-conditions');
    }
    public function privacy(){
        return view('home.privacy');
    }
    public function disclaimer(){
        return view('home.disclaimer');
    }
    public function refund(){
        return view('home.refund');
    }
    public function postMessage(Request $request){
        $message = ContactMessages::create([
                    'name' => $request->name,
                    'email' => $request->email_id,
                    'mobile' => $request->mobile,
                    'message' => $request->messages,
                    'subject' =>'',
                ]);
        return redirect()->back()->with('contact_success_msg','Your message has sent. Get back you soon!');
    }
    public function visa(){
        $visa_countries = VisaCountries::Where('status','=','Active')->get();
        return view('home.visa',compact('visa_countries'));
    }
    public function visaSelect($country_id){
        $visa_country = VisaCountries::Where('country_id','=',$country_id)->get();
        $visa_types = VisaTypes::Where('visa_countries_id','=',$visa_country[0]->id)->Where('status','=','Active')->get();

        return view('home.visa-select',compact('visa_country','visa_types'));
    }
    public function visaDetails($visa_id){
        $visa_type_id = VisaTypes::Where('visa_type_id','=',$visa_id)->get()[0]->id;
        $visa_type_details = VisaTypes::findOrFail($visa_type_id);
        $visa_country = VisaCountries::findOrFail($visa_type_details->visa_countries_id);
        
        $visa_packs = VisaPacks::Where('visa_types_id','=',$visa_type_id)->Where('status','=','Active')->get();
        
        return view('home.visa-details',compact('visa_type_details','visa_country','visa_packs'));
    }
    public function services(){
        $services = Services::Where('status','=','Active')->get();
        return view('home.services',compact('services'));
    }
    public function serviceDetails($service_id){
        $service = Services::Where('service_id','=',$service_id)->get();
        return view('home.service-detail',compact('service'));
    }
    public function tours(){
        $tours = Tours::Where('status','=','Active')->get();
        $tour_countries = TourCountries::all();
        return view('home.tours',compact('tours','tour_countries'));
    }
    public function tourDetails($id){
        $tour_id = Tours::Where('tour_id','=',$id)->pluck('id')->first();
        
        $tour = Tours::findOrFail($tour_id);
        
        return view('home.tour-details',compact('tour'));
    }
    public function tourGallery($id){
        $tour_id = Tours::Where('tour_id','=',$id)->pluck('id')->first();
        
        $tour = Tours::findOrFail($tour_id);
        
        return view('home.tour-gallery',compact('tour'));
    }
    
    public function flights(){
        $group_tickets = GroupTickets::latest()->get();
        return view('home.flights',compact('group_tickets'));
    }
    public function hotels(){
        $hotels = Hotels::Where('status','=','Active')->orderBy('id')->get();
        return view('home.hotels',compact('hotels'));
    }
    
    
    public function agentdashboard(){
        return view('agent.dashboard');
    }

    public function searchAirports(Request $request){
        $code_key = strtoupper($request->key);
        $airports = DB::table('airports')->where('cityName', 'LIKE', "%".$request->key."%")
                    ->orwhere('code', 'LIKE', "%".$code_key."%")
                    ->orwhere('cityCode', 'LIKE', "%".$code_key."%")
                    ->limit(10)
                    ->get();

        return response()->json($airports);
    }
    
}
