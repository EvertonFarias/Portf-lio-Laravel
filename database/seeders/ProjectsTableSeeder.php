<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Calango Social',
                'icon' => 'fa-solid fa-user-group',
                'description' => 'Rede social com feed, curtidas, comentários, amizade, notificações em tempo real. Fullstack com Angular, Spring Boot e Firebase.',
                'url' => 'http://31.97.130.19:4200/',
                'repository' => 'https://github.com/EvertonFarias/Calango-Social-Front'
            ],
            [
                'name' => 'Cartas de Yu-gi-oh',
                'icon' => 'fa-solid fa-clone',
                'description' => 'Plataforma fictícia de cartas colecionáveis de Yu-gi-oh com autenticação, visualização de cartas e estatísticas do usuário. Projeto focado em experiência de usuário e usabilidade.',
                'url' => 'http://31.97.130.19:4300/',
                'repository' => 'https://github.com/EvertonFarias/IHC-FRONTEND'
            ],
            [
                'name' => 'Sistema De Estoque',
                'icon' => 'fa-solid fa-box-archive',
                'description' => 'Sistema de estoque desenvolvido utilizando Spring Boot, Thymeleaf, PostgreSQL, e várias estruturas de dados avançadas, como árvore Splay e LinkedList.',
                'url' => null,
                'repository' => 'https://github.com/EvertonFarias/Inventory'
            ],
            [
                'name' => 'Sistema De IMC',
                'icon' => 'fa-solid fa-chart-column',
                'description' => 'Ferramenta simples e acessível para que as pessoas possam avaliar seus índices de massa corporal (IMC) e percentuais corporais de forma rápida e sem a necessidade de recorrer a avaliações profissionais pagas.',
                'url' => null,
                'repository' => 'https://github.com/EvertonFarias/IMC'
            ],
            [
                'name' => 'Batalha Dos Magos',
                'icon' => 'fa-solid fa-hat-wizard',
                'description' => 'Jogo feito usando a biblioteca Pygame da linguagem Python, onde temos a escolha entre quatro magos elementais: Mago do Fogo, Mago do Vento, Mago da Água e Mago da Terra.',
                'url' => null,
                'repository' => 'https://github.com/EvertonFarias/Battle-of-Mages'
            ],
            [
                'name' => 'Chat Em Tempo Real',
                'icon' => 'fa-solid fa-comments',
                'description' => 'Aplicativo de chat em tempo real desenvolvido com HTML, CSS e JavaScript, utilizando o Firebase para autenticação e armazenamento de dados.',
                'url' => null,
                'repository' => 'https://github.com/EvertonFarias/Chat-Social-Firebase-NOSQL'
            ]
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}