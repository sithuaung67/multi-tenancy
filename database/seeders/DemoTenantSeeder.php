<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoTenantSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::firstOrCreate(['name' => 'Admin Tenant']);
        $token = Str::random(40);

        $user = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'tenant_id' => $tenant->id,
                'name' => 'Admin User',
                'api_token' => $token,
                'password' => bcrypt('password'),
            ]
        );

        echo PHP_EOL.'Admin API Token: '.$token.PHP_EOL;
        echo 'Email: admin@example.com  Password: password'.PHP_EOL;
    }
}
