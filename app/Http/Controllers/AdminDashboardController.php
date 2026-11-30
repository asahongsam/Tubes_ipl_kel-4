<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Halaman utama Dashboard Pemilik Kost (Admin).
     */
    public function index(Request $request): View
    {
        $shared = $this->buildSharedContext($request->user());
        $data = $this->getDummyDataset();

        $summaryStats = [
            'active_tenants' => $data['tenants']->where('status', 'Aktif')->count(),
            'total_rooms' => $data['property']['total_rooms'],
            'occupied_rooms' => $data['property']['occupied_rooms'],
            'vacant_rooms' => $data['property']['vacant_rooms'],
            'occupancy_rate' => (int) round(($data['property']['occupied_rooms'] / $data['property']['total_rooms']) * 100),
        ];

        $collectedAmount = $data['invoices']->where('status', 'Lunas')->sum('amount');
        $targetAmount = $data['invoices']->sum('amount');
        $progressPercent = $targetAmount > 0 ? round(($collectedAmount / $targetAmount) * 100, 1) : 0;

        $financeSummary = [
            'period_label' => 'NOVEMBER 2026',
            'collected_amount' => $collectedAmount,
            'target_amount' => $targetAmount,
            'progress_percent' => $progressPercent,
            'paid_count' => $data['invoices']->where('status', 'Lunas')->count(),
            'unpaid_count' => $data['invoices']->whereIn('status', ['Belum Lunas', 'Terlambat'])->count(),
        ];

        $complaintStats = [
            'total' => $data['complaints']->count(),
            'waiting' => $data['complaints']->where('status', 'Menunggu')->count(),
            'in_progress' => $data['complaints']->where('status', 'Diproses')->count(),
            'resolved' => $data['complaints']->where('status', 'Selesai')->count(),
        ];

        $unpaidInvoices = $data['invoices']
            ->whereIn('status', ['Belum Lunas', 'Terlambat'])
            ->values();

        $recentComplaints = $data['complaints']
            ->whereIn('status', ['Menunggu', 'Diproses'])
            ->take(4)
            ->values();

        return view('admin.dashboard', array_merge($shared, [
            'breadcrumbCurrent' => 'Dashboard',
            'summaryStats' => $summaryStats,
            'financeSummary' => $financeSummary,
            'complaintStats' => $complaintStats,
            'unpaidInvoices' => $unpaidInvoices,
            'recentComplaints' => $recentComplaints,
        ]));
    }

    /**
     * Halaman Data Penghuni & Kamar Kost.
     */
    public function tenants(Request $request): View
    {
        $shared = $this->buildSharedContext($request->user());
        $data = $this->getDummyDataset();

        $search = trim((string) $request->query('q', ''));
        $building = trim((string) $request->query('gedung', ''));

        $tenants = $data['tenants']->filter(function (array $tenant) use ($search, $building) {
            $matchesSearch = $search === ''
                || str_contains(mb_strtolower($tenant['name']), mb_strtolower($search))
                || str_contains(mb_strtolower($tenant['room_number']), mb_strtolower($search));

            $matchesBuilding = $building === '' || $tenant['building'] === $building;

            return $matchesSearch && $matchesBuilding;
        })->values();

        return view('admin.tenants', array_merge($shared, [
            'breadcrumbCurrent' => 'Data Penghuni',
            'tenants' => $tenants,
            'vacantRooms' => $data['vacant_rooms'],
            'property' => $data['property'],
            'search' => $search,
            'buildingFilter' => $building,
        ]));
    }

    /**
     * Halaman Keuangan & Tagihan Bulanan.
     */
    public function finance(Request $request): View
    {
        $shared = $this->buildSharedContext($request->user());
        $data = $this->getDummyDataset();

        $statusFilter = trim((string) $request->query('status', ''));

        $allInvoices = $data['invoices'];
        $invoices = $statusFilter !== ''
            ? $allInvoices->where('status', $statusFilter)->values()
            : $allInvoices;

        $collectedAmount = $allInvoices->where('status', 'Lunas')->sum('amount');
        $targetAmount = $allInvoices->sum('amount');
        $outstandingAmount = $allInvoices->whereIn('status', ['Belum Lunas', 'Terlambat'])->sum('amount');

        return view('admin.finance', array_merge($shared, [
            'breadcrumbCurrent' => 'Keuangan',
            'invoices' => $invoices,
            'statusFilter' => $statusFilter,
            'summary' => [
                'period_label' => 'November 2026',
                'collected_amount' => $collectedAmount,
                'target_amount' => $targetAmount,
                'outstanding_amount' => $outstandingAmount,
                'progress_percent' => $targetAmount > 0 ? round(($collectedAmount / $targetAmount) * 100, 1) : 0,
                'paid_count' => $allInvoices->where('status', 'Lunas')->count(),
                'unpaid_count' => $allInvoices->where('status', 'Belum Lunas')->count(),
                'overdue_count' => $allInvoices->where('status', 'Terlambat')->count(),
            ],
        ]));
    }

    /**
     * Halaman Keluhan Fasilitas Kost.
     */
    public function complaints(Request $request): View
    {
        $shared = $this->buildSharedContext($request->user());
        $data = $this->getDummyDataset();

        $statusFilter = trim((string) $request->query('status', ''));
        $allComplaints = $data['complaints'];

        $complaints = $statusFilter !== ''
            ? $allComplaints->where('status', $statusFilter)->values()
            : $allComplaints;

        return view('admin.complaints', array_merge($shared, [
            'breadcrumbCurrent' => 'Keluhan',
            'complaints' => $complaints,
            'statusFilter' => $statusFilter,
            'counts' => [
                'all' => $allComplaints->count(),
                'waiting' => $allComplaints->where('status', 'Menunggu')->count(),
                'in_progress' => $allComplaints->where('status', 'Diproses')->count(),
                'resolved' => $allComplaints->where('status', 'Selesai')->count(),
            ],
        ]));
    }

    /**
     * Halaman Profil Pemilik Kost & Informasi Properti.
     */
    public function profile(Request $request): View
    {
        $shared = $this->buildSharedContext($request->user());
        $data = $this->getDummyDataset();

        return view('admin.profile', array_merge($shared, [
            'breadcrumbCurrent' => 'Profil',
            'property' => $data['property'],
        ]));
    }

    /**
     * Data konteks bersama untuk sidebar, topbar, dan notifikasi.
     */
    private function buildSharedContext(?User $user): array
    {
        $data = $this->getDummyDataset();
        $ownerName = ($user && $user->name && $user->name !== 'Admin koStay')
            ? $user->name
            : 'Ibu Sri Wahyuni';

        $initials = collect(explode(' ', trim($ownerName)))
            ->filter()
            ->reject(fn (string $part) => in_array(mb_strtolower($part), ['ibu', 'bapak', 'pak', 'bu'], true))
            ->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        if ($initials === '') {
            $initials = 'SW';
        }

        $waitingComplaintsCount = $data['complaints']->where('status', 'Menunggu')->count();
        $overdueInvoicesCount = $data['invoices']->where('status', 'Terlambat')->count();

        $notifications = [
            [
                'title' => '2 tagihan melewati jatuh tempo',
                'detail' => 'Reza Maulana (A-05) & Muhammad Iqbal (B-02)',
                'time' => 'Hari ini',
                'tone' => 'danger',
                'route' => route('admin.finance.index', ['status' => 'Terlambat']),
            ],
            [
                'title' => 'Keluhan baru: AC kamar tidak dingin',
                'detail' => 'Diajukan oleh Reza Maulana · Kamar A-05',
                'time' => '18 Nov 2026',
                'tone' => 'warning',
                'route' => route('admin.complaints.index', ['status' => 'Menunggu']),
            ],
            [
                'title' => 'Keluhan baru: Keran kamar mandi bocor',
                'detail' => 'Diajukan oleh Muhammad Iqbal · Kamar B-02',
                'time' => '15 Nov 2026',
                'tone' => 'warning',
                'route' => route('admin.complaints.index', ['status' => 'Menunggu']),
            ],
        ];

        return [
            'user' => $user,
            'ownerName' => $ownerName,
            'ownerRole' => 'Pemilik Kost',
            'ownerInitials' => $initials,
            'propertyInfo' => $data['property'],
            'waitingComplaintsCount' => $waitingComplaintsCount,
            'overdueInvoicesCount' => $overdueInvoicesCount,
            'notifications' => $notifications,
        ];
    }

    /**
     * Dataset dummy terstruktur yang realistis & konsisten (mudah diganti query Eloquent).
     *
     * Ringkasan konsistensi:
     * - Total 20 kamar (Gedung A: 10 kamar, Gedung B: 10 kamar)
     * - 16 kamar terisi / 16 penghuni aktif, 4 kamar kosong
     * - Keuangan Nov 2026: 11 lunas (Rp 22.950.000) + 5 belum lunas/terlambat (Rp 10.350.000) = Rp 33.300.000
     * - Keluhan: total 8 (2 Menunggu, 2 Diproses, 4 Selesai)
     */
    private function getDummyDataset(): array
    {
        $property = [
            'name' => 'koStay Kaliurang Residence',
            'address' => 'Jl. Kaliurang KM 6,5, Sleman, Yogyakarta',
            'buildings' => 'Gedung A & B',
            'total_rooms' => 20,
            'occupied_rooms' => 16,
            'vacant_rooms' => 4,
            'phone' => '0812-3456-7890',
            'bank_account' => 'BCA 037-8812-904 a.n. Sri Wahyuni',
            'due_day' => 10,
        ];

        $tenants = collect([
            ['name' => 'Raka Pratama', 'initials' => 'RP', 'room_number' => 'A-01', 'building' => 'Gedung A', 'room_type' => 'Standar', 'monthly_rate' => 1750000, 'phone' => '0812-7701-1101', 'check_in' => '12 Jan 2026', 'status' => 'Aktif', 'payment_status' => 'Lunas'],
            ['name' => 'Nadia Kusuma', 'initials' => 'NK', 'room_number' => 'A-02', 'building' => 'Gedung A', 'room_type' => 'Standar', 'monthly_rate' => 1750000, 'phone' => '0813-4420-2102', 'check_in' => '03 Mar 2026', 'status' => 'Aktif', 'payment_status' => 'Lunas'],
            ['name' => 'Dion Arya Wijaya', 'initials' => 'DA', 'room_number' => 'A-03', 'building' => 'Gedung A', 'room_type' => 'Eksklusif', 'monthly_rate' => 2400000, 'phone' => '0856-9012-3303', 'check_in' => '01 Mei 2026', 'status' => 'Aktif', 'payment_status' => 'Belum Lunas'],
            ['name' => 'Bima Santoso', 'initials' => 'BS', 'room_number' => 'A-04', 'building' => 'Gedung A', 'room_type' => 'Eksklusif', 'monthly_rate' => 2400000, 'phone' => '0821-8890-4104', 'check_in' => '14 Feb 2026', 'status' => 'Aktif', 'payment_status' => 'Lunas'],
            ['name' => 'Reza Maulana', 'initials' => 'RM', 'room_number' => 'A-05', 'building' => 'Gedung A', 'room_type' => 'Standar+', 'monthly_rate' => 1900000, 'phone' => '0819-3345-5105', 'check_in' => '10 Jun 2026', 'status' => 'Aktif', 'payment_status' => 'Terlambat'],
            ['name' => 'Tasya Amelia', 'initials' => 'TA', 'room_number' => 'A-06', 'building' => 'Gedung A', 'room_type' => 'Eksklusif', 'monthly_rate' => 2400000, 'phone' => '0857-6612-6106', 'check_in' => '20 Apr 2026', 'status' => 'Aktif', 'payment_status' => 'Lunas'],
            ['name' => 'Fajar Nugroho', 'initials' => 'FN', 'room_number' => 'A-07', 'building' => 'Gedung A', 'room_type' => 'Standar+', 'monthly_rate' => 1900000, 'phone' => '0812-5543-7107', 'check_in' => '08 Jul 2026', 'status' => 'Aktif', 'payment_status' => 'Lunas'],
            ['name' => 'Putri Ayu Lestari', 'initials' => 'PA', 'room_number' => 'A-08', 'building' => 'Gedung A', 'room_type' => 'Standar+', 'monthly_rate' => 1900000, 'phone' => '0878-2211-8108', 'check_in' => '01 Agu 2026', 'status' => 'Aktif', 'payment_status' => 'Belum Lunas'],
            ['name' => 'Nadira Salsabila', 'initials' => 'NS', 'room_number' => 'A-09', 'building' => 'Gedung A', 'room_type' => 'Eksklusif', 'monthly_rate' => 2400000, 'phone' => '0813-9908-9109', 'check_in' => '15 Sep 2026', 'status' => 'Aktif', 'payment_status' => 'Lunas'],
            ['name' => 'Bagus Saputra', 'initials' => 'BS', 'room_number' => 'B-01', 'building' => 'Gedung B', 'room_type' => 'Eksklusif', 'monthly_rate' => 2400000, 'phone' => '0822-4119-0201', 'check_in' => '02 Feb 2026', 'status' => 'Aktif', 'payment_status' => 'Lunas'],
            ['name' => 'Muhammad Iqbal', 'initials' => 'MI', 'room_number' => 'B-02', 'building' => 'Gedung B', 'room_type' => 'Eksklusif', 'monthly_rate' => 2400000, 'phone' => '0811-7088-1202', 'check_in' => '09 Jun 2026', 'status' => 'Aktif', 'payment_status' => 'Terlambat'],
            ['name' => 'Citra Handayani', 'initials' => 'CH', 'room_number' => 'B-03', 'building' => 'Gedung B', 'room_type' => 'Standar+', 'monthly_rate' => 1900000, 'phone' => '0852-1900-2203', 'check_in' => '18 Mar 2026', 'status' => 'Aktif', 'payment_status' => 'Lunas'],
            ['name' => 'Kevin Gunawan', 'initials' => 'KG', 'room_number' => 'B-04', 'building' => 'Gedung B', 'room_type' => 'Eksklusif', 'monthly_rate' => 2400000, 'phone' => '0818-6523-3204', 'check_in' => '25 Apr 2026', 'status' => 'Aktif', 'payment_status' => 'Lunas'],
            ['name' => 'Salsa Permata', 'initials' => 'SP', 'room_number' => 'B-05', 'building' => 'Gedung B', 'room_type' => 'Standar+', 'monthly_rate' => 1900000, 'phone' => '0877-3145-4205', 'check_in' => '11 Jul 2026', 'status' => 'Aktif', 'payment_status' => 'Lunas'],
            ['name' => 'Intan Permatasari', 'initials' => 'IP', 'room_number' => 'B-06', 'building' => 'Gedung B', 'room_type' => 'Standar', 'monthly_rate' => 1750000, 'phone' => '0858-8732-5206', 'check_in' => '30 Sep 2026', 'status' => 'Aktif', 'payment_status' => 'Belum Lunas'],
            ['name' => 'Hendra Wijaya', 'initials' => 'HW', 'room_number' => 'B-07', 'building' => 'Gedung B', 'room_type' => 'Standar', 'monthly_rate' => 1750000, 'phone' => '0812-3009-6207', 'check_in' => '05 Okt 2026', 'status' => 'Aktif', 'payment_status' => 'Lunas'],
        ]);

        $vacantRooms = collect([
            ['room_number' => 'A-10', 'building' => 'Gedung A', 'room_type' => 'Standar', 'monthly_rate' => 1750000, 'status' => 'Siap Disewakan'],
            ['room_number' => 'B-08', 'building' => 'Gedung B', 'room_type' => 'Standar+', 'monthly_rate' => 1900000, 'status' => 'Siap Disewakan'],
            ['room_number' => 'B-09', 'building' => 'Gedung B', 'room_type' => 'Eksklusif', 'monthly_rate' => 2400000, 'status' => 'Siap Disewakan'],
            ['room_number' => 'B-10', 'building' => 'Gedung B', 'room_type' => 'Eksklusif', 'monthly_rate' => 2400000, 'status' => 'Siap Disewakan'],
        ]);

        // Urutkan tagihan belum lunas & terlambat di atas agar tampilan dashboard langsung rapi
        $invoices = collect([
            ['invoice_code' => 'INV-202611-003', 'tenant_name' => 'Dion Arya Wijaya', 'initials' => 'DA', 'room_number' => 'A-03', 'due_date' => '1 Nov 2026', 'amount' => 2400000, 'status' => 'Belum Lunas', 'paid_at' => null, 'method' => '-'],
            ['invoice_code' => 'INV-202611-005', 'tenant_name' => 'Reza Maulana', 'initials' => 'RM', 'room_number' => 'A-05', 'due_date' => '10 Nov 2026', 'amount' => 1900000, 'status' => 'Terlambat', 'paid_at' => null, 'method' => '-'],
            ['invoice_code' => 'INV-202611-008', 'tenant_name' => 'Putri Ayu Lestari', 'initials' => 'PA', 'room_number' => 'A-08', 'due_date' => '1 Nov 2026', 'amount' => 1900000, 'status' => 'Belum Lunas', 'paid_at' => null, 'method' => '-'],
            ['invoice_code' => 'INV-202611-011', 'tenant_name' => 'Muhammad Iqbal', 'initials' => 'MI', 'room_number' => 'B-02', 'due_date' => '9 Nov 2026', 'amount' => 2400000, 'status' => 'Terlambat', 'paid_at' => null, 'method' => '-'],
            ['invoice_code' => 'INV-202611-015', 'tenant_name' => 'Intan Permatasari', 'initials' => 'IP', 'room_number' => 'B-06', 'due_date' => '30 Nov 2026', 'amount' => 1750000, 'status' => 'Belum Lunas', 'paid_at' => null, 'method' => '-'],
            ['invoice_code' => 'INV-202611-001', 'tenant_name' => 'Raka Pratama', 'initials' => 'RP', 'room_number' => 'A-01', 'due_date' => '10 Nov 2026', 'amount' => 1750000, 'status' => 'Lunas', 'paid_at' => '04 Nov 2026', 'method' => 'Transfer Bank'],
            ['invoice_code' => 'INV-202611-002', 'tenant_name' => 'Nadia Kusuma', 'initials' => 'NK', 'room_number' => 'A-02', 'due_date' => '10 Nov 2026', 'amount' => 1750000, 'status' => 'Lunas', 'paid_at' => '05 Nov 2026', 'method' => 'Transfer Bank'],
            ['invoice_code' => 'INV-202611-004', 'tenant_name' => 'Bima Santoso', 'initials' => 'BS', 'room_number' => 'A-04', 'due_date' => '10 Nov 2026', 'amount' => 2400000, 'status' => 'Lunas', 'paid_at' => '02 Nov 2026', 'method' => 'Transfer Bank'],
            ['invoice_code' => 'INV-202611-006', 'tenant_name' => 'Tasya Amelia', 'initials' => 'TA', 'room_number' => 'A-06', 'due_date' => '10 Nov 2026', 'amount' => 2400000, 'status' => 'Lunas', 'paid_at' => '06 Nov 2026', 'method' => 'Transfer Bank'],
            ['invoice_code' => 'INV-202611-007', 'tenant_name' => 'Fajar Nugroho', 'initials' => 'FN', 'room_number' => 'A-07', 'due_date' => '10 Nov 2026', 'amount' => 1900000, 'status' => 'Lunas', 'paid_at' => '07 Nov 2026', 'method' => 'Kas/Tunai'],
            ['invoice_code' => 'INV-202611-009', 'tenant_name' => 'Nadira Salsabila', 'initials' => 'NS', 'room_number' => 'A-09', 'due_date' => '10 Nov 2026', 'amount' => 2400000, 'status' => 'Lunas', 'paid_at' => '03 Nov 2026', 'method' => 'Transfer Bank'],
            ['invoice_code' => 'INV-202611-010', 'tenant_name' => 'Bagus Saputra', 'initials' => 'BS', 'room_number' => 'B-01', 'due_date' => '10 Nov 2026', 'amount' => 2400000, 'status' => 'Lunas', 'paid_at' => '01 Nov 2026', 'method' => 'Transfer Bank'],
            ['invoice_code' => 'INV-202611-012', 'tenant_name' => 'Citra Handayani', 'initials' => 'CH', 'room_number' => 'B-03', 'due_date' => '10 Nov 2026', 'amount' => 1900000, 'status' => 'Lunas', 'paid_at' => '08 Nov 2026', 'method' => 'Transfer Bank'],
            ['invoice_code' => 'INV-202611-013', 'tenant_name' => 'Kevin Gunawan', 'initials' => 'KG', 'room_number' => 'B-04', 'due_date' => '10 Nov 2026', 'amount' => 2400000, 'status' => 'Lunas', 'paid_at' => '05 Nov 2026', 'method' => 'Transfer Bank'],
            ['invoice_code' => 'INV-202611-014', 'tenant_name' => 'Salsa Permata', 'initials' => 'SP', 'room_number' => 'B-05', 'due_date' => '10 Nov 2026', 'amount' => 1900000, 'status' => 'Lunas', 'paid_at' => '09 Nov 2026', 'method' => 'Kas/Tunai'],
            ['invoice_code' => 'INV-202611-016', 'tenant_name' => 'Hendra Wijaya', 'initials' => 'HW', 'room_number' => 'B-07', 'due_date' => '10 Nov 2026', 'amount' => 1750000, 'status' => 'Lunas', 'paid_at' => '04 Nov 2026', 'method' => 'Transfer Bank'],
        ]);

        // Catatan: total 11 lunas (22.950.000) + 5 belum lunas/terlambat (10.350.000) = 33.300.000
        $complaints = collect([
            ['id' => 1, 'title' => 'AC kamar tidak dingin', 'tenant_name' => 'Reza Maulana', 'room_number' => 'A-05', 'date' => '18 Nov 2026', 'category' => 'Pendingin Ruangan', 'description' => 'Unit AC menyala tetapi suhu ruangan tetap hangat sejak kemarin malam.', 'status' => 'Menunggu'],
            ['id' => 2, 'title' => 'Wi-Fi lantai 2 sering putus', 'tenant_name' => 'Nadira Salsabila', 'room_number' => 'A-09', 'date' => '16 Nov 2026', 'category' => 'Jaringan', 'description' => 'Koneksi terputus setiap 20 menit pada jam malam di area koridor lantai 2.', 'status' => 'Diproses'],
            ['id' => 3, 'title' => 'Keran kamar mandi bocor', 'tenant_name' => 'Muhammad Iqbal', 'room_number' => 'B-02', 'date' => '15 Nov 2026', 'category' => 'Sanitasi', 'description' => 'Keran wastafel menetes terus meskipun sudah ditutup rapat.', 'status' => 'Menunggu'],
            ['id' => 4, 'title' => 'Lampu koridor B mati', 'tenant_name' => 'Putri Ayu Lestari', 'room_number' => 'A-08', 'date' => '12 Nov 2026', 'category' => 'Kelistrikan', 'description' => 'Lampu depan area akses Gedung B padam sejak pukul 19.00 WIB.', 'status' => 'Diproses'],
            ['id' => 5, 'title' => 'Engsel pintu lemari longgar', 'tenant_name' => 'Dion Arya Wijaya', 'room_number' => 'A-03', 'date' => '09 Nov 2026', 'category' => 'Furnitur', 'description' => 'Sekrup engsel pintu lemari pakaian perlu dikencangkan ulang.', 'status' => 'Selesai'],
            ['id' => 6, 'title' => 'Exhaust kamar mandi berisik', 'tenant_name' => 'Tasya Amelia', 'room_number' => 'A-06', 'date' => '06 Nov 2026', 'category' => 'Ventilasi', 'description' => 'Suara kipas exhaust bergetar saat dinyalakan.', 'status' => 'Selesai'],
            ['id' => 7, 'title' => 'Saklar lampu utama macet', 'tenant_name' => 'Bagus Saputra', 'room_number' => 'B-01', 'date' => '04 Nov 2026', 'category' => 'Kelistrikan', 'description' => 'Tombol saklar harus ditekan dua kali agar lampu menyala.', 'status' => 'Selesai'],
            ['id' => 8, 'title' => 'Saluran pembuangan air lambat', 'tenant_name' => 'Citra Handayani', 'room_number' => 'B-03', 'date' => '02 Nov 2026', 'category' => 'Sanitasi', 'description' => 'Air di lantai kamar mandi menggenang sebentar saat mandi.', 'status' => 'Selesai'],
        ]);

        return [
            'property' => $property,
            'tenants' => $tenants,
            'vacant_rooms' => $vacantRooms,
            'invoices' => $invoices,
            'complaints' => $complaints,
        ];
    }
}
