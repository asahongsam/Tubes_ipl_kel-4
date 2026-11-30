@extends('layouts.admin')

@section('title', 'Keuangan')

@section('content')
    <div class="space-y-5">
        <!-- Ringkasan Keuangan Bulanan -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-kostay-neutral text-white rounded-2xl p-5 shadow-xs">
                <p class="text-[11px] font-bold tracking-wider uppercase text-kostay-primary">Pemasukan {{ $summary['period_label'] }}</p>
                <p class="text-2xl font-extrabold mt-2 tabular-nums">Rp {{ number_format($summary['collected_amount'], 0, ',', '.') }}</p>
                <p class="text-xs text-[#9DB2B5] mt-1">{{ $summary['paid_count'] }} tagihan lunas ({{ number_format($summary['progress_percent'], 1, ',', '.') }}%)</p>
            </div>

            <div class="bg-white border border-kostay-line rounded-2xl p-5 shadow-xs">
                <p class="text-[11px] font-bold tracking-wider uppercase text-kostay-muted">Target Pemasukan</p>
                <p class="text-2xl font-extrabold text-kostay-neutral mt-2 tabular-nums">Rp {{ number_format($summary['target_amount'], 0, ',', '.') }}</p>
                <p class="text-xs text-kostay-muted mt-1">16 kamar terisi aktif</p>
            </div>

            <div class="bg-white border border-kostay-line rounded-2xl p-5 shadow-xs">
                <p class="text-[11px] font-bold tracking-wider uppercase text-kostay-muted">Total Belum Lunas</p>
                <p class="text-2xl font-extrabold text-[#B26B1D] mt-2 tabular-nums">Rp {{ number_format($summary['outstanding_amount'], 0, ',', '.') }}</p>
                <p class="text-xs text-kostay-muted mt-1">{{ $summary['unpaid_count'] }} belum lunas &middot; {{ $summary['overdue_count'] }} terlambat</p>
            </div>
        </section>

        <!-- Filter & Tabel Tagihan -->
        <section class="bg-white border border-kostay-line rounded-2xl shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-kostay-line flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h1 class="text-base font-extrabold text-kostay-neutral">Daftar Tagihan Penghuni</h1>
                    <p class="text-xs text-kostay-muted mt-0.5">Rekap pembayaran sewa periode {{ $summary['period_label'] }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @php
                        $filters = [
                            '' => 'Semua',
                            'Belum Lunas' => 'Belum Lunas',
                            'Terlambat' => 'Terlambat',
                            'Lunas' => 'Lunas',
                        ];
                    @endphp
                    @foreach ($filters as $val => $label)
                        <a href="{{ route('admin.finance.index', $val !== '' ? ['status' => $val] : []) }}"
                           class="px-3 py-1.5 rounded-full text-xs font-semibold transition-colors {{ $statusFilter === $val ? 'bg-kostay-neutral text-white' : 'bg-kostay-canvas text-kostay-muted hover:text-kostay-neutral border border-kostay-line' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-kostay-canvas/80 border-b border-kostay-line text-[11px] font-bold uppercase tracking-wider text-kostay-muted">
                            <th class="px-5 py-3">Kode Tagihan</th>
                            <th class="px-4 py-3">Penghuni</th>
                            <th class="px-4 py-3">Kamar</th>
                            <th class="px-4 py-3">Jatuh Tempo</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-5 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-kostay-line/80 text-sm">
                        @foreach ($invoices as $invoice)
                            @php
                                $badgeClass = match ($invoice['status']) {
                                    'Lunas' => 'bg-emerald-50 text-emerald-700',
                                    'Terlambat' => 'bg-rose-50 text-rose-700',
                                    default => 'bg-kostay-tertiary/80 text-[#8F5314]',
                                };
                            @endphp
                            <tr class="hover:bg-kostay-canvas/50 transition-colors">
                                <td class="px-5 py-3.5 font-mono text-xs font-semibold text-kostay-secondary">{{ $invoice['invoice_code'] }}</td>
                                <td class="px-4 py-3.5 font-bold text-kostay-neutral">{{ $invoice['tenant_name'] }}</td>
                                <td class="px-4 py-3.5 text-kostay-muted">Kamar {{ $invoice['room_number'] }}</td>
                                <td class="px-4 py-3.5 text-kostay-muted">{{ $invoice['due_date'] }}</td>
                                <td class="px-4 py-3.5 font-bold text-kostay-neutral tabular-nums">Rp {{ number_format($invoice['amount'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5 text-kostay-muted">{{ $invoice['method'] }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                        {{ $invoice['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
