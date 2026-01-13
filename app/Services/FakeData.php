<?php

namespace App\Services;

class FakeData
{
    private static function data(): array
    {
        return [
            'areas' => [
                ['code' => 'I.1', 'name' => 'Area I.1'],
                ['code' => 'I.2', 'name' => 'Area I.2'],
                ['code' => 'UPHK', 'name' => 'Area UPHK'],
                ['code' => 'II.1', 'name' => 'Area II.1'],
                ['code' => 'II.2', 'name' => 'Area II.2'],
                ['code' => 'II.3', 'name' => 'Area II.3'],
                ['code' => 'III.1', 'name' => 'Area III.1'],
                ['code' => 'III.2', 'name' => 'Area III.2'],
                ['code' => 'III.3', 'name' => 'Area III.3'],
                ['code' => 'KS', 'name' => 'KS Tubun (Kantor Pusat)'],
            ],
            'roles' => [
                ['key' => 'user', 'label' => 'User'],
                ['key' => 'sp_tool', 'label' => 'SP Tool'],
                ['key' => 'pic_tool', 'label' => 'Pic Tool'],
                ['key' => 'mgr_tool', 'label' => 'MGR Tool'],
                ['key' => 'admin', 'label' => 'Admin'],
                ['key' => 'superadmin', 'label' => 'Superadmin'],
            ],
            'users' => [
                ['id' => 1, 'name' => 'Andi Pratama', 'area' => 'II.2', 'role_key' => 'admin', 'role' => 'Admin'],
                ['id' => 2, 'name' => 'Sari Wibowo', 'area' => 'I.1', 'role_key' => 'user', 'role' => 'User'],
                ['id' => 3, 'name' => 'Bima Santoso', 'area' => 'II.1', 'role_key' => 'sp_tool', 'role' => 'SP Tool'],
                ['id' => 4, 'name' => 'Dewi Larasati', 'area' => 'III.1', 'role_key' => 'pic_tool', 'role' => 'Pic Tool'],
                ['id' => 5, 'name' => 'Rian Wicaksono', 'area' => 'III.2', 'role_key' => 'mgr_tool', 'role' => 'MGR Tool'],
                ['id' => 6, 'name' => 'Rina Mahendra', 'area' => 'KS', 'role_key' => 'superadmin', 'role' => 'Superadmin'],
            ],
            'tools' => [
                [
                    'id' => 1,
                    'kode' => 'TL-001',
                    'nama' => 'Hydraulic Jack 10T',
                    'area_owner' => 'II.2',
                    'serial' => 'HJ-10T-001',
                    'status' => 'Available',
                ],
                [
                    'id' => 2,
                    'kode' => 'TL-002',
                    'nama' => 'Torque Wrench',
                    'area_owner' => 'II.2',
                    'serial' => 'TW-200-004',
                    'status' => 'Borrowed',
                ],
                [
                    'id' => 3,
                    'kode' => 'TL-003',
                    'nama' => 'Vibration Analyzer',
                    'area_owner' => 'III.1',
                    'serial' => 'VA-11-002',
                    'status' => 'Maintenance',
                ],
                [
                    'id' => 4,
                    'kode' => 'TL-004',
                    'nama' => 'Laser Alignment Kit',
                    'area_owner' => 'I.2',
                    'serial' => 'LAK-005',
                    'status' => 'Available',
                ],
                [
                    'id' => 5,
                    'kode' => 'TL-005',
                    'nama' => 'Ultrasonic Leak Detector',
                    'area_owner' => 'III.2',
                    'serial' => 'ULD-021',
                    'status' => 'Borrowed',
                ],
                [
                    'id' => 6,
                    'kode' => 'TL-006',
                    'nama' => 'Insulation Tester',
                    'area_owner' => 'UPHK',
                    'serial' => 'IT-500-012',
                    'status' => 'Available',
                ],
                [
                    'id' => 7,
                    'kode' => 'TL-007',
                    'nama' => 'Oil Sampling Kit',
                    'area_owner' => 'II.1',
                    'serial' => 'OSK-009',
                    'status' => 'Available',
                ],
                [
                    'id' => 8,
                    'kode' => 'TL-008',
                    'nama' => 'Digital Caliper',
                    'area_owner' => 'III.3',
                    'serial' => 'DC-150-003',
                    'status' => 'Maintenance',
                ],
                [
                    'id' => 9,
                    'kode' => 'TL-009',
                    'nama' => 'Flow Meter Clamp',
                    'area_owner' => 'II.3',
                    'serial' => 'FMC-220-007',
                    'status' => 'Available',
                ],
                [
                    'id' => 10,
                    'kode' => 'TL-010',
                    'nama' => 'Bearing Heater',
                    'area_owner' => 'I.1',
                    'serial' => 'BH-10-002',
                    'status' => 'Borrowed',
                ],
            ],
            'requests' => [
                [
                    'id' => 1,
                    'request_no' => 'REQ-2026-0001',
                    'peminjam_area' => 'II.2',
                    'pemilik_area' => 'II.2',
                    'tanggal' => '2026-01-08',
                    'status' => 'Review',
                    'items' => [
                        ['tool_code' => 'TL-003', 'qty' => 1],
                    ],
                ],
                [
                    'id' => 2,
                    'request_no' => 'REQ-2026-0002',
                    'peminjam_area' => 'I.1',
                    'pemilik_area' => 'I.1',
                    'tanggal' => '2026-01-07',
                    'status' => 'Approved',
                    'items' => [
                        ['tool_code' => 'TL-001', 'qty' => 1],
                    ],
                ],
                [
                    'id' => 3,
                    'request_no' => 'REQ-2026-0003',
                    'peminjam_area' => 'II.3',
                    'pemilik_area' => 'II.3',
                    'tanggal' => '2026-01-06',
                    'status' => 'Shipped',
                    'items' => [
                        ['tool_code' => 'TL-004', 'qty' => 1],
                        ['tool_code' => 'TL-007', 'qty' => 1],
                    ],
                ],
                [
                    'id' => 4,
                    'request_no' => 'REQ-2026-0004',
                    'peminjam_area' => 'III.2',
                    'pemilik_area' => 'III.2',
                    'tanggal' => '2026-01-05',
                    'status' => 'Returned',
                    'items' => [
                        ['tool_code' => 'TL-006', 'qty' => 1],
                    ],
                ],
                [
                    'id' => 5,
                    'request_no' => 'REQ-2026-0005',
                    'peminjam_area' => 'I.2',
                    'pemilik_area' => 'I.2',
                    'tanggal' => '2026-01-04',
                    'status' => 'Closed',
                    'items' => [
                        ['tool_code' => 'TL-008', 'qty' => 1],
                    ],
                ],
                [
                    'id' => 6,
                    'request_no' => 'REQ-2026-0006',
                    'peminjam_area' => 'III.1',
                    'pemilik_area' => 'III.1',
                    'tanggal' => '2026-01-03',
                    'status' => 'Draft',
                    'items' => [
                        ['tool_code' => 'TL-007', 'qty' => 1],
                    ],
                ],
            ],
            'menu_tiles' => [
                ['title' => 'Beranda', 'subtitle' => 'Ringkasan aktivitas', 'link' => '/dashboard', 'icon' => 'BR'],
                ['title' => 'Peminjaman', 'subtitle' => 'Form permintaan', 'link' => '/menu', 'icon' => 'PJ'],
                ['title' => 'Pengembalian', 'subtitle' => 'Status pengembalian', 'link' => '/menu', 'icon' => 'PG'],
                ['title' => 'Lapor Rusak', 'subtitle' => 'Tool bermasalah', 'link' => '/menu', 'icon' => 'LR'],
                ['title' => 'Inventori Tools', 'subtitle' => 'Daftar tools', 'link' => '/admin', 'icon' => 'IT'],
                ['title' => 'Riwayat & Laporan', 'subtitle' => 'Rekap aktivitas', 'link' => '/report', 'icon' => 'RL'],
            ],
            'tool_types' => [
                [
                    'id' => 1,
                    'name' => 'Hydraulic Jack',
                    'category' => 'Lifting',
                    'description' => 'Alat bantu angkat untuk pekerjaan overhaul.',
                ],
                [
                    'id' => 2,
                    'name' => 'Torque Wrench',
                    'category' => 'Calibration',
                    'description' => 'Kunci torsi untuk pengencangan presisi.',
                ],
                [
                    'id' => 3,
                    'name' => 'Vibration Analyzer',
                    'category' => 'Inspection',
                    'description' => 'Alat monitoring getaran peralatan.',
                ],
            ],
            'permission_rows' => [
                ['category' => 'Dashboard', 'menu' => 'Dashboard', 'permission' => 'dashboard.view'],
                ['category' => 'Menu', 'menu' => 'Review Peminjaman', 'permission' => 'menu.review_peminjaman'],
                ['category' => 'Menu', 'menu' => 'Inbox', 'permission' => 'menu.inbox'],
                ['category' => 'Menu', 'menu' => 'Peminjaman', 'permission' => 'menu.peminjaman'],
                ['category' => 'Menu', 'menu' => 'Pengembalian', 'permission' => 'menu.pengembalian'],
                ['category' => 'Menu', 'menu' => 'Histori Peminjaman', 'permission' => 'menu.histori_peminjaman'],
                ['category' => 'Menu', 'menu' => 'Cek Keranjang', 'permission' => 'menu.cek_keranjang'],
                ['category' => 'Admin', 'menu' => 'Tambah jenis tool', 'permission' => 'admin.tambah_jenis_tool'],
                ['category' => 'Admin', 'menu' => 'Tambah pengguna', 'permission' => 'admin.tambah_pengguna'],
                ['category' => 'Admin', 'menu' => 'Tambah Server', 'permission' => 'admin.tambah_server'],
                ['category' => 'Report', 'menu' => 'Daftar tool', 'permission' => 'report.daftar_tool'],
                ['category' => 'Report', 'menu' => 'Log Peminjaman tool', 'permission' => 'report.log_peminjaman'],
                ['category' => 'Report', 'menu' => 'Daftar tool dipinjam', 'permission' => 'report.daftar_tool_dipinjam'],
                ['category' => 'Report', 'menu' => 'Log Kerusakan Tool', 'permission' => 'report.log_kerusakan'],
                ['category' => 'Report', 'menu' => 'Log Penambahan tool', 'permission' => 'report.log_penambahan'],
            ],
            'role_permissions' => [
                'user' => [
                    'dashboard.view',
                    'menu.peminjaman',
                    'menu.pengembalian',
                    'menu.histori_peminjaman',
                    'menu.cek_keranjang',
                    'workflow.peminjaman.view',
                    'loan.view',
                    'loan.create',
                    'loan.submit',
                ],
                'sp_tool' => [
                    'dashboard.view',
                    'menu.review_peminjaman',
                    'menu.peminjaman',
                    'report.daftar_tool',
                    'report.log_peminjaman',
                    'report.daftar_tool_dipinjam',
                    'report.log_kerusakan',
                    'report.log_penambahan',
                    'workflow.peminjaman.view',
                    'loan.view',
                    'loan.approve',
                    'loan.reject',
                ],
                'pic_tool' => [
                    'dashboard.view',
                    'menu.review_peminjaman',
                    'menu.peminjaman',
                    'admin.tambah_jenis_tool',
                    'report.daftar_tool',
                    'report.log_peminjaman',
                    'report.daftar_tool_dipinjam',
                    'report.log_kerusakan',
                    'report.log_penambahan',
                    'workflow.peminjaman.view',
                    'loan.view',
                    'loan.availability',
                    'loan.mark_available',
                    'loan.mark_unavailable',
                    'loan.prepare',
                ],
                'mgr_tool' => [
                    'dashboard.view',
                    'menu.review_peminjaman',
                    'report.daftar_tool',
                    'report.log_peminjaman',
                    'report.daftar_tool_dipinjam',
                    'report.log_kerusakan',
                    'report.log_penambahan',
                    'workflow.peminjaman.view',
                    'loan.view',
                    'loan.mobilize',
                ],
                'admin' => [
                    'dashboard.view',
                    'menu.review_peminjaman',
                    'menu.peminjaman',
                    'admin.tambah_jenis_tool',
                    'admin.tambah_pengguna',
                    'report.daftar_tool',
                    'report.log_peminjaman',
                    'report.daftar_tool_dipinjam',
                    'report.log_kerusakan',
                    'report.log_penambahan',
                    'role.matrix.view',
                    'workflow.peminjaman.view',
                    'loan.view',
                    'loan.create',
                    'loan.submit',
                    'loan.approve',
                    'loan.reject',
                    'loan.availability',
                    'loan.mark_available',
                    'loan.mark_unavailable',
                    'loan.prepare',
                    'loan.mobilize',
                ],
                'superadmin' => [
                    'dashboard.view',
                    'menu.review_peminjaman',
                    'menu.inbox',
                    'menu.peminjaman',
                    'menu.pengembalian',
                    'menu.histori_peminjaman',
                    'menu.cek_keranjang',
                    'admin.tambah_jenis_tool',
                    'admin.tambah_pengguna',
                    'admin.tambah_server',
                    'report.daftar_tool',
                    'report.log_peminjaman',
                    'report.daftar_tool_dipinjam',
                    'report.log_kerusakan',
                    'report.log_penambahan',
                    'role.matrix.view',
                    'workflow.peminjaman.view',
                    'loan.view',
                    'loan.create',
                    'loan.submit',
                    'loan.approve',
                    'loan.reject',
                    'loan.availability',
                    'loan.mark_available',
                    'loan.mark_unavailable',
                    'loan.prepare',
                    'loan.mobilize',
                ],
            ],
        ];
    }

