@extends('layouts.admin')

@section('title', 'Keluhan Fasilitas')

@section('content')
    <div class="space-y-5">
        <!-- Ringkasan Status Keluhan -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border border-kostay-line rounded-2xl p-4 shadow-xs">
                <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-muted">Total Keluhan</p>
                <p class="text-2xl font-extrabold text-kostay-neutral mt-1.5 tabular-nums">{{ $counts['all'] }}</p>
            </div>
            <div class="bg-white border border-kostay-line rounded-2xl p-4 shadow-xs">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#B26B1D]">Menunggu</p>
                <p class="text-2xl font-extrabold text-kostay-neutral mt-1.5 tabular-nums">{{ $counts['waiting'] }}</p>
            </div>
            <div class="bg-white border border-kostay-line rounded-2xl p-4 shadow-xs">
                <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-secondary">Sedang Ditangani</p>
                <p class="text-2xl font-extrabold text-kostay-neutral mt-1.5 tabular-nums">{{ $counts['in_progress'] }}</p>
            </div>
            <div class="bg-white border border-kostay-line rounded-2xl p-4 shadow-xs">
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Selesai</p>
                <p class="text-2xl font-extrabold text-kostay-neutral mt-1.5 tabular-nums">{{ $counts['resolved'] }}</p>
            </div>
        </section>

        <!-- Daftar Keluhan -->
        <section class="bg-white border border-kostay-line rounded-2xl shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-kostay-line flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h1 class="text-base font-extrabold text-kostay-neutral">Daftar Tiket Keluhan Fasilitas</h1>
                    <p class="text-xs text-kostay-muted mt-0.5">Pantau laporan perbaikan dari seluruh penghuni kost</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @php
                        $statusTabs = [
                            '' => 'Semua',
                            'Menunggu' => 'Menunggu',
                            'Diproses' => 'Diproses',
                            'Selesai' => 'Selesai',
                        ];
                    @endphp
                    @foreach ($statusTabs as $val => $label)
                        <a href="{{ route('admin.complaints.index', $val !== '' ? ['status' => $val] : []) }}"
                           class="px-3 py-1.5 rounded-full text-xs font-semibold transition-colors {{ $statusFilter === $val ? 'bg-kostay-neutral text-white' : 'bg-kostay-canvas text-kostay-muted hover:text-kostay-neutral border border-kostay-line' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="divide-y divide-kostay-line/80">
                @foreach ($complaints as $complaint)
                    @php
                        $badgeClass = match ($complaint['status']) {
                            'Menunggu' => 'bg-kostay-tertiary/80 text-[#8F5314]',
                            'Diproses' => 'bg-kostay-secondary/15 text-[#2B595E]',
                            default => 'bg-emerald-50 text-emerald-700',
                        };
                    @endphp
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-kostay-canvas/40 transition-colors">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm font-bold text-kostay-neutral">{{ $complaint['title'] }}</h2>
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-kostay-canvas border border-kostay-line text-kostay-muted">
                                    {{ $complaint['category'] }}
                                </span>
                            </div>
                            <p class="text-xs text-kostay-muted">{{ $complaint['description'] }}</p>
                            <p class="text-[11px] font-medium text-kostay-secondary pt-0.5">
                                {{ $complaint['tenant_name'] }} &middot; Kamar {{ $complaint['room_number'] }} &middot; {{ $complaint['date'] }}
                            </p>
                        </div>

                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold shrink-0 self-start sm:self-center {{ $badgeClass }}">
                            {{ $complaint['status'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
