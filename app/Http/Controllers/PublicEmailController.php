<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\NewMessage;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use \Log;
use Illuminate\Support\Facades\App;

class PublicEmailController extends Controller
{
    public function sendEmail(Request $request)
    {
        $request->merge(['_fragment' => __("navigation.contact_slug")]);

        $request->validate([
            "name" => [
                "required",
            ],
            "email" => [
                "required",
                "email",
            ],
            "phone" => [
                "nullable",
            ],
            "subject" => [
                "required",
            ],
            "message" => [
                "required",
            ],
        ]);

        $recaptcha = $request->input('g-recaptcha-response');

        if (is_null($recaptcha)) {
            return redirect()->back()->withInput($request->all())->withErrors(["Hibás reCAPTCHA / Invalid reCAPTCHA"])->withFragment(__('navigation.contact_slug'));
        }
        /* $params = [
            'secret' => config('services.recaptcha.secret'),
            'response' => $recaptcha,
            'remoteip' => IpUtils::anonymize($request->ip())
        ];

        $response = Http::post(env("RECAPTCHA_SITE"), $params);

        $result = json_decode($response);

        dd($response,$result,$recaptcha,$request);

        if ($response->successful() && $result->success == true) {
            echo "true";
        } else {
            echo "false";
        } */

        $sender = [
            "name" => $request->name,
            "email" => $request->email,
            "phone" => $request->phone,
        ];

        $users = User::where('is_notifiable',true)->get();

        try{
            foreach ($users as $key => $user) {
                $user->notify(new NewMessage((object)$sender,$request->subject,$request->message,App::getLocale()));
            }
        } catch(\Throwable $e) {

            Log::error($e->getMessage());
            session()->flash('error', __("An error occurred while sending the message!"));
            return redirect()->back();
        }

        session()->flash('success', __("Email sent successfully"));

        return redirect()->back();

    }
}
