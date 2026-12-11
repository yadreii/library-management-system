<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'staff'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function member(string $status = 'active'): Member
    {
        return Member::create([
            'member_number' => 'MEM-TEST-' . fake()->unique()->numerify('#####'),
            'name' => 'Test Member',
            'status' => $status,
            'joined_at' => today(),
        ]);
    }

    private function book(): Book
    {
        return Book::create([
            'title' => 'Test Book',
            'author' => 'Test Author',
            'is_available' => true,
        ]);
    }

    public function test_active_member_can_borrow_and_return_a_book(): void
    {
        $user = $this->user();
        $member = $this->member();
        $book = $this->book();

        $issue = $this->actingAs($user)->post(route('borrowings.store'), [
            'member_id' => $member->id,
            'book_id' => $book->id,
            'borrowed_at' => today()->toDateString(),
            'due_at' => today()->addDays(7)->toDateString(),
        ]);

        $issue->assertRedirect(route('borrowings.index'));
        $this->assertDatabaseHas('borrowings', [
            'book_id' => $book->id,
            'member_id' => $member->id,
            'returned_at' => null,
        ]);
        $this->assertFalse($book->fresh()->is_available);

        $borrowing = Borrowing::firstOrFail();

        $return = $this->actingAs($user)->patch(route('borrowings.return', $borrowing), [
            'returned_at' => today()->toDateString(),
        ]);

        $return->assertRedirect(route('borrowings.show', $borrowing));
        $this->assertNotNull($borrowing->fresh()->returned_at);
        $this->assertTrue($book->fresh()->is_available);
        $this->assertSame('returned', $borrowing->fresh()->status);
    }

    public function test_inactive_member_cannot_borrow(): void
    {
        $response = $this->actingAs($this->user())->post(route('borrowings.store'), [
            'member_id' => $this->member('inactive')->id,
            'book_id' => $this->book()->id,
            'borrowed_at' => today()->toDateString(),
            'due_at' => today()->addDays(7)->toDateString(),
        ]);

        $response->assertSessionHasErrors('member_id');
        $this->assertDatabaseCount('borrowings', 0);
    }

    public function test_unavailable_book_cannot_be_borrowed_twice(): void
    {
        $user = $this->user();
        $member = $this->member();
        $book = $this->book();
        $payload = [
            'member_id' => $member->id,
            'book_id' => $book->id,
            'borrowed_at' => today()->toDateString(),
            'due_at' => today()->addDays(7)->toDateString(),
        ];

        $this->actingAs($user)->post(route('borrowings.store'), $payload)->assertRedirect();
        $secondMember = $this->member();

        $response = $this->actingAs($user)->post(route('borrowings.store'), [
            ...$payload,
            'member_id' => $secondMember->id,
        ]);

        $response->assertSessionHasErrors('book_id');
        $this->assertDatabaseCount('borrowings', 1);
    }

    public function test_overdue_status_is_calculated_from_dates(): void
    {
        $borrowing = Borrowing::create([
            'book_id' => $this->book()->id,
            'member_id' => $this->member()->id,
            'borrowed_at' => today()->subDays(8),
            'due_at' => today()->subDay(),
        ]);

        $this->assertSame('overdue', $borrowing->status);

        $borrowing->update(['returned_at' => today()]);
        $this->assertSame('returned', $borrowing->fresh()->status);
    }

    public function test_dates_are_validated_and_a_borrowing_cannot_be_returned_twice(): void
    {
        $user = $this->user();
        $member = $this->member();
        $book = $this->book();

        $futureBorrow = $this->actingAs($user)->post(route('borrowings.store'), [
            'member_id' => $member->id,
            'book_id' => $book->id,
            'borrowed_at' => today()->addDay()->toDateString(),
            'due_at' => today()->addDays(2)->toDateString(),
        ]);
        $futureBorrow->assertSessionHasErrors('borrowed_at');

        $this->actingAs($user)->post(route('borrowings.store'), [
            'member_id' => $member->id,
            'book_id' => $book->id,
            'borrowed_at' => today()->toDateString(),
            'due_at' => today()->toDateString(),
        ])->assertRedirect();

        $borrowing = Borrowing::firstOrFail();
        $this->actingAs($user)->patch(route('borrowings.return', $borrowing), [
            'returned_at' => today()->toDateString(),
        ])->assertRedirect();

        $secondReturn = $this->actingAs($user)
            ->from(route('borrowings.show', $borrowing))
            ->patch(route('borrowings.return', $borrowing), [
                'returned_at' => today()->toDateString(),
            ]);

        $secondReturn->assertSessionHasErrors('returned_at');
    }

    public function test_book_with_borrowing_history_cannot_be_deleted(): void
    {
        $user = $this->user('admin');
        $book = $this->book();

        Borrowing::create([
            'book_id' => $book->id,
            'member_id' => $this->member()->id,
            'borrowed_at' => today()->subDays(2),
            'due_at' => today()->addDays(5),
        ]);

        $response = $this->actingAs($user)
            ->from(route('books.index'))
            ->delete(route('books.destroy', $book));

        $response->assertSessionHasErrors('book');
        $this->assertDatabaseHas('books', ['id' => $book->id]);
    }

    public function test_issue_form_suggestions_only_return_active_members_and_available_books(): void
    {
        $user = $this->user();
        $activeMember = $this->member();
        $activeMember->update(['name' => 'Harper Active']);
        $inactiveMember = $this->member('inactive');
        $inactiveMember->update(['name' => 'Harper Inactive']);
        $availableBook = $this->book();
        $availableBook->update(['title' => 'Harry Potter']);
        $unavailableBook = $this->book();
        $unavailableBook->update(['title' => 'Harry Borrowed', 'is_available' => false]);

        $this->actingAs($user)
            ->getJson(route('borrowings.member-suggestions', ['q' => 'har']))
            ->assertOk()
            ->assertJsonPath('data.0.id', $activeMember->id)
            ->assertJsonMissing(['id' => $inactiveMember->id]);

        $this->actingAs($user)
            ->getJson(route('borrowings.member-suggestions'))
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->actingAs($user)
            ->getJson(route('borrowings.book-suggestions', ['q' => 'har']))
            ->assertOk()
            ->assertJsonPath('data.0.id', $availableBook->id)
            ->assertJsonMissing(['id' => $unavailableBook->id]);

        $this->actingAs($user)
            ->getJson(route('borrowings.book-suggestions'))
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }
}

