<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SermonNote::query()->updateOrCreate(
            ['sermon_title' => 'Title 1'],
            [
                'sermon_title' => 'Title 1',
                'preached_on' => '2026-12-02',
                'scripture' => 'Text 1',
                'series_name' => 'Series 1',
                'landed' => true,
                'voice' => 'pastor',
                'outline' => 'Notes for outline on record 1.'
            ]
        );
        \App\Models\SermonNote::query()->updateOrCreate(
            ['sermon_title' => 'Title 2'],
            [
                'sermon_title' => 'Title 2',
                'preached_on' => '2026-12-03',
                'scripture' => 'Text 2',
                'series_name' => 'Series 2',
                'landed' => false,
                'voice' => 'guest',
                'outline' => 'Notes for outline on record 2.'
            ]
        );
        \App\Models\SermonNote::query()->updateOrCreate(
            ['sermon_title' => 'Title 3'],
            [
                'sermon_title' => 'Title 3',
                'preached_on' => '2026-12-04',
                'scripture' => 'Text 3',
                'series_name' => 'Series 3',
                'landed' => true,
                'voice' => 'deacon',
                'outline' => 'Notes for outline on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Pulpitpad Ministry',
                'reach' => 'desk1@sermon-notes-app.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Pulpitpad Ministry',
                'reach' => 'desk2@sermon-notes-app.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Pulpitpad Ministry',
                'reach' => 'desk3@sermon-notes-app.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
