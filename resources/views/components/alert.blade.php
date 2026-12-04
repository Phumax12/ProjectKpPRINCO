@props(['type' => 'info', 'title' => null])

@php
$styles = match ($type) {
    'success' => [
        'bg' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'icon' => 'check-circle',
        'iconColor' => 'text-emerald-500',
    ],
    'warning' => [
        'bg' => 'bg-amber-50 text-amber-800 border-amber-200',
        'icon' => 'alert-triangle',
        'iconColor' => 'text-amber-500',
    ],
    'danger', 'error' => [
        'bg' => 'bg-rose-50 text-rose-800 border-rose-200',
        'icon' => 'alert-circle',
        'iconColor' => 'text-rose-500',
    ],
    default => [
        'bg' => 'bg-blue-50 text-blue-800 border-blue-200',
        'icon' => 'info',
        'iconColor' => 'text-blue-500',
    ],
};
@endphp

<div {{ $attributes->merge(['class' => "p-4 rounded-lg border text-sm flex gap-3 {$styles['bg']}"]) }} role="alert">
    <div class="flex-shrink-0 {{ $styles['iconColor'] }}">
        <x-icon :name="$styles['icon']" class="w-5 h-5" />
    </div>
    <div class="flex-1">
        @if ($title)
            <h4 class="font-semibold text-sm mb-1">{{ $title }}</h4>
        @endif
        <div class="leading-relaxed">
            {{ $slot }}
        </div>
    </div>
</div>

