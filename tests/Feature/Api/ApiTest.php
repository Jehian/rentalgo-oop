<?php

namespace Tests\Feature\Api;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_vehicle_list_is_public_and_paginated(): void
    {
        Vehicle::factory()->count(3)->create();

        $this->getJson('/api/vehicles')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('total', 3);
    }

    public function test_vehicle_detail_is_public_and_hides_deleted_vehicles(): void
    {
        $vehicle = Vehicle::factory()->create(['plate_number' => 'B 1234 CD']);
        $deleted = Vehicle::factory()->create();
        $deleted->delete();

        $this->getJson("/api/vehicles/{$vehicle->id}")
            ->assertOk()
            ->assertJsonPath('plate_number', 'B 1234 CD');

        $this->getJson("/api/vehicles/{$deleted->id}")->assertNotFound();
    }

    public function test_rental_endpoints_reject_guests_and_non_operator_credentials(): void
    {
        $staff = User::factory()->staff()->create();
        $customer = Customer::factory()->create();
        $rental = Rental::factory()->create();

        $this->getJson('/api/rentals')->assertUnauthorized();
        $this->getJson("/api/rentals/{$rental->id}")->assertUnauthorized();

        $this->getJson('/api/rentals', $this->basicAuth($staff->email, 'password-salah'))->assertUnauthorized();
        $this->getJson('/api/rentals', $this->basicAuth($customer->email, 'password'))->assertUnauthorized();
    }

    public function test_operator_can_read_rentals_without_sensitive_customer_data(): void
    {
        $staff = User::factory()->staff()->create();
        $customer = Customer::factory()->create(['name' => 'Budi Santoso']);
        $rental = Rental::factory()->create(['customer_id' => $customer->id]);
        Payment::factory()->paid()->create(['rental_id' => $rental->id]);

        $this->getJson('/api/rentals', $this->basicAuth($staff->email, 'password'))
            ->assertOk()
            ->assertJsonPath('data.0.customer.name', 'Budi Santoso')
            ->assertJsonMissingPath('data.0.customer.identity_number')
            ->assertJsonMissingPath('data.0.customer.phone');

        $this->getJson("/api/rentals/{$rental->id}", $this->basicAuth($staff->email, 'password'))
            ->assertOk()
            ->assertJsonPath('rental_code', $rental->rental_code)
            ->assertJsonCount(1, 'payments')
            ->assertJsonMissingPath('customer.license_number');
    }

    /**
     * @return array<string, string>
     */
    private function basicAuth(string $email, string $password): array
    {
        return ['Authorization' => 'Basic '.base64_encode("{$email}:{$password}")];
    }
}
