@extends('layouts.admin')

@section('title', 'Profil Pemilik Kost')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Kartu Profil Pemilik -->
        <section class="lg:col-span-5 bg-white border border-kostay-line rounded-2xl p-6 shadow-xs space-y-5">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-kostay-neutral text-kostay-tertiary flex items-center justify-center text-xl font-extrabold ring-4 ring-kostay-tertiary/60">
                    {{ $ownerInitials }}
                </div>
                <div>
                    <h1 class="text-lg font-extrabold text-kostay-neutral">{{ $ownerName }}</h1>
                    <p class="text-xs font-semibold text-kostay-secondary mt-0.5">{{ $ownerRole }}</p>
                    <span class="inline-flex items-center gap-1.5 mt-2 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-kostay-tertiary text-[#8F5314]">
                        Akun Terverifikasi
                    </span>
                </div>
            </div>

            <div class="pt-4 border-t border-kostay-line space-y-3 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-kostay-muted">Email Portal</span>
                    <span class="font-semibold text-kostay-neutral">{{ $user?->email ?? 'admin@kostay.com' }}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-kostay-muted">Nomor Telepon</span>
                    <span class="font-semibold text-kostay-neutral">{{ $user?->phone_number ?: $property['phone'] }}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-kostay-muted">Rekening Pembayaran</span>
                    <span class="font-semibold text-kostay-neutral text-right">{{ $property['bank_account'] }}</span>
                </div>
            </div>
        </section>

        <!-- Informasi Properti Kost -->
        <section class="lg:col-span-7 bg-white border border-kostay-line rounded-2xl p-6 shadow-xs space-y-5">
            <div class="flex items-center justify-between border-b border-kostay-line pb-4">
                <div>
                    <h2 class="text-base font-extrabold text-kostay-neutral">Informasi Properti Kost</h2>
                    <p class="text-xs text-kostay-muted mt-0.5">Ringkasan operasional unit kost yang dikelola</p>
                </div>
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-kostay-secondary hover:text-kostay-neutral transition-colors">
                    Lihat Website Publik &nearr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="p-4 rounded-xl bg-kostay-canvas border border-kostay-line">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-muted">Nama Properti</p>
                    <p class="font-bold text-kostay-neutral mt-1">{{ $property['name'] }}</p>
                </div>
                <div class="p-4 rounded-xl bg-kostay-canvas border border-kostay-line">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-muted">Unit &amp; Kapasitas</p>
                    <p class="font-bold text-kostay-neutral mt-1">{{ $property['total_rooms'] }} Kamar ({{ $property['buildings'] }})</p>
                </div>
                <div class="p-4 rounded-xl bg-kostay-canvas border border-kostay-line sm:col-span-2">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-muted">Alamat Properti</p>
                    <p class="font-bold text-kostay-neutral mt-1">{{ $property['address'] }}</p>
                </div>
                <div class="p-4 rounded-xl bg-kostay-canvas border border-kostay-line">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-muted">Tanggal Jatuh Tempo</p>
                    <p class="font-bold text-kostay-neutral mt-1">Setiap tanggal {{ $property['due_day'] }}</p>
                </div>
                <div class="p-4 rounded-xl bg-kostay-canvas border border-kostay-line">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-kostay-muted">Tingkat Okupansi</p>
                    <p class="font-bold text-kostay-secondary mt-1">{{ $property['occupied_rooms'] }} / {{ $property['total_rooms'] }} kamar terisi (80%)</p>
                </div>
            </div>
        </section>
    </div>
@endsection
