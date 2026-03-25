@props(['title','value','color'=>'gray'])

@php
$colors = [
    'blue' => 'bg-blue-50 text-blue-700',
    'yellow' => 'bg-yellow-50 text-yellow-700',
    'green' => 'bg-green-50 text-green-700',
    'red' => 'bg-red-50 text-red-700',
    'purple' => 'bg-purple-50 text-purple-700',
    'gray' => 'bg-white text-gray-800',
];
@endphp

<div class="p-4 rounded shadow {{ $colors[$color] ?? $colors['gray'] }}">
    <div class="text-sm">{{ $title }}</div>
    <div class="text-2xl font-bold">{{ $value }}</div>
</div>
