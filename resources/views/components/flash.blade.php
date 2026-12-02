@props(['validation' => false])

{{-- Pesan flash sesi dan error validasi; resources/js/app.js menampilkannya lewat SweetAlert2. --}}
@php
    $messages = array_filter(['success' => session('success'), 'error' => session('error')]);
    $problems = $validation ? $errors->all() : [];
@endphp

@if ($messages || $problems)
    <div data-flash hidden>
        @foreach ($messages as $type => $message)
            <p data-flash-type="{{ $type }}">{{ $message }}</p>
        @endforeach

        @foreach ($problems as $message)
            <p data-flash-type="validation">{{ $message }}</p>
        @endforeach
    </div>
@endif
