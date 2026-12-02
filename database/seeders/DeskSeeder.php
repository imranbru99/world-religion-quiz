<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\WorldCard::query()->updateOrCreate(
            ['question_text' => 'Question 1'],
            [
                'question_text' => 'Question 1',
                'tradition' => 'Tradition 1',
                'answer_line' => 'Answer 1',
                'source_name' => 'Source 1',
                'age_band' => 'youth',
                'checked' => true,
                'explanation' => 'Notes for explanation on record 1.'
            ]
        );
        \App\Models\WorldCard::query()->updateOrCreate(
            ['question_text' => 'Question 2'],
            [
                'question_text' => 'Question 2',
                'tradition' => 'Tradition 2',
                'answer_line' => 'Answer 2',
                'source_name' => 'Source 2',
                'age_band' => 'adult',
                'checked' => false,
                'explanation' => 'Notes for explanation on record 2.'
            ]
        );
        \App\Models\WorldCard::query()->updateOrCreate(
            ['question_text' => 'Question 3'],
            [
                'question_text' => 'Question 3',
                'tradition' => 'Tradition 3',
                'answer_line' => 'Answer 3',
                'source_name' => 'Source 3',
                'age_band' => 'youth',
                'checked' => true,
                'explanation' => 'Notes for explanation on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Worldfaithquiz Community',
                'reach' => 'desk1@world-religion-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'guide',
                'place_name' => 'Worldfaithquiz Community',
                'reach' => 'desk2@world-religion-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'host',
                'place_name' => 'Worldfaithquiz Community',
                'reach' => 'desk3@world-religion-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
    }
}
