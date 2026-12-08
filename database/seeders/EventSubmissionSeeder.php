<?php

namespace Database\Seeders;

use App\Models\EventSubmission;
use App\Services\EventCatalog;
use App\Services\ExperienceCatalog;
use Illuminate\Database\Seeder;

class EventSubmissionSeeder extends Seeder
{
    /**
     * Seed the application's events and volunteer experiences.
     */
    public function run(): void
    {
        foreach (EventCatalog::all() as $slug => $ev) {
            EventSubmission::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'type' => 'event',
                    'title' => $ev['title'],
                    'category' => $ev['category'],
                    'organizer' => $ev['organizer'],
                    'event_date' => $ev['date'],
                    'event_time' => $ev['time'],
                    'location' => $ev['location_full'],
                    'price' => $ev['price'],
                    'contact' => $ev['whatsapp'],
                    'description' => $ev['about'],
                    'status' => 'approved',
                ]
            );
        }

        foreach (ExperienceCatalog::all() as $slug => $exp) {
            EventSubmission::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'type' => 'volunteer',
                    'title' => $exp['title'],
                    'category' => $exp['badge_left'],
                    'organizer' => $exp['organizer_short'],
                    'event_date' => $exp['date'],
                    'event_time' => $exp['time'],
                    'location' => $exp['location_full'],
                    'price' => $exp['compensation_badge'],
                    'contact' => $exp['whatsapp'],
                    'description' => $exp['about'],
                    'status' => 'approved',
                ]
            );
        }
    }
}
