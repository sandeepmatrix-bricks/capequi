<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;


use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use GuzzleHttp\Client;



class HomeController extends Controller
{
    public function esg_show()
    {
        return view('esg');
    }
    public function homeShow()
    {
        $banner_details = DB::table('banner')
            ->where('status', '1')
            ->get();

        $application_home_details = DB::table('products_application')
            ->where('home_status', '1')
            ->get();

        $event_home_details = DB::table('event_news')
            ->where('home_status', '1')
            ->orderBy('priority', 'asc')
            ->limit(3)
            ->get();

        $about_home_list = DB::table('about_home')
            ->first();

        $about_img_list = DB::table('about_image')
            ->first();

        return view('welcome', compact('banner_details','application_home_details','event_home_details',
        'about_home_list','about_img_list'));
    }
    
    public function about_us_show()
    {
        return view('about');
    }
    public function contact_us_show()
    {
        return view('contact-us');
    }
    public function career_show()
    {
        return view('career');
    }
    
    public function privacy_policy_show()
    {
        return view('privacy-policy');
    }
    
    // public function brand_details_show($id)
    // {
    //     $brand_id = $id;
    //     $fetch_brand_details = DB::table('products_brands')
    //                         ->where('id','=',$brand_id)
    //                         ->first();
                            
    //     $fetch_brand_properties = DB::table('brand_properties')
    //                             ->where('brand_id','=',$brand_id)
    //                             ->get();
        
    //     $fetch_brand_advantages = DB::table('brand_advantages')
    //                             ->where('brand_id','=',$brand_id)
    //                             ->get();
                                
    //     $fetch_brand_accordians = DB::table('brand_accordians')
    //                             ->where('brand_id','=',$brand_id)
    //                             ->get();
                                
    //     return view('brand',compact('fetch_brand_details','fetch_brand_properties','fetch_brand_advantages','fetch_brand_accordians'));
    // }
    
    
        public function brand_details_show($slug)
    {
        
        $brand_id = DB::table('products_brands')
                            ->where('slug','=',$slug)
                            ->first();
        
        $brand_id = $brand_id->id;

        $fetch_brand_details = DB::table('products_brands')
                            ->where('slug','=',$slug)
                            ->first();
     
$applications = DB::table('products_application')
        ->orderBy('title', 'asc')
        ->get();
                       
        $fetch_brand_properties = DB::table('brand_properties')
                                ->where('brand_id','=',$brand_id)
                                ->get();
        
        $fetch_brand_advantages = DB::table('brand_advantages')
                                ->where('brand_id','=',$brand_id)
                                ->get();
                                
        $fetch_brand_accordians = DB::table('brand_accordians')
                                ->where('brand_id','=',$brand_id)
                                ->where('status','=',1)
                                ->get();
                                
        return view('brand',compact('fetch_brand_details','fetch_brand_properties','fetch_brand_advantages','fetch_brand_accordians','applications'));
    }
    


    
    
    
    public function news_events_show()
    {
        $fetch_event_details = DB::table('event_news')
                             ->orderBy('priority', 'asc')
                            ->get();
        return view('news-and-events',compact('fetch_event_details'));
    }
    
