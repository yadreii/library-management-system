<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookCoverTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_cover_is_stored_displayed_and_replaced_without_an_orphan(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('books.store'), [
            'title' => 'Cover Test Book',
            'author' => 'Cover Test Author',
            'cover' => UploadedFile::fake()->create('first-cover.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('books.index'));

        $book = Book::where('title', 'Cover Test Book')->firstOrFail();
        $firstCover = $book->cover;
        Storage::disk('public')->assertExists($firstCover);
        $this->assertStringStartsWith('covers/', $firstCover);

        $this->actingAs($user)->put(route('books.update', $book), [
            'title' => $book->title,
            'author' => $book->author,
            'cover' => UploadedFile::fake()->create('replacement-cover.png', 100, 'image/png'),
        ])->assertRedirect(route('books.index'));

        $book->refresh();
        Storage::disk('public')->assertMissing($firstCover);
        Storage::disk('public')->assertExists($book->cover);
        $this->assertNotSame($firstCover, $book->cover);
        $this->assertNotNull($book->cover_url);
        $this->actingAs($user)->get(route('books.show', $book))->assertOk()->assertSee($book->cover_url);
    }

    public function test_book_without_cover_keeps_a_clean_placeholder_state(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['cover' => null]);

        $this->assertNull($book->cover_url);
        $this->actingAs($user)->get(route('books.index'))->assertOk()->assertSee('cover-fallback');
        $this->actingAs($user)->get(route('books.show', $book))->assertOk()->assertSee('No cover available');
    }
}
