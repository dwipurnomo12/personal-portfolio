<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        SocialLink::firstOrCreate(
            ['platform' => 'github'],
            ['url' => 'https://github.com/dwipurnomo12', 'sort_order' => 1, 'is_active' => true]
        );
    }
}
