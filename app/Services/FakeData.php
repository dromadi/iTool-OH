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
                ['id' => 7, 'name' => 'User Area I.2', 'area' => 'I.2', 'role_key' => 'user', 'role' => 'User'],
                ['id' => 8, 'name' => 'User Area UPHK', 'area' => 'UPHK', 'role_key' => 'user', 'role' => 'User'],
                ['id' => 9, 'name' => 'User Area II.3', 'area' => 'II.3', 'role_key' => 'user', 'role' => 'User'],
                ['id' => 10, 'name' => 'User Area III.3', 'area' => 'III.3', 'role_key' => 'user', 'role' => 'User'],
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
                [
                    'id' => 4,
                    'name' => 'Ring Pass50 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 5,
                    'name' => 'Ring Pass46 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 6,
                    'name' => 'Ring Pass 42 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 7,
                    'name' => 'Ring Pass 41 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 8,
                    'name' => 'Ring Pass38 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 9,
                    'name' => 'Ring Pass36 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 10,
                    'name' => 'Ring Pass34 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 11,
                    'name' => 'Ring Pass32 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 12,
                    'name' => 'Ring Pass31 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 13,
                    'name' => 'Ring Pass30 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 14,
                    'name' => 'Ring Pass29 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 15,
                    'name' => 'Ring Pass28 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 16,
                    'name' => 'Ring Pass27 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 17,
                    'name' => 'Ring Pass26 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 18,
                    'name' => 'Ring Pass25 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 19,
                    'name' => 'Ring Pass24 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 20,
                    'name' => 'Ring Pass23 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 21,
                    'name' => 'Ring Pass22 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 22,
                    'name' => 'Ring Pass21 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 23,
                    'name' => 'Ring Pass20 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 24,
                    'name' => 'Ring Pass19 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 25,
                    'name' => 'Ring Pass18 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 26,
                    'name' => 'Ring Pass17 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 27,
                    'name' => 'Ring Pass16 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 28,
                    'name' => 'Ring Pass15 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 29,
                    'name' => 'Ring Pass14 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 30,
                    'name' => 'Ring Pass13 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 31,
                    'name' => 'Ring Pass12 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 32,
                    'name' => 'Ring Pass11 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 33,
                    'name' => 'Ring Pass10 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 34,
                    'name' => 'Ring Pass9 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 35,
                    'name' => 'Ring Pass8 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 36,
                    'name' => 'Ring Pass7 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 37,
                    'name' => 'Ring Pass6 mm',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 38,
                    'name' => 'Ring Pass 15/16"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 39,
                    'name' => 'Ring Pass 13/16"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 40,
                    'name' => 'Ring Pass 11/16"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 41,
                    'name' => 'Ring Pass 9/16"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 42,
                    'name' => 'Ring Pass 7/16"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 43,
                    'name' => 'Ring Pass 1/16"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 44,
                    'name' => 'Ring Pass 11/8"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 45,
                    'name' => 'Ring Pass 12/13"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 46,
                    'name' => 'Ring Pass 9/8"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 47,
                    'name' => 'Ring Pass7 /8"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 48,
                    'name' => 'Ring Pass 5/8"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 49,
                    'name' => 'Ring Pass 1/8"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 50,
                    'name' => 'Ring Pass 13/5"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 51,
                    'name' => 'Ring Pass 3/4"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 52,
                    'name' => 'Ring Pass 1/4"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 53,
                    'name' => 'Ring Pass 1/2"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 54,
                    'name' => 'Ring Pass 2"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 55,
                    'name' => 'Ring Pass 1"',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 56,
                    'name' => 'Ring Pass ( tanpa keterangan )',
                    'category' => 'Kunci Ring Pas',
                    'description' => '-',
                ],
                [
                    'id' => 57,
                    'name' => 'Kunci Ring Pukul 85 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 58,
                    'name' => 'Kunci Ring Pukul 75 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 59,
                    'name' => 'Kunci Ring Pukul 55 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 60,
                    'name' => 'Kunci Ring Pukul 46 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 61,
                    'name' => 'Kunci Ring Pukul 41 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 62,
                    'name' => 'Kunci Ring Pukul 30 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 63,
                    'name' => 'Kunci Ring Pukul 29 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 64,
                    'name' => 'Kunci Ring Pukul 32mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 65,
                    'name' => 'Kunci Ring Pukul 102 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 66,
                    'name' => 'Kunci Ring Pukul 105 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 67,
                    'name' => 'Kunci Ring Pukul 115 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 68,
                    'name' => 'Kunci Ring Pukul 24 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 69,
                    'name' => 'Kunci Ring Pukul 33 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 70,
                    'name' => 'Kunci Ring Pukul 34 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 71,
                    'name' => 'Kunci Ring Pukul 36 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 72,
                    'name' => 'Kunci Ring Pukul 38 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 73,
                    'name' => 'Kunci Ring Pukul 47 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 74,
                    'name' => 'Kunci Ring Pukul 50 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 75,
                    'name' => 'Kunci Ring Pukul 52 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 76,
                    'name' => 'Kunci Ring Pukul 51 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 77,
                    'name' => 'Kunci Ring Pukul 60 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 78,
                    'name' => 'Kunci Ring Pukul 65 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 79,
                    'name' => 'Kunci Ring Pukul 95 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 80,
                    'name' => 'Kunci Ring Pukul 27 mm',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 81,
                    'name' => 'Kunci Ring Pukul 1 7/8"',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 82,
                    'name' => 'Kunci Ring Pukul 1 5/8"',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 83,
                    'name' => 'Kunci Ring Pukul 2 1/4"',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 84,
                    'name' => 'Kunci Ring Pukul 1 1/16"',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 85,
                    'name' => 'Kunci Pukul 2 5/8"',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 86,
                    'name' => 'Kunci Ring Pukul 1 7/16"',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 87,
                    'name' => 'Kunci Ring Pukul 13/4"',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 88,
                    'name' => 'Kunci Ring Pukul 15/16"',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 89,
                    'name' => 'Kunci Ring Pukul 2/38"',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 90,
                    'name' => 'Kunci Ring Pukul 11/8"',
                    'category' => 'Kunci Ring Pukul',
                    'description' => '-',
                ],
                [
                    'id' => 91,
                    'name' => 'Kunci Cangklong 2.5/8"',
                    'category' => 'Kunci Cangklong',
                    'description' => '-',
                ],
                [
                    'id' => 92,
                    'name' => 'Kunci Cangklong 24',
                    'category' => 'Kunci Cangklong',
                    'description' => '-',
                ],
                [
                    'id' => 93,
                    'name' => 'Kunci Cangklong 32',
                    'category' => 'Kunci Cangklong',
                    'description' => '-',
                ],
                [
                    'id' => 94,
                    'name' => 'Kunci Cangklong 41',
                    'category' => 'Kunci Cangklong',
                    'description' => '-',
                ],
                [
                    'id' => 95,
                    'name' => 'Kunci Cangklong 46',
                    'category' => 'Kunci Cangklong',
                    'description' => '-',
                ],
                [
                    'id' => 96,
                    'name' => 'Kunci Cangklong (tidak ada ukuran)',
                    'category' => 'Kunci Cangklong',
                    'description' => '-',
                ],
                [
                    'id' => 97,
                    'name' => 'Stang Rachet 1/2 "',
                    'category' => 'Kunci Rachet',
                    'description' => '-',
                ],
                [
                    'id' => 98,
                    'name' => 'Rachet Scafolding 14-17',
                    'category' => 'Kunci Rachet',
                    'description' => '-',
                ],
                [
                    'id' => 99,
                    'name' => 'Kunci Rachet 1/2"',
                    'category' => 'Kunci Rachet',
                    'description' => '-',
                ],
                [
                    'id' => 100,
                    'name' => 'Kunci rachet 3/4"',
                    'category' => 'Kunci Rachet',
                    'description' => '-',
                ],
                [
                    'id' => 101,
                    'name' => 'Kunci Rachet 1/4 " (Ellora)',
                    'category' => 'Kunci Rachet',
                    'description' => '-',
                ],
                [
                    'id' => 102,
                    'name' => 'Kunci Rachet 8 mm',
                    'category' => 'Kunci Rachet',
                    'description' => '-',
                ],
                [
                    'id' => 103,
                    'name' => 'Rachet Scafolding 3/8"',
                    'category' => 'Kunci Rachet',
                    'description' => '-',
                ],
                [
                    'id' => 104,
                    'name' => 'Rachet Scafolding (tidak ada ukuran)',
                    'category' => 'Kunci Rachet',
                    'description' => '-',
                ],
                [
                    'id' => 105,
                    'name' => 'Kunci L Bintang',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 106,
                    'name' => 'Kunci L Besar',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 107,
                    'name' => 'Kunci L Inch',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 108,
                    'name' => 'Kunci L mm',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 109,
                    'name' => 'Kunci L 36 mm',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 110,
                    'name' => 'Kunci L 19 mm',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 111,
                    'name' => 'Kunci L 17 mm',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 112,
                    'name' => 'Kunci L 14 mm',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 113,
                    'name' => 'Kunci L 12 mm',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 114,
                    'name' => 'Kunci L 10 mm',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 115,
                    'name' => 'Kunci L 9 mm',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 116,
                    'name' => 'Kunci L 8 mm',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 117,
                    'name' => 'Kunci L 6 mm',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 118,
                    'name' => 'Kunci L 5 mm',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 119,
                    'name' => 'Kunci L 5/32"',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 120,
                    'name' => 'Kunci L 5/16"',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 121,
                    'name' => 'Kunci L 1/4"',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 122,
                    'name' => 'Kunci L T8',
                    'category' => 'Kunci L',
                    'description' => '-',
                ],
                [
                    'id' => 123,
                    'name' => 'Kunci Inggris 24"',
                    'category' => 'Kunci Inggris',
                    'description' => '-',
                ],
                [
                    'id' => 124,
                    'name' => 'Kunci Inggris 18"',
                    'category' => 'Kunci Inggris',
                    'description' => '-',
                ],
                [
                    'id' => 125,
                    'name' => 'Kunci Inggris 15"',
                    'category' => 'Kunci Inggris',
                    'description' => '-',
                ],
                [
                    'id' => 126,
                    'name' => 'Kunci Inggris 12"',
                    'category' => 'Kunci Inggris',
                    'description' => '-',
                ],
                [
                    'id' => 127,
                    'name' => 'Kunci Inggris 10"',
                    'category' => 'Kunci Inggris',
                    'description' => '-',
                ],
                [
                    'id' => 128,
                    'name' => 'Kunci Inggris 8"',
                    'category' => 'Kunci Inggris',
                    'description' => '-',
                ],
                [
                    'id' => 129,
                    'name' => 'Kunci Inggris 6"',
                    'category' => 'Kunci Inggris',
                    'description' => '-',
                ],
                [
                    'id' => 130,
                    'name' => 'Kunci Inggris 450mm',
                    'category' => 'Kunci Inggris',
                    'description' => '-',
                ],
                [
                    'id' => 131,
                    'name' => 'Kunci Inggris 300mm',
                    'category' => 'Kunci Inggris',
                    'description' => '-',
                ],
                [
                    'id' => 132,
                    'name' => 'Kunci Inggris 350mm',
                    'category' => 'Kunci Inggris',
                    'description' => '-',
                ],
                [
                    'id' => 133,
                    'name' => 'Kunci Inggris 250mm',
                    'category' => 'Kunci Inggris',
                    'description' => '-',
                ],
                [
                    'id' => 134,
                    'name' => 'Kunci Inggris 200mm',
                    'category' => 'Kunci Inggris',
                    'description' => '-',
                ],
                [
                    'id' => 135,
                    'name' => 'Tang Potong',
                    'category' => 'Tang',
                    'description' => '-',
                ],
                [
                    'id' => 136,
                    'name' => 'Tang Kombinasi',
                    'category' => 'Tang',
                    'description' => '-',
                ],
                [
                    'id' => 137,
                    'name' => 'Tang Skun',
                    'category' => 'Tang Skun',
                    'description' => '-',
                ],
                [
                    'id' => 138,
                    'name' => 'Tang Kupas Kabel',
                    'category' => 'Tang',
                    'description' => '-',
                ],
                [
                    'id' => 139,
                    'name' => 'Tang Snap Ring Open',
                    'category' => 'Tang Snap Ring',
                    'description' => '-',
                ],
                [
                    'id' => 140,
                    'name' => 'Tang Snap Ring Close',
                    'category' => 'Tang Snap Ring',
                    'description' => '-',
                ],
                [
                    'id' => 141,
                    'name' => 'Tang Rivet',
                    'category' => 'Tang',
                    'description' => '-',
                ],
                [
                    'id' => 142,
                    'name' => 'Tang Cucut',
                    'category' => 'Tang',
                    'description' => '-',
                ],
                [
                    'id' => 143,
                    'name' => 'Tang Drip',
                    'category' => 'Tang',
                    'description' => '-',
                ],
                [
                    'id' => 144,
                    'name' => 'Tang Pres',
                    'category' => 'Tang Skun',
                    'description' => '-',
                ],
                [
                    'id' => 145,
                    'name' => 'Tang Lockwire',
                    'category' => 'Tang Wire Twister',
                    'description' => '-',
                ],
                [
                    'id' => 146,
                    'name' => 'Tang Burung',
                    'category' => 'Tang',
                    'description' => '-',
                ],
                [
                    'id' => 147,
                    'name' => 'Tang Buaya',
                    'category' => 'Tang',
                    'description' => '-',
                ],
                [
                    'id' => 148,
                    'name' => 'Tang Snap',
                    'category' => 'Tang Snap Ring',
                    'description' => '-',
                ],
                [
                    'id' => 149,
                    'name' => 'Tang Revisible',
                    'category' => 'Tang',
                    'description' => '-',
                ],
                [
                    'id' => 150,
                    'name' => 'Extension 1" x 400 mm',
                    'category' => 'Socket Extension',
                    'description' => '-',
                ],
                [
                    'id' => 151,
                    'name' => 'Extension 1/2"',
                    'category' => 'Socket Extension',
                    'description' => '-',
                ],
                [
                    'id' => 152,
                    'name' => 'Extension 3/4" x 400 mm',
                    'category' => 'Socket Extension',
                    'description' => '-',
                ],
                [
                    'id' => 153,
                    'name' => 'Extension Socket 1/2" x 125 mm',
                    'category' => 'Socket Extension',
                    'description' => '-',
                ],
                [
                    'id' => 154,
                    'name' => 'Extension Socket 3/4" x 100 mm',
                    'category' => 'Socket Extension',
                    'description' => '-',
                ],
                [
                    'id' => 155,
                    'name' => 'Extension Socket 3/4" x 200 mm',
                    'category' => 'Socket Extension',
                    'description' => '-',
                ],
                [
                    'id' => 156,
                    'name' => 'Flexible join 1/2"',
                    'category' => 'Universal Socket Join',
                    'description' => '-',
                ],
                [
                    'id' => 157,
                    'name' => 'L Socket 36',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 158,
                    'name' => 'L Socket 50 - 36',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 159,
                    'name' => 'Socket 1 1/16" - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 160,
                    'name' => 'Socket 1 1/2" - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 161,
                    'name' => 'Socket 1 1/4" - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 162,
                    'name' => 'Socket 1 1/8" - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 163,
                    'name' => 'Socket 1 1/8" - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 164,
                    'name' => 'Socket 1 7/8" - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 165,
                    'name' => 'Socket 1" - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 166,
                    'name' => 'Socket 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 167,
                    'name' => 'Socket 10 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 168,
                    'name' => 'Socket 11 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 169,
                    'name' => 'Socket 12 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 170,
                    'name' => 'Socket 13 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 171,
                    'name' => 'Socket 14 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 172,
                    'name' => 'Socket 15 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 173,
                    'name' => 'Socket 16 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 174,
                    'name' => 'Socket 17 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 175,
                    'name' => 'Socket 18 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 176,
                    'name' => 'Socket 19 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 177,
                    'name' => 'Socket 19 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 178,
                    'name' => 'Socket 20 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 179,
                    'name' => 'Socket 21 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 180,
                    'name' => 'Socket 22 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 181,
                    'name' => 'Socket 22 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 182,
                    'name' => 'Socket 23 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 183,
                    'name' => 'Socket 24 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 184,
                    'name' => 'Socket 24 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 185,
                    'name' => 'Socket 26 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 186,
                    'name' => 'Socket 27 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 187,
                    'name' => 'Socket 28 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 188,
                    'name' => 'Socket 29 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 189,
                    'name' => 'Socket 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 190,
                    'name' => 'Socket 30 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 191,
                    'name' => 'Socket 30 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 192,
                    'name' => 'Socket 32 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 193,
                    'name' => 'Socket 32 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 194,
                    'name' => 'Socket 36 mm - 1"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 195,
                    'name' => 'Socket 36 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 196,
                    'name' => 'Socket 36 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 197,
                    'name' => 'Socket 38 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 198,
                    'name' => 'Socket 40 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 199,
                    'name' => 'Socket 41 mm - 1"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 200,
                    'name' => 'Socket 41 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 201,
                    'name' => 'Socket 44 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 202,
                    'name' => 'Socket 46 mm - 1"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 203,
                    'name' => 'Socket 46 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 204,
                    'name' => 'Socket 50 mm - 1"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 205,
                    'name' => 'Socket 50 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 206,
                    'name' => 'Socket 55 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 207,
                    'name' => 'Socket 60 mm - 1"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 208,
                    'name' => 'Socket 60 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 209,
                    'name' => 'Socket 9 mm',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 210,
                    'name' => 'Stang flexible 1/2" - 380 mm',
                    'category' => 'Kunci Extension',
                    'description' => '-',
                ],
                [
                    'id' => 211,
                    'name' => 'L Socket 27',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 212,
                    'name' => 'L Socket 55',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 213,
                    'name' => 'Socket 58 - 1 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 214,
                    'name' => 'Socket 105 - 1 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 215,
                    'name' => 'Socket 50 - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 216,
                    'name' => 'Socket 58 - 1"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 217,
                    'name' => 'Socket 65 - 1"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 218,
                    'name' => 'Socket 55 - 1"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 219,
                    'name' => 'Socket 27 mm - 3/4"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 220,
                    'name' => 'Socket 25 mm - 1/2"',
                    'category' => 'Socket',
                    'description' => '-',
                ],
                [
                    'id' => 221,
                    'name' => 'Gunting Simplate',
                    'category' => 'Gunting',
                    'description' => '-',
                ],
                [
                    'id' => 222,
                    'name' => 'Gunting Packing',
                    'category' => 'Gunting',
                    'description' => '-',
                ],
                [
                    'id' => 223,
                    'name' => 'Gunting',
                    'category' => 'Gunting',
                    'description' => '-',
                ],
                [
                    'id' => 224,
                    'name' => 'Clamp C',
                    'category' => 'Clamp C',
                    'description' => '-',
                ],
                [
                    'id' => 225,
                    'name' => 'Calmp C Besar',
                    'category' => 'Clamp C',
                    'description' => '-',
                ],
                [
                    'id' => 226,
                    'name' => 'Calmp C kecil',
                    'category' => 'Clamp C',
                    'description' => '-',
                ],
                [
                    'id' => 227,
                    'name' => 'Clampi F',
                    'category' => 'Clamp F',
                    'description' => '-',
                ],
                [
                    'id' => 228,
                    'name' => 'Clamp F 120 x 500',
                    'category' => 'Clamp F',
                    'description' => '-',
                ],
                [
                    'id' => 229,
                    'name' => 'Clamp F 120 x 400',
                    'category' => 'Clamp F',
                    'description' => '-',
                ],
                [
                    'id' => 230,
                    'name' => 'Clamp F 120 x 300',
                    'category' => 'Clamp F',
                    'description' => '-',
                ],
                [
                    'id' => 231,
                    'name' => 'Clamp F 120 x 250',
                    'category' => 'Clamp F',
                    'description' => '-',
                ],
                [
                    'id' => 232,
                    'name' => 'Kunci Pipa 36"',
                    'category' => 'Kunci Pipa',
                    'description' => '-',
                ],
                [
                    'id' => 233,
                    'name' => 'Kunci Pipa 24"',
                    'category' => 'Kunci Pipa',
                    'description' => '-',
                ],
                [
                    'id' => 234,
                    'name' => 'Kunci Pipa 18"',
                    'category' => 'Kunci Pipa',
                    'description' => '-',
                ],
                [
                    'id' => 235,
                    'name' => 'Kunci Pipa 14"',
                    'category' => 'Kunci Pipa',
                    'description' => '-',
                ],
                [
                    'id' => 236,
                    'name' => 'Kunci Pipa 12"',
                    'category' => 'Kunci Pipa',
                    'description' => '-',
                ],
                [
                    'id' => 237,
                    'name' => 'Kunci Pipa 10"',
                    'category' => 'Kunci Pipa',
                    'description' => '-',
                ],
                [
                    'id' => 238,
                    'name' => 'Tomi',
                    'category' => 'Pry Bar',
                    'description' => '-',
                ],
                [
                    'id' => 239,
                    'name' => 'Tomi Panjang',
                    'category' => 'Pry Bar',
                    'description' => '-',
                ],
                [
                    'id' => 240,
                    'name' => 'Tomi Pendek',
                    'category' => 'Pry Bar',
                    'description' => '-',
                ],
                [
                    'id' => 241,
                    'name' => 'Obeng +',
                    'category' => 'Obeng',
                    'description' => '-',
                ],
                [
                    'id' => 242,
                    'name' => 'Obeng -',
                    'category' => 'Obeng',
                    'description' => '-',
                ],
                [
                    'id' => 243,
                    'name' => 'Obeng Ketok',
                    'category' => 'Obeng',
                    'description' => '-',
                ],
                [
                    'id' => 244,
                    'name' => 'Obeng Pendek',
                    'category' => 'Obeng',
                    'description' => '-',
                ],
                [
                    'id' => 245,
                    'name' => 'Obeng L ( Allen )',
                    'category' => 'Obeng',
                    'description' => '-',
                ],
                [
                    'id' => 246,
                    'name' => 'Kikir Kecil',
                    'category' => 'Kikir',
                    'description' => '-',
                ],
                [
                    'id' => 247,
                    'name' => 'Kikir Gepeng',
                    'category' => 'Kikir',
                    'description' => '-',
                ],
                [
                    'id' => 248,
                    'name' => 'Kikir Segitiga',
                    'category' => 'Kikir',
                    'description' => '-',
                ],
                [
                    'id' => 249,
                    'name' => 'Kikir 1/2 Lingkaran',
                    'category' => 'Kikir',
                    'description' => '-',
                ],
                [
                    'id' => 250,
                    'name' => 'Kikir 1/2 Silinder',
                    'category' => 'Kikir',
                    'description' => '-',
                ],
                [
                    'id' => 251,
                    'name' => 'Kikir 1/2 Silinder besar',
                    'category' => 'Kikir',
                    'description' => '-',
                ],
                [
                    'id' => 252,
                    'name' => 'Kikir (tidak ada ukuran)',
                    'category' => 'Kikir',
                    'description' => '-',
                ],
                [
                    'id' => 253,
                    'name' => 'Pahat (tidak ada ukuran)',
                    'category' => 'Pahat',
                    'description' => '-',
                ],
                [
                    'id' => 254,
                    'name' => 'Pahat kecil',
                    'category' => 'Pahat',
                    'description' => '-',
                ],
                [
                    'id' => 255,
                    'name' => 'Pahat besar',
                    'category' => 'Pahat',
                    'description' => '-',
                ],
                [
                    'id' => 256,
                    'name' => 'Pahat Sedang',
                    'category' => 'Pahat',
                    'description' => '-',
                ],
                [
                    'id' => 257,
                    'name' => 'Plong 10',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 258,
                    'name' => 'Plong 13',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 259,
                    'name' => 'Plong 14',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 260,
                    'name' => 'Plong 16',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 261,
                    'name' => 'Plong 17',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 262,
                    'name' => 'Plong 19',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 263,
                    'name' => 'Plong 21',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 264,
                    'name' => 'Plong 22',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 265,
                    'name' => 'Plong 24',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 266,
                    'name' => 'Plong 25',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 267,
                    'name' => 'Plong 32',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 268,
                    'name' => 'Plong 4',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 269,
                    'name' => 'Plong 6',
                    'category' => 'Plong',
                    'description' => '-',
                ],
                [
                    'id' => 270,
                    'name' => 'Kunci Momen CL25N x 10 D - MT 1',
                    'category' => 'Kunci Moment',
                    'description' => '-',
                ],
                [
                    'id' => 271,
                    'name' => 'Kunci Momen 50-250 LB',
                    'category' => 'Kunci Moment',
                    'description' => '-',
                ],
                [
                    'id' => 272,
                    'name' => 'Kunci Momen 150-800 Nm',
                    'category' => 'Kunci Moment',
                    'description' => '-',
                ],
                [
                    'id' => 273,
                    'name' => 'Kunci Momen 100 Nm',
                    'category' => 'Kunci Moment',
                    'description' => '-',
                ],
                [
                    'id' => 274,
                    'name' => 'Kunci Momen 70-350',
                    'category' => 'Kunci Moment',
                    'description' => '-',
                ],
                [
                    'id' => 275,
                    'name' => 'Kunci Momen Besar',
                    'category' => 'Kunci Moment',
                    'description' => '-',
                ],
                [
                    'id' => 276,
                    'name' => 'Kunci Momen Fanblade 50',
                    'category' => 'Kunci Moment',
                    'description' => '-',
                ],
                [
                    'id' => 277,
                    'name' => 'Linggis',
                    'category' => 'Linggis',
                    'description' => '-',
                ],
                [
                    'id' => 278,
                    'name' => 'Tracker 3 kaki (28")',
                    'category' => 'Tracker',
                    'description' => '-',
                ],
                [
                    'id' => 279,
                    'name' => 'Tracker 2 kaki (6")',
                    'category' => 'Tracker',
                    'description' => '-',
                ],
                [
                    'id' => 280,
                    'name' => 'Tracker 10"',
                    'category' => 'Tracker',
                    'description' => '-',
                ],
                [
                    'id' => 281,
                    'name' => 'Mata bor (tidak lengkap)',
                    'category' => 'Mata Bor',
                    'description' => '-',
                ],
                [
                    'id' => 282,
                    'name' => 'Jack pump P 39 Enerpac',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 283,
                    'name' => 'Jack pump P 80 Enerpac',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 284,
                    'name' => 'Jack gepeng Enerpac 5 T',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 285,
                    'name' => 'Jack gepeng Enerpac 10 T',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 286,
                    'name' => 'Jack gepeng Enerpac 20 T',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 287,
                    'name' => 'Jack gepeng Enerpac 30 T',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 288,
                    'name' => 'Jack gepeng Enerpac 48 T',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 289,
                    'name' => 'Jack gepeng Enerpac 50 T',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 290,
                    'name' => 'Jack Botol Enerpac 100 T',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 291,
                    'name' => 'Jack Botol Enerpac 90 T',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 292,
                    'name' => 'Jack Botol Enerpac 36 T',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 293,
                    'name' => 'Jack Botol Enerpac 30 T',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 294,
                    'name' => 'Jack Botol Enerpac 20 T',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 295,
                    'name' => 'Jack Botol Enerpac 4 T',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 296,
                    'name' => 'Jack Botol Enerpac 30 T ( Bulat )',
                    'category' => 'Hydroulic Jack',
                    'description' => '-',
                ],
                [
                    'id' => 297,
                    'name' => 'Gergaji potong kayu',
                    'category' => 'Gergaji',
                    'description' => '-',
                ],
                [
                    'id' => 298,
                    'name' => 'Gergaji potong besi',
                    'category' => 'Gergaji',
                    'description' => '-',
                ],
                [
                    'id' => 299,
                    'name' => 'Setang Gergaji',
                    'category' => 'Gergaji',
                    'description' => '-',
                ],
                [
                    'id' => 300,
                    'name' => 'Palu Besi 1 LB',
                    'category' => 'Palu Besi',
                    'description' => '-',
                ],
                [
                    'id' => 301,
                    'name' => 'Palu Besi 2 LB',
                    'category' => 'Palu Besi',
                    'description' => '-',
                ],
                [
                    'id' => 302,
                    'name' => 'Palu Besi 2,5 LB',
                    'category' => 'Palu Besi',
                    'description' => '-',
                ],
                [
                    'id' => 303,
                    'name' => 'Palu Besi 3 LB',
                    'category' => 'Palu Besi',
                    'description' => '-',
                ],
                [
                    'id' => 304,
                    'name' => 'Palu Besi 4 LB',
                    'category' => 'Palu Besi',
                    'description' => '-',
                ],
                [
                    'id' => 305,
                    'name' => 'Palu Besi 5 LB',
                    'category' => 'Palu Besi',
                    'description' => '-',
                ],
                [
                    'id' => 306,
                    'name' => 'Palu Besi 6 LB',
                    'category' => 'Palu Besi',
                    'description' => '-',
                ],
                [
                    'id' => 307,
                    'name' => 'Palu Besi 8 LB',
                    'category' => 'Palu Besi',
                    'description' => '-',
                ],
                [
                    'id' => 308,
                    'name' => 'Palu Besi 10 LB',
                    'category' => 'Palu Besi',
                    'description' => '-',
                ],
                [
                    'id' => 309,
                    'name' => 'Palu Besi 12 LB',
                    'category' => 'Palu Besi',
                    'description' => '-',
                ],
                [
                    'id' => 310,
                    'name' => 'Palu Besi 20 LB',
                    'category' => 'Palu Besi',
                    'description' => '-',
                ],
                [
                    'id' => 311,
                    'name' => 'Palu Besi (tidak ada size)',
                    'category' => 'Palu Besi',
                    'description' => '-',
                ],
                [
                    'id' => 312,
                    'name' => 'Palu Teflon Besar',
                    'category' => 'Palu Teflon',
                    'description' => '-',
                ],
                [
                    'id' => 313,
                    'name' => 'Palu Teflon Kecil',
                    'category' => 'Palu Teflon',
                    'description' => '-',
                ],
                [
                    'id' => 314,
                    'name' => 'Palu Teflon 3 LB',
                    'category' => 'Palu Teflon',
                    'description' => '-',
                ],
                [
                    'id' => 315,
                    'name' => 'Palu Teflon 2 LB',
                    'category' => 'Palu Teflon',
                    'description' => '-',
                ],
                [
                    'id' => 316,
                    'name' => 'Palu Teflon Sedang',
                    'category' => 'Palu Teflon',
                    'description' => '-',
                ],
                [
                    'id' => 317,
                    'name' => 'Palu Teflon 7-60',
                    'category' => 'Palu Teflon',
                    'description' => '-',
                ],
                [
                    'id' => 318,
                    'name' => 'Palu Teflon 5-40',
                    'category' => 'Palu Teflon',
                    'description' => '-',
                ],
                [
                    'id' => 319,
                    'name' => 'Palu Teflon 3-32',
                    'category' => 'Palu Teflon',
                    'description' => '-',
                ],
                [
                    'id' => 320,
                    'name' => 'Palu Teflon 1 Kg',
                    'category' => 'Palu Teflon',
                    'description' => '-',
                ],
                [
                    'id' => 321,
                    'name' => 'Palu Teflon 2 Kg',
                    'category' => 'Palu Teflon',
                    'description' => '-',
                ],
                [
                    'id' => 322,
                    'name' => 'Palu Teflon (Tidak ada ukuran)',
                    'category' => 'Palu Teflon',
                    'description' => '-',
                ],
                [
                    'id' => 323,
                    'name' => 'Palu Tembaga 1 LB',
                    'category' => 'Palu Tembaga',
                    'description' => '-',
                ],
                [
                    'id' => 324,
                    'name' => 'Palu Tembaga 2 LB',
                    'category' => 'Palu Tembaga',
                    'description' => '-',
                ],
                [
                    'id' => 325,
                    'name' => 'Palu Tembaga 3 LB',
                    'category' => 'Palu Tembaga',
                    'description' => '-',
                ],
                [
                    'id' => 326,
                    'name' => 'Palu Tembaga 4 LB',
                    'category' => 'Palu Tembaga',
                    'description' => '-',
                ],
                [
                    'id' => 327,
                    'name' => 'Palu Tembaga 2kg',
                    'category' => 'Palu Tembaga',
                    'description' => '-',
                ],
                [
                    'id' => 328,
                    'name' => 'Pau Tembaga 2"',
                    'category' => 'Palu Tembaga',
                    'description' => '-',
                ],
                [
                    'id' => 329,
                    'name' => 'Palu Tembaga 3"',
                    'category' => 'Palu Tembaga',
                    'description' => '-',
                ],
                [
                    'id' => 330,
                    'name' => 'Palu Tembaga (Tidak ada ukuran)',
                    'category' => 'Palu Tembaga',
                    'description' => '-',
                ],
                [
                    'id' => 331,
                    'name' => 'Palu Konde sedang',
                    'category' => 'Palu Konde',
                    'description' => '-',
                ],
                [
                    'id' => 332,
                    'name' => 'Palu Konde (Tidak ada ukuran)',
                    'category' => 'Palu Konde',
                    'description' => '-',
                ],
                [
                    'id' => 333,
                    'name' => 'Palu Karet/Rubber',
                    'category' => 'Palu Karet',
                    'description' => '-',
                ],
                [
                    'id' => 334,
                    'name' => 'Bearing Heater',
                    'category' => 'Bearing Heater',
                    'description' => '-',
                ],
                [
                    'id' => 335,
                    'name' => 'Rol Meter 50M',
                    'category' => 'Rol Meter',
                    'description' => '-',
                ],
                [
                    'id' => 336,
                    'name' => 'Rol Meter 5M',
                    'category' => 'Rol Meter',
                    'description' => '-',
                ],
                [
                    'id' => 337,
                    'name' => 'Rol Meter 0-3.5M',
                    'category' => 'Rol Meter',
                    'description' => '-',
                ],
                [
                    'id' => 338,
                    'name' => 'Water pass 60"',
                    'category' => 'Waterpas',
                    'description' => '-',
                ],
                [
                    'id' => 339,
                    'name' => 'Water Pass Laser',
                    'category' => 'Waterpas',
                    'description' => '-',
                ],
                [
                    'id' => 340,
                    'name' => 'Level Gauge Analog',
                    'category' => 'Waterpas',
                    'description' => '-',
                ],
                [
                    'id' => 341,
                    'name' => 'Level Gauge Digital 400mm',
                    'category' => 'Waterpas',
                    'description' => '-',
                ],
                [
                    'id' => 342,
                    'name' => 'Level Gauge Digital 200mm',
                    'category' => 'Waterpas',
                    'description' => '-',
                ],
                [
                    'id' => 343,
                    'name' => 'Precision Level 300mm',
                    'category' => 'Waterpas',
                    'description' => '-',
                ],
                [
                    'id' => 344,
                    'name' => 'Precision Level 200mm',
                    'category' => 'Waterpas',
                    'description' => '-',
                ],
                [
                    'id' => 345,
                    'name' => 'Precision Level 150mm',
                    'category' => 'Waterpas',
                    'description' => '-',
                ],
                [
                    'id' => 346,
                    'name' => 'Mistar 60 cm',
                    'category' => 'Penggaris',
                    'description' => '-',
                ],
                [
                    'id' => 347,
                    'name' => 'Mistar 100 cm',
                    'category' => 'Penggaris',
                    'description' => '-',
                ],
                [
                    'id' => 348,
                    'name' => 'Mistar 30 cm',
                    'category' => 'Penggaris',
                    'description' => '-',
                ],
                [
                    'id' => 349,
                    'name' => 'Mistar 40 cm',
                    'category' => 'Penggaris',
                    'description' => '-',
                ],
                [
                    'id' => 350,
                    'name' => 'Vernier caliper 600mm',
                    'category' => 'Caliper',
                    'description' => '-',
                ],
                [
                    'id' => 351,
                    'name' => 'Vernier caliper 300mm',
                    'category' => 'Caliper',
                    'description' => '-',
                ],
                [
                    'id' => 352,
                    'name' => 'Vernier caliper 200mm',
                    'category' => 'Caliper',
                    'description' => '-',
                ],
                [
                    'id' => 353,
                    'name' => 'Vernier caliper 150mm',
                    'category' => 'Caliper',
                    'description' => '-',
                ],
                [
                    'id' => 354,
                    'name' => 'Outside Micrometer 500-600mm',
                    'category' => 'Outside Micrometer',
                    'description' => '-',
                ],
                [
                    'id' => 355,
                    'name' => 'Outside Micrometer 400-500mm',
                    'category' => 'Outside Micrometer',
                    'description' => '-',
                ],
                [
                    'id' => 356,
                    'name' => 'Outside Micrometer 300-400mm',
                    'category' => 'Outside Micrometer',
                    'description' => '-',
                ],
                [
                    'id' => 357,
                    'name' => 'Outside Micrometer 150-300mm',
                    'category' => 'Outside Micrometer',
                    'description' => '-',
                ],
                [
                    'id' => 358,
                    'name' => 'Outside Micrometer 75-100mm',
                    'category' => 'Outside Micrometer',
                    'description' => '-',
                ],
                [
                    'id' => 359,
                    'name' => 'Outside Micrometer 50-75mm',
                    'category' => 'Outside Micrometer',
                    'description' => '-',
                ],
                [
                    'id' => 360,
                    'name' => 'Outside Micrometer 25-50mm',
                    'category' => 'Outside Micrometer',
                    'description' => '-',
                ],
                [
                    'id' => 361,
                    'name' => 'Outside Micrometer 0-150mm',
                    'category' => 'Outside Micrometer',
                    'description' => '-',
                ],
                [
                    'id' => 362,
                    'name' => 'Outside Micrometer 0-100mm',
                    'category' => 'Outside Micrometer',
                    'description' => '-',
                ],
                [
                    'id' => 363,
                    'name' => 'Outside Micrometer 0-25mm',
                    'category' => 'Outside Micrometer',
                    'description' => '-',
                ],
                [
                    'id' => 364,
                    'name' => 'Inside Micrometer 50-1500mm',
                    'category' => 'Inside Micrometer',
                    'description' => '-',
                ],
                [
                    'id' => 365,
                    'name' => 'Inside Micrometer 50-1100mm',
                    'category' => 'Inside Micrometer',
                    'description' => '-',
                ],
                [
                    'id' => 366,
                    'name' => 'Bore Gauge 50-150mm',
                    'category' => 'Bore Gauge',
                    'description' => '-',
                ],
                [
                    'id' => 367,
                    'name' => 'Bore Gauge 35-60mm',
                    'category' => 'Bore Gauge',
                    'description' => '-',
                ],
                [
                    'id' => 368,
                    'name' => 'Bore Gauge 18-35mm',
                    'category' => 'Bore Gauge',
                    'description' => '-',
                ],
                [
                    'id' => 369,
                    'name' => 'Bore Gauge 10-18mm',
                    'category' => 'Bore Gauge',
                    'description' => '-',
                ],
                [
                    'id' => 370,
                    'name' => 'Bore Gauge 6-10mm',
                    'category' => 'Bore Gauge',
                    'description' => '-',
                ],
                [
                    'id' => 371,
                    'name' => 'Dial Indicator 0-9mm',
                    'category' => 'Dial Indicator',
                    'description' => '-',
                ],
                [
                    'id' => 372,
                    'name' => 'Dial Indicator 0-5mm',
                    'category' => 'Dial Indicator',
                    'description' => '-',
                ],
                [
                    'id' => 373,
                    'name' => 'Dial Indicator 1mm',
                    'category' => 'Dial Indicator',
                    'description' => '-',
                ],
                [
                    'id' => 374,
                    'name' => 'Magnetic Stand',
                    'category' => 'Magnetic stand',
                    'description' => '-',
                ],
                [
                    'id' => 375,
                    'name' => 'Dial Gauge',
                    'category' => 'Dial Indicator',
                    'description' => '-',
                ],
                [
                    'id' => 376,
                    'name' => 'Dial Thickness Gauge Analog',
                    'category' => 'Dial Indicator',
                    'description' => '-',
                ],
                [
                    'id' => 377,
                    'name' => 'Dial Thickness Gauge Digital',
                    'category' => 'Dial Indicator',
                    'description' => '-',
                ],
                [
                    'id' => 378,
                    'name' => 'Fuller Gauge',
                    'category' => 'Fuller',
                    'description' => '-',
                ],
                [
                    'id' => 379,
                    'name' => 'Timbangan Digital',
                    'category' => 'Timbangan',
                    'description' => '-',
                ],
                [
                    'id' => 380,
                    'name' => 'Digital Pressure Gauge',
                    'category' => 'Pressure Gauge',
                    'description' => '-',
                ],
                [
                    'id' => 381,
                    'name' => 'Digital Protector',
                    'category' => 'Misc',
                    'description' => '-',
                ],
                [
                    'id' => 382,
                    'name' => 'Fluke 289',
                    'category' => 'Multimeter',
                    'description' => '-',
                ],
                [
                    'id' => 383,
                    'name' => 'Fluke 179',
                    'category' => 'Multimeter',
                    'description' => '-',
                ],
                [
                    'id' => 384,
                    'name' => 'Fluke 116',
                    'category' => 'Multimeter',
                    'description' => '-',
                ],
                [
                    'id' => 385,
                    'name' => 'Fluke 376',
                    'category' => 'Clamp Meter',
                    'description' => '-',
                ],
                [
                    'id' => 386,
                    'name' => 'Fluke 771',
                    'category' => 'Clamp Meter',
                    'description' => '-',
                ],
                [
                    'id' => 387,
                    'name' => 'Yokogawa CA71',
                    'category' => 'Multifuction Calibrator',
                    'description' => '-',
                ],
                [
                    'id' => 388,
                    'name' => 'Fluke 725',
                    'category' => 'Multifuction Calibrator',
                    'description' => '-',
                ],
                [
                    'id' => 389,
                    'name' => 'Fluke 1630',
                    'category' => 'Clamp Ground meter',
                    'description' => '-',
                ],
                [
                    'id' => 390,
                    'name' => 'Fluke 1630-FC',
                    'category' => 'Clamp Ground meter',
                    'description' => '-',
                ],
                [
                    'id' => 391,
                    'name' => 'Kyoritsu 4105A',
                    'category' => 'Earth Tester',
                    'description' => '-',
                ],
                [
                    'id' => 392,
                    'name' => 'Fluke 319',
                    'category' => 'Clamp Ampere Meter',
                    'description' => '-',
                ],
                [
                    'id' => 393,
                    'name' => 'Gerinda tangan 7 "',
                    'category' => 'Mesin Gerinda',
                    'description' => '-',
                ],
                [
                    'id' => 394,
                    'name' => 'Baby Grinda',
                    'category' => 'Mesin Gerinda',
                    'description' => '-',
                ],
                [
                    'id' => 395,
                    'name' => 'Mata Baby Grinda',
                    'category' => 'Mesin Gerinda',
                    'description' => '-',
                ],
                [
                    'id' => 396,
                    'name' => 'Grinda Bosch',
                    'category' => 'Mesin Gerinda',
                    'description' => '-',
                ],
                [
                    'id' => 397,
                    'name' => 'Grinda Amplas',
                    'category' => 'Mesin Gerinda',
                    'description' => '-',
                ],
                [
                    'id' => 398,
                    'name' => 'Machine Grinder',
                    'category' => 'Mesin Gerinda',
                    'description' => '-',
                ],
                [
                    'id' => 399,
                    'name' => 'Air Grinder',
                    'category' => 'Mesin Gerinda',
                    'description' => '-',
                ],
                [
                    'id' => 400,
                    'name' => 'Cutting Whell 14 "',
                    'category' => 'Mesin Gerinda',
                    'description' => '-',
                ],
                [
                    'id' => 401,
                    'name' => 'Cutting Whell 8 "',
                    'category' => 'Mesin Gerinda',
                    'description' => '-',
                ],
                [
                    'id' => 402,
                    'name' => 'Cutting Whell 6 "',
                    'category' => 'Mesin Gerinda',
                    'description' => '-',
                ],
                [
                    'id' => 403,
                    'name' => 'Bench Grinder 8"',
                    'category' => 'Mesin Gerinda',
                    'description' => '-',
                ],
                [
                    'id' => 404,
                    'name' => 'Bor Baterai',
                    'category' => 'Mesin Bor',
                    'description' => '-',
                ],
                [
                    'id' => 405,
                    'name' => 'Bor Mini',
                    'category' => 'Mesin Bor',
                    'description' => '-',
                ],
                [
                    'id' => 406,
                    'name' => 'Bor Magnet',
                    'category' => 'Mesin Bor',
                    'description' => '-',
                ],
                [
                    'id' => 407,
                    'name' => 'Bor Machine',
                    'category' => 'Mesin Bor',
                    'description' => '-',
                ],
                [
                    'id' => 408,
                    'name' => 'Bor Tangan',
                    'category' => 'Mesin Bor',
                    'description' => '-',
                ],
                [
                    'id' => 409,
                    'name' => 'Impact 3/4',
                    'category' => 'Impact',
                    'description' => '-',
                ],
                [
                    'id' => 410,
                    'name' => 'Impact air',
                    'category' => 'Impact',
                    'description' => '-',
                ],
                [
                    'id' => 411,
                    'name' => 'Impact wrench 3/4',
                    'category' => 'Impact',
                    'description' => '-',
                ],
                [
                    'id' => 412,
                    'name' => 'Impact wrench 1/2',
                    'category' => 'Impact',
                    'description' => '-',
                ],
                [
                    'id' => 413,
                    'name' => 'Lampu Kerja',
                    'category' => 'lampu',
                    'description' => '-',
                ],
                [
                    'id' => 414,
                    'name' => 'Lampu Halogen 50 W',
                    'category' => 'lampu',
                    'description' => '-',
                ],
                [
                    'id' => 415,
                    'name' => 'Lampu LED 200 W',
                    'category' => 'lampu',
                    'description' => '-',
                ],
                [
                    'id' => 416,
                    'name' => 'Lampu Cap Halogen 500 W',
                    'category' => 'lampu',
                    'description' => '-',
                ],
                [
                    'id' => 417,
                    'name' => 'Lampu Kerja Portable',
                    'category' => 'lampu',
                    'description' => '-',
                ],
                [
                    'id' => 418,
                    'name' => 'Lampu LED 100 W',
                    'category' => 'lampu',
                    'description' => '-',
                ],
                [
                    'id' => 419,
                    'name' => 'Selang dan Regulator Gas',
                    'category' => 'Regulator Las',
                    'description' => '-',
                ],
                [
                    'id' => 420,
                    'name' => 'Stang Blander',
                    'category' => 'Stang Blander',
                    'description' => '-',
                ],
                [
                    'id' => 421,
                    'name' => 'Regulator O2',
                    'category' => 'Regulator Las',
                    'description' => '-',
                ],
                [
                    'id' => 422,
                    'name' => 'Regulator Acyteline',
                    'category' => 'Regulator Las',
                    'description' => '-',
                ],
                [
                    'id' => 423,
                    'name' => 'Kabel Power Roll 50 m',
                    'category' => 'Kabel Roll',
                    'description' => '-',
                ],
                [
                    'id' => 424,
                    'name' => 'Kabel Power Roll 25 m',
                    'category' => 'Kabel Roll',
                    'description' => '-',
                ],
                [
                    'id' => 425,
                    'name' => 'Kabel NYM 3 x 25 mm',
                    'category' => 'Misc',
                    'description' => '-',
                ],
                [
                    'id' => 426,
                    'name' => 'Kabel Power Roll (tidak ada ukuran)',
                    'category' => 'Kabel Roll',
                    'description' => '-',
                ],
                [
                    'id' => 427,
                    'name' => 'Gun Angin',
                    'category' => 'Air Spray Gun',
                    'description' => '-',
                ],
                [
                    'id' => 428,
                    'name' => 'Selang Angin',
                    'category' => 'Selang Udara',
                    'description' => '-',
                ],
                [
                    'id' => 429,
                    'name' => 'Blower 8"',
                    'category' => 'Blower',
                    'description' => '-',
                ],
                [
                    'id' => 430,
                    'name' => 'Blower Portable 14"',
                    'category' => 'Blower',
                    'description' => '-',
                ],
                [
                    'id' => 431,
                    'name' => 'Sling kain 1 ton - 1 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 432,
                    'name' => 'Sling kain 1 ton - 2 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 433,
                    'name' => 'Sling kain 1 ton - 3 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 434,
                    'name' => 'Sling kain 2 ton - 2 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 435,
                    'name' => 'Sling kain 2 ton - 3 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 436,
                    'name' => 'Sling kain 3 ton - 2 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 437,
                    'name' => 'Sling kain 5 ton - 5 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 438,
                    'name' => 'Sling kain 2 ton',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 439,
                    'name' => 'Sling kain 3 ton',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 440,
                    'name' => 'Sling kain 5 ton - 3 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 441,
                    'name' => 'Sling kain 2 ton - 4 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 442,
                    'name' => 'Sling kain 2 ton - 5 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 443,
                    'name' => 'Sling kain 5 ton - 10 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 444,
                    'name' => 'Sling kain 3 ton - 3 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 445,
                    'name' => 'Sling kain 3 ton - 5 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 446,
                    'name' => 'Sling kain 3 ton - 4 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 447,
                    'name' => 'Sling kain 3 ton - 6 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 448,
                    'name' => 'Sling kain 5 ton - 4 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 449,
                    'name' => 'Sling kain 5 ton - 6 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 450,
                    'name' => 'Sling kain 6 ton - 6 meter',
                    'category' => 'Webbing Sling',
                    'description' => '-',
                ],
                [
                    'id' => 451,
                    'name' => 'CHAIN BLOCK 0,5 T',
                    'category' => 'Chain Block',
                    'description' => '-',
                ],
                [
                    'id' => 452,
                    'name' => 'CHAIN BLOCK 1,5 T',
                    'category' => 'Chain Block',
                    'description' => '-',
                ],
                [
                    'id' => 453,
                    'name' => 'CHAIN BLOCK 2 T',
                    'category' => 'Chain Block',
                    'description' => '-',
                ],
                [
                    'id' => 454,
                    'name' => 'CHAIN BLOCK 3 T',
                    'category' => 'Chain Block',
                    'description' => '-',
                ],
                [
                    'id' => 455,
                    'name' => 'CHAIN BLOCK 5 T',
                    'category' => 'Chain Block',
                    'description' => '-',
                ],
                [
                    'id' => 456,
                    'name' => 'CHAIN BLOCK 10 T',
                    'category' => 'Chain Block',
                    'description' => '-',
                ],
                [
                    'id' => 457,
                    'name' => 'LEVER BLOCK 1,5 T',
                    'category' => 'Lever Block',
                    'description' => '-',
                ],
                [
                    'id' => 458,
                    'name' => 'LEVER BLOCK 1,6 T',
                    'category' => 'Lever Block',
                    'description' => '-',
                ],
                [
                    'id' => 459,
                    'name' => 'LEVER BLOCK 3,2 T',
                    'category' => 'Lever Block',
                    'description' => '-',
                ],
                [
                    'id' => 460,
                    'name' => 'LEVER BLOCK 6,3 T',
                    'category' => 'Lever Block',
                    'description' => '-',
                ],
                [
                    'id' => 461,
                    'name' => 'CHAIN BLOCK 3/4 T',
                    'category' => 'Chain Block',
                    'description' => '-',
                ],
                [
                    'id' => 462,
                    'name' => 'LEVER BLOCK 0,8 T',
                    'category' => 'Lever Block',
                    'description' => '-',
                ],
                [
                    'id' => 463,
                    'name' => 'Eye Bolt M10',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 464,
                    'name' => 'Eye Bolt M12',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 465,
                    'name' => 'Eye Bolt M16',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 466,
                    'name' => 'Eye Bolt M20',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 467,
                    'name' => 'Eye Bolt M24',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 468,
                    'name' => 'Eye Bolt M30',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 469,
                    'name' => 'Eye Bolt M36',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 470,
                    'name' => 'Eye Bolt M8',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 471,
                    'name' => 'Eye Bolt M14',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 472,
                    'name' => 'Eye Bolt M32',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 473,
                    'name' => 'Eye Bolt M42',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 474,
                    'name' => 'Eye Bolt M48',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 475,
                    'name' => 'Eye Bolt 5/8',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 476,
                    'name' => 'Eye Bolt 3/8',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 477,
                    'name' => 'Eye Bolt 4/5',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 478,
                    'name' => 'Eye Bolt M18',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 479,
                    'name' => 'Eye Bolt ( panjang ) M 8',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 480,
                    'name' => 'Eye Bolt ( panjang ) M18',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 481,
                    'name' => 'Eye Bolt ( panjang ) M 3/4',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 482,
                    'name' => 'Eye Bolt ( panjang ) M 3/8',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 483,
                    'name' => 'Eye Bolt ( panjang ) M 1/2',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 484,
                    'name' => 'Eye Bolt ( panjang ) M1/4',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 485,
                    'name' => 'Eye Bolt ( drat panjang ) M10',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 486,
                    'name' => 'Eye Bolt ( drat panjang ) M1/2',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 487,
                    'name' => 'Eye Bolt ( drat panjang ) M5/8',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 488,
                    'name' => 'Eye Bolt ( drat panjang ) M3/4',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 489,
                    'name' => 'Eye Bolt ( drat panjang ) M18',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 490,
                    'name' => 'Eye Bolt ( drat panjang ) M3/8',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 491,
                    'name' => 'Eye Bolt 7 T',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 492,
                    'name' => 'Eye Bolt  2,8 T',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 493,
                    'name' => 'Eye Bolt  2.3 T',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 494,
                    'name' => 'Eye Bolt 3,6 T',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 495,
                    'name' => 'Eye Bolt 6,95 T',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 496,
                    'name' => 'Eye Bolt 1,8 T',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 497,
                    'name' => 'Eye Bolt 4,5 T',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 498,
                    'name' => 'Special Eye Bolt  M 56',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 499,
                    'name' => 'Eye Bolt soul 1,50 T',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 500,
                    'name' => 'Eye Bolt soul 6,95 T',
                    'category' => 'Eye Bolt',
                    'description' => '-',
                ],
                [
                    'id' => 501,
                    'name' => 'SHACKLE 10.7 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 502,
                    'name' => 'SHACKLE 3/4 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 503,
                    'name' => 'SHACKLE 4 3/4 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 504,
                    'name' => 'SHACKLE 3 1/4 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 505,
                    'name' => 'SHACKLE 2 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 506,
                    'name' => 'SHACKLE 1 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 507,
                    'name' => 'SHACKLE 1/2 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 508,
                    'name' => 'SHACKLE 17 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 509,
                    'name' => 'SHACKLE 12 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 510,
                    'name' => 'SHACKLE 4 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 511,
                    'name' => 'SHACKLE 3/4 "',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 512,
                    'name' => 'SHACKLE 5/8 "',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 513,
                    'name' => 'SHACKLE 3/8 "',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 514,
                    'name' => 'SHACKLE 1/2 "',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 515,
                    'name' => 'SHACKLE 1,2 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 516,
                    'name' => 'SHACKLE 8 1/2 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 517,
                    'name' => 'SHACKLE 9 1/2 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 518,
                    'name' => 'SHACKLE 25 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 519,
                    'name' => 'SHACKLE 8 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 520,
                    'name' => 'SHACKLE 4,9TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 521,
                    'name' => 'SHACKLE 2,1 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 522,
                    'name' => 'SHACKLE 1,5 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 523,
                    'name' => 'SHACKLE 3,5 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 524,
                    'name' => 'SHACKLE 35 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 525,
                    'name' => 'SHACKLE 26 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 526,
                    'name' => 'SHACKLE 12 1/2 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
                [
                    'id' => 527,
                    'name' => 'SHACKLE 6 1/2 TON',
                    'category' => 'Shackle',
                    'description' => '-',
                ],
            ],
            'servers' => [
                [
                    'id' => 1,
                    'name' => 'Server Monitoring',
                    'ip_address' => '10.10.10.10',
                    'location' => 'Data Center 1',
                    'status' => 'Active',
                ],
                [
                    'id' => 2,
                    'name' => 'Server Apps',
                    'ip_address' => '10.10.10.20',
                    'location' => 'Data Center 2',
                    'status' => 'Standby',
                ],
            ],
            'damage_logs' => [
                [
                    'id' => 1,
                    'tool_kode' => 'TL-003',
                    'tool_nama' => 'Vibration Analyzer',
                    'serial' => 'VA-11-002',
                    'area' => 'III.1',
                    'reported_by' => 'Dewi Larasati',
                    'reported_at' => '2026-01-12 09:10',
                    'status' => 'Open',
                    'notes' => 'Sensor getaran tidak stabil.',
                ],
                [
                    'id' => 2,
                    'tool_kode' => 'TL-005',
                    'tool_nama' => 'Ultrasonic Leak Detector',
                    'serial' => 'ULD-021',
                    'area' => 'III.2',
                    'reported_by' => 'Rian Wicaksono',
                    'reported_at' => '2026-01-11 14:25',
                    'status' => 'Investigasi',
                    'notes' => 'Hasil pembacaan tidak konsisten.',
                ],
            ],
            'tool_addition_logs' => [
                [
                    'id' => 1,
                    'tool_kode' => 'TL-011',
                    'tool_nama' => 'Laser Alignment Kit',
                    'serial' => 'LAK-010',
                    'area' => 'I.2',
                    'added_by' => 'Andi Pratama',
                    'added_at' => '2026-01-09 10:30',
                    'notes' => 'Pengadaan Q1 2026.',
                ],
                [
                    'id' => 2,
                    'tool_kode' => 'TL-012',
                    'tool_nama' => 'Hydraulic Jack 20T',
                    'serial' => 'HJ-20T-002',
                    'area' => 'II.2',
                    'added_by' => 'Rina Mahendra',
                    'added_at' => '2026-01-11 15:05',
                    'notes' => 'Penambahan unit cadangan.',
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
                ['category' => 'Admin', 'menu' => 'Ubah role pengguna', 'permission' => 'admin.ubah_role_pengguna'],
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
                    'admin.ubah_role_pengguna',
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
        $tools = self::data()['tools'];
        $toolTypes = self::getToolTypesFromSession();
        $areas = self::getAreas();

        if (count($toolTypes) === 0) {
            return $tools;
        }

        $seedPerArea = 50;
        $statuses = ['Available', 'Borrowed', 'Maintenance'];
        $typeCount = count($toolTypes);
        $nextId = count($tools) + 1;

        foreach ($areas as $areaIndex => $area) {
            for ($i = 0; $i < $seedPerArea; $i++) {
                $type = $toolTypes[($areaIndex * $seedPerArea + $i) % $typeCount];
                $tools[] = [
                    'id' => $nextId,
                    'kode' => sprintf('TL-%03d', $nextId),
                    'nama' => $type['name'],
                    'area_owner' => $area['code'],
                    'serial' => sprintf('SN-%s-%03d', str_replace('.', '', $area['code']), $nextId),
                    'status' => $statuses[($areaIndex + $i) % count($statuses)],
                ];
                $nextId++;
            }
        }

        return $tools;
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
        $users = self::getUsersFromSession();
        $roleKey = session('role', 'admin');
        $roleLabel = self::getRoleLabel($roleKey);
        $demoArea = session('demo_area');

        if ($demoArea) {
            return [
                'id' => 0,
                'name' => $roleLabel . ' Demo',
                'area' => $demoArea,
                'role_key' => $roleKey,
                'role' => $roleLabel,
            ];
        }

        foreach ($users as $user) {
            if ($user['role_key'] === $roleKey) {
                return $user;
            }
        }

        return $users[0] ?? self::getUsers()[0];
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

    public static function initialServers(): array
    {
        return self::data()['servers'];
    }

    public static function getServersFromSession(): array
    {
        $servers = session('itool_servers');
        if (!$servers || !is_array($servers)) {
            $servers = self::initialServers();
            session(['itool_servers' => $servers]);
        }

        return $servers;
    }

    public static function saveServersToSession(array $servers): void
    {
        session(['itool_servers' => $servers]);
    }

    public static function initialDamageLogs(): array
    {
        return self::data()['damage_logs'];
    }

    public static function getDamageLogsFromSession(): array
    {
        $logs = session('itool_damage_logs');
        if (!$logs || !is_array($logs)) {
            $logs = self::initialDamageLogs();
            session(['itool_damage_logs' => $logs]);
        }

        return $logs;
    }

    public static function saveDamageLogsToSession(array $logs): void
    {
        session(['itool_damage_logs' => $logs]);
    }

    public static function initialToolAdditionLogs(): array
    {
        return self::data()['tool_addition_logs'];
    }

    public static function getToolAdditionLogsFromSession(): array
    {
        $logs = session('itool_tool_addition_logs');
        if (!$logs || !is_array($logs)) {
            $logs = self::initialToolAdditionLogs();
            session(['itool_tool_addition_logs' => $logs]);
        }

        return $logs;
    }

    public static function saveToolAdditionLogsToSession(array $logs): void
    {
        session(['itool_tool_addition_logs' => $logs]);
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
            [
                'id' => 4,
                'request_no' => 'REQ-OH-0004',
                'area' => 'I.2',
                'project_leader' => 'Project Leader D',
                'site' => 'Site 4',
                'purpose' => 'Inspeksi rotor dan alignment',
                'status' => 'SUBMITTED',
                'items' => [
                    [
                        'tool_id' => 14,
                        'tool_kode' => 'TL-014',
                        'tool_nama' => 'Dial Indicator',
                        'serial' => 'DI-009-001',
                    ],
                ],
                'logsheet' => null,
                'surat_jalan' => null,
                'audit' => [
                    [
                        'time' => '2026-01-11 08:00',
                        'actor_role' => 'User',
                        'actor_name' => 'User Area I.2',
                        'from' => '-',
                        'to' => 'DRAFT',
                        'notes' => 'Draft dibuat',
                    ],
                    [
                        'time' => '2026-01-11 08:10',
                        'actor_role' => 'User',
                        'actor_name' => 'User Area I.2',
                        'from' => 'DRAFT',
                        'to' => 'SUBMITTED',
                        'notes' => 'Pengajuan dikirim',
                    ],
                ],
            ],
            [
                'id' => 5,
                'request_no' => 'REQ-OH-0005',
                'area' => 'II.3',
                'project_leader' => 'Project Leader E',
                'site' => 'Site 5',
                'purpose' => 'Overhaul valve dan inspeksi',
                'status' => 'MOBILIZED',
                'items' => [
                    [
                        'tool_id' => 5,
                        'tool_kode' => 'TL-005',
                        'tool_nama' => 'Ultrasonic Leak Detector',
                        'serial' => 'ULD-021',
                    ],
                    [
                        'tool_id' => 9,
                        'tool_kode' => 'TL-009',
                        'tool_nama' => 'Flow Meter Clamp',
                        'serial' => 'FMC-220-007',
                    ],
                ],
                'logsheet' => [
                    'tanggal' => '2026-01-11',
                    'pengirim' => 'Bima Santoso',
                    'penerima' => 'User Area II.3',
                    'catatan' => 'Tool dikirim sesuai list',
                ],
                'surat_jalan' => [
                    'nomor' => 'SJ-2026-005',
                    'tanggal' => '2026-01-11',
                    'tujuan' => 'Toolbox Unit II.3',
                ],
                'audit' => [
                    [
                        'time' => '2026-01-11 07:45',
                        'actor_role' => 'User',
                        'actor_name' => 'User Area II.3',
                        'from' => '-',
                        'to' => 'DRAFT',
                        'notes' => 'Draft dibuat',
                    ],
                    [
                        'time' => '2026-01-11 08:05',
                        'actor_role' => 'User',
                        'actor_name' => 'User Area II.3',
                        'from' => 'DRAFT',
                        'to' => 'SUBMITTED',
                        'notes' => 'Pengajuan dikirim',
                    ],
                    [
                        'time' => '2026-01-11 08:40',
                        'actor_role' => 'SP Tool',
                        'actor_name' => 'Bima Santoso',
                        'from' => 'SUBMITTED',
                        'to' => 'APPROVED',
                        'notes' => 'Disetujui SP Tool',
                    ],
                    [
                        'time' => '2026-01-11 09:10',
                        'actor_role' => 'Pic Tool',
                        'actor_name' => 'Dewi Larasati',
                        'from' => 'APPROVED',
                        'to' => 'AVAIL_CHECK',
                        'notes' => 'Cek ketersediaan',
                    ],
                    [
                        'time' => '2026-01-11 09:25',
                        'actor_role' => 'Pic Tool',
                        'actor_name' => 'Dewi Larasati',
                        'from' => 'AVAIL_CHECK',
                        'to' => 'PREPARING',
                        'notes' => 'Tool tersedia, mulai penyiapan',
                    ],
                    [
                        'time' => '2026-01-11 10:05',
                        'actor_role' => 'MGR Tool',
                        'actor_name' => 'Rian Wicaksono',
                        'from' => 'PREPARING',
                        'to' => 'READY_TO_SEND',
                        'notes' => 'Logsheet diisi dan siap dikirim',
                    ],
                    [
                        'time' => '2026-01-11 11:00',
                        'actor_role' => 'MGR Tool',
                        'actor_name' => 'Rian Wicaksono',
                        'from' => 'READY_TO_SEND',
                        'to' => 'MOBILIZED',
                        'notes' => 'Mobilisasi ke toolbox/site',
                    ],
                ],
            ],
            [
                'id' => 6,
                'request_no' => 'REQ-OH-0006',
                'area' => 'III.2',
                'project_leader' => 'Project Leader F',
                'site' => 'Site 6',
                'purpose' => 'Overhaul bearing dan balancing',
                'status' => 'COMPLETED',
                'items' => [
                    [
                        'tool_id' => 6,
                        'tool_kode' => 'TL-006',
                        'tool_nama' => 'Insulation Tester',
                        'serial' => 'IT-500-012',
                    ],
                    [
                        'tool_id' => 8,
                        'tool_kode' => 'TL-008',
                        'tool_nama' => 'Digital Caliper',
                        'serial' => 'DC-150-003',
                    ],
                ],
                'logsheet' => [
                    'tanggal' => '2026-01-12',
                    'pengirim' => 'Bima Santoso',
                    'penerima' => 'User Area III.2',
                    'catatan' => 'Tool dikembalikan lengkap',
                ],
                'surat_jalan' => [
                    'nomor' => 'SJ-2026-006',
                    'tanggal' => '2026-01-12',
                    'tujuan' => 'Toolbox Unit III.2',
                ],
                'audit' => [
                    [
                        'time' => '2026-01-12 07:40',
                        'actor_role' => 'User',
                        'actor_name' => 'User Area III.2',
                        'from' => '-',
                        'to' => 'DRAFT',
                        'notes' => 'Draft dibuat',
                    ],
                    [
                        'time' => '2026-01-12 07:55',
                        'actor_role' => 'User',
                        'actor_name' => 'User Area III.2',
                        'from' => 'DRAFT',
                        'to' => 'SUBMITTED',
                        'notes' => 'Pengajuan dikirim',
                    ],
                    [
                        'time' => '2026-01-12 08:20',
                        'actor_role' => 'SP Tool',
                        'actor_name' => 'Bima Santoso',
                        'from' => 'SUBMITTED',
                        'to' => 'APPROVED',
                        'notes' => 'Disetujui SP Tool',
                    ],
                    [
                        'time' => '2026-01-12 08:45',
                        'actor_role' => 'Pic Tool',
                        'actor_name' => 'Dewi Larasati',
                        'from' => 'APPROVED',
                        'to' => 'AVAIL_CHECK',
                        'notes' => 'Cek ketersediaan',
                    ],
                    [
                        'time' => '2026-01-12 09:05',
                        'actor_role' => 'Pic Tool',
                        'actor_name' => 'Dewi Larasati',
                        'from' => 'AVAIL_CHECK',
                        'to' => 'PREPARING',
                        'notes' => 'Tool tersedia, mulai penyiapan',
                    ],
                    [
                        'time' => '2026-01-12 09:40',
                        'actor_role' => 'MGR Tool',
                        'actor_name' => 'Rian Wicaksono',
                        'from' => 'PREPARING',
                        'to' => 'READY_TO_SEND',
                        'notes' => 'Logsheet diisi dan siap dikirim',
                    ],
                    [
                        'time' => '2026-01-12 10:20',
                        'actor_role' => 'MGR Tool',
                        'actor_name' => 'Rian Wicaksono',
                        'from' => 'READY_TO_SEND',
                        'to' => 'MOBILIZED',
                        'notes' => 'Mobilisasi ke toolbox/site',
                    ],
                    [
                        'time' => '2026-01-12 16:10',
                        'actor_role' => 'Pic Tool',
                        'actor_name' => 'Dewi Larasati',
                        'from' => 'MOBILIZED',
                        'to' => 'COMPLETED',
                        'notes' => 'Tool dikembalikan',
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


