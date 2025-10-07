<?php

namespace Database\Seeders;

use Carbon\Carbon;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\ppCategory;
use App\Models\ppProjectType;
use App\Http\Controllers\ProgrammingPortfolioCategoryController;
use App\Models\ProgrammingPortfolio;
use App\Models\role;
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
        User::factory()->create([
            'username' => 'hilalmuzakiHeOp',
            'name' => 'Mr. Hilal Muzaki',
            'email' => 'hilalmwork@gmail.com',
            'role' => 'headOperator',
            'password' => 'admin123',
        ]);

        ppProjectType::insert([
            ['name' => 'All', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Commercial Project', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Client Project', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Open Source Project', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Personal Project', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]
        ]);

        ppCategory::insert([
            ['name' => 'All', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Company/Personal Profile', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'E-Commerce', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Booking Online', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Blog', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]
        ]);

        taTopic::insert([
            ['name' => 'All', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'AI', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Camera', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Cyber Security', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Laptop', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Smartphone', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Software Development', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Tablet', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        spProjectType::insert([
            ['name' => 'All', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        spCategory::insert([
            ['name' => 'All', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        spFrame::insert([
            ['name' => 'All', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        saSportsType::insert([
            ['name' => 'All', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        saFootballCategory::insert([
            ['name' => 'All', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        saBasketballCategory::insert([
            ['name' => 'All', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);
    }
}
