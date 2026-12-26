<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_is_created_from_config(): void
    {
        config(['admin.email' => 'admin@example.com', 'admin.password' => 'example-only']);

        $this->seed(DatabaseSeeder::class);

        $this->assertTrue(Hash::check('example-only', User::sole()->password));
    }

    public function test_admin_is_not_created_without_credentials(): void
    {
        config(['admin.email' => null, 'admin.password' => null]);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, User::count());
    }
}