    public static function getAreas(): array
    {
        return self::data()['areas'];
    }

    public static function roles(): array
    {
        return self::data()['roles'];
    }

    public static function permissionRows(): array
    {
        return self::data()['permission_rows'];
    }

    public static function rolePermissions(): array
    {
        return self::data()['role_permissions'];
    }

    public static function getUsers(): array
    {
        return self::data()['users'];
    }

    public static function getTools(): array
    {
        return self::data()['tools'];
    }

    public static function getRequests(): array
    {
        return self::data()['requests'];
    }

    public static function getMenuTiles(): array
    {
        return self::data()['menu_tiles'];
    }

    public static function getRoleLabel(?string $roleKey): string
    {
        foreach (self::roles() as $role) {
            if ($role['key'] === $roleKey) {
                return $role['label'];
            }
        }

        return $roleKey ?: 'Unknown';
    }

    public static function getCurrentUser(): array
    {
        $roleKey = session('role', 'admin');
        foreach (self::getUsers() as $user) {
            if ($user['role_key'] === $roleKey) {
                return $user;
            }
        }

        return self::getUsers()[0];
    }

    public static function can(string $permissionKey, ?string $roleKey = null): bool
    {
        $roleKey = $roleKey ?? session('role', 'admin');
        $rolePermissions = self::rolePermissions();

        if (!isset($rolePermissions[$roleKey])) {
            return false;
        }

        return in_array($permissionKey, $rolePermissions[$roleKey], true);
    }

