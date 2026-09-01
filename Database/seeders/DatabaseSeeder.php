<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // استدعاء ملف الصلاحيات والمستخدمين المطور
        $this->call(SecuritySeeder::class);
    }
}
