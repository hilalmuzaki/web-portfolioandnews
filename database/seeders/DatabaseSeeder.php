<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Database\Seeder;
use App\Models\ppCategory;
use App\Models\ppProjectType;
use App\Models\ProgrammingPortfolio;
use App\Models\saBasketballCategory;
use App\Models\saFootballCategory;
use App\Models\saSportsType;
use App\Models\service;
use App\Models\spCategory;
use App\Models\spFrame;
use App\Models\spProjectType;
use App\Models\taTopic;
use App\Models\TechArticle;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();
        ppProjectType::factory(25)->create();
        ppCategory::factory(25)->create();
        taTopic::factory(25)->create();
        spProjectType::factory(25)->create();
        spCategory::factory(25)->create();
        spFrame::factory(25)->create();
        saSportsType::factory(25)->create();
        saFootballCategory::factory(25)->create();
        saBasketballCategory::factory(25)->create();
        ProgrammingPortfolio::factory(200)->create();
        TechArticle::factory(200)->create();
        service::factory(50)->create();
    }
}
