<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class FeedbackSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'rating' => 5,
                'liked' => 'Patika draudzīgā atmosfēra un tas, ka pasākums sākās laikā.',
                'disliked' => null,
                'improvements' => 'Būtu jauki, ja pēc pasākuma būtu vairāk laika sarunām.',
            ],
            [
                'rating' => 4,
                'liked' => 'Programma bija interesanta, un laiks pagāja ātri.',
                'disliked' => 'No pēdējām rindām dažbrīd bija grūti sadzirdēt runātājus.',
                'improvements' => 'Nākamreiz pirms pasākuma pārbaudīt skaņu arī zāles aizmugurē.',
            ],
            [
                'rating' => 2,
                'liked' => null,
                'disliked' => 'Pie ieejas nebija skaidrs, kur jāreģistrējas.',
                'improvements' => 'Pie ieejas izvietot norādes un iepriekš publicēt pasākuma programmu.',
            ],
        ];

        foreach (Event::query()->cursor() as $event) {
            foreach ($samples as $sample) {
                $event->feedback()->firstOrCreate($sample);
            }
        }
    }
}