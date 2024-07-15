<?php

namespace Database\Seeders;

use App\Models\SiteSettingVariable;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteSettingVariableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SiteSettingVariable::upsert([
            ["name"=>"SITE_LOGO_MENU"],
            ["name"=>"SITE_LOGO_FOOTER"],
            ["name"=>"SITE_FAVICON"],
            ["name"=>"LOCATION"],
            ["name"=>"CONTACT_PHONE"],
            ["name"=>"CONTACT_EMAIL"],
            ["name"=>"OPENING_HOURS"],
            ["name"=>"GDPR"],
            ["name"=>"COOKIES"],
            ["name"=>"FOOTER_LEGAL"],
        ], uniqueBy: ['name']);
    }
}