    public function solutions_show()
    {
        $fetch_solution_details = DB::table('solution_details')
                                ->where('id','=',1)
                                ->first();
        $fetch_all_brands = DB::table('products_brands')
                            ->where('solution_status','=',1)
                            ->get();
        return view('solutions',compact('fetch_solution_details','fetch_all_brands'));
    }
    
    
    public function application_details_show($slug)
    {
        
        // dd($slug);
        
        $product_slug = DB::table('products_application')
                            ->where('slug','=',$slug)
                            ->first();
        
        $id = $product_slug->id;
        
        $fetch_application_details = DB::table('products_application')
                                    ->where('id','=',$id)
                                    ->first();
                                    
        //  dd($fetch_application_details);                           
        $fetch_all_brands = DB::table('application_brands')
                            ->where('product_application_id','=',$id)
                            ->where('status','=',1)
                            ->get();
                            
                            
        return view('application',compact('fetch_all_brands','fetch_application_details'));
    }
    
    
    public function news_events_details_show($slug)
    {
        $fetch_event_details = DB::table('event_news')
                            ->where('slug','=',$slug)
                            ->first();
        $fetch_event_images = DB::table('event_image')
                            ->where('event_id','=',$fetch_event_details->id)
                            ->get();
        
        return view('event-details',compact('fetch_event_images','fetch_event_details'));
    }
    public function sustainability_show()
    {
        return view('sustainability');
    }
    public function search_result_show()
    {
        return view('search-result');
    }
    
    

public function contact_us_show_submit(Request $request)
{
    // ----------------------------------
    // 1️⃣ Validation + Honeypot
    // ----------------------------------
    $request->validate([
        'website'      => 'max:0', // honeypot
        'first_name'   => 'required|regex:/^[a-zA-Z]+$/',
        'last_name'    => 'required|regex:/^[a-zA-Z]+$/',
        'email_id'     => 'required|email',
        'phone_number' => 'required',
    ]);

    // ----------------------------------
    // 2️⃣ Google reCAPTCHA Verification
    // ----------------------------------
    $captchaResponse = Http::asForm()->post(
        'https://www.google.com/recaptcha/api/siteverify',
        [
            'secret'   => '6Le21pYrAAAAABkwiB7beW5cpcYhsdSPChefOvaW',
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]
    );

    $captchaResult = $captchaResponse->json();

    if (!($captchaResult['success'] ?? false)) {
        return back()
            ->withErrors(['captcha' => 'reCAPTCHA verification failed'])
            ->withInput();
    }

    // ----------------------------------
    // 3️⃣ IP & Location Detection
    // ----------------------------------
    $ip = $request->ip();
    $city = $region = $country = null;

    try {
        $location = Http::timeout(5)->get("https://ipinfo.io/{$ip}/json")->json();
        $city    = $location['city'] ?? null;
        $region  = $location['region'] ?? null;
        $country = $location['country'] ?? null;
    } catch (\Exception $e) {
        // fail silently
    }

    // ----------------------------------
    // 4️⃣ Prepare Data
    // ----------------------------------
    $values = [
        'first_name'   => $request->input('first_name'),
        'last_name'    => $request->input('last_name'),
        'email_id'     => $request->input('email_id'),
        'phone_number' => $request->input('phone_number'),
        'intro'        => $request->input('intro'),
        'ip_address'   => $ip,
        'city'         => $city,
        'region'       => $region,
        'country'      => $country,
        'created_at'   => now(),
        'updated_at'   => now(),
    ];

    // ----------------------------------
    // 5️⃣ Email Content (Blade)
    // ----------------------------------
    $emailContent = View::make('contact-us-submission', $values)->render();

    // ----------------------------------
    // 6️⃣ Microsoft Graph – Get Token
    // ----------------------------------
    $client = new Client();

    $tokenResponse = $client->post(
        'https://login.microsoftonline.com/7c3cfd27-9326-4522-b203-d979fca7aec4/oauth2/v2.0/token',
        [
            'form_params' => [
                'client_id'     => 'd764af13-8608-427c-8fad-3366667ed8d6',
                'client_secret' => 'yRu8Q~m.9ThvRd.qmiPkWoesuSPrIXa~LnO1jb3j',
                'scope'         => 'https://graph.microsoft.com/.default',
                'grant_type'    => 'client_credentials',
            ]
        ]
    );

    $accessToken = json_decode(
        $tokenResponse->getBody()->getContents(),
        true
    )['access_token'];

    // ----------------------------------
    // 7️⃣ Send Email (with CC)
    // ----------------------------------
    $client->post(
        'https://graph.microsoft.com/v1.0/users/support1@capequi.com/sendMail',
        [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type'  => 'application/json',
            ],
            'json' => [
                'message' => [
                    'subject' => 'Capequi - Contact Submission',
                    'body' => [
                        'contentType' => 'HTML',
                        'content'     => $emailContent,
                    ],
                    'toRecipients' => [
                        ['emailAddress' => ['address' => 'support1@capequi.com']],
                    ],
                    
                ],
            ],
        ]
    );

