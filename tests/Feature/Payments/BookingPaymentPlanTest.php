<?php

namespace Tests\Feature\Payments;

use App\Enums\PaymentMethod;
use App\Enums\PaymentPlan;
use App\Enums\PaymentStatus;
use App\Models\Rental;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingPaymentPlanTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_plan_creates_one_pending_payment_for_the_whole_bill(): void
    {
        $rental = Rental::factory()->create(['total_amount' => 900000]);

        $payments = app(PaymentService::class)
            ->recordBookingPayments($rental, PaymentPlan::Full, PaymentMethod::Transfer);

        $this->assertCount(1, $payments);
        $this->assertSame('900000.00', $payments[0]->amount);
        $this->assertSame(PaymentMethod::Transfer, $payments[0]->method);
        $this->assertSame(PaymentStatus::Pending, $payments[0]->status);
    }

    public function test_down_payment_plan_splits_the_bill_without_losing_a_cent(): void
    {
        $rental = Rental::factory()->create(['total_amount' => 100001]);

        [$downPayment, $settlement] = app(PaymentService::class)
            ->recordBookingPayments($rental, PaymentPlan::DownPayment, PaymentMethod::Transfer);

        $this->assertSame('30000.30', $downPayment->amount);
        $this->assertSame(PaymentMethod::Transfer, $downPayment->method);
        $this->assertSame('70000.70', $settlement->amount);
        $this->assertSame(PaymentMethod::Cash, $settlement->method);
        $this->assertSame(100001.0, (float) $downPayment->amount + (float) $settlement->amount);
    }

    public function test_staff_confirms_down_payment_then_settlement_until_the_bill_is_paid(): void
    {
        $rental = Rental::factory()->create(['total_amount' => 1000000, 'late_fee' => 0]);
        $service = app(PaymentService::class);

        [$downPayment, $settlement] = $service
            ->recordBookingPayments($rental, PaymentPlan::DownPayment, PaymentMethod::Transfer);

        $this->assertSame(1000000.0, $service->remainingBill($rental->fresh()));

        $service->markPaid($downPayment);
        $this->assertSame(700000.0, $service->remainingBill($rental->fresh()));

        $service->markPaid($settlement);
        $this->assertSame(0.0, $service->remainingBill($rental->fresh()));
    }
}
