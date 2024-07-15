<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiteSettingRequest;
use App\Http\Requests\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use App\Models\SiteSettingVariable;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menuLogoHun = SiteSetting::where("language", "hu")
                                ->whereRelation("variable","name","SITE_LOGO_MENU")
                                ->first();

        $footerLogoHun = SiteSetting::where("language", "hu")
                                ->whereRelation("variable","name","SITE_LOGO_FOOTER")
                                ->first();
                                
        $faviconHun = SiteSetting::where("language", "hu")
                                ->whereRelation("variable","name","SITE_FAVICON")
                                ->first();
                                
        $locationHun = SiteSetting::where("language", "hu")
                                ->whereRelation("variable","name","LOCATION")
                                ->first();
                                
        $locationEng = SiteSetting::where("language", "en")
                                ->whereRelation("variable","name","LOCATION")
                                ->first();
                                
        $phoneHun = SiteSetting::where("language", "hu")
                                ->whereRelation("variable","name","CONTACT_PHONE")
                                ->first();
                                
        $phoneEng = SiteSetting::where("language", "en")
                                ->whereRelation("variable","name","CONTACT_PHONE")
                                ->first();
                                
        $emailHun = SiteSetting::where("language", "hu")
                                ->whereRelation("variable","name","CONTACT_EMAIL")
                                ->first();
                                
        $emailEng = SiteSetting::where("language", "en")
                                ->whereRelation("variable","name","CONTACT_EMAIL")
                                ->first();

        $openingHoursHun = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","OPENING_HOURS")
                                        ->first();
        $openingHoursEng = SiteSetting::where("language", "en")
                                        ->whereRelation("variable","name","OPENING_HOURS")
                                        ->first();

        $gdprHun = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","GDPR")
                                        ->first();
        $gdprEng = SiteSetting::where("language", "en")
                                        ->whereRelation("variable","name","GDPR")
                                        ->first();

        $cookieHun = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","COOKIES")
                                        ->first();
        $cookieEng = SiteSetting::where("language", "en")
                                        ->whereRelation("variable","name","COOKIES")
                                        ->first();

        $footerLegalHun = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","FOOTER_LEGAL")
                                        ->first();
        $footerLegalEng = SiteSetting::where("language", "en")
                                        ->whereRelation("variable","name","FOOTER_LEGAL")
                                        ->first();
                                
        $data = [
            "menuLogoHun" => $menuLogoHun,
            "footerLogoHun" => $footerLogoHun,
            "faviconHun" => $faviconHun,
            "locationHun" => $locationHun,
            "locationEng" => $locationEng,
            "phoneHun" => $phoneHun,
            "phoneEng" => $phoneEng,
            "emailHun" => $emailHun,
            "emailEng" => $emailEng,
            "openingHoursHun" => $openingHoursHun,
            "openingHoursEng" => $openingHoursEng,
            "gdprHun" => $gdprHun,
            "gdprEng" => $gdprEng,
            "cookieHun" => $cookieHun,
            "cookieEng" => $cookieEng,
            "footerLegalHun" => $footerLegalHun,
            "footerLegalEng" => $footerLegalEng,
        ];

        return view('settings', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSiteSettingRequest $request)
    {
        $currentHunMenuLogo = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","SITE_LOGO_MENU")
                                        ->first();
        $currentHunFooterLogo = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","SITE_LOGO_FOOTER")
                                        ->first();
        $currentHunFavicon = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","SITE_LOGO_FAVICON")
                                        ->first();


        $currentHunLocation = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","LOCATION")
                                        ->first();
        $currentEngLocation = SiteSetting::where("language", "en")
                                        ->whereRelation("variable","name","LOCATION")
                                        ->first();

        $currentHunPhone = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","CONTACT_PHONE")
                                        ->first();
        $currentEngPhone = SiteSetting::where("language", "en")
                                        ->whereRelation("variable","name","CONTACT_PHONE")
                                        ->first();

        $currentHunEmail = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","CONTACT_EMAIL")
                                        ->first();
        $currentEngEmail = SiteSetting::where("language", "en")
                                        ->whereRelation("variable","name","CONTACT_EMAIL")
                                        ->first();

        $currentHunOpeningHours = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","OPENING_HOURS")
                                        ->first();
        $currentEngOpeningHours = SiteSetting::where("language", "en")
                                        ->whereRelation("variable","name","OPENING_HOURS")
                                        ->first();

        $currentHunGDPR = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","GDPR")
                                        ->first();
        $currentEngGDPR = SiteSetting::where("language", "en")
                                        ->whereRelation("variable","name","GDPR")
                                        ->first();

        $currentHunCookie = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","COOKIES")
                                        ->first();
        $currentEngCookie = SiteSetting::where("language", "en")
                                        ->whereRelation("variable","name","COOKIES")
                                        ->first();

        $currentHunFooterLegal = SiteSetting::where("language", "hu")
                                        ->whereRelation("variable","name","FOOTER_LEGAL")
                                        ->first();
        $currentEngFooterLegal = SiteSetting::where("language", "en")
                                        ->whereRelation("variable","name","FOOTER_LEGAL")
                                        ->first();


        switch($request->settingCategory){
            case "logo": {
                if (!empty($request->hunMenuLogo)) {
                    $hmlUpload = $request->file("hunMenuLogo")->store("public/images/logos");
                    if(!empty($currentHunMenuLogo)){
                        Storage::delete(Storage::url($currentHunMenuLogo));
                        $currentHunMenuLogo->value = $hmlUpload;
                        $currentHunMenuLogo->save();
                    }else{
                        $hunMenuLogo = new SiteSetting();
                        $hunMenuLogo->language = "hu";
                        $hunMenuLogo->value = $hmlUpload;
                        $hunMenuLogo->variable_id = SiteSettingVariable::where("name","SITE_LOGO_MENU")->first()->id;
                        $hunMenuLogo->save();
                    }
                }

                if (!empty($request->hunFooterLogo)) {
                    $hflUpload = $request->file("hunFooterLogo")->store("public/images/logos");
                    if(!empty($currentHunFooterLogo)){
                        Storage::delete($currentHunFooterLogo);
                        $currentHunFooterLogo->value = $hflUpload;
                        $currentHunFooterLogo->save();
                    }else{
                        $hunFooterLogo = new SiteSetting();
                        $hunFooterLogo->language = "hu";
                        $hunFooterLogo->value = $hflUpload;
                        $hunFooterLogo->variable_id = SiteSettingVariable::where("name","SITE_LOGO_FOOTER")->first()->id;
                        $hunFooterLogo->save();
                    }
                }

                if (!empty($request->hunFavicon)) {
                    $hfUpload = $request->file("hunFavicon")->store("public/images/logos");
                    if(!empty($currentHunFavicon)){
                        Storage::delete(Storage::url($currentHunFavicon));
                        $currentHunFavicon->value = $hfUpload;
                        $currentHunFavicon->save();
                    }else{
                        $hunFavicon = new SiteSetting();
                        $hunFavicon->language = "hu";
                        $hunFavicon->value = $hfUpload;
                        $hunFavicon->variable_id = SiteSettingVariable::where("name","SITE_FAVICON")->first()->id;
                        $hunFavicon->save();
                    }
                }

                break;
            }
            case "contact": {

                if(empty($request->hunAddress) || empty($request->engAddress) || empty($request->hunPhone) || empty($request->engPhone) || empty($request->hunEmail)){
                    notify()->error('A csillaggal megjelölt mezők kitöltése kötelező!','Elérhetőségek panel hibásan került kitöltésre!');
                    return redirect(status:422)->back();
                }

                if(!empty($currentHunLocation)){
                    $currentHunLocation->value = $request->hunAddress;
                    $currentHunLocation->save();
                }else{
                    $hunLocation = new SiteSetting();
                    $hunLocation->language = "hu";
                    $hunLocation->value = $request->hunAddress;
                    $hunLocation->variable_id = SiteSettingVariable::where("name","LOCATION")->first()->id;
                    $hunLocation->save();
                }

                if(!empty($currentEngLocation)){
                    $currentEngLocation->value = $request->engAddress;
                    $currentEngLocation->save();
                }else{
                    $engLocation = new SiteSetting();
                    $engLocation->language = "en";
                    $engLocation->value = $request->engAddress;
                    $engLocation->variable_id = SiteSettingVariable::where("name","LOCATION")->first()->id;
                    $engLocation->save();
                }

                if(!empty($currentHunPhone)){
                    $currentHunPhone->value = $request->hunPhone;
                    $currentHunPhone->save();
                }else{
                    $hunPhone = new SiteSetting();
                    $hunPhone->language = "hu";
                    $hunPhone->value = $request->hunPhone;
                    $hunPhone->variable_id = SiteSettingVariable::where("name","CONTACT_PHONE")->first()->id;
                    $hunPhone->save();
                }

                if(!empty($currentEngPhone)){
                    $currentEngPhone->value = $request->engPhone;
                    $currentEngPhone->save();
                }else{
                    $engPhone = new SiteSetting();
                    $engPhone->language = "en";
                    $engPhone->value = $request->engPhone;
                    $engPhone->variable_id = SiteSettingVariable::where("name","CONTACT_PHONE")->first()->id;
                    $engPhone->save();
                }

                if(!empty($currentHunEmail)){
                    $currentHunEmail->value = $request->hunEmail;
                    $currentHunEmail->save();
                }else{
                    $hunEmail = new SiteSetting();
                    $hunEmail->language = "hu";
                    $hunEmail->value = $request->hunEmail;
                    $hunEmail->variable_id = SiteSettingVariable::where("name","CONTACT_EMAIL")->first()->id;
                    $hunEmail->save();
                }

                if(!empty($request->engEmail)){
                    if(!empty($currentEngEmail)){
                        $currentEngEmail->value = $request->engEmail;
                        $currentEngEmail->save();
                    }else{
                        $engEmail = new SiteSetting();
                        $engEmail->language = "en";
                        $engEmail->value = $request->engEmail;
                        $engEmail->variable_id = SiteSettingVariable::where("name","CONTACT_EMAIL")->first()->id;
                        $engEmail->save();
                    }
                }else {
                    $currentEngEmail?->delete();
                }


                if(!empty($request->hunOpeningHours)){
                    if(!empty($currentHunOpeningHours)){
                        $currentHunOpeningHours->value = $request->hunOpeningHours;
                        $currentHunOpeningHours->save();
                    }else{
                        $hunOpeningHours = new SiteSetting();
                        $hunOpeningHours->language = "hu";
                        $hunOpeningHours->value = $request->hunOpeningHours;
                        $hunOpeningHours->variable_id = SiteSettingVariable::where("name","OPENING_HOURS")->first()->id;
                        $hunOpeningHours->save();
                    }
                }else{
                    $currentHunOpeningHours?->delete();
                }

                if(!empty($request->engEmail)){
                    if(!empty($currentEngOpeningHours)){
                        $currentEngOpeningHours->value = $request->engEmail;
                        $currentEngOpeningHours->save();
                    }else{
                        $engOpeningHours = new SiteSetting();
                        $engOpeningHours->language = "en";
                        $engOpeningHours->value = $request->engEmail;
                        $engOpeningHours->variable_id = SiteSettingVariable::where("name","OPENING_HOURS")->first()->id;
                        $engOpeningHours->save();
                    }
                }else {
                    $currentEngOpeningHours?->delete();
                }


                break;
            }
            case "other": {

                if(empty($request->hunFooterLegal) || empty($request->engFooterLegal)){
                    notify()->error('A jogi nyilatkozat mezők kitöltése kötelező!','Egyéb adatok panel hibásan került kitöltésre!');
                    return redirect(status:422)->back();
                }

                if (!empty($request->hunGDPR)) {
                    $hgdprUpload = $request->file("hunGDPR")->store("public/files/common");
                    if(!empty($currentHunGDPR)){
                        Storage::delete(Storage::url($currentHunGDPR));
                        $currentHunGDPR->value = $hgdprUpload;
                        $currentHunGDPR->save();
                    }else{
                        $currentHunGDPR = new SiteSetting();
                        $currentHunGDPR->language = "hu";
                        $currentHunGDPR->value = $hgdprUpload;
                        $currentHunGDPR->variable_id = SiteSettingVariable::where("name","GDPR")->first()->id;
                        $currentHunGDPR->save();
                    }
                }

                if (!empty($request->engGDPR)) {
                    $egdprUpload = $request->file("engGDPR")->store("public/files/common");
                    if(!empty($currentEngGDPR)){
                        Storage::delete(Storage::url($currentEngGDPR));
                        $currentEngGDPR->value = $egdprUpload;
                        $currentEngGDPR->save();
                    }else{
                        $currentEngGDPR = new SiteSetting();
                        $currentEngGDPR->language = "en";
                        $currentEngGDPR->value = $egdprUpload;
                        $currentEngGDPR->variable_id = SiteSettingVariable::where("name","GDPR")->first()->id;
                        $currentEngGDPR->save();
                    }
                }

                if (!empty($request->hunCookie)) {
                    $hcookieUpload = $request->file("hunCookie")->store("public/files/common");
                    if(!empty($currentHunCookie)){
                        Storage::delete(Storage::url($currentHunCookie));
                        $currentHunCookie->value = $hcookieUpload;
                        $currentHunCookie->save();
                    }else{
                        $currentHunCookie = new SiteSetting();
                        $currentHunCookie->language = "hu";
                        $currentHunCookie->value = $hcookieUpload;
                        $currentHunCookie->variable_id = SiteSettingVariable::where("name","COOKIES")->first()->id;
                        $currentHunCookie->save();
                    }
                }

                if (!empty($request->engCookie)) {
                    $ecookieUpload = $request->file("engCookie")->store("public/files/common");
                    if(!empty($currentEngCookie)){
                        Storage::delete(Storage::url($currentEngCookie));
                        $currentEngCookie->value = $ecookieUpload;
                        $currentEngCookie->save();
                    }else{
                        $currentEngCookie = new SiteSetting();
                        $currentEngCookie->language = "en";
                        $currentEngCookie->value = $ecookieUpload;
                        $currentEngCookie->variable_id = SiteSettingVariable::where("name","COOKIES")->first()->id;
                        $currentEngCookie->save();
                    }
                }

                if(!empty($currentHunFooterLegal)){
                    $currentHunFooterLegal->value = $request->hunFooterLegal;
                    $currentHunFooterLegal->save();
                }else{
                    $currentHunFooterLegal = new SiteSetting();
                    $currentHunFooterLegal->language = "hu";
                    $currentHunFooterLegal->value = $request->hunFooterLegal;
                    $currentHunFooterLegal->variable_id = SiteSettingVariable::where("name","FOOTER_LEGAL")->first()->id;
                    $currentHunFooterLegal->save();
                }
                
                if(!empty($currentEngFooterLegal)){
                    $currentEngFooterLegal->value = $request->engFooterLegal;
                    $currentEngFooterLegal->save();
                }else{
                    $currentEngFooterLegal = new SiteSetting();
                    $currentEngFooterLegal->language = "en";
                    $currentEngFooterLegal->value = $request->engFooterLegal;
                    $currentEngFooterLegal->variable_id = SiteSettingVariable::where("name","FOOTER_LEGAL")->first()->id;
                    $currentEngFooterLegal->save();
                }


                break;
            }
        }

        notify()->success('Módosítások sikeresen mentve!','Siker!');

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(SiteSetting $siteSetting)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SiteSetting $siteSetting)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSiteSettingRequest $request, SiteSetting $siteSetting)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SiteSetting $siteSetting)
    {
        //
    }
}
