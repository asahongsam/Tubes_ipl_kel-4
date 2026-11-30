@extends('layouts.admin')

@section('title', 'Dashboard Pemilik Kost')

@section('content')
    <div class="space-y-5">
        <!-- 1. Summary Cards (Langsung tampil setelah topbar tanpa greeting section) -->
        <section aria-label="Ringkasan Statistik Kost" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- Penghuni Aktif -->
            <div class="bg-white border border-kostay-line rounded-2xl p-4 sm:p-5 shadow-xs hover:border-kostay-secondary/40 transition-colors">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-wider uppercase text-kostay-muted">Penghuni Aktif</p>
                        <p class="text-2xl font-extrabold text-kostay-neutral mt-2 tracking-tight tabular-nums">
                            {{ $summaryStats['active_tenants'] }} <span class="text-base font-bold text-kostay-neutral/85">orang</span>
                        </p>
                        <p class="text-xs text-kostay-muted mt-1">Kontrak sewa aktif berjalan</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-kostay-secondary/12 text-kostay-secondary flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Kamar -->
            <div class="bg-white border border-kostay-line rounded-2xl p-4 sm:p-5 shadow-xs hover:border-kostay-primary/60 transition-colors">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-wider uppercase text-kostay-muted">Total Kamar</p>
                        <p class="text-2xl font-extrabold text-kostay-neutral mt-2 tracking-tight tabular-nums">
                            {{ $summaryStats['total_rooms'] }} <span class="text-base font-bold text-kostay-neutral/85">kamar</span>
                        </p>
                        <p class="text-xs text-kostay-muted mt-1">{{ $propertyInfo['buildings'] }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-kostay-tertiary text-[#B26B1D] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3 7v11m0-4h18m0 4v-6a2 2 0 00-2-2H5a2 2 0 00-2 2m4-4V7a2 2 0 012-2h6a2 2 0 012 2v3"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Kamar Terisi -->
            <div class="bg-white border border-kostay-line rounded-2xl p-4 sm:p-5 shadow-xs hover:border-kostay-secondary/40 transition-colors">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-wider uppercase text-kostay-muted">Kamar Terisi</p>
                        <p class="text-2xl font-extrabold text-kostay-neutral mt-2 tracking-tight tabular-nums">
                            {{ $summaryStats['occupied_rooms'] }} <span class="text-base font-bold text-kostay-neutral/85">kamar</span>
                        </p>
                        <p class="text-xs text-kostay-secondary font-semibold mt-1">Okupansi {{ $summaryStats['occupancy_rate'] }}%</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-kostay-secondary/12 text-kostay-secondary flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Kamar Kosong -->
            <div class="bg-white border border-kostay-line rounded-2xl p-4 sm:p-5 shadow-xs hover:border-kostay-primary/60 transition-colors">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-wider uppercase text-kostay-muted">Kamar Kosong</p>
                        <p class="text-2xl font-extrabold text-kostay-neutral mt-2 tracking-tight tabular-nums">
                            {{ $summaryStats['vacant_rooms'] }} <span class="text-base font-bold text-kostay-neutral/85">kamar</span>
                        </p>
                        <p class="text-xs text-kostay-muted mt-1">Siap disewakan</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-kostay-tertiary text-[#B26B1D] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Ringkasan Keuangan & Ringkasan Keluhan -->
        <section class="grid grid-cols-1 xl:grid-cols-12 gap-5">
            <!-- Ringkasan Keuangan (Dark Teal Highlight Card) -->
            <div class="xl:col-span-7 bg-kostay-neutral text-white rounded-2xl p-5 sm:p-6 relative overflow-hidden shadow-sm">
                <div class="pointer-events-none absolute -top-16 -right-16 w-56 h-56 rounded-full bg-kostay-secondary/20 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-20 left-10 w-44 h-44 rounded-full bg-kostay-primary/10 blur-2xl"></div>

                <div class="relative z-10 flex flex-col h-full justify-between gap-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-bold tracking-[0.14em] uppercase text-kostay-primary">
                                Pemasukan &middot; {{ $financeSummary['period_label'] }}
                            </p>
                            <p class="text-3xl sm:text-[34px] font-extrabold tracking-tight text-white mt-2 tabular-nums">
                                Rp {{ number_format($financeSummary['collected_amount'], 0, ',', '.') }}
                            </p>
                            <div class="flex flex-wrap items-center gap-2.5 mt-1.5">
                                <p class="text-xs sm:text-sm text-[#9DB2B5]">
                                    dari target Rp {{ number_format($financeSummary['target_amount'], 0, ',', '.') }}
                                </p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-kostay-secondary/25 text-kostay-tertiary border border-kostay-secondary/35">
                                    {{ number_format($financeSummary['progress_percent'], 1, ',', '.') }}% tercapai
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('admin.finance.index') }}"
                           title="Lihat detail keuangan"
                           class="w-9 h-9 rounded-full bg-white/10 hover:bg-kostay-primary hover:text-kostay-neutral text-white flex items-center justify-center transition-colors shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M7 7h10v10"/>
                            </svg>
                        </a>
                    </div>

                    <!-- Progress Bar -->
                    <div>
                        <div class="w-full h-2.5 rounded-full bg-white/12 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-kostay-primary to-[#F3BA78] transition-all duration-500"
                                 style="width: {{ min(100, $financeSummary['progress_percent']) }}%"></div>
                        </div>
                    </div>

                    <!-- Inner Status Counts: Lunas & Belum Lunas -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl bg-white/6 border border-white/10 px-4 py-3">
                            <div class="flex items-center gap-2 text-xs text-[#A9BFC2] font-medium">
                                <span class="w-5 h-5 rounded-full bg-kostay-secondary/25 text-kostay-secondaryLight flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <span>Lunas</span>
                            </div>
                            <p class="text-lg font-extrabold text-white mt-1.5 tabular-nums">
                                {{ $financeSummary['paid_count'] }} <span class="text-xs font-medium text-[#9DB2B5]">penghuni</span>
                            </p>
                        </div>

                        <div class="rounded-xl bg-white/6 border border-white/10 px-4 py-3">
                            <div class="flex items-center gap-2 text-xs text-[#A9BFC2] font-medium">
                                <span class="w-5 h-5 rounded-full bg-kostay-primary/20 text-kostay-primary flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <span>Belum Lunas</span>
                            </div>
                            <p class="text-lg font-extrabold text-white mt-1.5 tabular-nums">
                                {{ $financeSummary['unpaid_count'] }} <span class="text-xs font-medium text-[#9DB2B5]">penghuni</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Keluhan -->
            <div class="xl:col-span-5 bg-white border border-kostay-line rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col justify-between gap-5">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-bold text-kostay-neutral">Ringkasan Keluhan</h2>
                        <a href="{{ route('admin.complaints.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#C07727] hover:text-kostay-neutral transition-colors">
                            <span>Lihat semua</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M7 7h10v10"/>
                            </svg>
                        </a>
                    </div>

                    <div class="mt-4">
                        <p class="text-[11px] font-bold tracking-wider uppercase text-kostay-muted">Total Keluhan</p>
                        <p class="text-3xl font-extrabold text-kostay-neutral mt-1 tabular-nums">{{ $complaintStats['total'] }}</p>
                    </div>
                </div>

                @php
                    $totalComplaints = max(1, $complaintStats['total']);
                    $complaintRows = [
                        [
                            'label' => 'Menunggu',
                            'count' => $complaintStats['waiting'],
                            'bar' => 'bg-kostay-primary',
                            'iconColor' => 'text-[#B26B1D]',
                            'iconPath' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                        ],
                        [
                            'label' => 'Sedang Ditangani',
                            'count' => $complaintStats['in_progress'],
                            'bar' => 'bg-kostay-secondary',
                            'iconColor' => 'text-kostay-secondary',
                            'iconPath' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z',
                        ],
                        [
                            'label' => 'Selesai',
                            'count' => $complaintStats['resolved'],
                            'bar' => 'bg-emerald-600',
                            'iconColor' => 'text-emerald-600',
                            'iconPath' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                        ],
                    ];
                @endphp

                <div class="space-y-3.5">
                    @foreach ($complaintRows as $row)
                        @php $pct = round(($row['count'] / $totalComplaints) * 100); @endphp
                        <div class="grid grid-cols-12 items-center gap-3">
                            <div class="col-span-5 flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 shrink-0 {{ $row['iconColor'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $row['iconPath'] }}"/>
                                </svg>
                                <span class="text-xs sm:text-sm font-medium text-kostay-neutral truncate">{{ $row['label'] }}</span>
                            </div>
                            <div class="col-span-5">
                                <div class="w-full h-2 rounded-full bg-kostay-canvas overflow-hidden">
                                    <div class="h-full rounded-full {{ $row['bar'] }}" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                            <div class="col-span-2 text-right">
                                <span class="text-sm font-bold text-kostay-neutral tabular-nums">{{ $row['count'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 3. Tagihan Belum Lunas & Keluhan Terbaru -->
        <section class="grid grid-cols-1 xl:grid-cols-12 gap-5">
            <!-- Tagihan Belum Lunas -->
            <div class="xl:col-span-6 bg-white border border-kostay-line rounded-2xl p-5 sm:p-6 shadow-xs">
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-kostay-line">
                    <h2 class="text-base font-bold text-kostay-neutral">Tagihan Belum Lunas</h2>
                    <a href="{{ route('admin.finance.index', ['status' => 'Belum Lunas']) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#C07727] hover:text-kostay-neutral transition-colors">
                        <span>Lihat semua</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M7 7h10v10"/>
                        </svg>
                    </a>
                </div>

                <div class="divide-y divide-kostay-line/80">
                    @foreach ($unpaidInvoices as $invoice)
                        @php $isOverdue = $invoice['status'] === 'Terlambat'; @endphp
                        <div class="py-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-full {{ $isOverdue ? 'bg-rose-100 text-rose-800' : 'bg-kostay-neutral text-kostay-tertiary' }} flex items-center justify-center text-xs font-bold shrink-0">
                                    {{ $invoice['initials'] }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-kostay-neutral truncate">{{ $invoice['tenant_name'] }}</p>
                                    <p class="text-xs text-kostay-muted truncate mt-0.5">
                                        Kamar {{ $invoice['room_number'] }} &middot; Jatuh tempo {{ $invoice['due_date'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-right shrink-0">
                                <p class="text-sm font-extrabold text-kostay-neutral tabular-nums">
                                    Rp {{ number_format($invoice['amount'], 0, ',', '.') }}
                                </p>
                                @if ($isOverdue)
                                    <span class="inline-flex items-center gap-1.5 mt-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Terlambat
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 mt-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-kostay-tertiary/80 text-[#8F5314]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-kostay-primary"></span>
                                        Belum Lunas
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Keluhan Terbaru -->
            <div class="xl:col-span-6 bg-white border border-kostay-line rounded-2xl p-5 sm:p-6 shadow-xs">
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-kostay-line">
                    <h2 class="text-base font-bold text-kostay-neutral">Keluhan Terbaru</h2>
                    <a href="{{ route('admin.complaints.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#C07727] hover:text-kostay-neutral transition-colors">
                        <span>Lihat semua</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M7 7h10v10"/>
                        </svg>
                    </a>
                </div>

                <div class="divide-y divide-kostay-line/80">
                    @foreach ($recentComplaints as $complaint)
                        @php
                            $badgeClasses = match ($complaint['status']) {
                                'Menunggu' => 'bg-kostay-tertiary/80 text-[#8F5314]',
                                'Diproses' => 'bg-kostay-secondary/14 text-[#2B595E]',
                                default => 'bg-emerald-50 text-emerald-700',
                            };
                            $dotClasses = match ($complaint['status']) {
                                'Menunggu' => 'bg-kostay-primary',
                                'Diproses' => 'bg-kostay-secondary',
                                default => 'bg-emerald-500',
                            };
                        @endphp
                        <div class="py-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-kostay-canvas border border-kostay-line text-kostay-secondary flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-kostay-neutral truncate">{{ $complaint['title'] }}</p>
                                    <p class="text-xs text-kostay-muted truncate mt-0.5">
                                        {{ $complaint['tenant_name'] }} &middot; Kamar {{ $complaint['room_number'] }} &middot; {{ $complaint['date'] }}
                                    </p>
                                </div>
                            </div>

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold shrink-0 {{ $badgeClasses }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dotClasses }}"></span>
                                {{ $complaint['status'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 4. Quick Actions -->
        <section aria-label="Aksi Cepat" class="flex flex-wrap items-center gap-3 pt-1">
            <a href="{{ route('admin.tenants.index') }}"
               class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-full bg-white border border-kostay-line text-sm font-semibold text-kostay-neutral hover:border-kostay-secondary hover:bg-kostay-secondary/8 transition-colors shadow-2xs">
                <svg class="w-4 h-4 text-kostay-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Kelola Penghuni</span>
            </a>

            <a href="{{ route('admin.finance.index') }}"
               class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-full bg-white border border-kostay-line text-sm font-semibold text-kostay-neutral hover:border-kostay-primary hover:bg-kostay-tertiary/40 transition-colors shadow-2xs">
                <svg class="w-4 h-4 text-[#B26B1D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <span>Laporan Keuangan</span>
            </a>

            <a href="{{ route('admin.complaints.index') }}"
               class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-full bg-kostay-primary text-kostay-neutral text-sm font-bold hover:bg-kostay-primaryHover transition-colors shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
                <span>Tindak Lanjut Keluhan</span>
            </a>
        </section>
    </div>
@endsection