    // ----------------------------------
    // 8️⃣ Store in Database
    // ----------------------------------
    DB::table('contact_us_submission')->insert($values);

    // ----------------------------------
    // 9️⃣ Redirect
    // ----------------------------------
    return redirect()->route('thank_you_show');
}


    public function thank_you_show()
    {
        return view('thank-you');
    }
    
    
    public function send_otp(Request $request){
        
        // dd($request);
      
        $name = $request->input('name');
        $phone = $request->input('phone_no');
        $email = $request->input('email');
        $brand_title = $request->input('brand_title');
        $accordian_name = $request->input('accordian_name');

        // Generate OTP
        $otp = rand(100000, 999999);

        // Store OTP and email in session
        Session::put('otp', $otp);
        Session::put('email', $email);

        
        
        $data = [
            'user_name' => $name,
            'user_email' => $email,
            'phone' => $phone,
            'otp' => $otp
        ];
        
     
        if ($brand_title) {
            $data['brand_title'] = $brand_title;
            $data['accordian_name'] = $accordian_name;
        }
        
        $emailContent = View::make('otp-send-mail', $data)->render();
        $emailContent2 = View::make('user-info-send-mail', $data)->render();

        $client = new Client();
$response = $client->post("https://login.microsoftonline.com/7c3cfd27-9326-4522-b203-d979fca7aec4/oauth2/v2.0/token", [
    'form_params' => [
        'client_id' => 'd764af13-8608-427c-8fad-3366667ed8d6',
        'client_secret' => 'yRu8Q~m.9ThvRd.qmiPkWoesuSPrIXa~LnO1jb3j',
        'scope' => 'https://graph.microsoft.com/.default',
        'grant_type' => 'client_credentials',
    ]
]);

// Get the access token from the response
$accessToken = json_decode($response->getBody()->getContents())->access_token;

// Step 4: Send the email via Microsoft Graph API with the Blade-rendered content
$response1 = $client->post('https://graph.microsoft.com/v1.0/users/support1@capequi.com/sendMail', [
    'headers' => [
        'Authorization' => 'Bearer ' . $accessToken,
        'Content-Type' => 'application/json',
    ],
    'json' => [
        'message' => [
            'subject' => 'Capequi - OTP Verification',
            'body' => [
                'contentType' => 'HTML', // You can change this to 'HTML' if your Blade view contains HTML
                'content' => $emailContent, // Pass the rendered view here
            ],
            'toRecipients' => [
                ['emailAddress' => ['address' => $email]],
            ],
        ],
    ],
]);

$response2 = $client->post('https://graph.microsoft.com/v1.0/users/support1@capequi.com/sendMail', [
    'headers' => [
        'Authorization' => 'Bearer ' . $accessToken,
        'Content-Type' => 'application/json',
    ],
    'json' => [
        'message' => [
            'subject' => 'Capequi - OTP Verification',
            'body' => [
                'contentType' => 'HTML', // You can change this to 'HTML' if your Blade view contains HTML
                'content' => $emailContent2, // Pass the rendered view here
            ],
            'toRecipients' => [
                ['emailAddress' => ['address' => 'support1@capequi.com']],
            ],
        ],
    ],
]);
        
        
        // $email_send = Mail::send('otp-send-mail', $data, function($message) use ($data,$email) {
        // $message->to($email, 'Capequi')->subject
        //     ('OTP Verification');
        //  $message->from('support1@capequi.com','capequi');
        //  });
         
         
        //  Mail::send('otp-send-mail', $data, function($message) use ($data) {
        //      $message->to('shweta@matrixbricks.com', 'Capequi')->subject
        //         ('OTP Verification');
        //      $message->from('support1@capequi.com','capequi');
        //   });
      
      
        // Mail::send('user-info-send-mail', $data, function ($message) use ($data) {
        //     $message->to('hetvishethcapequi@gmail.com', 'Capequi')->subject('User Details');
        //     $message->from('support1@capequi.com', 'Capequi');
        // });


        // Mail::send('user-info-send-mail', $data, function ($message) use ($data) {
        //     $message->to('deven@matrixbricks.com', 'Capequi')->subject('User Details');
        //     $message->from('support1@capequi.com', 'Capequi');
        // });
        //  Mail::send('user-info-send-mail', $data, function ($message) use ($data) {
        //     $message->to('shweta@matrixbricks.com', 'Capequi')->subject('User Details');
        //     $message->from('support1@capequi.com', 'Capequi');
        // });


        if ($response1) {
            return response()->json(['status' => 'success', 'message' => 'OTP sent']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Failed to send OTP']);
        }
    }
    

    
    public function otp_verify(Request $request)
    {
        // Validate the request
        

        // Fetch the OTP from the session (or a database, depending on your implementation)
        $storedOtp = Session::get('otp');  // assuming you stored the OTP in the session
        $email = $request->email;
        $inputOtp = $request->otp;
        
        $data = [
            'brochure_download' => $request->brochure_download,
            
        ];
        
        
        // Check if the OTP is valid
        if ($storedOtp == $inputOtp) {
            // OTP is valid, perform the desired action (e.g., send datasheet)
            
            $emailContent = View::make('otp-verify-mail', $data)->render();

        $client = new Client();
$response = $client->post("https://login.microsoftonline.com/7c3cfd27-9326-4522-b203-d979fca7aec4/oauth2/v2.0/token", [
    'form_params' => [
        'client_id' => 'd764af13-8608-427c-8fad-3366667ed8d6',
        'client_secret' => 'yRu8Q~m.9ThvRd.qmiPkWoesuSPrIXa~LnO1jb3j',
        'scope' => 'https://graph.microsoft.com/.default',
        'grant_type' => 'client_credentials',
    ]
]);

// Get the access token from the response
$accessToken = json_decode($response->getBody()->getContents())->access_token;

// Step 4: Send the email via Microsoft Graph API with the Blade-rendered content
$response1 = $client->post('https://graph.microsoft.com/v1.0/users/support1@capequi.com/sendMail', [
    'headers' => [
        'Authorization' => 'Bearer ' . $accessToken,
        'Content-Type' => 'application/json',
    ],
    'json' => [
        'message' => [
            'subject' => 'Your OTP has been verified | Download Brochure',
            'body' => [
                'contentType' => 'HTML', // You can change this to 'HTML' if your Blade view contains HTML
                'content' => $emailContent, // Pass the rendered view here
            ],
            'toRecipients' => [
                ['emailAddress' => ['address' => $email]],
            ],
        ],
    ],
]);
            
            // Optionally, you can send the datasheet here
        //     $email_send = Mail::send('otp-verify-mail', $data, function($message) use ($data,$email) {
        //      $message->to($email, 'Capequi')->subject
        //         ('Your OTP has been verified | Download Brochure');
        //      $message->from('support1@capequi.com','capequi');
        //   });
            
            return response()->json(['status' => 'success', 'message' => 'OTP verified successfully!']);
        } else {
            // Invalid OTP
            return response()->json(['status' => 'error', 'message' => 'Invalid OTP. Please try again.']);
        }
    }
    
   public function get_in_touch_submit(Request $request)
{
    // -----------------------
    // Validation
    // -----------------------
    $request->validate([
        'full_name' => 'required|alpha',
        'email_id' => 'required|email',
        'phone_number' => 'required|regex:/^[789]\d{9}$/',
        'location' => 'required'
    ]);

    // -----------------------
    // Collect form data
    // -----------------------
    $values = [
        'full_name'       => $request->input('full_name'),
        'email_id'        => $request->input('email_id'),
        'phone_number'    => $request->input('phone_number'),
        'location'        => $request->input('location'),
        'message_content' => $request->input('message_content'),
        'title'           => $request->input('title'), // hidden input
        'ip_address'      => $request->ip(),           // client IP
        'user_agent'      => $request->header('User-Agent'), // browser info
        'created_at'      => now(),                   // timestamp
        'updated_at'      => now(),
    ];

    // -----------------------
    // Send email via Microsoft Graph
    // -----------------------
    $emailContent = View::make('get-in-touch-submission', $values)->render();

    $client = new \GuzzleHttp\Client();

    // Get access token
    $response = $client->post("https://login.microsoftonline.com/7c3cfd27-9326-4522-b203-d979fca7aec4/oauth2/v2.0/token", [
        'form_params' => [
            'client_id'     => 'd764af13-8608-427c-8fad-3366667ed8d6',
            'client_secret' => 'yRu8Q~m.9ThvRd.qmiPkWoesuSPrIXa~LnO1jb3j',
            'scope'         => 'https://graph.microsoft.com/.default',
            'grant_type'    => 'client_credentials',
        ]
    ]);

    $accessToken = json_decode($response->getBody()->getContents())->access_token;

    // Send mail
    $client->post('https://graph.microsoft.com/v1.0/users/support1@capequi.com/sendMail', [
        'headers' => [
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type'  => 'application/json',
        ],
        'json' => [
            'message' => [
                'subject' => 'Capequi - Get in touch',
                'body' => [
                    'contentType' => 'HTML',
                    'content'     => $emailContent,
                ],
                'toRecipients' => [
                    ['emailAddress' => ['address' => 'support1@capequi.com']],
                ],
            ],
        ],
    ]);

    // -----------------------
    // Store in DB
    // -----------------------
    DB::table('get_in_touch_submission')->insert($values);

    // Redirect to thank you page
    return redirect()->route('thank_you_show'); 
}

//     public function career_application_submit(Request $request)
//     {
//         $request->validate([
//             'first_name' => 'required|regex:/^[a-zA-Z]+$/', 
//             'last_name' => 'required|regex:/^[a-zA-Z]+$/',
//             'email_id' => 'required|email',
//             'phone_number' => 'required|regex:/^[789]\d{9}$/',
//             'city' => 'required|alpha',
//             'position_name' => 'required',
//             'document_src' => 'required|mimes:pdf,doc,docx|max:10240' 
            
//         ]);
        
//         $first_name = $request->input('first_name');
//         $last_name = $request->input('last_name');
//         $email_id = $request->input('email_id');
//         $phone_number = $request->input('phone_number');
//         $city = $request->input('city');
//         $position_name = $request->input('position_name');
//         $intro = $request->input('intro');
        
//         if($request->hasFile('document_src') == ''){
			
// 				$document_src = $document_src;
				
// 			}else{
// 				$timestamp = time();
// 			$document_src = $timestamp.'-'.str_replace(' ','-',$request->document_src->getClientOriginalName());

// 			$request->document_src->move(public_path().'/career-application/', $document_src);
// 			}
        
//         $values = array('first_name'=>$first_name,'last_name'=>$last_name,'email_id'=>$email_id,'phone_number'=>$phone_number,'intro'=>$intro,'city'=>$city,
//         'document_src'=>$document_src,'position_name'=>$position_name);
//         $data = array('first_name'=>$first_name,'last_name'=>$last_name,'email_id'=>$email_id,'phone_number'=>$phone_number,'intro'=>$intro,'city'=>$city,
//         'document_src'=>$document_src,'position_name'=>$position_name);
        
//         $emailContent = View::make('career-application', $data)->render();

//         $client = new Client();
// $response = $client->post("https://login.microsoftonline.com/7c3cfd27-9326-4522-b203-d979fca7aec4/oauth2/v2.0/token", [
//     'form_params' => [
//         'client_id' => 'd764af13-8608-427c-8fad-3366667ed8d6',
//         'client_secret' => 'yRu8Q~m.9ThvRd.qmiPkWoesuSPrIXa~LnO1jb3j',
//         'scope' => 'https://graph.microsoft.com/.default',
//         'grant_type' => 'client_credentials',
//     ]
// ]);

// // Get the access token from the response
// $accessToken = json_decode($response->getBody()->getContents())->access_token;

// // Step 4: Send the email via Microsoft Graph API with the Blade-rendered content
// $response1 = $client->post('https://graph.microsoft.com/v1.0/users/support1@capequi.com/sendMail', [
//     'headers' => [
//         'Authorization' => 'Bearer ' . $accessToken,
//         'Content-Type' => 'application/json',
//     ],
//     'json' => [
//         'message' => [
//             'subject' => 'Capequi - career',
//             'body' => [
//                 'contentType' => 'HTML', // You can change this to 'HTML' if your Blade view contains HTML
//                 'content' => $emailContent, // Pass the rendered view here
//             ],
//             'toRecipients' => [
//                 ['emailAddress' => ['address' => 'support1@capequi.com']],
//             ],
//         ],
//     ],
// ]);
        
//         // $email_send = Mail::send('career-application', $data, function($message) use ($data,$email_id) {
//         //      $message->to('support1@capequi.com', 'Capequi - career')->subject
//         //         ('career APplication');
//         //      $message->from($email_id,'capequi - career');
//         //   });
//         // $email_send = Mail::send('career-application', $data, function($message) use ($data,$email_id) {
//         //      $message->to('shweta@matrixbricks.com', 'Capequi - career')->subject
//         //         ('Career Application');
//         //      $message->from($email_id,'capequi - career');
//         //   });
        
//         $insert_values = DB::table('career_application_submission')
//                         ->insert($values);
//         return redirect()->route('thank_you_show');
//     }
   



public function career_application_submit(Request $request)
{
    // 1. Validate input + captcha
    $request->validate([
        'first_name' => 'required|regex:/^[a-zA-Z]+$/',
        'last_name' => 'required|regex:/^[a-zA-Z]+$/',
        'email_id' => 'required|email',
        'phone_number' => 'required|regex:/^[789]\d{9}$/',
        'city' => 'required|alpha',
        'position_name' => 'required',
        'document_src' => 'required|mimes:pdf,doc,docx|max:10240',
        'g-recaptcha-response' => 'required',
    ]);

    // 2. Verify reCAPTCHA manually
    $recaptchaSecret = '6Le21pYrAAAAABkwiB7beW5cpcYhsdSPChefOvaW'; // Replace with your secret key
    $recaptchaResponse = $request->input('g-recaptcha-response');
    $verify = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
        'secret' => $recaptchaSecret,
        'response' => $recaptchaResponse,
        'remoteip' => $request->ip(),
    ]);

    if (!$verify->json('success')) {
        return back()->withErrors(['captcha' => 'reCAPTCHA verification failed.'])->withInput();
    }

    // 3. Get input fields
    $first_name = $request->input('first_name');
    $last_name = $request->input('last_name');
    $email_id = $request->input('email_id');
    $phone_number = $request->input('phone_number');
    $city = $request->input('city');
    $position_name = $request->input('position_name');
    $intro = $request->input('intro');

    // 4. Handle file upload
    $document_src = null;
    try {
    if ($request->hasFile('document_src')) {
        $timestamp = time();
        $filename = $timestamp . '-' . str_replace(' ', '-', $request->file('document_src')->getClientOriginalName());
        $request->file('document_src')->move(public_path('career-application'), $filename);
        $document_src = $filename;
    } else {
        return back()->withErrors(['document_src' => 'File not found or upload failed.'])->withInput();
    }
} catch (\Exception $e) {
    return back()->withErrors(['document_src' => 'Upload error: ' . $e->getMessage()])->withInput();
}


    // 5. IP & Location
    $ip = $request->ip();
    $location = 'Unknown';
    try {
        $locationData = Http::get("http://ip-api.com/json/{$ip}?fields=country,regionName,city,query")->json();
        $location = "{$locationData['city']}, {$locationData['regionName']}, {$locationData['country']} ({$locationData['query']})";
    } catch (\Exception $e) {}

    // 6. Insert to DB
    $values = [
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email_id' => $email_id,
        'phone_number' => $phone_number,
        'city' => $city,
        'position_name' => $position_name,
        'intro' => $intro,
        'document_src' => $document_src,
        'ip_address' => $ip,
        'location' => $location,
    ];
    DB::table('career_application_submission')->insert($values);

    // 7. Send email via Microsoft Graph
    $data = $values; // use same data for view
    $emailContent = View::make('career-application', $data)->render();

    $client = new Client();
    $response = $client->post("https://login.microsoftonline.com/7c3cfd27-9326-4522-b203-d979fca7aec4/oauth2/v2.0/token", [
        'form_params' => [
            'client_id' => 'd764af13-8608-427c-8fad-3366667ed8d6',
            'client_secret' => 'yRu8Q~m.9ThvRd.qmiPkWoesuSPrIXa~LnO1jb3j',
            'scope' => 'https://graph.microsoft.com/.default',
            'grant_type' => 'client_credentials',
        ]
    ]);

    $accessToken = json_decode($response->getBody()->getContents())->access_token;

    $client->post('https://graph.microsoft.com/v1.0/users/support1@capequi.com/sendMail', [
        'headers' => [
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ],
        'json' => [
            'message' => [
                'subject' => 'Capequi - Career Application',
                'body' => [
                    'contentType' => 'HTML',
                    'content' => $emailContent,
                ],
                'toRecipients' => [
                    ['emailAddress' => ['address' => 'support1@capequi.com']],
                ],
            ],
        ],
    ]);

    return redirect()->route('thank_you_show');
}




