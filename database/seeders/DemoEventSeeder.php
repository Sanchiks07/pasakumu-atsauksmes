<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('events')->insert([
            // 1st event
            [
                'title' => 'Ziemas tirdziņš',
                'event_date' => '2026-12-05',
                'description' => 'Vietējo amatnieku un mājražotāju tirdziņš.',
                'feedback_open' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2nd event
            [
                'title' => 'Rudens koncerts',
                'event_date' => '2026-11-14',
                'description' => 'Koncerts ar vietējo mūziķu priekšnesumiem.',
                'feedback_open' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3rd event
            [
                'title' => 'Ģimeņu sporta diena',
                'event_date' => '2026-09-12',
                'description' => 'Sporta spēles un aktivitātes ģimenēm.',
                'feedback_open' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}