<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@perpus.com',
            'phone' => '081234567890',
            'address' => 'Jakarta',
            'role' => 'admin',
            'password' => bcrypt('password123'),
        ]);

        $librarian = User::create([
            'name' => 'Budi Librarian',
            'email' => 'budi@perpus.com',
            'phone' => '081234567891',
            'address' => 'Bandung',
            'role' => 'librarian',
            'password' => bcrypt('password123'),
        ]);

        $member1 = User::create([
            'name' => 'Siti Member',
            'email' => 'siti@gmail.com',
            'phone' => '081234567892',
            'address' => 'Surabaya',
            'role' => 'member',
            'password' => bcrypt('password123'),
        ]);

        $member2 = User::create([
            'name' => 'Andi Member',
            'email' => 'andi@gmail.com',
            'phone' => '081234567893',
            'address' => 'Yogyakarta',
            'role' => 'member',
            'password' => bcrypt('password123'),
        ]);

        // Categories
        $fiction = Category::create(['name' => 'Fiction']);
        $science = Category::create(['name' => 'Science']);
        $history = Category::create(['name' => 'History']);
        $tech = Category::create(['name' => 'Technology']);

        // Books
        $book1 = Book::create([
            'title' => 'Laskar Pelangi',
            'authors' => 'Andrea Hirata',
            'description' => '<p>Novel inspiratif tentang pendidikan di Belitung.</p>',
            'isbn' => '978-979-1227-01-2',
        ]);
        $book1->categories()->attach([$fiction->id]);

        $book2 = Book::create([
            'title' => 'Bumi Manusia',
            'authors' => 'Pramoedya Ananta Toer',
            'description' => '<p>Novel sejarah Indonesia era kolonial.</p>',
            'isbn' => '978-979-9731-28-0',
        ]);
        $book2->categories()->attach([$fiction->id, $history->id]);

        $book3 = Book::create([
            'title' => 'A Brief History of Time',
            'authors' => 'Stephen Hawking',
            'description' => '<p>Buku tentang kosmologi dan alam semesta.</p>',
            'isbn' => '978-0-553-38016-3',
        ]);
        $book3->categories()->attach([$science->id]);

        $book4 = Book::create([
            'title' => 'Clean Code',
            'authors' => 'Robert C. Martin',
            'description' => '<p>Panduan menulis kode yang bersih dan maintainable.</p>',
            'isbn' => '978-0-132-35088-4',
        ]);
        $book4->categories()->attach([$tech->id]);

        // Loans
        Loan::create([
            'book_id' => $book1->id,
            'librarian_id' => $librarian->id,
            'member_id' => $member1->id,
            'loan_at' => now()->subDays(7),
            'returned_at' => now()->subDays(2),
            'note' => 'Dikembalikan tepat waktu',
        ]);

        Loan::create([
            'book_id' => $book2->id,
            'librarian_id' => $librarian->id,
            'member_id' => $member2->id,
            'loan_at' => now()->subDays(3),
            'returned_at' => null,
            'note' => 'Masih dipinjam',
        ]);
    }
}
