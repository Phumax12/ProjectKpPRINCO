@props([
    'icon' => 'file-text',
    'title' => 'Belum ada data',
    'description' => 'Data untuk bagian ini belum tersedia saat ini.',
])

<div {{ $attributes->merge(['class' => 'text-center py-12 px-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/50']) }}>
    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 text-slate-400 mb-3">
        <x-icon :name="$icon" class="w-6 h-6" />
    </div>
    <h4 class="text-sm font-semibold text-slate-800">{{ $title }}</h4>
    <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1 mb-4">{{ $description }}</p>
    @if ($slot->isNotEmpty())
        <div>
            {{ $slot }}
        </div>
    @endif
</div>

