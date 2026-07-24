<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_book_an_item(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create();

        $response = $this->actingAs($user)->post('/bookings', [
            'item_id' => $item->id,
            'start_date' => now()->addDays(1)->format('Y-m-d'),
            'end_date' => now()->addDays(5)->format('Y-m-d'),
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('bookings', [
            'item_id' => $item->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_a_user_cannot_double_book_an_item_for_overlapping_dates(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create();

        // Initial valid booking
        $this->actingAs($user)->post('/bookings', [
            'item_id' => $item->id,
            'start_date' => now()->addDays(1)->format('Y-m-d'),
            'end_date' => now()->addDays(5)->format('Y-m-d'),
        ]);

        // Attempt overlapping booking
        $response = $this->actingAs($user)->post('/bookings', [
            'item_id' => $item->id,
            'start_date' => now()->addDays(3)->format('Y-m-d'),
            'end_date' => now()->addDays(7)->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors('booking');
    }
}