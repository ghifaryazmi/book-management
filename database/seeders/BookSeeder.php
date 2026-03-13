<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Publisher;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $authors = Author::all()->keyBy('id');
        $publishers = Publisher::all()->keyBy('id');

        $authorIds = $authors->keys()->all();
        $publisherIds = $publishers->keys()->all();

        $books = [
            [
                'title' => 'Pride and Prejudice',
                'isbn' => '978-0-14-143951-8',
                'description' => 'A novel of manners following Elizabeth Bennet and Mr. Darcy.',
                'published_at' => '1813-01-28',
                'price' => 12.99,
                'stock' => 50,
                'author_id' => $authorIds[0],
                'publisher_id' => $publisherIds[0],
            ],
            [
                'title' => '1984',
                'isbn' => '978-0-452-28423-4',
                'description' => 'Dystopian social science fiction novel about totalitarianism.',
                'published_at' => '1949-06-08',
                'price' => 14.99,
                'stock' => 75,
                'author_id' => $authorIds[1],
                'publisher_id' => $publisherIds[1],
            ],
            [
                'title' => 'Murder on the Orient Express',
                'isbn' => '978-0-06-269366-2',
                'description' => 'A detective novel featuring Hercule Poirot.',
                'published_at' => '1934-01-01',
                'price' => 13.50,
                'stock' => 40,
                'author_id' => $authorIds[2],
                'publisher_id' => $publisherIds[2],
            ],
        ];

        foreach ($books as $data) {
            Book::create($data);
        }
    }
}
