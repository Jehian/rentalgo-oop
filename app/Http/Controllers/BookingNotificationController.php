<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingNotificationController extends Controller
{
    /**
     * Notifikasi booking mandiri pelanggan (rental tanpa operator, `user_id` NULL).
     * Dipanggil browser Admin/Staff setiap beberapa detik (polling). Tanpa `after`, endpoint
     * hanya mengembalikan `latest_id` sebagai titik awal.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate(['after' => ['nullable', 'integer', 'min:0']]);

        $selfBooked = Rental::query()->whereNull('user_id');
        $latestId = (int) (clone $selfBooked)->max('id');

        if (! isset($validated['after'])) {
            return response()->json(['latest_id' => $latestId, 'count' => 0, 'items' => []]);
        }

        $new = $selfBooked->where('id', '>', (int) $validated['after']);

        return response()->json([
            'latest_id' => $latestId,
            'count' => (clone $new)->count(),
            'items' => (clone $new)
                ->with([
                    'customer' => fn ($query) => $query->withTrashed()->select('id', 'name'),
                    'vehicle' => fn ($query) => $query->withTrashed()->select('id', 'brand', 'model'),
                ])
                ->latest('id')
                ->limit(5)
                ->get()
                ->map(fn (Rental $rental): array => [
                    'id' => $rental->id,
                    'code' => $rental->rental_code,
                    'customer' => $rental->customer?->name,
                    'vehicle' => trim("{$rental->vehicle?->brand} {$rental->vehicle?->model}"),
                    'url' => route('rentals.show', $rental),
                ])
                ->values(),
        ]);
    }
}
