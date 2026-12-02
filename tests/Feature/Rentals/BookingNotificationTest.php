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

    public function test_first_request_returns_history_but_no_unread_count(): void
    {
        $staff = User::factory()->staff()->create();
        $booking = Rental::factory()->create(['user_id' => null]);

        $this->actingAs($staff)
            ->getJson(route('notifications.bookings'))
            ->assertOk()
            ->assertJsonPath('latest_id', $booking->id)
            ->assertJsonPath('count', 0)
            ->assertJsonCount(1, 'items')
            ->assertJsonStructure(['items' => [['id', 'code', 'customer', 'vehicle', 'created_at', 'url']]]);
    }

    public function test_history_lists_only_self_bookings_and_count_only_unread_ones(): void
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
            ->assertJsonCount(2, 'items')
            ->assertJsonPath('items.0.code', $new->rental_code)
            ->assertJsonPath('items.0.customer', 'Budi Santoso')
            ->assertJsonPath('items.0.url', route('rentals.show', $new))
            ->assertJsonPath('items.1.code', $old->rental_code);

        $this->actingAs($staff)
            ->getJson(route('notifications.bookings', ['after' => $new->id]))
            ->assertOk()
            ->assertJsonPath('count', 0)
            ->assertJsonCount(2, 'items');
    }

    public function test_history_is_limited_to_the_ten_newest_bookings(): void
    {
        $staff = User::factory()->staff()->create();
        Rental::factory()->count(12)->create(['user_id' => null]);

        $this->actingAs($staff)
            ->getJson(route('notifications.bookings', ['after' => 0]))
            ->assertOk()
            ->assertJsonPath('count', 12)
            ->assertJsonCount(10, 'items');
    }

    public function test_polling_between_submit_and_redirect_keeps_validation_errors_and_old_input(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)
            ->from(route('vehicles.create'))
            ->post(route('vehicles.store'), ['brand' => 'Honda'])
            ->assertRedirect(route('vehicles.create'));

        $this->getJson(route('notifications.bookings'))->assertOk();

        $this->get(route('vehicles.create'))
            ->assertSee('Nomor polisi wajib diisi.')
            ->assertSee('value="Honda"', false);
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
            ->assertSee('data-booking-panel', false)
            ->assertSee(route('notifications.bookings'), false);
    }
}
