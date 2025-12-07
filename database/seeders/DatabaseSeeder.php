<?php

namespace Database\Seeders;

use App\Models\CompletedSkill;
use App\Models\Skill;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $trainee1 = 1;
        $trainee2 = 2;
        $html = Skill::create([
            'name' => 'HTML Basics',
            'description' => 'Learn HTML structure and tags',
        ]);
        $css = Skill::create([
            'name' => 'CSS',
            'description' => 'CSS styling and layout techniques',
        ]);
        $javascript = Skill::create([
            'name' => 'JavaScript Basics',
            'description' => 'JavaScript concepts',
        ]);
        $react = Skill::create([
            'name' => 'React Development',
            'description' => 'Build user interfaces with React components',
        ]);

        $php = Skill::create([
            'name' => 'PHP',
            'description' => 'Learn PHP programming language',
        ]);
        $laravel = Skill::create([
            'name' => 'Laravel',
            'description' => 'Laravel framework',
        ]);

        $sql = Skill::create([
            'name' => 'SQL Basics',
            'description' => 'Learn SQL queries ',
        ]);
        $git = Skill::create([
            'name' => 'Git & Version Control',
            'description' => 'Git workflows and version control',
        ]);
        $css->prerequisites()->attach($html->id);
        $javascript->prerequisites()->attach($html->id);
        $react->prerequisites()->attach($javascript->id);
        $laravel->prerequisites()->attach($php->id);
        $laravel->prerequisites()->attach($sql->id);

        CompletedSkill::create([
            'trainee_id' => $trainee1,
            'skill_id' => $html->id,
            'completed_at' => now()->subMonths(3),
        ]);
        CompletedSkill::create([
            'trainee_id' => $trainee1,
            'skill_id' => $css->id,
            'completed_at' => now()->subMonths(2)->subWeeks(3),
        ]);

        CompletedSkill::create([
            'trainee_id' => $trainee1,
            'skill_id' => $javascript->id,
            'completed_at' => now()->subMonths(2),
        ]);

        CompletedSkill::create([
            'trainee_id' => $trainee1,
            'skill_id' => $react->id,
            'completed_at' => now()->subMonths(1),
        ]);

        CompletedSkill::create([
            'trainee_id' => $trainee1,
            'skill_id' => $git->id,
            'completed_at' => now()->subWeeks(2),
        ]);

        CompletedSkill::create([
            'trainee_id' => $trainee2,
            'skill_id' => $html->id,
            'completed_at' => now()->subMonths(4),
        ]);

        CompletedSkill::create([
            'trainee_id' => $trainee2,
            'skill_id' => $css->id,
            'completed_at' => now()->subMonths(3)->subWeeks(2),
        ]);

        CompletedSkill::create([
            'trainee_id' => $trainee2,
            'skill_id' => $javascript->id,
            'completed_at' => now()->subMonths(3),
        ]);

        CompletedSkill::create([
            'trainee_id' => $trainee2,
            'skill_id' => $php->id,
            'completed_at' => now()->subMonths(1)->subWeeks(2),
        ]);

        CompletedSkill::create([
            'trainee_id' => $trainee2,
            'skill_id' => $sql->id,
            'completed_at' => now()->subWeeks(3),
        ]);
    }
}
