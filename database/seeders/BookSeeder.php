<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'description' => 'A guide to writing clean, maintainable code.',
                'status' => 'available',
                'available_copies' => 3,
            ],
            [
                'title' => 'Design Patterns: Elements of Reusable Object-Oriented Software',
                'author' => 'Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides',
                'isbn' => '9780201633610',
                'description' => 'Classic book on software design patterns.',
                'status' => 'available',
                'available_copies' => 2,
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'David Thomas, Andrew Hunt',
                'isbn' => '9780201616224',
                'description' => 'From Journeyman to Master.',
                'status' => 'available',
                'available_copies' => 4,
            ],
            [
                'title' => 'Laravel: Up & Running',
                'author' => 'Matt Stauffer',
                'isbn' => '9781491936672',
                'description' => 'A Framework for Building Modern PHP Apps.',
                'status' => 'available',
                'available_copies' => 2,
            ],
            [
                'title' => 'JavaScript: The Good Parts',
                'author' => 'Douglas Crockford',
                'isbn' => '9780596517748',
                'description' => 'Unearthing the Excellence in JavaScript.',
                'status' => 'available',
                'available_copies' => 3,
            ],
            [
                'title' => 'Eloquent JavaScript',
                'author' => 'Marijn Haverbeke',
                'isbn' => '9781593279509',
                'description' => 'A Modern Introduction to Programming.',
                'status' => 'available',
                'available_copies' => 2,
            ],
            [
                'title' => 'You Don\'t Know JS: Scope & Closures',
                'author' => 'Kyle Simpson',
                'isbn' => '9781449335588',
                'description' => 'Understanding JavaScript\'s scope and closures.',
                'status' => 'available',
                'available_copies' => 3,
            ],
            [
                'title' => 'PHP: The Right Way',
                'author' => 'Josh Lockhart',
                'isbn' => '9781491905012',
                'description' => 'Modern PHP best practices.',
                'status' => 'maintenance',
                'available_copies' => 0,
            ],
            [
                'title' => 'Database Design for Mere Mortals',
                'author' => 'Michael J. Hernandez',
                'isbn' => '9780321884497',
                'description' => 'A hands-on guide to relational database design.',
                'status' => 'available',
                'available_copies' => 1,
            ],
            [
                'title' => 'System Design Interview',
                'author' => 'Alex Xu',
                'isbn' => '9780996049214',
                'description' => 'An insider\'s guide to system design interviews.',
                'status' => 'available',
                'available_copies' => 2,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
