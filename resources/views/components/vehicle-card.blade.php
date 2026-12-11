@props(['vehicle'])

<article class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white">
    <div class="relative aspect-[16/10] bg-slate-100">
        @if ($vehicle->image_path)
            <img
                src="{{ asset('storage/'.$vehicle->image_path) }}"
                alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                class="h-full w-full object-cover"
            >
            <x-plate :number="$vehicle->plate_number" class="absolute bottom-3 left-3 text-xs" />
        @else
            <div class="flex h-full w-full items-center justify-center">
                <x-plate :number="$vehicle->plate_number" class="text-lg" />
            </div>
        @endif
    </div>

    <div class="flex flex-1 flex-col justify-between p-4">
        <div>
            <div class="flex items-start justify-between gap-3">
                <h2 class="text-base font-semibold leading-snug text-slate-900">{{ $vehicle->brand }} {{ $vehicle->model }}</h2>
                <x-status-badge :status="$vehicle->status" class="shrink-0" />
            </div>

            <p class="mt-1 text-sm text-slate-500">
                {{ $vehicle->type->label() }} {{ $vehicle->year }},
                @if ($vehicle->type === \App\Enums\VehicleType::Car)
                    {{ $vehicle->seat_count }} kursi, {{ strtolower((string) $vehicle->transmission) }}
                @else
                    {{ $vehicle->engine_cc }} cc
                @endif
            </p>
        </div>

        <div class="mt-5 flex items-end justify-between gap-3">
            <p class="text-lg font-bold tracking-tight text-slate-900 tabular-nums">
                Rp {{ number_format((float) $vehicle->daily_rate, 0, ',', '.') }}
                <span class="block text-xs font-normal tracking-normal text-slate-500">per hari</span>
            </p>

            <x-button :href="route('portal.vehicles.show', $vehicle)" :variant="$vehicle->isAvailable() ? 'primary' : 'secondary'" size="sm">
                {{ $vehicle->isAvailable() ? 'Detail & Sewa' : 'Detail' }}
            </x-button>
        </div>
    </div>
</article>
