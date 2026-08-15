<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Subject;
use App\Models\Category;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibrarySystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create initial roles
        Role::create(['name' => 'student', 'display_name' => 'Student']);
        Role::create(['name' => 'librarian', 'display_name' => 'Librarian']);
        Role::create(['name' => 'faculty', 'display_name' => 'Faculty']);

        // Create standard user with student role
        $this->studentUser = User::create([
            'name' => 'Test Student',
            'email' => 'student@test.com',
            'password' => bcrypt('password123')
        ]);
        $this->studentUser->roles()->attach(Role::where('name', 'student')->first());

        // Create lookup tables
        $author = Author::create(['name' => 'Test Author']);
        $publisher = Publisher::create(['name' => 'Test Publisher']);
        $subject = Subject::create(['name' => 'Test Subject']);
        $category = Category::create(['name' => 'Test Category']);
        $location = Location::create(['shelf' => 'Shelf Z', 'rack' => 'Rack 9']);

        // Create test book
        $this->book = Book::create([
            'book_code' => 'BK-TEST',
            'isbn' => '1234567890',
            'title' => 'Test Title Book',
            'author_id' => $author->id,
            'publisher_id' => $publisher->id,
            'subject_id' => $subject->id,
            'category_id' => $category->id,
            'location_id' => $location->id,
            'total_copies' => 1,
            'available_copies' => 1,
            'status' => 'available'
        ]);

        $this->copy = BookCopy::create([
            'book_id' => $this->book->id,
            'copy_code' => 'BK-TEST-CP1',
            'status' => 'available'
        ]);
    }

    public function test_unauthenticated_users_are_redirected_to_login()
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    public function test_student_can_view_dashboard()
    {
        $response = $this->actingAs($this->studentUser)->get('/');
        $response->assertStatus(200);
        $response->assertViewIs('dashboard.student');
    }

    public function test_can_search_book_catalog_via_keywords()
    {
        $response = $this->actingAs($this->studentUser)
            ->get('/books?search=Test');

        $response->assertStatus(200);
        $response->assertSee('Test Title Book');
    }

    public function test_can_search_book_catalog_via_copy_barcode()
    {
        // Search using individual copy barcode (BK-TEST-CP1)
        $response = $this->actingAs($this->studentUser)
            ->get('/books?search=BK-TEST-CP1');

        $response->assertStatus(200);
        $response->assertSee('Test Title Book');
        $response->assertSee('BK-TEST-CP1');
    }

    public function test_can_search_book_catalog_via_isbn_and_book_code()
    {
        // Search using ISBN
        $response = $this->actingAs($this->studentUser)
            ->get('/books?search=1234567890');

        $response->assertStatus(200);
        $response->assertSee('Test Title Book');

        // Search using Book Code
        $response = $this->actingAs($this->studentUser)
            ->get('/books?search=BK-TEST');

        $response->assertStatus(200);
        $response->assertSee('Test Title Book');
    }

    public function test_barcode_lookup_api_endpoint()
    {
        // Lookup by copy barcode
        $response = $this->actingAs($this->studentUser)
            ->getJson('/api/books/barcode-lookup?code=BK-TEST-CP1');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'match_type' => 'copy_barcode',
            'matched_code' => 'BK-TEST-CP1'
        ]);
    }

    public function test_can_query_chatbot_endpoint_and_receive_fallback()
    {
        // When AI microservice is offline, it should fall back to localized responses
        $response = $this->actingAs($this->studentUser)
            ->post('/chatbot/query', ['message' => 'hello library']);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'reply',
            'intent',
            'language'
        ]);
    }

    public function test_faculty_can_view_dashboard()
    {
        $facultyUser = User::create([
            'name' => 'Test Faculty',
            'email' => 'faculty@test.com',
            'password' => bcrypt('password123')
        ]);
        $facultyUser->roles()->attach(Role::where('name', 'faculty')->first());

        $response = $this->actingAs($facultyUser)->get('/');
        $response->assertStatus(200);
        $response->assertViewIs('dashboard.student');
    }
}
