<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\JsonResponse;

class RentalApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Rental::query()->with($this->relations())->latest()->paginate(15)
        );
    }

    public function show(Rental $rental): JsonResponse
    {
        return response()->json($rental->load([
            ...$this->relations(),
            'payments' => fn ($query) => $query->select('id', 'rental_id', 'payment_code', 'amount', 'method', 'status', 'paid_at'),
        ]));
    }

    /**
     * Hanya kolom yang aman: NIK, SIM, telepon, dan alamat pelanggan tidak ikut dikirim.
     *
     * @return array<string, \Closure>
     */
    private function relations(): array
    {
        return [
            'customer' => fn ($query) => $query->withTrashed()->select('id', 'name'),
            'vehicle' => fn ($query) => $query->withTrashed()->select('id', 'plate_number', 'brand', 'model', 'type'),
        ];
    }
}
