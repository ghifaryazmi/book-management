<?php

namespace Database\Seeders;

use App\Models\Publisher;
use Illuminate\Database\Seeder;

class PublisherSeeder extends Seeder
{
    public function run(): void
    {
        $publishers = [
            [
                'name' => 'Penguin Random House',
                'email' => 'contact@penguinrandomhouse.com',
                'phone' => '+1-555-0100',
                'address' => '1745 Broadway, New York, NY 10019',
            ],
            [
                'name' => 'HarperCollins',
                'email' => 'info@harpercollins.com',
                'phone' => '+1-555-0101',
                'address' => '195 Broadway, New York, NY 10007',
            ],
            [
                'name' => 'Simon & Schuster',
                'email' => 'publicity@simonandschuster.com',
                'phone' => '+1-555-0102',
                'address' => '1230 Avenue of the Americas, New York, NY 10020',
            ],
        ];

        foreach ($publishers as $data) {
            Publisher::create($data);
        }
    }
}
