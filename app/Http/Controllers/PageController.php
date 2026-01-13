<?php

namespace App\Http\Controllers;

use App\Services\FakeData;
use Illuminate\Http\Request;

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
        $inboxItems = [];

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

        return view('pages.menu', [
            'tiles' => FakeData::getMenuTiles(),
            'tab' => $tab,
            'canInbox' => $canInbox,
            'inboxItems' => $inboxItems,
        ]);
    }

    public function admin(Request $request)
    {
        $selectedArea = $request->query('area');
        $tab = $request->query('tab', 'tools');
        $users = FakeData::getUsersFromSession();
        $toolTypes = FakeData::getToolTypesFromSession();

        return view('pages.admin', [
            'areas' => FakeData::getAreas(),
            'selectedArea' => $selectedArea,
            'tools' => FakeData::getToolsByArea($selectedArea),
            'selectedAreaName' => FakeData::getAreaName($selectedArea),
            'tab' => $tab,
            'users' => $users,
            'toolTypes' => $toolTypes,
            'roles' => FakeData::roles(),
            'canAddUser' => FakeData::can('admin.tambah_pengguna'),
            'canAddToolType' => FakeData::can('admin.tambah_jenis_tool'),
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

    public function report()
    {
        return view('pages.report', [
            'reportSummary' => FakeData::getReportSummary(),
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
