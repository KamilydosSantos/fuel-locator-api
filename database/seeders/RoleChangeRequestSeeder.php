<?php

namespace Database\Seeders;

use App\Models\RoleChangeRequest;
use Illuminate\Database\Seeder;

class RoleChangeRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RoleChangeRequest::factory()->count(5)->pending()->create();

        RoleChangeRequest::factory()->count(3)->approved()->create();
    }
}
