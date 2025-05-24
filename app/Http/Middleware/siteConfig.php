<?php

namespace App\Http\Middleware;

use App\Models\Alert;
use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class siteConfig
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $locale = App::currentLocale();

        $menuLogo = SiteSetting::where("language", $locale)
            ->whereRelation("variable","name","SITE_LOGO_MENU")
            ->first();

        if (empty($menuLogo)) {

            $menuLogo = SiteSetting::where("language", "hu")
                ->whereRelation("variable","name","SITE_LOGO_MENU")
                ->first();
        }

        $footerLogo = SiteSetting::where("language", $locale)
            ->whereRelation("variable","name","SITE_LOGO_FOOTER")
            ->first();

        if (empty($footerLogo)) {

            $footerLogo = SiteSetting::where("language", "hu")
                ->whereRelation("variable","name","SITE_LOGO_FOOTER")
                ->first();
        }

        $favicon = SiteSetting::where("language", $locale)
            ->whereRelation("variable","name","SITE_FAVICON")
            ->first();

        if (empty($favicon)) {

            $favicon = SiteSetting::where("language", "hu")
                ->whereRelation("variable","name","SITE_FAVICON")
                ->first();
        }

        $location = SiteSetting::where("language", $locale)
            ->whereRelation("variable","name","LOCATION")
            ->first();

        if (empty($location)) {

            $location = SiteSetting::where("language", "hu")
                ->whereRelation("variable","name","LOCATION")
                ->first();
        }

        $phone = SiteSetting::where("language", $locale)
            ->whereRelation("variable","name","CONTACT_PHONE")
            ->first();

        if (empty($phone)) {

            $phone = SiteSetting::where("language", "hu")
                ->whereRelation("variable","name","CONTACT_PHONE")
                ->first();
        }

        $email = SiteSetting::where("language", $locale)
            ->whereRelation("variable","name","CONTACT_EMAIL")
            ->first();

        if (empty($email)) {

            $email = SiteSetting::where("language", "hu")
                ->whereRelation("variable","name","CONTACT_EMAIL")
                ->first();
        }

        $opening = SiteSetting::where("language", $locale)
            ->whereRelation("variable","name","OPENING_HOURS")
            ->first();

        $gdpr = SiteSetting::where("language", $locale)
            ->whereRelation("variable","name","GDPR")
            ->first();

        if (empty($gdpr)) {

            $gdpr = SiteSetting::where("language", "hu")
                ->whereRelation("variable","name","GDPR")
                ->first();
        }

        $cookie = SiteSetting::where("language", $locale)
            ->whereRelation("variable","name","COOKIES")
            ->first();

        if (empty($cookie)) {

            $cookie = SiteSetting::where("language", "hu")
                ->whereRelation("variable","name","COOKIES")
                ->first();
        }

        $footerLegal = SiteSetting::where("language", $locale)
            ->whereRelation("variable","name","FOOTER_LEGAL")
            ->first();

        if (empty($footerLegal)) {

            $footerLegal = SiteSetting::where("language", "hu")
                ->whereRelation("variable","name","GOOGLE_ANALYTICS_CODE")
                ->first();
        }

        $googleAnalytics = SiteSetting::where("language", $locale)
            ->whereRelation("variable","name","GOOGLE_ANALYTICS_CODE")
            ->first();

        if (empty($googleAnalytics)) {

            $googleAnalytics = SiteSetting::where("language", "hu")
                ->whereRelation("variable","name","GOOGLE_ANALYTICS_CODE")
                ->first();
        }

        $alerts = Alert::where("start", "<=", date("Y-m-d H:i:s"))->where("end",">=", date("y-m-d H:i:s"))->where("language",$locale)->get();

        $data = [
            "menuLogo" => $menuLogo->value,
            "footerLogo" => $footerLogo->value,
            "favicon" => $favicon->value,
            "location" => $location->value,
            "phone" => $phone->value,
            "email" => $email->value,
            "opening" => $opening?->value,
            "gdpr" => Storage::url($gdpr->value),
            "cookie" => Storage::url($cookie->value),
            "footerLegal" => $footerLegal->value,
            "googleAnalytics" => $googleAnalytics?->value,
            "alerts" => $alerts,
        ];

        View::share($data);

        return $next($request);
    }
}
