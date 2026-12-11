<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_suggestions_search_real_titles_and_authors_case_insensitively(): void
    {
        $user = User::factory()->create();
        $titleMatch = Book::factory()->create(['title' => 'Harry Potter', 'author' => 'J. K. Rowling']);
        Book::factory()->create(['title' => 'Database Systems', 'author' => 'Harper Lee']);
        Book::factory()->create(['title' => 'Unrelated Title', 'author' => 'Someone Else']);

        $response = $this->actingAs($user)->getJson(route('books.suggestions', ['q' => 'hAr']));

        $response->assertOk()->assertJsonCount(2, 'data')->assertJsonFragment(['id' => $titleMatch->id, 'title' => 'Harry Potter']);
    }

    public function test_empty_or_unknown_suggestion_queries_return_no_results_and_endpoint_requires_authentication(): void
    {
        $this->getJson(route('books.suggestions', ['q' => '']))->assertUnauthorized();

        $user = User::factory()->create();
        $this->actingAs($user)->getJson(route('books.suggestions', ['q' => 'does-not-exist']))
            ->assertOk()
            ->assertExactJson(['data' => []]);
    }
}
