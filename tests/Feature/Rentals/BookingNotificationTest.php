<?php

namespace Tests\Feature\Rentals;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_customer_cannot_poll_notifications(): void
    {
        $customer = Customer::factory()->create();

        $this->getJson(route('notifications.bookings'))->assertUnauthorized();
        $this->actingAs($customer, 'customer')
            ->getJson(route('notifications.bookings'))
            ->assertUnauthorized();
    }

    public function test_first_request_only_returns_the_starting_point(): void
    {
        $staff = User::factory()->staff()->create();
        $booking = Rental::factory()->create(['user_id' => null]);

        $this->actingAs($staff)
            ->getJson(route('notifications.bookings'))
            ->assertOk()
            ->assertExactJson(['latest_id' => $booking->id, 'count' => 0, 'items' => []]);
    }

    public function test_only_new_self_bookings_are_returned(): void
    {
        $staff = User::factory()->staff()->create();
        $customer = Customer::factory()->create(['name' => 'Budi Santoso']);

        $old = Rental::factory()->create(['user_id' => null]);
        Rental::factory()->create(['user_id' => $staff->id]);
        $new = Rental::factory()->create(['user_id' => null, 'customer_id' => $customer->id]);

        $this->actingAs($staff)
            ->getJson(route('notifications.bookings', ['after' => $old->id]))
            ->assertOk()
            ->assertJsonPath('latest_id', $new->id)
            ->assertJsonPath('count', 1)
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('items.0.code', $new->rental_code)
            ->assertJsonPath('items.0.customer', 'Budi Santoso')
            ->assertJsonPath('items.0.url', route('rentals.show', $new));

        $this->actingAs($staff)
            ->getJson(route('notifications.bookings', ['after' => $new->id]))
            ->assertOk()
            ->assertJsonPath('count', 0)
            ->assertJsonCount(0, 'items');
    }

    public function test_after_must_be_a_non_negative_integer(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)
            ->getJson(route('notifications.bookings', ['after' => 'abc']))
            ->assertUnprocessable();
    }

    public function test_operator_layout_contains_the_notification_bell(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-booking-notify', false)
            ->assertSee(route('notifications.bookings'), false);
    }
}
