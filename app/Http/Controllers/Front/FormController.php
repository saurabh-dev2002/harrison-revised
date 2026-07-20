<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BecomeDealer;
use App\Models\ArchitectDesigner;
use App\Models\BecomeAssociate;
use App\Models\ContactUs;
use App\Models\Career;
use App\Models\Item;
use App\Models\Setting;
use App\Models\PoductInquiry;
use App\Models\Testimonial;
use App\Models\CareerOpening;
use App\Models\AllCountry;
use App\Models\AllState;
use App\Helpers\EmailHelper;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class FormController extends Controller
{
    public function becomeDealerForm() {
        $testimonials = Testimonial::orderBy('created_at','DESC')->whereStatus('1')->whereType('become-a-dealer')->get();
        $countries = $this->getAllCountries();
        return view('front.forms.become-a-dealer', compact('testimonials', 'countries'));
    }
    public function becomeDealer(Request $request) {
        
        $this->validate($request,[
            'first_name'=>'required|max:50',
            'last_name'=>'nullable|max:50',
            'email'=>'required|email|max:50',
            'phone'=>'required|numeric|digits_between:10,15',
            'country'=>'required|max:50',
            'state'=>'required|max:50',
            'city'=>'required|max:50',
            'address'=>'nullable|max:500',
            'message'=>'nullable|max:1000',
        ]);
        
        if($this->filterSpam($request->address)) {
            $msg = "Error! Please check you address.";
            return redirect()->back()->with('error', $msg);
        }

        if($this->filterSpam($request->message)) {
            $msg = "Error! Please check you comment message.";
            return redirect()->back()->with('error', $msg);
        }

        BecomeDealer::create([
            'first_name'=> $request->first_name,
            'last_name' => $request->last_name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'country'   => $request->country,
            'state'     => $request->state,
            'city'      => $request->city,
            'address'   => $request->address,
            'message'   => $request->message,
        ]);
        
        return redirect()->back()->with('success',__('Thank you for submit your details, we will get back to you shortly.'));
    }

    public function architectDesignerConnectForm() {
        $countries = $this->getAllCountries();
        return view('front.forms.architect-designer-connect', compact('countries'));
    }
    public function architectDesignerConnect(Request $request) {
        $this->validate($request,[
            'name'=>'required|max:50',
            'email'=>'required|email|max:50',
            'phone'=>'required|numeric|digits_between:10,15',
            'country'=>'required|max:50',
            'state'=>'required|max:50',
            'city'=>'required|max:50',
            'design_plans'=>'required|max:50',
        ]);

        ArchitectDesigner::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'phone' =>  $request->phone,
            'country'   =>  $request->country,
            'state'     =>  $request->state,
            'city'      =>  $request->city,
            'design_plans'=> $request->design_plans
        ]);
        
        return redirect()->back()->with('success',__('Thank you for submit your details, we will get back to you shortly.'));
    }

    public function becomeAssociateForm() {
        $countries = $this->getAllCountries();
        return view('front.forms.become-a-associate', compact('countries'));
    }
    public function becomeAssociate(Request $request) {
        
        $this->validate($request,[
            'first_name'=>'required|max:50',
            'last_name'=>'nullable|max:50',
            'email'=>'required|email|max:50',
            'phone'=>'required|numeric|digits_between:10,15',
            'country'=>'required|max:50',
            'state'=>'required|max:50',
            'city'=>'required|max:50',
            'i_am_a' => 'required|max:50',
        ]);

        BecomeAssociate::create([
            'first_name'=> $request->first_name,
            'last_name' => $request->last_name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'country'   => $request->country,
            'state'     => $request->state,
            'city'      => $request->city,
            'i_am_a'    => $request->i_am_a,
        ]);
        
        return redirect()->back()->with('success',__('Thank you for submit your details, we will get back to you shortly.'));
    }

    public function contactForm()
    {
        $countries = $this->getAllCountries();
        return view('front.forms.contact-us', compact('countries'));
    }

    public function contactSave(Request $request) {
        
        $request->validate([
            'name' => 'required|max:50',
            'email' => 'required|email|max:50',
            'phone' => 'required|max:50|digits_between:10,15',
            'country'=>'required|max:50',
            'state'=>'required|max:50',
            'city'=>'required|max:50',
            'message' => 'max:1000',
        ]);

        if($this->filterSpam($request->message)) {
            $msg = "Error! Please check you comment message.";
            return redirect()->back()->with('error', $msg);
        }

        ContactUs::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'country'   => $request->country,
            'state'     => $request->state,
            'city'      => $request->city,
            'message'   => $request->message,
        ]);

        // return redirect()->back()->with('success',__('Thank you for contacting with us, we will get back to you shortly.'));
        
        // send custom mail to admin
            $setting = Setting::first();
            $to = $setting->contact_email;

            $data['name'] = $request->name;
            $data['email'] = $request->email;
            $data['phone'] = $request->phone;
            $data['message'] = $request->message??$request->comment??"";

            $body = view('emails.contact-admin', compact('data'))->render();
            $emailData = [
                'to' => $to,
                'subject' => $setting->title.": Query Received ".$request->name,
                'body' => $body,
            ];

            $email = new EmailHelper();
            $email->sendCustomMail($emailData);
        // send custom mail to admin

        return redirect()->back()->with('success',__('Thank you for contacting with us, we will get back to you shortly.'));
    }

    public function careerForm()
    {
        $openings = CareerOpening::whereStatus('1')->orderBy('sort_order', 'ASC')->get();
        $countries = $this->getAllCountries();
        return view('front.forms.career', compact('openings', 'countries'));
    }

    public function careerSave(Request $request) {
        
        $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|max:50',
            'mobile' => 'required|string|min:8|max:14',
            'dob' => 'required|date',
            'gender' => 'required|in:Male,Female',
            'country' => 'required|string',
            'state' => 'required|string',
            'city' => 'required|string',
            'designation' => 'required|string',
            'highest_education' => 'required',
            'total_experince' => 'required',
            'preferred_location' => 'nullable|string',
            'current_designation' => 'required|string',
            'current_employer' => 'required|string',
            'current_annual_ctc' => 'nullable|numeric',
            'resume' => 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);

        $resume = "";

        if($request->has('resume')) {
            $filename = time().'_'.substr($request->file('resume')->getClientOriginalName(), -50);  

            $request->file('resume')->move('assets/resumes',$filename);
            $resume = 'assets/resumes/'.$filename;
        }

        $data = [
            'name'                      =>  $request->name,
            'email'                     =>  $request->email,
            'phone'                     =>  $request->mobile,
            'dob'                       =>  $request->dob,
            'gender'                    =>  $request->gender,
            'country'                   =>  $request->country,
            'state'                     =>  $request->state,
            'city'                      =>  $request->city,
            'designation'               =>  $request->designation,
            'highest_education'         =>  $request->highest_education,
            'total_experince'           =>  $request->total_experince,
            'prefered_location'         =>  $request->prefered_location,
            'current_designation'       =>  $request->current_designation,
            'current_employer'          =>  $request->current_employer,
            'current_annual_ctc'        =>  $request->current_annual_ctc,
            'resume'                    =>  $resume,
        ];

        Career::create($data);

        // send custom mail to admin
            $setting = Setting::first();
            $to = $setting->hr_email;

            $body = view('emails.career-admin', compact('data'))->render();
            
            $emailData = [
                'to' => $to,
                'subject' => $data['name'].' applied for '.$data['designation'].' on '. $setting->title,
                'body' => $body,
            ];
            if($resume) {
                $emailData['attechment'] = public_path($resume);
            }

            $email = new EmailHelper();
            $email->sendCustomMail($emailData);
        // send custom mail to admin

        return redirect()->back()->with('success',__('Thank you for contacting with us, we will get back to you shortly.'));
    }

    public function productInquiry($id, Request $request) {

        $validator = Validator::make($request->all(), [
            'name' => 'required|max:50',
            'email' => 'required|email|max:50',
            'phone' => 'required|max:50',
            'country' => 'required|max:50',
            'state' => 'required|max:50',
            'city' => 'required|max:50',
            'message' => 'nullable|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                        'errors' => $validator->errors()->all()
                    ]);
        }

        if($this->filterSpam($request->message)) {
            $msg = "Error! Please check you comment message.";
            return response()->json(['message' => $msg , 'status' => false]);
        }

        if($this->filterSpam($request->address)) {
            $msg = "Error! Please check you address.";
            return response()->json(['message' => $msg , 'status' => false]);
        }

        $item = Item::find($id);
        if($item) {

            $data = $request->all();
            $data['item_id'] = $item->id;
            $data['item'] = json_encode([
                'id'                =>      $item->id,
                'category_id'       =>      $item->category_id,
                'name'              =>      $item->name,
                'sku'               =>      $item->sku,
                'photo'             =>      $item->photo,
                'thumbnail'         =>      $item->thumbnail,
                'stock'             =>      $request->stock,
                'discount_price'    =>      $request->discount_price,
                'previous_price'    =>      $request->previous_price,
            ]);

            PoductInquiry::create($data);

             // send custom mail to admin
             $setting = Setting::first();
             $to = $setting->contact_email;
 
             $body = view('emails.inquiry-admin', compact('data', 'item'))->render();
             $emailData = [
                 'to' => $to,
                 'subject' => $setting->title.": Product Inquiry Received | ".$request->name,
                 'body' => $body,
             ];
 
             $email = new EmailHelper();
             $email->sendCustomMail($emailData);
         // send custom mail to admin

            $msg = "Thank you for submitting your inquiry for this product. We will get in touch with you soon!";
            return response()->json(['message' => $msg , 'status' => true]);
        }

        $msg = "Error! Somthing went wrong.";
        return response()->json(['message' => $msg , 'status' => false]);
    }

    public function getAllCountries() {
        $countries = AllCountry::whereStatus('1')->orderBy('name', 'ASC')->get();

        if(\Request::ajax()) {
            return response()->json(['total' => $countries->count(), 'countries' => $countries], 200);
        }

        return $countries;
    }

    public function getCountryStates($country) {
        $country = AllCountry::whereId($country)->orWhereName($country)->whereStatus('1')->first();

        if($country) {
            $states = $country->status('1')->orderBy('name', 'ASC')->get();

            return response()->json(['total' => $states->count(), 'states' => $states], 200);
        }

        return response()->json(['message' => "Country not found!"], 400);
    }

    public function getAllStates($country_id) {
        $country = AllCountry::whereId($country_id)->orWhere('name', $country_id)->whereStatus('1')->first();

        if($country) {
            $states = $country->states()->select('id', 'name')->whereStatus('1')->orderBy('name', 'ASC')->get();

            return response()->json(['total' => $states->count(), 'states' => $states], 200);
        }

        return response()->json(['message' => "Country not found!"], 400);
    }

    public function getAllCities($state_id) {
        $state = AllState::whereId($state_id)->orWhere('name', $state_id)->whereStatus('1')->first();

        if($state) {
            $cities = $state->cities()->select('id', 'name')->whereStatus('1')->orderBy('name', 'ASC')->get();

            return response()->json(['total' => $cities->count(), 'cities' => $cities], 200);
        }

        return response()->json(['message' => "State not found!"], 400);
    }

    public function filterSpam($message) {
        $status = false;

        $spam_words = ["spam", "http", "www", ".com", ".mx", ".org",
        ".net", ".co.uk",
        ".jp", ".ch", ".info", ".me",
        ".mobi", ".us", ".biz", ".ca",
        ".ws", ".ag",".com.co", ".net.co",
        ".com.ag", ".net.ag", ".it", ".fr",
        ".tv", ".am", ".asia", ".at", ".be",
        ".cc", ".de", ".es", ".com.es", ".eu",
        ".fm", ".in", ".tk", ".com.mx", ".nl", 
        ".nu", ".tw", ".vg", "sex", "porn", "fuck",
        "buy", "dating", "viagra", "money", "dollars",
        "payment", "website", "games", "toys", "poker",
        "cheap", "href","nude","cam","penis","pills",
        "sale","cheapest", "script",'Mod', 'Owner',
        'Mawd', 'M0d', '0wner','090','080','081','070','
        091','0-','+','80','81','70','91','dot','f*ck',
        'bitch','ww','cum','hacker','pussy', '<','>'
        ];

        foreach ($spam_words as $word) {
            if (Str::contains(strtolower($message), $word)) {
                $status = true;
                break;
            }
        }

        return $status;
    }
}