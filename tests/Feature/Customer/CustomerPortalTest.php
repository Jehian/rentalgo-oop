<?php

namespace Tests\Feature\Customer;

use App\Enums\PaymentMethod;
use App\Enums\PaymentPlan;
use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Enums\VehicleStatus;
use App\Enums\VehicleType;
use App\Models\Customer;
use App\Models\Rental;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_browse_and_filter_public_vehicle_catalog(): void
    {
        Vehicle::factory()->create([
            'brand' => 'Toyota',
            'model' => 'Avanza',
            'type' => VehicleType::Car,
            'status' => VehicleStatus::Available,
        ]);

        Vehicle::factory()->motorcycle()->create([
            'brand' => 'Yamaha',
            'model' => 'NMAX',
            'status' => VehicleStatus::Maintenance,
        ]);

        $this->get('/catalog')
            ->assertOk()
            ->assertSee('Toyota Avanza')
            ->assertSee('Yamaha NMAX');

        $this->get('/catalog?type=car&search=Avanza')
            ->assertOk()
            ->assertSee('Toyota Avanza')
            ->assertDontSee('Yamaha NMAX');
    }

    public function test_guest_sees_landing_page_with_tagline_slideshow_and_catalog_link(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertSee('Pesan mudah, langsung jalan.')
            ->assertSee('Lihat Kendaraan')
            ->assertSee(route('portal.vehicles.index'))
            ->assertSee('Masuk')
            ->assertSee('Daftar')
            ->assertDontSee('Menu akun');

        foreach (['suv', 'scooter', 'sunset', 'motorcycle'] as $photo) {
            $response->assertSee("images/hero/{$photo}.jpg", false);
            $this->assertFileExists(public_path("images/hero/{$photo}.jpg"));
        }
    }

    public function test_landing_rates_and_terms_follow_rental_configuration(): void
    {
        config([
            'rental.dp_rate' => 0.4,
            'rental.car_insurance_rate' => 0.15,
            'rental.motorcycle_weekly_discount_rate' => 0.2,
            'rental.late_fee_rate_per_day' => 0.75,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Tarif dan ketentuan')
            ->assertSee('40%')
            ->assertSee('15%')
            ->assertSee('20%')
            ->assertSee('75%');
    }

    public function test_customer_sees_my_rentals_instead_of_login_on_landing_page(): void
    {
        $customer = Customer::factory()->create();

        $this->actingAs($customer, 'customer')
            ->get('/')
            ->assertOk()
            ->assertSee('Pesanan Saya')
            ->assertDontSee(route('customer.login'))
            ->assertDontSee(route('customer.register'));
    }

    public function test_customer_header_has_account_menu_with_profile_and_logout(): void
    {
        $customer = Customer::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@example.test']);

        $this->actingAs($customer, 'customer')
            ->get('/')
            ->assertOk()
            ->assertSee('Menu akun')
            ->assertSee('Budi Santoso')
            ->assertSee('budi@example.test')
            ->assertSee(route('customer.profile.edit'), false)
            ->assertSee(route('customer.logout'), false)
            ->assertSee('Keluar');
    }

    public function test_public_pages_show_footer_with_service_links(): void
    {
        $this->get('/catalog')
            ->assertOk()
            ->assertSee('Sewa Mobil')
            ->assertSee('Sewa Motor')
            ->assertSee(route('portal.vehicles.index', ['type' => 'car']), false)
            ->assertSee(route('portal.vehicles.index', ['type' => 'motorcycle']), false)
            ->assertSee('Seluruh hak cipta dilindungi');
    }

    public function test_catalog_page_links_back_to_landing_page(): void
    {
        $this->get('/catalog')
            ->assertOk()
            ->assertSee('Beranda')
            ->assertSee('href="'.route('home').'"', false);
    }

    public function test_guest_can_view_public_vehicle_detail(): void
    {
        $vehicle = Vehicle::factory()->create([
            'brand' => 'Honda',
            'model' => 'Brio',
            'daily_rate' => 300000,
        ]);

        $this->get(route('portal.vehicles.show', $vehicle))
            ->assertOk()
            ->assertSee('Honda Brio')
            ->assertSee('Rp 300.000');
    }

    public function test_customer_can_book_available_vehicle_and_pay_in_full(): void
    {
        $customer = Customer::factory()->create();
        $vehicle = Vehicle::factory()->create([
            'type' => VehicleType::Car,
            'daily_rate' => 300000,
            'status' => VehicleStatus::Available,
        ]);

        $startDate = now()->addDay()->toDateString();
        $endDate = now()->addDays(2)->toDateString();

        $response = $this->actingAs($customer, 'customer')->post(route('customer.rentals.store', $vehicle), [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'payment_plan' => PaymentPlan::Full->value,
            'payment_method' => PaymentMethod::Transfer->value,
            'notes' => 'Ambil pagi hari',
        ]);

        $rental = Rental::query()->where('customer_id', $customer->id)->firstOrFail();

        $response->assertRedirect(route('customer.rentals.show', $rental));
        $this->assertNull($rental->user_id);
        $this->assertSame(2, $rental->duration_days);
        $this->assertSame('660000.00', $rental->total_amount);
        $this->assertSame('Ambil pagi hari', $rental->notes);
        $this->assertSame(VehicleStatus::Rented, $vehicle->fresh()->status);

        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseHas('payments', [
            'rental_id' => $rental->id,
            'amount' => 660000,
            'method' => PaymentMethod::Transfer->value,
            'status' => PaymentStatus::Pending->value,
            'notes' => 'Bayar lunas',
        ]);
    }

    public function test_customer_can_book_with_down_payment_and_settle_the_rest_on_site(): void
    {
        config(['rental.dp_rate' => 0.5]);

        $customer = Customer::factory()->create();
        $vehicle = Vehicle::factory()->create([
            'type' => VehicleType::Car,
            'daily_rate' => 300000,
            'status' => VehicleStatus::Available,
        ]);

        $this->actingAs($customer, 'customer')->post(route('customer.rentals.store', $vehicle), [
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'payment_plan' => PaymentPlan::DownPayment->value,
            'payment_method' => PaymentMethod::Transfer->value,
        ]);

        $rental = Rental::query()->where('customer_id', $customer->id)->firstOrFail();

        $this->assertDatabaseCount('payments', 2);
        $this->assertDatabaseHas('payments', [
            'rental_id' => $rental->id,
            'amount' => 330000,
            'method' => PaymentMethod::Transfer->value,
            'status' => PaymentStatus::Pending->value,
            'notes' => 'DP 50%',
        ]);
        $this->assertDatabaseHas('payments', [
            'rental_id' => $rental->id,
            'amount' => 330000,
            'method' => PaymentMethod::Cash->value,
            'status' => PaymentStatus::Pending->value,
            'notes' => 'Pelunasan di tempat',
        ]);
    }

    public function test_booking_requires_a_payment_plan_and_method(): void
    {
        $customer = Customer::factory()->create();
        $vehicle = Vehicle::factory()->create(['status' => VehicleStatus::Available]);

        $this->actingAs($customer, 'customer')
            ->post(route('customer.rentals.store', $vehicle), [
                'start_date' => now()->addDay()->toDateString(),
                'end_date' => now()->addDays(2)->toDateString(),
            ])
            ->assertSessionHasErrors(['payment_plan', 'payment_method']);

        $this->assertDatabaseCount('rentals', 0);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_booking_form_offers_full_payment_or_down_payment(): void
    {
        $customer = Customer::factory()->create();
        $vehicle = Vehicle::factory()->create();

        $this->actingAs($customer, 'customer')
            ->get(route('portal.vehicles.show', $vehicle))
            ->assertOk()
            ->assertSee('Bayar Lunas')
            ->assertSee('DP 30%')
            ->assertDontSee('Bayar nanti');
    }

    public function test_customer_cannot_book_unavailable_vehicle(): void
    {
        $customer = Customer::factory()->create();
        $vehicle = Vehicle::factory()->rented()->create();

        $response = $this->actingAs($customer, 'customer')
            ->from(route('portal.vehicles.show', $vehicle))
            ->post(route('customer.rentals.store', $vehicle), [
                'start_date' => now()->addDay()->toDateString(),
                'end_date' => now()->addDays(2)->toDateString(),
                'payment_plan' => PaymentPlan::Full->value,
                'payment_method' => PaymentMethod::Transfer->value,
            ]);

        $response->assertRedirect(route('portal.vehicles.show', $vehicle));
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('rentals', 0);
    }

    public function test_customer_can_view_own_rentals_and_cancel_active_rental_but_not_others(): void
    {
        $customer = Customer::factory()->create();
        $otherCustomer = Customer::factory()->create();

        $vehicle = Vehicle::factory()->rented()->create();

        $ownRental = Rental::factory()->create([
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'user_id' => null,
            'status' => RentalStatus::Active,
        ]);

        $otherRental = Rental::factory()->create([
            'customer_id' => $otherCustomer->id,
        ]);

        $this->actingAs($customer, 'customer')
            ->get(route('customer.rentals.index'))
            ->assertOk()
            ->assertSee($ownRental->rental_code)
            ->assertDontSee($otherRental->rental_code);

        $this->actingAs($customer, 'customer')
            ->get(route('customer.rentals.show', $otherRental))
            ->assertForbidden();

        $this->actingAs($customer, 'customer')
            ->post(route('customer.rentals.cancel', $ownRental))
            ->assertRedirect(route('customer.rentals.show', $ownRental));

        $this->assertSame(RentalStatus::Cancelled, $ownRental->fresh()->status);
        $this->assertSame(VehicleStatus::Available, $vehicle->fresh()->status);
    }

    public function test_customer_can_update_own_profile(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'Nama Lama',
        ]);

        $response = $this->actingAs($customer, 'customer')->put(route('customer.profile.update'), [
            'name' => 'Nama Baru',
            'phone' => '089999999999',
            'identity_number' => $customer->identity_number,
            'license_number' => $customer->license_number,
            'address' => 'Jl. Sudirman No. 1',
        ]);

        $response->assertRedirect(route('customer.profile.edit'));
        $this->assertSame('Nama Baru', $customer->fresh()->name);
        $this->assertSame('089999999999', $customer->fresh()->phone);
        $this->assertSame('Jl. Sudirman No. 1', $customer->fresh()->address);
    }
}
