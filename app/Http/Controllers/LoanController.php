<?php

namespace App\Http\Controllers;

use App\Services\FakeData;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $canView = FakeData::can('loan.view');
        $requests = $canView ? FakeData::getRequestsFromSession() : [];

        if ($canView && session('role') === 'user') {
            $currentArea = FakeData::getCurrentUser()['area'] ?? null;
            $requests = array_values(array_filter($requests, function (array $req) use ($currentArea) {
                return $req['area'] === $currentArea;
            }));
        }

        return view('pages.peminjaman.index', [
            'canView' => $canView,
            'requests' => $requests,
        ]);
    }

    public function create()
    {
        $canCreate = FakeData::can('loan.create');
        $currentUser = FakeData::getCurrentUser();
        $tools = $canCreate ? FakeData::getToolsByArea($currentUser['area']) : [];

        return view('pages.peminjaman.create', [
            'canCreate' => $canCreate,
            'currentUser' => $currentUser,
            'tools' => $tools,
        ]);
    }

    public function store(Request $request)
    {
        if (!FakeData::can('loan.create')) {
            return back()->with('error', 'Access denied');
        }

        $validated = $request->validate([
            'project_leader' => ['required', 'string', 'max:100'],
            'site' => ['required', 'string', 'max:100'],
            'purpose' => ['required', 'string', 'max:255'],
            'tools' => ['required', 'array'],
        ]);

        $currentUser = FakeData::getCurrentUser();
        $toolIds = $validated['tools'];

        $toolsById = [];
        foreach (FakeData::getTools() as $tool) {
            $toolsById[$tool['id']] = $tool;
        }

        $items = [];
        foreach ($toolIds as $toolId) {
            $toolId = (int) $toolId;
            if (!isset($toolsById[$toolId])) {
                continue;
            }
            $tool = $toolsById[$toolId];
            if ($tool['area_owner'] !== $currentUser['area']) {
                return back()->withInput()->with('error', 'Intra-area only');
            }
            $items[] = [
                'tool_id' => $tool['id'],
                'tool_kode' => $tool['kode'],
                'tool_nama' => $tool['nama'],
                'serial' => $tool['serial'],
            ];
        }

        if (empty($items)) {
            return back()->withInput()->with('error', 'Pilih minimal 1 tool.');
        }

        $requests = FakeData::getRequestsFromSession();
        $nextId = $this->getNextId($requests);
        $requestNo = $this->makeRequestNo($nextId);

        $requestData = [
            'id' => $nextId,
            'request_no' => $requestNo,
            'area' => $currentUser['area'],
            'peminjam_area' => $currentUser['area'],
            'pemilik_area' => $currentUser['area'],
            'project_leader' => $validated['project_leader'],
            'site' => $validated['site'],
            'purpose' => $validated['purpose'],
            'status' => 'DRAFT',
            'items' => $items,
            'logsheet' => null,
            'surat_jalan' => null,
            'audit' => [],
        ];

        $requestData = FakeData::addAudit($requestData, '-', 'DRAFT', 'Draft dibuat');
        $requests[] = $requestData;
        FakeData::saveRequestsToSession($requests);

        return redirect()
            ->route('peminjaman.show', $requestData['id'])
            ->with('success', 'Draft peminjaman dibuat.');
    }

    public function show(int $id)
    {
        $requests = FakeData::getRequestsFromSession();
        $index = $this->findRequestIndex($requests, $id);

        if ($index === null) {
            return redirect()->route('peminjaman.index')->with('error', 'Request tidak ditemukan.');
        }

        $loan = $requests[$index];
        $canView = FakeData::can('loan.view');

        if (!$this->canAccessArea($loan)) {
            return redirect()->route('peminjaman.index')->with('error', 'Intra-area only');
        }

        $badgeMap = [
            'DRAFT' => 'secondary',
            'SUBMITTED' => 'primary',
            'REJECTED' => 'danger',
            'APPROVED' => 'success',
            'AVAIL_CHECK' => 'info',
            'NOT_AVAILABLE' => 'warning',
            'PREPARING' => 'info',
            'READY_TO_SEND' => 'primary',
            'MOBILIZED' => 'primary',
            'COMPLETED' => 'success',
        ];

        $timelineSteps = [
            ['key' => 'DRAFT', 'label' => 'Draft'],
            ['key' => 'SUBMITTED', 'label' => 'Submitted'],
            ['key' => 'APPROVED', 'label' => 'Approved'],
            ['key' => 'PREPARING', 'label' => 'Preparing'],
            ['key' => 'MOBILIZED', 'label' => 'Mobilized'],
            ['key' => 'COMPLETED', 'label' => 'Completed'],
        ];

        $reached = [];
        if (!empty($loan['audit'])) {
            foreach ($loan['audit'] as $entry) {
                $reached[] = $entry['to'];
            }
        }
        if (!in_array($loan['status'], $reached, true)) {
            $reached[] = $loan['status'];
        }

        return view('pages.peminjaman.show', [
            'canView' => $canView,
            'loan' => $loan,
            'badgeClass' => $badgeMap[$loan['status']] ?? 'secondary',
            'timelineSteps' => $timelineSteps,
            'reachedStatuses' => array_unique($reached),
        ]);
    }

    public function submit(int $id)
    {
        if (!FakeData::can('loan.submit')) {
            return back()->with('error', 'Access denied');
        }

        if (!$this->canAccessAreaById($id)) {
            return back()->with('error', 'Intra-area only');
        }

        return $this->transitionRequest($id, 'DRAFT', 'SUBMITTED', 'Pengajuan dikirim');
    }

    public function approve(int $id)
    {
        if (!FakeData::can('loan.approve')) {
            return back()->with('error', 'Access denied');
        }

        if (!$this->canAccessAreaById($id)) {
            return back()->with('error', 'Intra-area only');
        }

        return $this->transitionRequest($id, 'SUBMITTED', 'APPROVED', 'Disetujui SP Tool');
    }

    public function reject(Request $request, int $id)
    {
        if (!FakeData::can('loan.reject')) {
            return back()->with('error', 'Access denied');
        }

        if (!$this->canAccessAreaById($id)) {
            return back()->with('error', 'Intra-area only');
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        return $this->transitionRequest($id, 'SUBMITTED', 'REJECTED', $validated['reason']);
    }

    public function availability(int $id)
    {
        if (!FakeData::can('loan.availability')) {
            return back()->with('error', 'Access denied');
        }

        if (!$this->canAccessAreaById($id)) {
            return back()->with('error', 'Intra-area only');
        }

        return $this->transitionRequest($id, 'APPROVED', 'AVAIL_CHECK', 'Mulai cek ketersediaan');
    }

    public function markAvailable(int $id)
    {
        if (!FakeData::can('loan.mark_available')) {
            return back()->with('error', 'Access denied');
        }

        if (!$this->canAccessAreaById($id)) {
            return back()->with('error', 'Intra-area only');
        }

        return $this->transitionRequest($id, 'AVAIL_CHECK', 'PREPARING', 'Tool tersedia, mulai penyiapan');
    }

    public function markUnavailable(int $id)
    {
        if (!FakeData::can('loan.mark_unavailable')) {
            return back()->with('error', 'Access denied');
        }

        if (!$this->canAccessAreaById($id)) {
            return back()->with('error', 'Intra-area only');
        }

        return $this->transitionRequest($id, 'AVAIL_CHECK', 'NOT_AVAILABLE', 'Tool tidak tersedia');
    }

    public function prepare(Request $request, int $id)
    {
        if (!FakeData::can('loan.prepare')) {
            return back()->with('error', 'Access denied');
        }

        if (!$this->canAccessAreaById($id)) {
            return back()->with('error', 'Intra-area only');
        }

        $validated = $request->validate([
            'surat_jalan_nomor' => ['required', 'string', 'max:100'],
            'surat_jalan_tanggal' => ['required', 'string', 'max:20'],
            'surat_jalan_tujuan' => ['required', 'string', 'max:100'],
            'logsheet_tanggal' => ['required', 'string', 'max:20'],
            'logsheet_pengirim' => ['required', 'string', 'max:100'],
            'logsheet_penerima' => ['required', 'string', 'max:100'],
            'logsheet_catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $requests = FakeData::getRequestsFromSession();
        $index = $this->findRequestIndex($requests, $id);

        if ($index === null) {
            return redirect()->route('peminjaman.index')->with('error', 'Request tidak ditemukan.');
        }

        $loan = $requests[$index];
        if ($loan['status'] !== 'PREPARING') {
            return back()->with('error', 'Status tidak sesuai.');
        }

        $loan['surat_jalan'] = [
            'nomor' => $validated['surat_jalan_nomor'],
            'tanggal' => $validated['surat_jalan_tanggal'],
            'tujuan' => $validated['surat_jalan_tujuan'],
        ];
        $loan['logsheet'] = [
            'tanggal' => $validated['logsheet_tanggal'],
            'pengirim' => $validated['logsheet_pengirim'],
            'penerima' => $validated['logsheet_penerima'],
            'catatan' => $validated['logsheet_catatan'] ?? '',
        ];

        $loan = FakeData::addAudit($loan, $loan['status'], 'READY_TO_SEND', 'Logsheet diisi dan siap dikirim');
        $loan['status'] = 'READY_TO_SEND';

        $requests[$index] = $loan;
        FakeData::saveRequestsToSession($requests);

        return redirect()->route('peminjaman.show', $id)->with('success', 'Logsheet tersimpan, siap mobilisasi.');
    }

    public function mobilize(int $id)
    {
        if (!FakeData::can('loan.mobilize')) {
            return back()->with('error', 'Access denied');
        }

        if (!$this->canAccessAreaById($id)) {
            return back()->with('error', 'Intra-area only');
        }

        $requests = FakeData::getRequestsFromSession();
        $index = $this->findRequestIndex($requests, $id);

        if ($index === null) {
            return redirect()->route('peminjaman.index')->with('error', 'Request tidak ditemukan.');
        }

        $loan = $requests[$index];
        if ($loan['status'] !== 'READY_TO_SEND') {
            return back()->with('error', 'Status tidak sesuai.');
        }

        $loan = FakeData::addAudit($loan, $loan['status'], 'MOBILIZED', 'Mobilisasi ke toolbox/site');
        $loan['status'] = 'MOBILIZED';

        $requests[$index] = $loan;
        FakeData::saveRequestsToSession($requests);

        return redirect()->route('peminjaman.show', $id)->with('success', 'Mobilisasi selesai. Menunggu pengembalian.');
    }

    public function returnTool(int $id)
    {
        if (!FakeData::can('loan.return')) {
            return back()->with('error', 'Access denied');
        }

        if (!$this->canAccessAreaById($id)) {
            return back()->with('error', 'Intra-area only');
        }

        $requests = FakeData::getRequestsFromSession();
        $index = $this->findRequestIndex($requests, $id);

        if ($index === null) {
            return redirect()->route('peminjaman.index')->with('error', 'Request tidak ditemukan.');
        }

        $loan = $requests[$index];
        if ($loan['status'] !== 'MOBILIZED') {
            return back()->with('error', 'Status tidak sesuai.');
        }

        $loan = FakeData::addAudit($loan, $loan['status'], 'COMPLETED', 'Tool dikembalikan');
        $loan['status'] = 'COMPLETED';

        $requests[$index] = $loan;
        FakeData::saveRequestsToSession($requests);

        return redirect()->route('peminjaman.show', $id)->with('success', 'Pengembalian berhasil.');
    }

    private function transitionRequest(int $id, string $fromStatus, string $toStatus, string $notes)
    {
        $requests = FakeData::getRequestsFromSession();
        $index = $this->findRequestIndex($requests, $id);

        if ($index === null) {
            return redirect()->route('peminjaman.index')->with('error', 'Request tidak ditemukan.');
        }

        $loan = $requests[$index];
        if (!$this->canAccessArea($loan)) {
            return back()->with('error', 'Intra-area only');
        }
        if ($loan['status'] !== $fromStatus) {
            return back()->with('error', 'Status tidak sesuai.');
        }

        $loan = FakeData::addAudit($loan, $loan['status'], $toStatus, $notes);
        $loan['status'] = $toStatus;

        $requests[$index] = $loan;
        FakeData::saveRequestsToSession($requests);

        return redirect()->route('peminjaman.show', $id)->with('success', 'Status diperbarui.');
    }

    private function findRequestIndex(array $requests, int $id): ?int
    {
        foreach ($requests as $index => $request) {
            if ((int) $request['id'] === $id) {
                return $index;
            }
        }

        return null;
    }

    private function getNextId(array $requests): int
    {
        $maxId = 0;
        foreach ($requests as $request) {
            $maxId = max($maxId, (int) $request['id']);
        }

        return $maxId + 1;
    }

    private function makeRequestNo(int $id): string
    {
        return 'REQ-OH-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
    }

    private function canAccessArea(array $loan): bool
    {
        $role = session('role');
        if ($role !== 'user') {
            return true;
        }

        $currentArea = FakeData::getCurrentUser()['area'] ?? null;
        return $loan['area'] === $currentArea;
    }

    private function canAccessAreaById(int $id): bool
    {
        $requests = FakeData::getRequestsFromSession();
        $index = $this->findRequestIndex($requests, $id);
        if ($index === null) {
            return false;
        }

        return $this->canAccessArea($requests[$index]);
    }
}
