@props(['number'])

{{-- Plat nomor: ukuran mengikuti font-size dari pemanggil (text-xs, text-lg, dst); lebar minimum sama agar rapi dalam daftar. --}}
<span {{ $attributes->class('inline-flex min-w-[10em] rounded-md bg-black p-[0.2em]') }}>
    <span class="flex-1 rounded-[0.2em] border border-white/80 px-[0.7em] py-[0.1em] text-center font-bold uppercase leading-tight tracking-[0.12em] text-white tabular-nums">{{ $number }}</span>
</span>
