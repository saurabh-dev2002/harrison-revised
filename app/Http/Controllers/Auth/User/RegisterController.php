<?php

namespace App\Http\Controllers\Auth\User;


use App\{
    Http\Requests\UserRequest,
    Http\Controllers\Controller,
    Repositories\Front\UserRepository
};
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Helpers\EmailHelper;

class RegisterController extends Controller
{

    /**
     * Constructor Method.
     *
     * Setting Authentication
     *
     * @param  \App\Repositories\Back\UserRepository $repository
     *
     */
    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
    }


    public function showForm()
    {
      return view('user.auth.register');
    }


    public function register(UserRequest $request)
    {   
        $request->validate([
            'email' => 'required|email|unique:users,email'
        ]);
        $this->repository->register($request);

        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {

            // send register mail to user
            $body = view('emails.register-user', ['user' => Auth::user()])->render();
            $emailData = [
                'to' => EmailHelper::getEmail(),
                'subject' => "Harrison Registration Confirmed!",
                'body' => $body,
            ];

            $email = new EmailHelper();
            $email->sendCustomMail($emailData);
            // send register mail to user

            if($request->has('phone')) :
                // send register SMS to user
                try {
                    /*$url = 'https://www.perfectbulksms.co.in/Sendsms.aspx';
                    $params = array(
                        'ApiKey' => 'c2VxZWJ5aGV5bXZqZWRo',
                        'EntityID' => '1201160378903457730',
                        'SenderID' => 'RPLOCK',
                        'TemplateID' => '1107167826579698336',
                        'Mobileno' => $request->phone,
                        'Message'   =>  'Thanks for registering on our website! We appreciate your interest and look forward to providing you with the best possible experience. Harrison Locks R P Locks Company',
                    );*/
                    $url = 'https://japi.instaalerts.zone/httpapi/QueryStringReceiver';
                    $params = array(
                        'ver' => '1.0',
                        'encrpt' => '0',
                        'key' => 'XGbelXVKN3znKAZNkghdmQ==',
                        'dlt_entity_id' => '1201160378903457730',
                        'send' => 'RPLOCK',
                        'dlt_template_id' => '1107167826579698336',
                        'dest' => $request->phone,
                        'text'   =>  'Thanks for registering on our website! We appreciate your interest and look forward to providing you with the best possible experience. Harrison Locks R P Locks Company',
                    );
                    
                    $url .= '?' . http_build_query($params);
                    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                    $response = curl_exec($ch);
                    
                } catch (\Throwable $th) {
                    // throw $th;
                }
            // End register SMS to user
            endif;

            // Async Orders
                Order::where('user_email', $request->email)->update(['user_id' => Auth::user()->id]);
            // End async orders

            Session::flash('success',__('Account Register Successfully!'));
            return redirect()->intended(route('user.dashboard'));

        }

        Session::flash('success',__('Account Register Successfully please login'));
        return redirect()->back();
        
    }
    


    public function verify($token)
    {
        $user = User::where('email_token',$token)->first();
       
        if($user){
            
            Auth::login($user);
            
            return redirect(route('user.dashboard'));
        }else{
            return redirect(route('user.login'));
        }
    }



}
