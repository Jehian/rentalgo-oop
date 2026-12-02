<?php

namespace App\Http\Requests\Customer;

use App\Enums\PaymentMethod;
use App\Enums\PaymentPlan;
use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CustomerBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('customer')->user() instanceof Customer;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'payment_plan' => ['required', Rule::enum(PaymentPlan::class)],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'start_date.required' => 'Tanggal mulai sewa wajib diisi.',
            'start_date.date' => 'Format tanggal mulai tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai minimal hari ini.',
            'end_date.required' => 'Tanggal selesai sewa wajib diisi.',
            'end_date.date' => 'Format tanggal selesai tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'payment_plan.required' => 'Pilih skema pembayaran: bayar lunas atau DP.',
            'payment_plan.enum' => 'Skema pembayaran tidak valid.',
            'payment_method.required' => 'Pilih metode pembayaran.',
            'payment_method.enum' => 'Metode pembayaran tidak valid.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}
