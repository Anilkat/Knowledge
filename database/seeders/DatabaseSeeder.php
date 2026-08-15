<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use App\Models\Subject;
use App\Models\Location;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\Staff;
use App\Models\Borrowing;
use App\Models\BookReturn;
use App\Models\Reservation;
use App\Models\Fine;
use App\Models\ResearchPaper;
use App\Models\Setting;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Roles and Permissions
        $roles = [
            'admin' => 'Super Admin',
            'librarian' => 'Librarian',
            'faculty' => 'Faculty Member',
            'staff' => 'Academic Staff',
            'student' => 'Student Member',
            'guest' => 'Guest Visitor'
        ];

        $roleModels = [];
        foreach ($roles as $name => $displayName) {
            $roleModels[$name] = Role::create([
                'name' => $name,
                'display_name' => $displayName,
                'description' => "Role for $displayName"
            ]);
        }

        $permissions = [
            'manage-books' => 'Manage Books Catalog',
            'manage-users' => 'Manage Users and Roles',
            'manage-circulation' => 'Manage Book Issuing and Returns',
            'view-recommendations' => 'Receive Personalized Recommendations',
            'use-chatbot' => 'Interact with NLP Chatbot',
            'view-analytics' => 'Access Learning & Circulation Analytics',
            'manage-lms-resources' => 'Manage Academic LMS Resources',
            'manage-lms-assignments' => 'Manage Academic LMS Assignments'
        ];

        $permModels = [];
        foreach ($permissions as $name => $displayName) {
            $permModels[$name] = Permission::create([
                'name' => $name,
                'display_name' => $displayName,
                'description' => "Permission to $displayName"
            ]);
        }

        // Attach Permissions to Roles
        // Admin gets all
        $roleModels['admin']->permissions()->attach(Permission::all());
        // Librarian gets catalog and circulation
        $roleModels['librarian']->permissions()->attach([
            $permModels['manage-books']->id,
            $permModels['manage-circulation']->id,
            $permModels['use-chatbot']->id,
            $permModels['view-analytics']->id,
        ]);
        // Faculty and Student get recommendations and chatbot and analytics (own)
        $roleModels['faculty']->permissions()->attach([
            $permModels['view-recommendations']->id,
            $permModels['use-chatbot']->id,
            $permModels['view-analytics']->id,
        ]);
        $roleModels['student']->permissions()->attach([
            $permModels['view-recommendations']->id,
            $permModels['use-chatbot']->id,
            $permModels['view-analytics']->id,
        ]);
        
        $roleModels['staff']->permissions()->attach([
            $permModels['manage-lms-resources']->id,
            $permModels['manage-lms-assignments']->id,
            $permModels['view-analytics']->id,
        ]);

        // 2. Seed Users & Profiles
        $adminUser = User::create([
            'name' => 'Dr. Ram Prasad',
            'email' => 'admin@library.com',
            'password' => Hash::make('password123'),
        ]);
        $adminUser->roles()->attach($roleModels['admin']);

        $libUser = User::create([
            'name' => 'Hari Bahadur',
            'email' => 'librarian@library.com',
            'password' => Hash::make('password123'),
        ]);
        $libUser->roles()->attach($roleModels['librarian']);
        Staff::create([
            'user_id' => $libUser->id,
            'staff_id' => 'LIB-001',
            'name' => 'Hari Bahadur',
            'role' => 'Chief Librarian',
            'email' => 'librarian@library.com',
            'phone' => '+977-9851012345',
        ]);

        $facUser = User::create([
            'name' => 'Prof. Sita Thapa',
            'email' => 'faculty@library.com',
            'password' => Hash::make('password123'),
        ]);
        $facUser->roles()->attach($roleModels['faculty']);
        Faculty::create([
            'user_id' => $facUser->id,
            'faculty_id' => 'FAC-701',
            'name' => 'Prof. Sita Thapa',
            'department' => 'Computer Science & Engineering',
            'designation' => 'Professor',
            'email' => 'faculty@library.com',
            'phone' => '+977-9841234567',
            'contact_info' => 'Block C, Room 302',
        ]);

        $academicStaffUser = User::create([
            'name' => 'Mr. Academic Staff',
            'email' => 'staff@library.com',
            'password' => Hash::make('password123'),
        ]);
        $academicStaffUser->roles()->attach($roleModels['staff']);
        Staff::create([
            'user_id' => $academicStaffUser->id,
            'staff_id' => 'STF-001',
            'name' => 'Mr. Academic Staff',
            'role' => 'Lecturer',
            'email' => 'staff@library.com',
            'phone' => '+977-9800011223',
        ]);

        // Seed multiple Student users for Collaborative Filtering data
        $studentData = [
            ['name' => 'Anil Sharma', 'email' => 'student@library.com', 'id' => 'STU-101', 'dept' => 'Computer Science & Engineering', 'sem' => '6th'],
            ['name' => 'Bipana Adhikari', 'email' => 'bipana@library.com', 'id' => 'STU-102', 'dept' => 'Computer Science & Engineering', 'sem' => '6th'],
            ['name' => 'Chandra Karki', 'email' => 'chandra@library.com', 'id' => 'STU-103', 'dept' => 'Information Technology', 'sem' => '4th'],
            ['name' => 'Deepa Pokharel', 'email' => 'deepa@library.com', 'id' => 'STU-104', 'dept' => 'Electronics Engineering', 'sem' => '8th'],
            ['name' => 'Eshwar Shrestha', 'email' => 'eshwar@library.com', 'id' => 'STU-105', 'dept' => 'Computer Science & Engineering', 'sem' => '2nd'],
        ];

        $studentUsers = [];
        foreach ($studentData as $sd) {
            $user = User::create([
                'name' => $sd['name'],
                'email' => $sd['email'],
                'password' => Hash::make('password123'),
            ]);
            $user->roles()->attach($roleModels['student']);
            
            Student::create([
                'user_id' => $user->id,
                'student_id' => $sd['id'],
                'name' => $sd['name'],
                'department' => $sd['dept'],
                'faculty' => 'Science & Technology',
                'semester' => $sd['sem'],
                'email' => $sd['email'],
                'phone' => '+977-9800000000',
                'address' => 'Kathmandu, Nepal',
                'photo' => null,
                'status' => 'active'
            ]);
            $studentUsers[] = $user;
        }

        // 3. Seed Auxiliaries
        $authors = [
            'Thomas H. Cormen' => 'Author of Introduction to Algorithms, Professor at Dartmouth College.',
            'Stuart Russell' => 'Professor of Computer Science at UC Berkeley, author of AI: A Modern Approach.',
            'Peter Norvig' => 'Director of Research at Google, co-author of AI: A Modern Approach.',
            'Martin Kleppmann' => 'Researcher in distributed systems at University of Cambridge, author of DDIA.',
            'Andreas M. Antonopoulos' => 'Author of Mastering Bitcoin and Mastering Ethereum.',
            'Michael A. Nielsen' => 'Co-author of Quantum Computation and Quantum Information.',
            'Isaac L. Chuang' => 'Professor of Physics and EECS at MIT.',
            'Robert C. Martin' => 'Famous software engineer, author of Clean Code.'
        ];
        $authorModels = [];
        foreach ($authors as $name => $bio) {
            $authorModels[$name] = Author::create(['name' => $name, 'biography' => $bio]);
        }

        $publishers = [
            'MIT Press' => 'Cambridge, Massachusetts',
            'Pearson Education' => 'London, United Kingdom',
            'O\'Reilly Media' => 'Sebastopol, California',
            'Cambridge University Press' => 'Cambridge, United Kingdom',
            'Prentice Hall' => 'Upper Saddle River, New Jersey'
        ];
        $publisherModels = [];
        foreach ($publishers as $name => $addr) {
            $publisherModels[$name] = Publisher::create(['name' => $name, 'address' => $addr, 'contact_email' => 'sales@' . strtolower(str_replace([' ', '\''], '', $name)) . '.com']);
        }

        $categories = [
            'Textbooks' => 'Undergraduate and Graduate academic textbooks',
            'Reference Books' => 'Advanced reference manuals and technical guides',
            'Theses' => 'Academic theses and dissertations',
            'Conference Proceedings' => 'Collections of papers from key research conferences'
        ];
        $categoryModels = [];
        foreach ($categories as $name => $desc) {
            $categoryModels[$name] = Category::create(['name' => $name, 'description' => $desc]);
        }

        $subjects = [
            'Algorithms & Data Structures' => 'Topics in algorithms, complexity theory, and core data structures.',
            'Artificial Intelligence' => 'Machine Learning, Deep Learning, NLP, and Robotics.',
            'Database Systems' => 'Relational database designs, SQL, and Distributed databases.',
            'Blockchain & Cryptography' => 'Distributed ledgers, smart contracts, and cryptographic protocols.',
            'Quantum Computing' => 'Quantum algorithms, qubits, and quantum mechanics in CS.',
            'Software Engineering' => 'Clean architecture, OOP design patterns, and programming methodology.'
        ];
        $subjectModels = [];
        foreach ($subjects as $name => $desc) {
            $subjectModels[$name] = Subject::create(['name' => $name, 'description' => $desc]);
        }

        $locations = [
            ['shelf' => 'Shelf A', 'rack' => 'Rack 1', 'section' => 'Computer Science'],
            ['shelf' => 'Shelf A', 'rack' => 'Rack 2', 'section' => 'Computer Science'],
            ['shelf' => 'Shelf B', 'rack' => 'Rack 1', 'section' => 'Mathematics'],
            ['shelf' => 'Shelf B', 'rack' => 'Rack 2', 'section' => 'Physics'],
            ['shelf' => 'Shelf C', 'rack' => 'Rack 1', 'section' => 'Engineering']
        ];
        $locationModels = [];
        foreach ($locations as $loc) {
            $locationModels[] = Location::create($loc);
        }

        // 4. Seed Books
        $booksData = [
            [
                'book_code' => 'BK-1001', 'isbn' => '9780262033848', 'title' => 'Introduction to Algorithms', 'subtitle' => 'Third Edition',
                'author' => 'Thomas H. Cormen', 'publisher' => 'MIT Press', 'subject' => 'Algorithms & Data Structures', 'category' => 'Textbooks',
                'edition' => '3rd Edition', 'pub_year' => 2009, 'desc' => 'The bible of algorithms. Covers sorting, search, graphs, dynamic programming, and advanced structures.',
                'keywords' => 'algorithms, data structures, sorting, graphs, trees, search, computer science', 'location' => $locationModels[0]->id
            ],
            [
                'book_code' => 'BK-1002', 'isbn' => '9780136042594', 'title' => 'Artificial Intelligence: A Modern Approach', 'subtitle' => 'Third Edition',
                'author' => 'Stuart Russell', 'publisher' => 'Pearson Education', 'subject' => 'Artificial Intelligence', 'category' => 'Textbooks',
                'edition' => '3rd Edition', 'pub_year' => 2010, 'desc' => 'The standard reference for artificial intelligence. Covers agents, search, logic, planning, learning, NLP, and robotics.',
                'keywords' => 'ai, artificial intelligence, machine learning, neural networks, agents, logic, NLP', 'location' => $locationModels[0]->id
            ],
            [
                'book_code' => 'BK-1003', 'isbn' => '9781491973059', 'title' => 'Designing Data-Intensive Applications', 'subtitle' => 'The Big Ideas Behind Reliable, Scalable, and Maintainable Systems',
                'author' => 'Martin Kleppmann', 'publisher' => 'O\'Reilly Media', 'subject' => 'Database Systems', 'category' => 'Reference Books',
                'edition' => '1st Edition', 'pub_year' => 2017, 'desc' => 'Comprehensive look at database storage engines, replication, partitioning, transactions, and distributed systems.',
                'keywords' => 'databases, distributed systems, replication, sql, nosql, big data, scalability', 'location' => $locationModels[1]->id
            ],
            [
                'book_code' => 'BK-1004', 'isbn' => '9781491954386', 'title' => 'Mastering Bitcoin', 'subtitle' => 'Programming the Open Blockchain',
                'author' => 'Andreas M. Antonopoulos', 'publisher' => 'O\'Reilly Media', 'subject' => 'Blockchain & Cryptography', 'category' => 'Reference Books',
                'edition' => '2nd Edition', 'pub_year' => 2017, 'desc' => 'Detailed guide on blockchain, cryptographic keys, bitcoin network mechanics, transactions, and script language.',
                'keywords' => 'blockchain, bitcoin, cryptocurrency, hashing, wallets, consensus, smart contracts', 'location' => $locationModels[4]->id
            ],
            [
                'book_code' => 'BK-1005', 'isbn' => '9781107002173', 'title' => 'Quantum Computation and Quantum Information', 'subtitle' => '10th Anniversary Edition',
                'author' => 'Michael A. Nielsen', 'publisher' => 'Cambridge University Press', 'subject' => 'Quantum Computing', 'category' => 'Textbooks',
                'edition' => '10th Anniversary Edition', 'pub_year' => 2010, 'desc' => 'Foundational text on quantum computing, quantum gates, Shor\'s and Grover\'s algorithms, and quantum error correction.',
                'keywords' => 'quantum, quantum computing, qubits, shor, grover, physics, computer science', 'location' => $locationModels[3]->id
            ],
            [
                'book_code' => 'BK-1006', 'isbn' => '9780132350884', 'title' => 'Clean Code', 'subtitle' => 'A Handbook of Agile Software Craftsmanship',
                'author' => 'Robert C. Martin', 'publisher' => 'Prentice Hall', 'subject' => 'Software Engineering', 'category' => 'Reference Books',
                'edition' => '1st Edition', 'pub_year' => 2008, 'desc' => 'A guide to writing readable, maintainable, and clean code. Covers naming, functions, classes, and refactoring.',
                'keywords' => 'software engineering, programming, clean code, design patterns, refactoring, agile', 'location' => $locationModels[0]->id
            ]
        ];

        $books = [];
        foreach ($booksData as $bData) {
            $book = Book::create([
                'book_code' => $bData['book_code'],
                'isbn' => $bData['isbn'],
                'title' => $bData['title'],
                'subtitle' => $bData['subtitle'],
                'author_id' => $authorModels[$bData['author']]->id,
                'publisher_id' => $publisherModels[$bData['publisher']]->id,
                'subject_id' => $subjectModels[$bData['subject']]->id,
                'category_id' => $categoryModels[$bData['category']]->id,
                'edition' => $bData['edition'],
                'language' => 'English',
                'publication_year' => $bData['pub_year'],
                'description' => $bData['desc'],
                'keywords' => $bData['keywords'],
                'cover_image' => null,
                'total_copies' => 3,
                'available_copies' => 3,
                'location_id' => $bData['location'],
                'status' => 'available'
            ]);

            // Create 3 individual copies for each book
            for ($i = 1; $i <= 3; $i++) {
                BookCopy::create([
                    'book_id' => $book->id,
                    'copy_code' => $book->book_code . '-CP' . $i,
                    'status' => 'available'
                ]);
            }
            $books[] = $book;
        }

        // 5. Seed Circulation History
        // Student 1 (Anil) borrows: Algorithms & Machine Learning
        // Student 2 (Bipana) borrows: Algorithms, Machine Learning & Databases
        // Student 3 (Chandra) borrows: Databases & Blockchain
        // Student 4 (Deepa) borrows: Algorithms (overdue) & Quantum
        // Student 5 (Eshwar) borrows: Software Engineering
        // This sets up perfect user similarities! Bipana & Anil are very similar.

        $history = [
            // Student 1 (Anil) -> BK-1001 & BK-1002
            ['user' => $studentUsers[0], 'book' => $books[0], 'days_ago' => 45, 'return_days_ago' => 30],
            ['user' => $studentUsers[0], 'book' => $books[1], 'days_ago' => 20, 'return_days_ago' => 5],

            // Student 2 (Bipana) -> BK-1001, BK-1002 & BK-1003
            ['user' => $studentUsers[1], 'book' => $books[0], 'days_ago' => 40, 'return_days_ago' => 26],
            ['user' => $studentUsers[1], 'book' => $books[1], 'days_ago' => 35, 'return_days_ago' => 21],
            ['user' => $studentUsers[1], 'book' => $books[2], 'days_ago' => 10, 'return_days_ago' => null], // Currently borrowing

            // Student 3 (Chandra) -> BK-1003 & BK-1004
            ['user' => $studentUsers[2], 'book' => $books[2], 'days_ago' => 15, 'return_days_ago' => 2],
            ['user' => $studentUsers[2], 'book' => $books[3], 'days_ago' => 12, 'return_days_ago' => null], // Currently borrowing

            // Student 4 (Deepa) -> BK-1001 (overdue) & BK-1005
            ['user' => $studentUsers[3], 'book' => $books[0], 'days_ago' => 25, 'return_days_ago' => null], // Currently borrowing, overdue since limits are 14 days!
            ['user' => $studentUsers[3], 'book' => $books[4], 'days_ago' => 8, 'return_days_ago' => null], // Currently borrowing

            // Student 5 (Eshwar) -> BK-1006
            ['user' => $studentUsers[4], 'book' => $books[5], 'days_ago' => 5, 'return_days_ago' => null] // Active borrowing
        ];

        foreach ($history as $h) {
            $copy = BookCopy::where('book_id', $h['book']->id)
                ->where('status', 'available')
                ->first();

            if (!$copy) {
                // fallback
                $copy = BookCopy::where('book_id', $h['book']->id)->first();
            }

            $issueDate = Carbon::now()->subDays($h['days_ago'])->toDateString();
            $dueDate = Carbon::now()->subDays($h['days_ago'])->addDays(14)->toDateString();

            $borrowStatus = 'returned';
            if ($h['return_days_ago'] === null) {
                $borrowStatus = Carbon::parse($dueDate)->isPast() ? 'overdue' : 'issued';
                $copy->status = 'issued';
                $copy->save();

                // update book available copies
                $h['book']->available_copies = max(0, $h['book']->available_copies - 1);
                $h['book']->save();
            }

            $borrow = Borrowing::create([
                'book_copy_id' => $copy->id,
                'user_id' => $h['user']->id,
                'issued_by' => $libUser->id,
                'issue_date' => $issueDate,
                'due_date' => $dueDate,
                'status' => $borrowStatus
            ]);

            if ($h['return_days_ago'] !== null) {
                $returnDate = Carbon::now()->subDays($h['return_days_ago'])->toDateString();
                
                // Calculate fine if returned late
                $dueCarbon = Carbon::parse($dueDate);
                $retCarbon = Carbon::parse($returnDate);
                $fineAmt = 0.00;
                if ($retCarbon->gt($dueCarbon)) {
                    $overdueDays = $retCarbon->diffInDays($dueCarbon);
                    $fineAmt = $overdueDays * 10; // 10 Rs per day
                }

                $ret = BookReturn::create([
                    'borrowing_id' => $borrow->id,
                    'return_date' => $returnDate,
                    'received_by' => $libUser->id,
                    'fine_amount' => $fineAmt,
                    'status' => 'completed'
                ]);

                if ($fineAmt > 0) {
                    Fine::create([
                        'borrowing_id' => $borrow->id,
                        'user_id' => $h['user']->id,
                        'fine_amount' => $fineAmt,
                        'paid_status' => 'paid',
                        'paid_date' => $returnDate,
                        'payment_method' => 'online'
                    ]);
                }
            } else {
                // If it is currently overdue, create an unpaid fine entry!
                if ($borrowStatus === 'overdue') {
                    $overdueDays = Carbon::now()->diffInDays(Carbon::parse($dueDate));
                    $fineAmt = $overdueDays * 10;
                    
                    Fine::create([
                        'borrowing_id' => $borrow->id,
                        'user_id' => $h['user']->id,
                        'fine_amount' => $fineAmt,
                        'paid_status' => 'unpaid',
                        'paid_date' => null,
                        'payment_method' => null
                    ]);
                }
            }
        }

        // 6. Seed Research Repository
        $papers = [
            [
                'title' => 'Attention Is All You Need', 'authors' => 'Ashish Vaswani, Noam Shazeer, Niki Parmar, Jakob Uszkoreit, Llion Jones, Aidan N. Gomez, Lukasz Kaiser, Illia Polosukhin',
                'abstract' => 'We propose a new simple network architecture, the Transformer, based solely on attention mechanisms, dispensing with recurrence and convolutions entirely. Experiments on machine translation tasks show these models to be superior in quality while being more parallelizable.',
                'keywords' => 'transformer, self-attention, deep learning, NLP, machine translation, neural network', 'doi' => '10.48550/arXiv.1706.03762',
                'department' => 'Computer Science & Engineering', 'year' => 2017, 'type' => 'journal', 'citations' => 12500
            ],
            [
                'title' => 'Deep Residual Learning for Image Recognition', 'authors' => 'Kaiming He, Xiangyu Zhang, Shaoqing Ren, Jian Sun',
                'abstract' => 'We present a residual learning framework to ease the training of networks that are substantially deeper than those previously used. We explicitly reformulate the layers as learning residual functions with reference to the layer inputs. We evaluate these residual networks on ImageNet and COCO.',
                'keywords' => 'resnet, residual networks, computer vision, deep learning, convolutional neural network', 'doi' => '10.1109/CVPR.2016.90',
                'department' => 'Computer Science & Engineering', 'year' => 2016, 'type' => 'conference', 'citations' => 45000
            ],
            [
                'title' => 'Bitcoin: A Peer-to-Peer Electronic Cash System', 'authors' => 'Satoshi Nakamoto',
                'abstract' => 'A purely peer-to-peer version of electronic cash would allow online payments to be sent directly from one party to another without going through a financial institution. Digital signatures provide part of the solution, but the main benefits are lost if a trusted third party is still required to prevent double-spending.',
                'keywords' => 'bitcoin, blockchain, cryptography, peer-to-peer, consensus, proof of work', 'doi' => '10.2139/ssrn.3440801',
                'department' => 'Information Technology', 'year' => 2008, 'type' => 'conference', 'citations' => 22000
            ],
            [
                'title' => 'A Study on Blockchain Security and Smart Contract Vulnerabilities', 'authors' => 'Anil Sharma, Sita Thapa',
                'abstract' => 'This thesis explores security risks in blockchain systems and smart contracts. We analyze the reentrancy attack, integer overflow, and transaction order dependency. Finally, we propose a static analysis framework for automated vulnerability detection.',
                'keywords' => 'blockchain, security, smart contract, static analysis, ethereum, vulnerability', 'doi' => '10.5281/zenodo.1234567',
                'department' => 'Computer Science & Engineering', 'year' => 2024, 'type' => 'thesis', 'citations' => 3
            ],
            [
                'title' => 'Generative Adversarial Nets', 'authors' => 'Ian J. Goodfellow, Jean Pouget-Abadie, Mehdi Mirza, Bing Xu, David Warde-Farley, Sherjil Ozair, Aaron Courville, Yoshua Bengio',
                'abstract' => 'We propose a new framework for estimating generative models via an adversarial process, in which we simultaneously train two models: a generative model G that captures the data distribution, and a discriminative model D that estimates the probability that a sample came from the training data rather than G.',
                'keywords' => 'gan, generative adversarial network, deep learning, generative model, neural networks', 'doi' => '10.48550/arXiv.1406.2661',
                'department' => 'Computer Science & Engineering', 'year' => 2014, 'type' => 'journal', 'citations' => 38000
            ]
        ];

        foreach ($papers as $p) {
            ResearchPaper::create([
                'title' => $p['title'],
                'authors' => $p['authors'],
                'abstract' => $p['abstract'],
                'keywords' => $p['keywords'],
                'doi' => $p['doi'],
                'department' => $p['department'],
                'publication_year' => $p['year'],
                'pdf_path' => null,
                'citation_count' => $p['citations'],
                'view_count' => rand(50, 1000),
                'download_count' => rand(10, 300),
                'paper_type' => $p['type']
            ]);
        }

        // 7. Seed Settings
        Setting::create([
            'key' => 'fine_rate',
            'value' => '10.00',
            'description' => 'Daily fine rate in NPR/Rs. for overdue materials.'
        ]);
        Setting::create([
            'key' => 'max_borrow_student',
            'value' => '3',
            'description' => 'Maximum books a student can borrow concurrently.'
        ]);
        Setting::create([
            'key' => 'max_borrow_faculty',
            'value' => '7',
            'description' => 'Maximum books a faculty can borrow concurrently.'
        ]);
        Setting::create([
            'key' => 'loan_duration_student',
            'value' => '14',
            'description' => 'Standard book loan duration for students (in days).'
        ]);
        Setting::create([
            'key' => 'loan_duration_faculty',
            'value' => '30',
            'description' => 'Standard book loan duration for faculty (in days).'
        ]);

        $this->call(GyankoshLmsSeeder::class);
    }
}
