<?php

namespace App\Http\Controllers;

use App\Services\FakeData;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function dashboard()
    {
        $currentUser = FakeData::getCurrentUser();
        $currentRoleKey = session('role', 'admin');

        $latestRequests = FakeData::getLatestRequests(5);
        if ($currentRoleKey === 'user') {
            $currentArea = $currentUser['area'];
            $latestRequests = FakeData::filterRequestsByArea($latestRequests, $currentArea);
        }

        return view('pages.dashboard', [
            'summary' => FakeData::getDashboardSummary(),
            'latestRequests' => $latestRequests,
            'currentUser' => $currentUser,
            'currentRoleLabel' => FakeData::getRoleLabel($currentRoleKey),
        ]);
    }

    public function menu(Request $request)
    {
        $tab = $request->query('tab');
        $canInbox = FakeData::can('menu.inbox');
        $canPengembalian = FakeData::can('menu.pengembalian');
        $canReturn = FakeData::can('loan.return');
        $inboxItems = [];
        $returnItems = [];

        if ($tab === 'inbox' && $canInbox) {
            $requests = FakeData::getRequestsFromSession();

            if (session('role') === 'user') {
                $currentArea = FakeData::getCurrentUser()['area'] ?? null;
                $requests = FakeData::filterRequestsByArea($requests, $currentArea);
            }

            foreach ($requests as $requestItem) {
                $auditTrail = $requestItem['audit'] ?? [];
                $lastAudit = is_array($auditTrail) && !empty($auditTrail) ? end($auditTrail) : null;
                $lastUpdate = $lastAudit['time'] ?? '-';

                $inboxItems[] = [
                    'id' => $requestItem['id'],
                    'request_no' => $requestItem['request_no'] ?? '-',
                    'area' => $requestItem['area'] ?? ($requestItem['peminjam_area'] ?? '-'),
                    'purpose' => $requestItem['purpose'] ?? '-',
                    'status' => $requestItem['status'] ?? 'UNKNOWN',
                    'last_update' => $lastUpdate,
                    'last_update_sort' => $lastUpdate === '-' ? '' : $lastUpdate,
                    'tool_count' => isset($requestItem['items']) && is_array($requestItem['items']) ? count($requestItem['items']) : 0,
                ];
            }

            usort($inboxItems, function (array $a, array $b) {
                return strcmp($b['last_update_sort'], $a['last_update_sort']);
            });
        }

        if ($tab === 'pengembalian' && $canPengembalian) {
            $requests = FakeData::getRequestsFromSession();

            if (session('role') === 'user') {
                $currentArea = FakeData::getCurrentUser()['area'] ?? null;
                $requests = FakeData::filterRequestsByArea($requests, $currentArea);
            }

            foreach ($requests as $requestItem) {
                $status = $requestItem['status'] ?? 'UNKNOWN';
                if ($status !== 'MOBILIZED') {
                    continue;
                }

                $auditTrail = $requestItem['audit'] ?? [];
                $lastAudit = is_array($auditTrail) && !empty($auditTrail) ? end($auditTrail) : null;
                $lastUpdate = $lastAudit['time'] ?? '-';

                $returnItems[] = [
                    'id' => $requestItem['id'],
                    'request_no' => $requestItem['request_no'] ?? '-',
                    'area' => $requestItem['area'] ?? ($requestItem['peminjam_area'] ?? '-'),
                    'purpose' => $requestItem['purpose'] ?? '-',
                    'status' => $status,
                    'last_update' => $lastUpdate,
                    'last_update_sort' => $lastUpdate === '-' ? '' : $lastUpdate,
                    'tool_count' => isset($requestItem['items']) && is_array($requestItem['items']) ? count($requestItem['items']) : 0,
                ];
            }

            usort($returnItems, function (array $a, array $b) {
                return strcmp($b['last_update_sort'], $a['last_update_sort']);
            });
        }

        return view('pages.menu', [
            'tiles' => FakeData::getMenuTiles(),
            'tab' => $tab,
            'canInbox' => $canInbox,
            'inboxItems' => $inboxItems,
            'canPengembalian' => $canPengembalian,
            'canReturn' => $canReturn,
            'returnItems' => $returnItems,
        ]);
    }

    public function admin(Request $request)
    {
        $selectedArea = $request->query('area');
        $tab = $request->query('tab', 'tools');
        $users = FakeData::getUsersFromSession();
        $toolTypes = FakeData::getToolTypesFromSession();
        $servers = FakeData::getServersFromSession();

        return view('pages.admin', [
            'areas' => FakeData::getAreas(),
            'selectedArea' => $selectedArea,
            'tools' => FakeData::getToolsByArea($selectedArea),
            'selectedAreaName' => FakeData::getAreaName($selectedArea),
            'tab' => $tab,
            'users' => $users,
            'toolTypes' => $toolTypes,
            'servers' => $servers,
            'roles' => FakeData::roles(),
            'canAddUser' => FakeData::can('admin.tambah_pengguna'),
            'canChangeUserRole' => FakeData::can('admin.ubah_role_pengguna'),
            'canAddToolType' => FakeData::can('admin.tambah_jenis_tool'),
            'canAddServer' => FakeData::can('admin.tambah_server'),
        ]);
    }

    public function storeUser(Request $request)
    {
        if (!FakeData::can('admin.tambah_pengguna')) {
            return back()->with('error', 'Access denied');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'area' => ['required', 'string', 'max:10'],
            'role_key' => ['required', 'string', 'max:30'],
        ]);

        $users = FakeData::getUsersFromSession();
        $nextId = 1;
        foreach ($users as $user) {
            $nextId = max($nextId, (int) ($user['id'] ?? 0) + 1);
        }

        $users[] = [
            'id' => $nextId,
            'name' => $validated['name'],
            'area' => $validated['area'],
            'role_key' => $validated['role_key'],
            'role' => FakeData::getRoleLabel($validated['role_key']),
        ];

        FakeData::saveUsersToSession($users);

        return redirect()
            ->route('admin', ['tab' => 'pengguna'])
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function updateUserRole(Request $request, int $id)
    {
        if (!FakeData::can('admin.ubah_role_pengguna')) {
            return back()->with('error', 'Access denied');
        }

        $allowedRoles = array_column(FakeData::roles(), 'key');

        $validated = $request->validate([
            'role_key' => ['required', 'string', 'max:30', Rule::in($allowedRoles)],
        ]);

        $users = FakeData::getUsersFromSession();
        $updated = false;

        foreach ($users as $index => $user) {
            if ((int) ($user['id'] ?? 0) === $id) {
                $users[$index]['role_key'] = $validated['role_key'];
                $users[$index]['role'] = FakeData::getRoleLabel($validated['role_key']);
                $updated = true;
                break;
            }
        }

        if (!$updated) {
            return back()->with('error', 'Pengguna tidak ditemukan.');
        }

        FakeData::saveUsersToSession($users);

        return redirect()
            ->route('admin', ['tab' => 'pengguna'])
            ->with('success', 'Role pengguna berhasil diperbarui.');
    }

    public function storeToolType(Request $request)
    {
        if (!FakeData::can('admin.tambah_jenis_tool')) {
            return back()->with('error', 'Access denied');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $types = FakeData::getToolTypesFromSession();
        $nextId = 1;
        foreach ($types as $type) {
            $nextId = max($nextId, (int) ($type['id'] ?? 0) + 1);
        }

        $types[] = [
            'id' => $nextId,
            'name' => $validated['name'],
            'category' => $validated['category'] ?? '-',
            'description' => $validated['description'] ?? '-',
        ];

        FakeData::saveToolTypesToSession($types);

        return redirect()
            ->route('admin', ['tab' => 'jenis'])
            ->with('success', 'Jenis tool berhasil ditambahkan.');
    }

    public function storeServer(Request $request)
    {
        if (!FakeData::can('admin.tambah_server')) {
            return back()->with('error', 'Access denied');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'ip_address' => ['nullable', 'string', 'max:45'],
            'location' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'string', 'max:40'],
        ]);

        $servers = FakeData::getServersFromSession();
        $nextId = 1;
        foreach ($servers as $server) {
            $nextId = max($nextId, (int) ($server['id'] ?? 0) + 1);
        }

        $servers[] = [
            'id' => $nextId,
            'name' => $validated['name'],
            'ip_address' => $validated['ip_address'] ?? '-',
            'location' => $validated['location'] ?? '-',
            'status' => $validated['status'] ?? 'Active',
        ];

        FakeData::saveServersToSession($servers);

        return redirect()
            ->route('admin', ['tab' => 'server'])
            ->with('success', 'Server berhasil ditambahkan.');
    }

    public function report(Request $request)
    {
        $tab = $request->query('tab', 'summary');
        $selectedArea = $request->query('area');
        $canHistori = FakeData::can('menu.histori_peminjaman');
        $canDaftarTool = FakeData::can('report.daftar_tool');
        $canLogPeminjaman = FakeData::can('report.log_peminjaman');
        $canDaftarDipinjam = FakeData::can('report.daftar_tool_dipinjam');
        $canLogKerusakan = FakeData::can('report.log_kerusakan');
        $canLogPenambahan = FakeData::can('report.log_penambahan');
        $historyItems = [];
        $daftarTools = [];
        $logItems = [];
        $borrowedItems = [];
        $damageLogs = [];
        $additionLogs = [];

        if ($tab === 'histori' && $canHistori) {
            $requests = FakeData::getRequestsFromSession();

            if (session('role') === 'user') {
                $currentArea = FakeData::getCurrentUser()['area'] ?? null;
                $requests = FakeData::filterRequestsByArea($requests, $currentArea);
            }

            foreach ($requests as $requestItem) {
                $auditTrail = $requestItem['audit'] ?? [];
                $lastAudit = is_array($auditTrail) && !empty($auditTrail) ? end($auditTrail) : null;
                $lastUpdate = $lastAudit['time'] ?? '-';

                $historyItems[] = [
                    'id' => $requestItem['id'],
                    'request_no' => $requestItem['request_no'] ?? '-',
                    'area' => $requestItem['area'] ?? ($requestItem['peminjam_area'] ?? '-'),
                    'purpose' => $requestItem['purpose'] ?? '-',
                    'status' => $requestItem['status'] ?? 'UNKNOWN',
                    'last_update' => $lastUpdate,
                    'last_update_sort' => $lastUpdate === '-' ? '' : $lastUpdate,
                    'tool_count' => isset($requestItem['items']) && is_array($requestItem['items']) ? count($requestItem['items']) : 0,
                ];
            }

            usort($historyItems, function (array $a, array $b) {
                return strcmp($b['last_update_sort'], $a['last_update_sort']);
            });
        }

        if ($tab === 'daftar-tool' && $canDaftarTool) {
            $daftarTools = FakeData::getToolsByArea($selectedArea);
        }

        if ($tab === 'log-peminjaman' && $canLogPeminjaman) {
            $requests = FakeData::getRequestsFromSession();

            if (session('role') === 'user') {
                $currentArea = FakeData::getCurrentUser()['area'] ?? null;
                $requests = FakeData::filterRequestsByArea($requests, $currentArea);
            }

            foreach ($requests as $requestItem) {
                $auditTrail = $requestItem['audit'] ?? [];
                $lastAudit = is_array($auditTrail) && !empty($auditTrail) ? end($auditTrail) : null;
                $lastUpdate = $lastAudit['time'] ?? '-';

                $logItems[] = [
                    'id' => $requestItem['id'],
                    'request_no' => $requestItem['request_no'] ?? '-',
                    'area' => $requestItem['area'] ?? ($requestItem['peminjam_area'] ?? '-'),
                    'purpose' => $requestItem['purpose'] ?? '-',
                    'status' => $requestItem['status'] ?? 'UNKNOWN',
                    'last_update' => $lastUpdate,
                    'last_update_sort' => $lastUpdate === '-' ? '' : $lastUpdate,
                    'tool_count' => isset($requestItem['items']) && is_array($requestItem['items']) ? count($requestItem['items']) : 0,
                ];
            }

            usort($logItems, function (array $a, array $b) {
                return strcmp($b['last_update_sort'], $a['last_update_sort']);
            });
        }

        if ($tab === 'daftar-dipinjam' && $canDaftarDipinjam) {
            $requests = FakeData::getRequestsFromSession();

            if (session('role') === 'user') {
                $currentArea = FakeData::getCurrentUser()['area'] ?? null;
                $requests = FakeData::filterRequestsByArea($requests, $currentArea);
            }

            if ($selectedArea) {
                $requests = FakeData::filterRequestsByArea($requests, $selectedArea);
            }

            $activeStatuses = [
                'SUBMITTED',
                'APPROVED',
                'AVAIL_CHECK',
                'PREPARING',
                'READY_TO_SEND',
                'MOBILIZED',
            ];

            foreach ($requests as $requestItem) {
                $status = $requestItem['status'] ?? 'UNKNOWN';
                if (!in_array($status, $activeStatuses, true)) {
                    continue;
                }

                $auditTrail = $requestItem['audit'] ?? [];
                $lastAudit = is_array($auditTrail) && !empty($auditTrail) ? end($auditTrail) : null;
                $lastUpdate = $lastAudit['time'] ?? '-';
                $area = $requestItem['area'] ?? ($requestItem['peminjam_area'] ?? '-');

                foreach ($requestItem['items'] ?? [] as $item) {
                    $borrowedItems[] = [
                        'request_id' => $requestItem['id'],
                        'request_no' => $requestItem['request_no'] ?? '-',
                        'area' => $area,
                        'tool_kode' => $item['tool_kode'] ?? ($item['tool_code'] ?? '-'),
                        'tool_nama' => $item['tool_nama'] ?? ($item['tool_name'] ?? '-'),
                        'serial' => $item['serial'] ?? '-',
                        'status' => $status,
                        'last_update' => $lastUpdate,
                        'last_update_sort' => $lastUpdate === '-' ? '' : $lastUpdate,
                    ];
                }
            }

            usort($borrowedItems, function (array $a, array $b) {
                return strcmp($b['last_update_sort'], $a['last_update_sort']);
            });
        }

        if ($tab === 'log-kerusakan' && $canLogKerusakan) {
            $damageLogs = FakeData::getDamageLogsFromSession();

            if (session('role') === 'user') {
                $currentArea = FakeData::getCurrentUser()['area'] ?? null;
                $damageLogs = array_values(array_filter($damageLogs, function (array $log) use ($currentArea) {
                    return ($log['area'] ?? null) === $currentArea;
                }));
            }

            if ($selectedArea) {
                $damageLogs = array_values(array_filter($damageLogs, function (array $log) use ($selectedArea) {
                    return ($log['area'] ?? null) === $selectedArea;
                }));
            }

            usort($damageLogs, function (array $a, array $b) {
                return strcmp($b['reported_at'] ?? '', $a['reported_at'] ?? '');
            });
        }

        if ($tab === 'log-penambahan' && $canLogPenambahan) {
            $additionLogs = FakeData::getToolAdditionLogsFromSession();

            if (session('role') === 'user') {
                $currentArea = FakeData::getCurrentUser()['area'] ?? null;
                $additionLogs = array_values(array_filter($additionLogs, function (array $log) use ($currentArea) {
                    return ($log['area'] ?? null) === $currentArea;
                }));
            }

            if ($selectedArea) {
                $additionLogs = array_values(array_filter($additionLogs, function (array $log) use ($selectedArea) {
                    return ($log['area'] ?? null) === $selectedArea;
                }));
            }

            usort($additionLogs, function (array $a, array $b) {
                return strcmp($b['added_at'] ?? '', $a['added_at'] ?? '');
            });
        }

        return view('pages.report', [
            'reportSummary' => FakeData::getReportSummary(),
            'tab' => $tab,
            'canHistori' => $canHistori,
            'historyItems' => $historyItems,
            'canDaftarTool' => $canDaftarTool,
            'daftarTools' => $daftarTools,
            'areas' => FakeData::getAreas(),
            'selectedArea' => $selectedArea,
            'selectedAreaName' => FakeData::getAreaName($selectedArea),
            'canLogPeminjaman' => $canLogPeminjaman,
            'logItems' => $logItems,
            'canDaftarDipinjam' => $canDaftarDipinjam,
            'borrowedItems' => $borrowedItems,
            'canLogKerusakan' => $canLogKerusakan,
            'damageLogs' => $damageLogs,
            'canLogPenambahan' => $canLogPenambahan,
            'additionLogs' => $additionLogs,
        ]);
    }

    public function role()
    {
        $canView = FakeData::can('role.matrix.view');

        return view('pages.role', [
            'canView' => $canView,
            'roles' => FakeData::roles(),
            'permissionRows' => FakeData::permissionRows(),
        ]);
    }
}
