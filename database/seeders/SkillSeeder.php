<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['name' => 'PHP', 'slug' => 'php'],
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'MySQL', 'slug' => 'mysql'],
            ['name' => 'JavaScript', 'slug' => 'javascript'],
            ['name' => 'React', 'slug' => 'react'],
            ['name' => 'Vue.js', 'slug' => 'vue-js'],
            ['name' => 'Python', 'slug' => 'python'],
            ['name' => 'Django', 'slug' => 'django'],
            ['name' => 'Node.js', 'slug' => 'node-js'],
            ['name' => 'Networking', 'slug' => 'networking'],
            ['name' => 'Database Design', 'slug' => 'database-design'],
            ['name' => 'API Development', 'slug' => 'api-development'],
            ['name' => 'Linux', 'slug' => 'linux'],
            ['name' => 'Docker', 'slug' => 'docker'],
            ['name' => 'Git', 'slug' => 'git'],
            ['name' => 'AWS', 'slug' => 'aws'],
            ['name' => 'Project Management', 'slug' => 'project-management'],
            ['name' => 'Team Leadership', 'slug' => 'team-leadership'],
            ['name' => 'Communication', 'slug' => 'communication'],
            ['name' => 'Problem Solving', 'slug' => 'problem-solving'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}
