@extends('layouts.admin')

@section('title', 'Data Penghuni')

@section('content')
    <div class="space-y-5">
        <!-- Ringkasan & Filter Bar -->
        <section class="bg-white border border-kostay-line rounded-2xl p-5 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-extrabold text-kostay-neutral">Data Penghuni &amp; Kamar</h1>
                <p class="text-xs text-kostay-muted mt-0.5">
                    {{ $property['occupied_rooms'] }} kamar terisi &middot; {{ $property['vacant_rooms'] }} kamar kosong dari total {{ $property['total_rooms'] }} kamar ({{ $property['buildings'] }})
                </p>
            </div>

            <form method="GET" action="{{ route('admin.tenants.index') }}" class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari nama atau kamar..."
                        class="pl-9 pr-3.5 py-2 rounded-xl bg-kostay-canvas border border-kostay-line text-sm text-kostay-neutral placeholder:text-kostay-muted focus:outline-none focus:border-kostay-secondary"
                    >
                    <svg class="w-4 h-4 text-kostay-muted absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                <select name="gedung" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl bg-kostay-canvas border border-kostay-line text-sm text-kostay-neutral focus:outline-none focus:border-kostay-secondary">
                    <option value="">Semua Gedung</option>
                    <option value="Gedung A" @selected($buildingFilter === 'Gedung A')>Gedung A</option>
                    <option value="Gedung B" @selected($buildingFilter === 'Gedung B')>Gedung B</option>
                </select>

                <button type="submit" class="px-4 py-2 rounded-xl bg-kostay-neutral text-white text-sm font-semibold hover:bg-kostay-sidebarActive transition-colors cursor-pointer">
                    Filter
                </button>
            </form>
        </section>

        <!-- Daftar Penghuni Aktif -->
        <section class="bg-white border border-kostay-line rounded-2xl shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-kostay-line flex items-center justify-between">
                <h2 class="text-sm font-bold text-kostay-neutral">Daftar Penghuni Aktif ({{ $tenants->count() }})</h2>
                <span class="text-xs font-medium text-kostay-muted">Periode November 2026</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-kostay-canvas/80 border-b border-kostay-line text-[11px] font-bold uppercase tracking-wider text-kostay-muted">
                            <th class="px-5 py-3">Penghuni</th>
                            <th class="px-4 py-3">Kamar</th>
                            <th class="px-4 py-3">Tipe</th>
                            <th class="px-4 py-3">Tarif / Bulan</th>
                            <th class="px-4 py-3">Tanggal Masuk</th>
                            <th class="px-5 py-3 text-right">Status Tagihan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-kostay-line/80 text-sm">
                        @forelse ($tenants as $tenant)
                            @php
                                $badgeClass = match ($tenant['payment_status']) {
                                    'Lunas' => 'bg-emerald-50 text-emerald-700',
                                    'Terlambat' => 'bg-rose-50 text-rose-700',
                                    default => 'bg-kostay-tertiary/80 text-[#8F5314]',
                                };
                            @endphp
                            <tr class="hover:bg-kostay-canvas/50 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-kostay-neutral text-kostay-tertiary flex items-center justify-center text-xs font-bold shrink-0">
                                            {{ $tenant['initials'] }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-kostay-neutral">{{ $tenant['name'] }}</p>
                                            <p class="text-xs text-kostay-muted">{{ $tenant['phone'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-kostay-neutral">
                                    {{ $tenant['room_number'] }}
                                    <span class="block text-[11px] font-normal text-kostay-muted">{{ $tenant['building'] }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-kostay-muted">{{ $tenant['room_type'] }}</td>
                                <td class="px-4 py-3.5 font-semibold text-kostay-neutral tabular-nums">
                                    Rp {{ number_format($tenant['monthly_rate'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-kostay-muted">{{ $tenant['check_in'] }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                        {{ $tenant['payment_status'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-sm text-kostay-muted">
                                    Tidak ada penghuni yang sesuai dengan filter pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Kamar Kosong Siap Sewa -->
        <section class="bg-white border border-kostay-line rounded-2xl p-5 shadow-xs">
            <h2 class="text-sm font-bold text-kostay-neutral mb-3.5">Kamar Kosong Siap Disewakan ({{ $vacantRooms->count() }})</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                @foreach ($vacantRooms as $room)
                    <div class="rounded-xl border border-kostay-line bg-kostay-canvas/60 p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-base font-extrabold text-kostay-neutral">Kamar {{ $room['room_number'] }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-kostay-tertiary text-[#8F5314]">Tersedia</span>
                        </div>
                        <p class="text-xs text-kostay-muted mt-1">{{ $room['building'] }} &middot; {{ $room['room_type'] }}</p>
                        <p class="text-sm font-bold text-kostay-secondary mt-2.5 tabular-nums">
                            Rp {{ number_format($room['monthly_rate'], 0, ',', '.') }}<span class="text-xs font-normal text-kostay-muted">/bulan</span>
                        </p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
