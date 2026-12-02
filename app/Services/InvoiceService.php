<?php

namespace App\Services;

use App\Models\Rental;
use Dompdf\Dompdf;
use Dompdf\Options;

class InvoiceService
{
    /**
     * Membuat invoice rental sebagai konten PDF (binary string).
     */
    public function render(Rental $rental): string
    {
        $rental->load([
            'customer' => fn ($query) => $query->withTrashed(),
            'vehicle' => fn ($query) => $query->withTrashed(),
            'payments' => fn ($query) => $query->oldest(),
        ]);

        $html = view('rentals.invoice', [
            'rental' => $rental,
            'totalBill' => $rental->totalBill(),
            'paidAmount' => $rental->paidAmount(),
        ])->render();

        $options = new Options;
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4');
        $dompdf->render();

        return $dompdf->output();
    }
}
