<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingNotificationController extends Controller
{
    /**
     * Notifikasi booking mandiri pelanggan (rental tanpa operator, `user_id` NULL).
     * Dipanggil browser Admin/Staff setiap beberapa detik (polling). `items` selalu berisi 10
     * booking terbaru (riwayat untuk dropdown lonceng); `count` = jumlah yang lebih baru dari
     * `after` (belum dibaca), 0 bila `after` tidak dikirim.
     */
    public function __invoke(Request $request): JsonResponse
    {
        // Polling berjalan di sela submit form. Tanpa reflash, sesi menghapus pesan flash
        // (error validasi, input lama, pesan sukses) sebelum halaman tujuan sempat memuatnya.
        $request->session()->reflash();

        $validated = $request->validate(['after' => ['nullable', 'integer', 'min:0']]);

        $selfBooked = Rental::query()->whereNull('user_id');

        return response()->json([
            'latest_id' => (int) (clone $selfBooked)->max('id'),
            'count' => isset($validated['after'])
                ? (clone $selfBooked)->where('id', '>', (int) $validated['after'])->count()
                : 0,
            'items' => $selfBooked
                ->with([
                    'customer' => fn ($query) => $query->withTrashed()->select('id', 'name'),
                    'vehicle' => fn ($query) => $query->withTrashed()->select('id', 'brand', 'model'),
                ])
                ->latest('id')
                ->limit(10)
                ->get()
                ->map(fn (Rental $rental): array => [
                    'id' => $rental->id,
                    'code' => $rental->rental_code,
                    'customer' => $rental->customer?->name,
                    'vehicle' => trim("{$rental->vehicle?->brand} {$rental->vehicle?->model}"),
                    'created_at' => $rental->created_at?->toIso8601String(),
                    'url' => route('rentals.show', $rental),
                ])
                ->values(),
        ]);
    }
}
