<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_database_backed_dashboard(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['is_available' => false]);
        $member = Member::create(['member_number' => 'M-TEST-001', 'name' => 'Dashboard Member', 'status' => 'active']);
        Borrowing::create(['book_id' => $book->id, 'member_id' => $member->id, 'issued_by' => $user->id, 'borrowed_at' => now()->subDays(3), 'due_at' => now()->addDays(4)]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()->assertViewHas('stats', function (array $stats): bool {
            return $stats['total_books'] === 1 && $stats['available_books'] === 0 && $stats['borrowed_books'] === 1
                && $stats['overdue_books'] === 0 && $stats['total_members'] === 1 && $stats['active_members'] === 1
                && $stats['inactive_members'] === 0 && $stats['returned_books'] === 0;
        });
        $response->assertSee('Monthly borrowing summary')->assertSee($book->title)->assertSee($member->name);
    }

    public function test_dashboard_uses_dynamic_overdue_scope_and_requires_authentication(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));

        $user = User::factory()->create();
        $book = Book::factory()->create(['is_available' => false]);
        $member = Member::create(['member_number' => 'M-TEST-002', 'name' => 'Overdue Member', 'status' => 'active']);
        $borrowing = Borrowing::create(['book_id' => $book->id, 'member_id' => $member->id, 'issued_by' => $user->id, 'borrowed_at' => now()->subDays(10), 'due_at' => now()->subDay()]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertViewHas('stats', fn (array $stats): bool => $stats['overdue_books'] === 1)
            ->assertSee(route('borrowings.show', $borrowing));
    }
}
