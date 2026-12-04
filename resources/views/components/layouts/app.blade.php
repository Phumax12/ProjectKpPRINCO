<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' — ' . config('app.name', 'PRINT.CO') : config('app.name', 'PRINT.CO') }}</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans bg-slate-50 text-slate-900 antialiased">
    <!-- Navbar / Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand / Logo -->
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-lg p-1">
                        <div class="w-9 h-9 rounded-lg bg-blue-600 text-white flex items-center justify-center shadow-xs">
                            <x-icon name="printer" class="w-5 h-5" />
                        </div>
                        <span class="font-bold text-lg text-slate-900 tracking-tight">PRINT<span class="text-blue-600">.CO</span></span>
                    </a>

                    <!-- Role Badge if Logged In -->
                    @auth
                        @php
                            $roleLabel = match(auth()->user()->role) {
                                'admin' => 'Admin Panel',
                                'employee' => 'Pegawai Percetakan',
                                default => 'Pelanggan',
                            };
                            $roleBadgeColor = match(auth()->user()->role) {
                                'admin' => 'bg-slate-900 text-white',
                                'employee' => 'bg-indigo-600 text-white',
                                default => 'bg-blue-100 text-blue-700',
                            };
                        @endphp
                        <span class="hidden md:inline-flex text-xs px-2.5 py-0.5 rounded-full font-medium {{ $roleBadgeColor }}">
                            {{ $roleLabel }}
                        </span>
                    @endauth
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-1">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Dashboard</a>
                            <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Pesanan</a>
                            <a href="{{ route('admin.payments.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.payments.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Pembayaran</a>
                            <a href="{{ route('admin.inventory.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.inventory.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Stok</a>
                            <a href="{{ route('admin.services.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.services.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Layanan</a>
                            <a href="{{ route('admin.customers.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.customers.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Pelanggan</a>
                            <a href="{{ route('admin.employees.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.employees.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Pegawai</a>
                            <a href="{{ route('admin.reports.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.reports.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Laporan</a>
                            <a href="{{ route('admin.activity-logs.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.activity-logs.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Log</a>
                        @elseif (auth()->user()->isEmployee())
                            <a href="{{ route('employee.dashboard') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('employee.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Dashboard</a>
                            <a href="{{ route('employee.orders.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('employee.orders.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Antrean Pesanan</a>
                            <a href="{{ route('employee.payments.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('employee.payments.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Pemeriksaan Bukti</a>
                            <a href="{{ route('employee.inventory.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('employee.inventory.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Stok</a>
                        @else
                            <a href="{{ route('customer.dashboard') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('customer.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Dashboard</a>
                            <a href="{{ route('customer.orders.create') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('customer.orders.create') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Buat Pesanan</a>
                            <a href="{{ route('customer.orders.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('customer.orders.index') || request()->routeIs('customer.orders.show') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Pesanan Saya</a>
                            <a href="{{ route('customer.profile.edit') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('customer.profile.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Profil</a>
                        @endif
                    @else
                        <a href="{{ route('services.index') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg">Daftar Layanan</a>
                    @endauth
                </nav>

                <!-- Right Actions: Auth, Notifications, Profile, Mobile Menu Toggle -->
                <div class="flex items-center gap-2.5">
                    @auth
                        <!-- Notification bell for customer -->
                        @if (auth()->user()->isCustomer())
                            @php
                                $unreadCount = auth()->user()->notifications()->whereNull('read_at')->count();
                            @endphp
                            <a href="{{ route('customer.notifications.index') }}" class="relative p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" title="Notifikasi">
                                <x-icon name="bell" class="w-5 h-5" />
                                @if ($unreadCount > 0)
                                    <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-600 text-[10px] font-bold text-white leading-none">
                                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                    </span>
                                @endif
                            </a>
                        @endif

                        <!-- User Name & Logout -->
                        <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                            <span class="hidden sm:inline-block text-xs font-medium text-slate-700 max-w-[120px] truncate">
                                {{ auth()->user()->name }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="p-2 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg focus:outline-none focus:ring-2 focus:ring-rose-500 transition-colors" title="Keluar">
                                    <x-icon name="log-out" class="w-5 h-5" />
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-1.5 text-sm font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-100 rounded-lg">Masuk</a>
                        <a href="{{ route('register') }}" class="px-3.5 py-1.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-xs">Daftar</a>
                    @endauth

                    <!-- Mobile Menu Hamburger Button -->
                    <button type="button" onclick="document.getElementById('mobile-drawer').classList.toggle('hidden')" class="md:hidden p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <x-icon name="menu" class="w-6 h-6" />
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer / Menu -->
        <div id="mobile-drawer" class="hidden md:hidden border-t border-slate-200 bg-white px-4 pt-2 pb-4 space-y-1">
            @auth
                <div class="pb-2 mb-2 border-b border-slate-100 text-xs text-slate-500">
                    Masuk sebagai <strong class="text-slate-800">{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})
                </div>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Dashboard</a>
                    <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Pesanan</a>
                    <a href="{{ route('admin.payments.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.payments.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Pembayaran</a>
                    <a href="{{ route('admin.inventory.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.inventory.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Stok</a>
                    <a href="{{ route('admin.services.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.services.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Layanan</a>
                    <a href="{{ route('admin.customers.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.customers.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Pelanggan</a>
                    <a href="{{ route('admin.employees.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.employees.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Pegawai</a>
                    <a href="{{ route('admin.reports.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.reports.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Laporan</a>
                    <a href="{{ route('admin.activity-logs.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.activity-logs.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Log</a>
                @elseif (auth()->user()->isEmployee())
                    <a href="{{ route('employee.dashboard') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('employee.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Dashboard</a>
                    <a href="{{ route('employee.orders.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('employee.orders.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Antrean Pesanan</a>
                    <a href="{{ route('employee.payments.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('employee.payments.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Pemeriksaan Bukti</a>
                    <a href="{{ route('employee.inventory.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('employee.inventory.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Stok</a>
                @else
                    <a href="{{ route('customer.dashboard') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('customer.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Dashboard</a>
                    <a href="{{ route('customer.orders.create') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('customer.orders.create') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Buat Pesanan</a>
                    <a href="{{ route('customer.orders.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('customer.orders.index') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Pesanan Saya</a>
                    <a href="{{ route('customer.notifications.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('customer.notifications.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Notifikasi</a>
                    <a href="{{ route('customer.profile.edit') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('customer.profile.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">Profil</a>
                @endif
            @else
                <a href="{{ route('services.index') }}" class="block px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 rounded-lg">Daftar Layanan</a>
                <a href="{{ route('login') }}" class="block px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 rounded-lg">Masuk</a>
                <a href="{{ route('register') }}" class="block px-3 py-2 text-sm font-medium text-blue-600 hover:bg-blue-50 rounded-lg">Daftar Akun Baru</a>
            @endauth
        </div>
    </header>

    <!-- Global Flash Alerts -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if (session('success'))
            <x-alert type="success" class="mb-4">
                {{ session('success') }}
            </x-alert>
        @endif

        @if (session('error'))
            <x-alert type="danger" class="mb-4">
                {{ session('error') }}
            </x-alert>
        @endif

        @if (session('warning'))
            <x-alert type="warning" class="mb-4">
                {{ session('warning') }}
            </x-alert>
        @endif

        @if ($errors->any())
            <x-alert type="danger" title="Terjadi kesalahan pengisian formulir:" class="mb-4">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-auto py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div>
                &copy; {{ date('Y') }} <span class="font-semibold text-slate-800">PRINT.CO</span>. Sistem Operasional Percetakan & Fotokopi.
            </div>
            <div class="flex items-center gap-4">
                <span>Waktu Server: {{ now()->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
            </div>
        </div>
    </footer>
</body>
</html>

