<?php

namespace Tests;

use Database\Seeders\RolesTableSeeder;
use Database\Seeders\StatusSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesTableSeeder::class);
        $this->seed(StatusSeeder::class);
    }
}
