<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            [
                'name' => 'Jane Austen',
                'email' => 'jane.austen@example.com',
                'bio' => 'English novelist known for social commentary and romance.',
                'birth_date' => '1775-12-16',
            ],
            [
                'name' => 'George Orwell',
                'email' => 'george.orwell@example.com',
                'bio' => 'English novelist and essayist, author of 1984 and Animal Farm.',
                'birth_date' => '1903-06-25',
            ],
            [
                'name' => 'Agatha Christie',
                'email' => 'agatha.christie@example.com',
                'bio' => 'Queen of mystery, creator of Hercule Poirot and Miss Marple.',
                'birth_date' => '1890-09-15',
            ],
        ];

        foreach ($authors as $data) {
            Author::create($data);
        }
    }
}