    public static function canAny(array $permissionKeys, ?string $roleKey = null): bool
    {
        foreach ($permissionKeys as $key) {
            if (self::can($key, $roleKey)) {
                return true;
            }
        }

        return false;
    }

    public static function initialUsers(): array
    {
        return self::data()['users'];
    }

    public static function getUsersFromSession(): array
    {
        $users = session('itool_users');
        if (!$users || !is_array($users)) {
            $users = self::initialUsers();
            session(['itool_users' => $users]);
        }

        return $users;
    }

    public static function saveUsersToSession(array $users): void
    {
        session(['itool_users' => $users]);
    }

    public static function initialToolTypes(): array
    {
        return self::data()['tool_types'];
    }

    public static function getToolTypesFromSession(): array
    {
        $types = session('itool_tool_types');
        if (!$types || !is_array($types)) {
            $types = self::initialToolTypes();
            session(['itool_tool_types' => $types]);
        }

        return $types;
    }

    public static function saveToolTypesToSession(array $types): void
    {
        session(['itool_tool_types' => $types]);
    }

    public static function initialRequests(): array
    {
        return [
            [
                'id' => 1,
                'request_no' => 'REQ-OH-0001',
                'area' => 'I.1',
                'project_leader' => 'Project Leader A',
                'site' => 'Site 1',
                'purpose' => 'Overhaul pompa pendingin',
                'status' => 'DRAFT',
                'items' => [
                    [
                        'tool_id' => 10,
                        'tool_kode' => 'TL-010',
                        'tool_nama' => 'Bearing Heater',
                        'serial' => 'BH-10-002',
                    ],
                ],
                'logsheet' => null,
                'surat_jalan' => null,
                'audit' => [
                    [
                        'time' => '2026-01-10 08:30',
                        'actor_role' => 'User',
                        'actor_name' => 'Sari Wibowo',
                        'from' => '-',
                        'to' => 'DRAFT',
                        'notes' => 'Draft dibuat',
                    ],
                ],
            ],
            [
                'id' => 2,
                'request_no' => 'REQ-OH-0002',
                'area' => 'II.2',
                'project_leader' => 'Project Leader B',
                'site' => 'Site 2',
                'purpose' => 'Overhaul turbine 2',
                'status' => 'APPROVED',
                'items' => [
                    [
                        'tool_id' => 1,
                        'tool_kode' => 'TL-001',
                        'tool_nama' => 'Hydraulic Jack 10T',
                        'serial' => 'HJ-10T-001',
                    ],
                    [
                        'tool_id' => 2,
                        'tool_kode' => 'TL-002',
                        'tool_nama' => 'Torque Wrench',
                        'serial' => 'TW-200-004',
                    ],
                ],
                'logsheet' => null,
                'surat_jalan' => null,
                'audit' => [
                    [
                        'time' => '2026-01-09 09:12',
                        'actor_role' => 'User',
                        'actor_name' => 'Sari Wibowo',
                        'from' => '-',
                        'to' => 'DRAFT',
                        'notes' => 'Draft dibuat',
                    ],
                    [
                        'time' => '2026-01-09 09:20',
                        'actor_role' => 'User',
                        'actor_name' => 'Sari Wibowo',
                        'from' => 'DRAFT',
                        'to' => 'SUBMITTED',
                        'notes' => 'Pengajuan dikirim',
                    ],
                    [
                        'time' => '2026-01-09 10:05',
                        'actor_role' => 'SP Tool',
                        'actor_name' => 'Bima Santoso',
                        'from' => 'SUBMITTED',
                        'to' => 'APPROVED',
                        'notes' => 'Disetujui SP Tool',
                    ],
                ],
            ],
            [
                'id' => 3,
                'request_no' => 'REQ-OH-0003',
                'area' => 'III.1',
                'project_leader' => 'Project Leader C',
                'site' => 'Site 3',
                'purpose' => 'Overhaul bearing unit',
                'status' => 'PREPARING',
                'items' => [
                    [
                        'tool_id' => 3,
                        'tool_kode' => 'TL-003',
                        'tool_nama' => 'Vibration Analyzer',
                        'serial' => 'VA-11-002',
                    ],
                ],
                'logsheet' => null,
                'surat_jalan' => [
                    'nomor' => 'SJ-2026-003',
                    'tanggal' => '2026-01-10',
                    'tujuan' => 'Toolbox Unit 3',
                ],
                'audit' => [
                    [
                        'time' => '2026-01-10 07:45',
                        'actor_role' => 'User',
                        'actor_name' => 'Sari Wibowo',
                        'from' => '-',
                        'to' => 'DRAFT',
                        'notes' => 'Draft dibuat',
                    ],
                    [
                        'time' => '2026-01-10 08:00',
                        'actor_role' => 'User',
                        'actor_name' => 'Sari Wibowo',
                        'from' => 'DRAFT',
                        'to' => 'SUBMITTED',
                        'notes' => 'Pengajuan dikirim',
                    ],
                    [
                        'time' => '2026-01-10 08:30',
                        'actor_role' => 'SP Tool',
                        'actor_name' => 'Bima Santoso',
                        'from' => 'SUBMITTED',
                        'to' => 'APPROVED',
                        'notes' => 'Disetujui SP Tool',
                    ],
                    [
                        'time' => '2026-01-10 09:00',
                        'actor_role' => 'Pic Tool',
                        'actor_name' => 'Dewi Larasati',
                        'from' => 'APPROVED',
                        'to' => 'AVAIL_CHECK',
                        'notes' => 'Cek ketersediaan',
                    ],
                    [
                        'time' => '2026-01-10 09:20',
                        'actor_role' => 'Pic Tool',
                        'actor_name' => 'Dewi Larasati',
                        'from' => 'AVAIL_CHECK',
                        'to' => 'PREPARING',
                        'notes' => 'Tool tersedia, mulai penyiapan',
                    ],
                ],
            ],
        ];
    }

