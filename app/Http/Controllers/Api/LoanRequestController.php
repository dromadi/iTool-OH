<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Oracle\ItoolRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class LoanRequestController extends Controller
{
    public function __construct(private readonly ItoolRepository $repository)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $filters = [
            'area' => $request->query('area'),
            'status' => $request->query('status'),
        ];
        $include = $this->parseInclude($request->query('include'));

        return response()->json([
            'data' => $this->repository->getLoanRequests($filters, $include),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $loan = $this->repository->getLoanRequest($id);
        if (!$loan) {
            return response()->json(['message' => 'Loan request not found.'], 404);
        }

        return response()->json(['data' => $loan]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'area' => ['required', 'string', 'max:10'],
            'project_leader' => ['required', 'string', 'max:100'],
            'site' => ['required', 'string', 'max:100'],
            'purpose' => ['required', 'string', 'max:255'],
            'tools' => ['required', 'array', 'min:1'],
            'tools.*' => ['integer'],
        ]);

        $actor = $this->actorFromRequest($request);

        try {
            $loan = $this->repository->createLoanRequest($validated, $actor);
        } catch (RuntimeException $exception) {
            return $this->handleRepositoryError($exception);
        }

        return response()->json(['data' => $loan], 201);
    }

    public function submit(int $id, Request $request): JsonResponse
    {
        return $this->transition($id, 'DRAFT', 'SUBMITTED', 'Pengajuan dikirim', $request);
    }

    public function approve(int $id, Request $request): JsonResponse
    {
        return $this->transition($id, 'SUBMITTED', 'APPROVED', 'Disetujui SP Tool', $request);
    }

    public function reject(int $id, Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        return $this->transition($id, 'SUBMITTED', 'REJECTED', $validated['reason'], $request);
    }

    public function availability(int $id, Request $request): JsonResponse
    {
        return $this->transition($id, 'APPROVED', 'AVAIL_CHECK', 'Mulai cek ketersediaan', $request);
    }

    public function markAvailable(int $id, Request $request): JsonResponse
    {
        return $this->transition($id, 'AVAIL_CHECK', 'PREPARING', 'Tool tersedia, mulai penyiapan', $request);
    }

    public function markUnavailable(int $id, Request $request): JsonResponse
    {
        return $this->transition($id, 'AVAIL_CHECK', 'NOT_AVAILABLE', 'Tool tidak tersedia', $request);
    }

    public function prepare(int $id, Request $request): JsonResponse
    {
        $validated = $request->validate([
            'surat_jalan_nomor' => ['required', 'string', 'max:100'],
            'surat_jalan_tanggal' => ['required', 'string', 'max:20'],
            'surat_jalan_tujuan' => ['required', 'string', 'max:100'],
            'logsheet_tanggal' => ['required', 'string', 'max:20'],
            'logsheet_pengirim' => ['required', 'string', 'max:100'],
            'logsheet_penerima' => ['required', 'string', 'max:100'],
            'logsheet_catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $actor = $this->actorFromRequest($request);
        $payload = [
            'surat_jalan' => [
                'nomor' => $validated['surat_jalan_nomor'],
                'tanggal' => $validated['surat_jalan_tanggal'],
                'tujuan' => $validated['surat_jalan_tujuan'],
            ],
            'logsheet' => [
                'tanggal' => $validated['logsheet_tanggal'],
                'pengirim' => $validated['logsheet_pengirim'],
                'penerima' => $validated['logsheet_penerima'],
                'catatan' => $validated['logsheet_catatan'] ?? '',
            ],
        ];

        try {
            $loan = $this->repository->prepareLoanRequest($id, $payload, $actor);
        } catch (RuntimeException $exception) {
            return $this->handleRepositoryError($exception);
        }

        return response()->json(['data' => $loan]);
    }

    public function mobilize(int $id, Request $request): JsonResponse
    {
        return $this->transition($id, 'READY_TO_SEND', 'MOBILIZED', 'Mobilisasi ke toolbox/site', $request);
    }

    public function returnTool(int $id, Request $request): JsonResponse
    {
        return $this->transition($id, 'MOBILIZED', 'COMPLETED', 'Tool dikembalikan', $request);
    }

    private function transition(int $id, string $from, string $to, string $notes, Request $request): JsonResponse
    {
        $actor = $this->actorFromRequest($request);

        try {
            $loan = $this->repository->transitionLoanRequest($id, $from, $to, $notes, $actor);
        } catch (RuntimeException $exception) {
            return $this->handleRepositoryError($exception);
        }

        return response()->json(['data' => $loan]);
    }

    private function actorFromRequest(Request $request): array
    {
        return [
            'name' => $request->input('actor_name', $request->header('X-Actor-Name', 'System')),
            'role' => $request->input('actor_role', $request->header('X-Actor-Role', 'System')),
        ];
    }

    private function parseInclude(?string $include): array
    {
        if (!$include) {
            return [];
        }

        $parts = array_filter(array_map('trim', explode(',', $include)));
        return array_values(array_unique($parts));
    }

    private function handleRepositoryError(RuntimeException $exception): JsonResponse
    {
        $message = $exception->getMessage();
        $status = 500;

        if (str_contains(strtolower($message), 'not found')) {
            $status = 404;
        } elseif (str_contains(strtolower($message), 'invalid status')) {
            $status = 409;
        }

        return response()->json(['message' => $message], $status);
    }
}
