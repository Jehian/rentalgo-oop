<?php

namespace Tests\Feature\Rentals;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalInvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_download_invoice(): void
    {
        $rental = Rental::factory()->create();

        $this->get(route('rentals.invoice', $rental))->assertRedirect(route('login'));
    }

    public function test_customer_session_cannot_download_invoice(): void
    {
        $customer = Customer::factory()->create();
        $rental = Rental::factory()->create(['customer_id' => $customer->id]);

        $this->actingAs($customer, 'customer')
            ->get(route('rentals.invoice', $rental))
            ->assertRedirect(route('login'));
    }

    public function test_staff_can_download_invoice_pdf(): void
    {
        $staff = User::factory()->staff()->create();
        $rental = Rental::factory()->create();
        Payment::factory()->paid()->create(['rental_id' => $rental->id, 'amount' => 100000]);

        $response = $this->actingAs($staff)->get(route('rentals.invoice', $rental));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'attachment; filename="invoice-'.$rental->rental_code.'.pdf"');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_invoice_lists_billing_details(): void
    {
        $customer = Customer::factory()->create(['name' => 'Budi Santoso']);
        $vehicle = Vehicle::factory()->create(['plate_number' => 'B 1234 CD']);
        $rental = Rental::factory()->create([
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'total_amount' => 900000,
            'late_fee' => 50000,
        ]);
        Payment::factory()->paid()->create(['rental_id' => $rental->id, 'amount' => 400000]);

        $this->view('rentals.invoice', [
            'rental' => $rental->load(['customer', 'vehicle', 'payments']),
            'totalBill' => $rental->totalBill(),
            'paidAmount' => $rental->paidAmount(),
        ])
            ->assertSee($rental->rental_code)
            ->assertSee('Budi Santoso')
            ->assertSee('B 1234 CD')
            ->assertSee('Rp 950.000')
            ->assertSee('Rp 400.000')
            ->assertSee('Rp 550.000');
    }
}