    public static function getRequestsFromSession(): array
    {
        $requests = session('loan_requests');
        if (!$requests || !is_array($requests)) {
            $requests = self::initialRequests();
            session(['loan_requests' => $requests]);
        }

        return $requests;
    }

    public static function saveRequestsToSession(array $requests): void
    {
        session(['loan_requests' => $requests]);
    }

    public static function addAudit(array $request, string $from, string $to, string $notes = ''): array
    {
        $actor = self::getCurrentUser();
        $roleLabel = self::getRoleLabel(session('role', 'admin'));

        if (!isset($request['audit']) || !is_array($request['audit'])) {
            $request['audit'] = [];
        }

        $request['audit'][] = [
            'time' => now()->format('Y-m-d H:i'),
            'actor_role' => $roleLabel,
            'actor_name' => $actor['name'],
            'from' => $from,
            'to' => $to,
            'notes' => $notes,
        ];

        return $request;
    }

    public static function getDashboardSummary(): array
    {
        $tools = self::getTools();
        $summary = [
            'total' => count($tools),
            'available' => 0,
            'borrowed' => 0,
            'maintenance' => 0,
        ];

        foreach ($tools as $tool) {
            $status = strtolower($tool['status']);
            if ($status === 'available') {
                $summary['available']++;
            } elseif ($status === 'borrowed') {
                $summary['borrowed']++;
            } elseif ($status === 'maintenance') {
                $summary['maintenance']++;
            }
        }

        return $summary;
    }

