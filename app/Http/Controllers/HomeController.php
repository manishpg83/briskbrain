<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Rules\Recaptcha;
use App\Mail\QuoteRequest;
use App\Models\PageMetadata;
use Illuminate\Http\Request;
use App\Mail\UserQuoteRequest;
use App\Mail\ContactFormSubmitted;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    public function index()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });
        return view('home', compact('resentpost'));
    }

    public function optimizeLive()
    {
        // Execute caching commands
        \Illuminate\Support\Facades\Artisan::call('config:cache');
        \Illuminate\Support\Facades\Artisan::call('route:cache');
        \Illuminate\Support\Facades\Artisan::call('view:cache');

        return '✅ Website optimized! Config, routes, and views are now cached for performance.';
    }


    public function about()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('about', compact('resentpost'));
    }


    public function portfolio()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('portfolio', compact('resentpost'));
    }

    public function submitForm(Request $request)
    {
        $rules = [
            'name' => 'required|string',
            'email' => 'required|email',
            'designation' => 'required|string',
            'number' => 'required|string',
            'country' => 'required|string',
            'company' => 'required|string',
            'requirement' => 'required|string',
            'description' => 'required|string',
        ];

        // Google reCAPTCHA is enforced once its keys are set in .env.
        if (config('services.recaptcha.secret_key')) {
            $rules['g-recaptcha-response'] = ['required', new Recaptcha];
        }

        // Errors go to the "quote" bag so they reopen the quote popup, not the contact page form.
        $validatedData = $request->validateWithBag('quote', $rules, [
            'g-recaptcha-response.required' => 'Please confirm that you are not a robot.',
        ]);
        unset($validatedData['g-recaptcha-response']);
        $submissionTime = time();
        $formTime = $request->input('timestamp');
        if (($submissionTime - $formTime) < 35) {
            return redirect('/thankyou');
        }
        if ($request->input('foo') != '2') {
            return redirect('/thankyou');
        }
        if (!empty($request->input('honeypot'))) {
            return redirect('/thankyou');
        }
        if ($request->faxonly) {
            return redirect('/thankyou');
        }
        $remoteip = $_SERVER['REMOTE_ADDR'];

        $currentDate = now()->format('F d');
        $subject = "Quote Request - $currentDate";

        Mail::to('briskbraintechnologies@gmail.com')->send(new QuoteRequest($validatedData, $subject));

        Mail::to($validatedData['email'])->send(new UserQuoteRequest($validatedData));
        $this->sendMessageApi($validatedData, $subject);
        $routeName = Route::currentRouteName();
        $pageMetadata = PageMetadata::where('page_name', $routeName)->first();
        $title = $pageMetadata ? $pageMetadata->title : "Contact | BriskBrain Technologies";
        $metaTitle = $pageMetadata ? $pageMetadata->meta_title : "BriskBrain Technologies";
        $metaDescription = $pageMetadata ? $pageMetadata->meta_description : "Learn more about our high-end and cost-effective website development services at BriskBrain.";
        $resentpost = Post::orderBy('created_at', 'DESC')->get()->take(4);
        return redirect('/thankyou');
    }


    public function contact()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('contact', compact('resentpost'));
    }

    public function sendEmail(Request $request)
    {
        // Only validated fields are emailed and forwarded; anything else a bot posts is dropped.
        $rules = [
            'name' => 'required|string|max:100',
            'email' => 'required|email:rfc|max:150',
            'contact' => 'required|string|max:30|regex:/^[0-9+()\-\s.]+$/',
            'subject' => 'required|string|max:150',
            'message' => 'nullable|string|max:5000',
        ];

        // Google reCAPTCHA is enforced once its keys are set in .env.
        if (config('services.recaptcha.secret_key')) {
            $rules['g-recaptcha-response'] = ['required', new Recaptcha];
        }

        $formData = $request->validate($rules, [
            'g-recaptcha-response.required' => 'Please confirm that you are not a robot.',
        ]);
        unset($formData['g-recaptcha-response']);
        $formData += ['message' => null];

        Mail::to('hello@briskbraintech.com')->send(new ContactFormSubmitted($formData));
        $this->sendMessageApi($formData, 'Contact Form Submission');

        return redirect('/thankyou');
        // return redirect()->route('thankyou');
    }

    public function Yii()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('yii-framework-development', compact('resentpost'));
    }

    public function Laravel()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('laravel-development', compact('resentpost'));
    }


    public function python()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('python-development', compact('resentpost'));
    }

    public function Codeigniter()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });
 
        return view('codeigniter-development', compact('resentpost'));
    }

    public function service()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('service', compact('resentpost'));
    }

    public function Magento()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('magento-development', compact('resentpost'));
    }

    public function blog()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });
        return view('blog', compact('resentpost'));
    }

    public function WordPress()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('wordpress-development', compact('resentpost'));
    }

    public function nodejs()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('nodejs-development', compact('resentpost'));
    }
    public function PHP()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('custom-php-development', compact('resentpost'));
    }

    public function Ruby()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('ruby-development', compact('resentpost'));
    }

    public function thankyou()
    {
        $resentpost = cache()->remember('resent_posts_4', 3600, function () {
            return Post::orderBy('created_at', 'DESC')->get()->take(4);
        });

        return view('thankyou', compact('resentpost'));
    }
    public function validateEmail(Request $request)
    {
        $email = $request->input('email');
        $verifaliaApiKey = 'a8566a6e0d1b469b9aef30abb5791114';
        $apiUrl = "https://api.verifalia.com/v2.1/email/verify?email=" . urlencode($email) . "&apikey=" . $verifaliaApiKey;

        $client = new Client();

        try {
            $response = $client->get($apiUrl);
            $data = json_decode($response->getBody(), true);

            if ($data['status'] === 'valid') {
                return response()->json(['status' => 'valid']);
            } else {
                return response()->json(['status' => 'invalid']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Sends a WhatsApp alert with the submitted form details through instamessage.in.
     * Credentials live in .env (see config/services.php 'instamessage'). Alerts are
     * skipped when the token is missing, and any failure is only logged so a broken
     * alert never stops a form submission.
     */
    private function sendMessageApi(array $validatedData, string $subject): void
    {
        $config = config('services.instamessage');

        if (empty($config['token']) || empty($config['instance_id']) || empty($config['to'])) {
            Log::warning('Whatsapp API skipped: INSTAMESSAGE_* settings are missing in .env');
            return;
        }

        $message = $subject . ":\n\n";
        foreach ($validatedData as $key => $value) {
            if ($key === '_token' || $value === null || $value === '') {
                continue;
            }
            $message .= ucfirst($key) . ': ' . (is_scalar($value) ? $value : json_encode($value)) . "\n";
        }

        try {
            $response = Http::withToken($config['token'])
                ->acceptJson()
                ->timeout(15)
                ->post('https://instamessage.in/api/v1/messages/send', [
                    'instance_id' => $config['instance_id'],
                    'to' => $config['to'],
                    'message' => $message,
                ]);

            if ($response->successful() && $response->json('success')) {
                Log::info('Whatsapp API Response: Sent! Message ID: ' . $response->json('message_id'));
            } else {
                Log::warning('Whatsapp API Response: Failed (HTTP ' . $response->status() . '): ' . ($response->json('error') ?? $response->body()));
            }
        } catch (\Throwable $e) {
            Log::warning('Whatsapp API Response: Connection error: ' . $e->getMessage());
        }
    }
}
