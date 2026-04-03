<?php

namespace Database\Seeders;

use App\Models\Tool;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ToolSeeder extends Seeder
{
    public function run(): void
    {
        $tools = [
            // Frontend Technologies
            [
                'name' => 'React',
                'slug' => 'react',
                'description' => 'JavaScript library for building user interfaces',
                'icon_class' => 'bi bi-filetype-jsx',
                'category' => 'Frontend',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Vue.js',
                'slug' => 'vuejs',
                'description' => 'Progressive JavaScript framework',
                'icon_class' => 'bi bi-filetype-js',
                'category' => 'Frontend',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Bootstrap',
                'slug' => 'bootstrap',
                'description' => 'Frontend framework for responsive web design',
                'icon_class' => 'bi bi-bootstrap',
                'category' => 'Frontend',
                'order' => 3,
                'is_active' => true,
            ],
            
            // Backend Technologies
            [
                'name' => 'Laravel',
                'slug' => 'laravel',
                'description' => 'PHP framework for web artisans',
                'icon_class' => 'bi bi-filetype-php',
                'category' => 'Backend',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Node.js',
                'slug' => 'nodejs',
                'description' => 'JavaScript runtime built on Chrome\'s V8 engine',
                'icon_class' => 'bi bi-node-plus',
                'category' => 'Backend',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Python',
                'slug' => 'python',
                'description' => 'Programming language for general-purpose programming',
                'icon_class' => 'bi bi-filetype-py',
                'category' => 'Backend',
                'order' => 6,
                'is_active' => true,
            ],
            
            // Databases
            [
                'name' => 'MySQL',
                'slug' => 'mysql',
                'description' => 'Open-source relational database management system',
                'icon_class' => 'bi bi-database',
                'category' => 'Database',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'PostgreSQL',
                'slug' => 'postgresql',
                'description' => 'Advanced open-source relational database',
                'icon_class' => 'bi bi-database-fill',
                'category' => 'Database',
                'order' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'MongoDB',
                'slug' => 'mongodb',
                'description' => 'Document-oriented NoSQL database',
                'icon_class' => 'bi bi-collection',
                'category' => 'Database',
                'order' => 9,
                'is_active' => true,
            ],
            
            // DevOps & Tools
            [
                'name' => 'Git',
                'slug' => 'git',
                'description' => 'Distributed version control system',
                'icon_class' => 'bi bi-git',
                'category' => 'DevOps',
                'order' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Docker',
                'slug' => 'docker',
                'description' => 'Platform for developing, shipping, and running applications in containers',
                'icon_class' => 'bi bi-box-seam',
                'category' => 'DevOps',
                'order' => 11,
                'is_active' => true,
            ],
            [
                'name' => 'AWS',
                'slug' => 'aws',
                'description' => 'Amazon Web Services cloud platform',
                'icon_class' => 'bi bi-cloud',
                'category' => 'Cloud',
                'order' => 12,
                'is_active' => true,
            ],
        ];

        foreach ($tools as $tool) {
            Tool::create($tool);
        }

        $this->command->info('✅ Tools seeded successfully!');
        $this->command->info('🔧 Created ' . Tool::count() . ' tools');
    }
}
