<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            // Linguagens de Programação
            ['name' => 'Java', 'icon' => 'fa-brands fa-java'],
            ['name' => 'JavaScript', 'icon' => 'fa-brands fa-js'],
            ['name' => 'PHP', 'icon' => 'fa-brands fa-php'],
            ['name' => 'Python', 'icon' => 'fa-brands fa-python'],

            // Frontend
            ['name' => 'HTML5', 'icon' => 'fa-brands fa-html5'],
            ['name' => 'CSS3', 'icon' => 'fa-brands fa-css3-alt'],
            ['name' => 'Angular', 'icon' => 'fa-brands fa-angular'],

            // Frameworks Backend
            ['name' => 'Laravel', 'icon' => 'fa-brands fa-laravel'],
            ['name' => 'Spring Boot', 'icon' => 'fa-solid fa-leaf'],
            ['name' => 'Quarkus', 'icon' => 'fa-brands fa-java'],

            // Bancos de Dados
            ['name' => 'PostgreSQL', 'icon' => 'fa-solid fa-database'],
            ['name' => 'MySQL', 'icon' => 'fa-solid fa-database'],
            ['name' => 'Firebird', 'icon' => 'fa-solid fa-database'],

            // Ferramentas
            ['name' => 'Git', 'icon' => 'fa-brands fa-git-alt'],
            ['name' => 'GitLab', 'icon' => 'fa-brands fa-gitlab'],
            ['name' => 'Trello', 'icon' => 'fa-brands fa-trello'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}