@props(['type' => 'success','title' => 'Thông báo'])

@php
    $bg = $type === 'success' ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700';
@endphp

<div class="p-3 rounded-lg mb-3 {{ $bg }}">
    <strong>{{ $title }}:</strong> {{ $slot }}
</div>
