<?php

namespace Database\Seeders;

use App\Models\DgePaySetting;
use Illuminate\Database\Seeder;

class DgePaySettingSeeder extends Seeder
{
    public function run(): void
    {
        DgePaySetting::updateOrCreate(
            ['id' => 1],
            [
                'base_url' => 'https://api-uat.dgepay.net/dipon/v3',
                'client_id' => '6dfa6e6e66d040b68648afaa6a95979e',
                'client_secret_key' => 'b6dc62fbfe887c52',
                'client_api_key' => '8d89041569146d8b15b1c39b79f5070',
            ]
        );
    }
}
