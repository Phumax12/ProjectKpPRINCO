@props(['status', 'type' => 'order'])

@php
if ($type === 'payment') {
    $config = match ($status) {
        'terverifikasi' => [
            'label' => 'Terverifikasi',
            'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'icon' => 'check-circle',
        ],
        'menunggu_verifikasi' => [
            'label' => 'Menunggu Verifikasi',
            'bg' => 'bg-amber-50 text-amber-700 border-amber-200',
            'icon' => 'clock',
        ],
        'ditolak' => [
            'label' => 'Ditolak',
            'bg' => 'bg-rose-50 text-rose-700 border-rose-200',
            'icon' => 'x-circle',
        ],
        default => [
            'label' => 'Belum Dibayar',
            'bg' => 'bg-slate-100 text-slate-700 border-slate-200',
            'icon' => 'clock',
        ],
    };
} else {
    // Order status
    $config = match ($status) {
        'menunggu' => [
            'label' => 'Menunggu',
            'bg' => 'bg-amber-50 text-amber-700 border-amber-200',
            'icon' => 'clock',
        ],
        'diproses' => [
            'label' => 'Diproses',
            'bg' => 'bg-blue-50 text-blue-700 border-blue-200',
            'icon' => 'layers',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'icon' => 'check-circle',
        ],
        'diambil' => [
            'label' => 'Diambil',
            'bg' => 'bg-slate-100 text-slate-700 border-slate-200',
            'icon' => 'package',
        ],
        'batal' => [
            'label' => 'Batal',
            'bg' => 'bg-rose-50 text-rose-700 border-rose-200',
            'icon' => 'x-circle',
        ],
        default => [
            'label' => ucfirst($status),
            'bg' => 'bg-slate-100 text-slate-700 border-slate-200',
            'icon' => 'info',
        ],
    };
}
@endphp

<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full border {{ $config['bg'] }}">
    <x-icon :name="$config['icon']" class="w-3.5 h-3.5" />
    <span>{{ $config['label'] }}</span>
</span>

