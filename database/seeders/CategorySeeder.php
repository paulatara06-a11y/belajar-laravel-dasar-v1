<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table("table_category")->insert([
            [
                "id" => "SMARTPHONE",
                "name" => "Iphone 16",
                "description" => "New Iphone 16 pro max",
                "created_at" => now(),
            ],
            [
                "id" => "LAPTOP",
                "name" => "Macbook Pro",
                "description" => "New Macbook Pro 2025",
                "created_at" => now(),
            ]
            ]);
    }
}