<x-layouts.app title="Log Aktivitas Sistem">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Log Aktivitas & Jejak Audit</h1>
            <p class="text-sm text-slate-500 mt-0.5">Catatan riwayat tindakan keamanan, transaksi, verifikasi pembayaran, dan mutasi stok</p>
        </div>
    </div>

    <!-- Filters -->
    <x-card class="mb-6 p-4">
        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <select name="action" class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Semua Tindakan --</option>
                    <option value="login" {{ request('action') === 'login' ? 'selected' : '' }}>Login</option>
                    <option value="create_order" {{ request('action') === 'create_order' ? 'selected' : '' }}>Buat Pesanan</option>
                    <option value="update_status" {{ request('action') === 'update_status' ? 'selected' : '' }}>Ubah Status Pesanan</option>
                    <option value="cancel_order" {{ request('action') === 'cancel_order' ? 'selected' : '' }}>Batalkan Pesanan</option>
                    <option value="verify_payment" {{ request('action') === 'verify_payment' ? 'selected' : '' }}>Setujui Pembayaran</option>
                    <option value="reject_payment" {{ request('action') === 'reject_payment' ? 'selected' : '' }}>Tolak Pembayaran</option>
                    <option value="adjust_stock" {{ request('action') === 'adjust_stock' ? 'selected' : '' }}>Ubah Stok</option>
                </select>
            </div>
            <div>
                <select name="user_id" class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Semua Pengguna Staf --</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->role }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <x-button type="submit" variant="secondary" size="sm" class="w-full">
                    <x-icon name="filter" class="w-3.5 h-3.5" />
                    <span>Filter Log</span>
                </x-button>
                @if (request()->hasAny(['action', 'user_id']))
                    <a href="{{ route('admin.activity-logs.index') }}" class="p-1.5 text-slate-400 hover:text-slate-600" title="Reset filter">
                        <x-icon name="x" class="w-4 h-4" />
                    </a>
                @endif
            </div>
        </form>
    </x-card>

    @if ($logs->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">Waktu</th>
                            <th class="px-5 py-3">Pelaku</th>
                            <th class="px-5 py-3">Tindakan</th>
                            <th class="px-5 py-3">Entitas</th>
                            <th class="px-5 py-3">Rincian Perubahan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-mono text-[11px]">
                        @foreach ($logs as $log)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 text-slate-500 whitespace-nowrap">
                                    {{ $log->created_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="px-5 py-3 font-sans whitespace-nowrap">
                                    @if ($log->user)
                                        <span class="font-bold text-slate-900">{{ $log->user->name }}</span>
                                        <span class="text-[10px] text-slate-400 block font-mono">({{ $log->user->role }})</span>
                                    @else
                                        <span class="text-slate-400 italic">Sistem / Pengunjung</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded font-bold text-xs {{ in_array($log->action, ['cancel_order', 'reject_payment']) ? 'bg-rose-50 text-rose-700' : (in_array($log->action, ['verify_payment', 'create_order']) ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700') }}">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-slate-600 whitespace-nowrap">
                                    {{ class_basename($log->entity_type) }} #{{ $log->entity_id }}
                                </td>
                                <td class="px-5 py-3 font-mono text-slate-600">
                                    @if ($log->details)
                                        <div class="max-w-md truncate" title="{{ json_encode($log->details, JSON_UNESCAPED_SLASHES) }}">
                                            {{ json_encode($log->details, JSON_UNESCAPED_SLASHES) }}
                                        </div>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    @else
        <x-empty-state
            icon="shield"
            title="Belum ada aktivitas tercatat"
            description="Semua tindakan penting akan otomatis tercatat di log audit ini."
        />
    @endif
</x-layouts.app>

