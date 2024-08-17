<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeedHomePageContent extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $homePages = Page::where("theme","home")->get();

        foreach ($homePages as $homePage) {
            if(empty($homePage->content)){
                $homePage->content = json_encode(["fal"=>array(),"padlo"=>array()]);
                $homePage->save();
            }
        }


    }
}