public function news_letter_submit(Request $request)
{
    // 1. Validate email format
    $request->validate([
        'email_id' => 'required|email|max:255',
        'g-recaptcha-response' => 'required',
    ]);

    // 2. Verify reCAPTCHA manually
    $recaptchaSecret = '6Le21pYrAAAAABkwiB7beW5cpcYhsdSPChefOvaW';
    $recaptchaResponse = $request->input('g-recaptcha-response');

    $verify = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
        'secret' => $recaptchaSecret,
        'response' => $recaptchaResponse,
        'remoteip' => $request->ip(),
    ]);

    if (!$verify->json('success')) {
        return back()->withErrors(['captcha' => 'reCAPTCHA verification failed.']);
    }

    // 3. Basic spam prevention (disposable or gibberish emails)
    $email_id = $request->input('email_id');
    if (preg_match('/(mailinator\.com|tempmail|10minutemail|example\.com)/i', $email_id)) {
        return back()->withErrors(['email_id' => 'Invalid or suspicious email address.']);
    }

    // 4. Get IP and location
    $ip = $request->ip();
    $location = 'Unknown';
    try {
        $locationData = Http::get("http://ip-api.com/json/{$ip}?fields=country,regionName,city,query")->json();
        $location = "{$locationData['city']}, {$locationData['regionName']}, {$locationData['country']} ({$locationData['query']})";
    } catch (\Exception $e) {
        // fail silently
    }

    // 5. Save to DB
    $values = [
        'email_id' => $email_id,
        'ip_address' => $ip,
        'location' => $location,
    ];
    DB::table('news_letter_submission')->insert($values);

    // 6. Prepare and send email using Graph API
    $data = ['email_id' => $email_id];
    $emailContent = View::make('news-letter-mail', $data)->render();

    $client = new Client();
    $tokenResponse = $client->post("https://login.microsoftonline.com/7c3cfd27-9326-4522-b203-d979fca7aec4/oauth2/v2.0/token", [
        'form_params' => [
            'client_id' => 'd764af13-8608-427c-8fad-3366667ed8d6',
            'client_secret' => 'yRu8Q~m.9ThvRd.qmiPkWoesuSPrIXa~LnO1jb3j',
            'scope' => 'https://graph.microsoft.com/.default',
            'grant_type' => 'client_credentials',
        ]
    ]);

    $accessToken = json_decode($tokenResponse->getBody()->getContents())->access_token;

    $client->post('https://graph.microsoft.com/v1.0/users/support1@capequi.com/sendMail', [
        'headers' => [
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ],
        'json' => [
            'message' => [
                'subject' => 'Capequi - Newsletter Subscription',
                'body' => [
                    'contentType' => 'HTML',
                    'content' => $emailContent,
                ],
                'toRecipients' => [
                    ['emailAddress' => ['address' => 'support1@capequi.com']],
                ],
            ],
        ],
    ]);

    return redirect()->route('thank_you_show');
}



}