    public static function getLatestRequests(int $limit = 5): array
    {
        $requests = self::getRequests();
        usort($requests, function (array $a, array $b) {
            return strcmp($b['tanggal'], $a['tanggal']);
        });

        return array_slice($requests, 0, $limit);
    }

    public static function filterRequestsByArea(array $requests, ?string $area): array
    {
        if (!$area) {
            return $requests;
        }

        return array_values(array_filter($requests, function (array $request) use ($area) {
            $requestArea = $request['peminjam_area'] ?? $request['area'] ?? null;
            return $requestArea === $area;
        }));
    }

    public static function getToolsByArea(?string $area): array
    {
        $tools = self::getTools();
        if (!$area) {
            return $tools;
        }

        return array_values(array_filter($tools, function (array $tool) use ($area) {
            return $tool['area_owner'] === $area;
        }));
    }

    public static function getReportSummary(): array
    {
        $statuses = ['Draft', 'Review', 'Approved', 'Shipped', 'Returned', 'Closed'];
        $counts = array_fill_keys($statuses, 0);

        foreach (self::getRequests() as $request) {
            if (isset($counts[$request['status']])) {
                $counts[$request['status']]++;
            }
        }

        $rows = [];
        foreach ($counts as $status => $count) {
            $rows[] = [
                'status' => $status,
                'count' => $count,
            ];
        }

        return [
            'counts' => $counts,
            'rows' => $rows,
            'total' => array_sum($counts),
        ];
    }

    public static function getAreaName(?string $code): string
    {
        if (!$code) {
            return 'Semua Area';
        }

        foreach (self::getAreas() as $area) {
            if ($area['code'] === $code) {
                return $area['name'];
            }
        }

        return $code;
    }
}
