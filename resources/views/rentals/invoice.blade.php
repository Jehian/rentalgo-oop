@php
    $rp = fn ($value): string => 'Rp '.number_format((float) $value, 0, ',', '.');
    $remaining = max(0.0, round($totalBill - $paidAmount, 2));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $rental->rental_code }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1e293b; }
        h1 { margin: 0; font-size: 20px; }
        h2 { margin: 18px 0 6px; font-size: 12px; text-transform: uppercase; color: #475569; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; font-size: 10px; text-transform: uppercase; }
        td { border-bottom: 1px solid #e2e8f0; }
        .right { text-align: right; }
        .muted { color: #64748b; }
        .plain td { border-bottom: 0; padding-left: 0; padding-right: 0; }
        .total td { border-top: 2px solid #1e293b; font-weight: bold; }
    </style>
</head>
<body>
    <table class="plain">
        <tr>
            <td>
                <h1>RentalGo</h1>
                <span class="muted">Sistem Rental Kendaraan</span>
            </td>
            <td class="right">
                <h1>INVOICE</h1>
                <span class="muted">{{ $rental->rental_code }}</span><br>
                <span class="muted">Diterbitkan {{ now()->format('d/m/Y') }}</span>
            </td>
        </tr>
    </table>

    <h2>Pelanggan</h2>
    <table class="plain">
        <tr>
            <td>
                <strong>{{ $rental->customer?->name ?? 'Pelanggan dihapus' }}</strong><br>
                @if ($rental->customer)
                    {{ $rental->customer->phone }}<br>
                    {{ $rental->customer->address }}
                @endif
            </td>
            <td class="right">
                Status rental: <strong>{{ $rental->status->label() }}</strong>
            </td>
        </tr>
    </table>

    <h2>Rincian Sewa</h2>
    <table>
        <thead>
            <tr>
                <th>Kendaraan</th>
                <th>Periode</th>
                <th class="right">Durasi</th>
                <th class="right">Tarif Harian</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    {{ $rental->vehicle?->brand }} {{ $rental->vehicle?->model }}<br>
                    <span class="muted">{{ $rental->vehicle?->plate_number }} · {{ $rental->vehicle?->type->label() }}</span>
                </td>
                <td>{{ $rental->start_date->format('d/m/Y') }} – {{ $rental->end_date->format('d/m/Y') }}</td>
                <td class="right">{{ $rental->duration_days }} hari</td>
                <td class="right">{{ $rp($rental->daily_rate) }}</td>
            </tr>
        </tbody>
    </table>

    <h2>Tagihan</h2>
    <table>
        <tr>
            <td>Biaya sewa</td>
            <td class="right">{{ $rp($rental->total_amount) }}</td>
        </tr>
        <tr>
            <td>Denda keterlambatan</td>
            <td class="right">{{ $rp($rental->late_fee) }}</td>
        </tr>
        <tr class="total">
            <td>Total tagihan</td>
            <td class="right">{{ $rp($totalBill) }}</td>
        </tr>
        <tr>
            <td>Sudah dibayar (lunas)</td>
            <td class="right">{{ $rp($paidAmount) }}</td>
        </tr>
        <tr class="total">
            <td>Sisa tagihan</td>
            <td class="right">{{ $rp($remaining) }}</td>
        </tr>
    </table>

    <h2>Riwayat Pembayaran</h2>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Tanggal Lunas</th>
                <th class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rental->payments as $payment)
                <tr>
                    <td>
                        {{ $payment->payment_code }}
                        @if ($payment->notes)
                            <br><span class="muted">{{ $payment->notes }}</span>
                        @endif
                    </td>
                    <td>{{ $payment->method->label() }}</td>
                    <td>{{ $payment->status->label() }}</td>
                    <td>{{ $payment->paid_at?->format('d/m/Y H:i') ?? '—' }}</td>
                    <td class="right">{{ $rp($payment->amount) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="muted">Belum ada pembayaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="muted" style="margin-top: 24px;">Dokumen ini dibuat otomatis oleh RentalGo.</p>
</body>
</html>
