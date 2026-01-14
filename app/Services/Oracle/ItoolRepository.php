<?php

namespace App\Services\Oracle;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class ItoolRepository
{
    public function getAreas(): array
    {
        $table = $this->table('areas');
        $code = $this->requiredColumn('areas', 'code');

        $rows = $this->connection()
            ->table($table)
            ->select($this->selectColumns('areas'))
            ->orderBy($code)
            ->get();

        return $this->toArray($rows);
    }

    public function getRoles(): array
    {
        $table = $this->table('roles');
        $key = $this->requiredColumn('roles', 'key');

        $rows = $this->connection()
            ->table($table)
            ->select($this->selectColumns('roles'))
            ->orderBy($key)
            ->get();

        return $this->toArray($rows);
    }

    public function getToolTypes(): array
    {
        $table = $this->table('tool_types');
        $id = $this->requiredColumn('tool_types', 'id');

        $rows = $this->connection()
            ->table($table)
            ->select($this->selectColumns('tool_types'))
            ->orderBy($id)
            ->get();

        return $this->toArray($rows);
    }

    public function getServers(): array
    {
        $table = $this->table('servers');
        $id = $this->requiredColumn('servers', 'id');

        $rows = $this->connection()
            ->table($table)
            ->select($this->selectColumns('servers'))
            ->orderBy($id)
            ->get();

        return $this->toArray($rows);
    }

    public function getTools(?string $area = null): array
    {
        $table = $this->table('tools');
        $id = $this->requiredColumn('tools', 'id');
        $areaOwner = $this->column('tools', 'area_owner');

        $query = $this->connection()
            ->table($table)
            ->select($this->selectColumns('tools'))
            ->orderBy($id);

        if ($area && $areaOwner) {
            $query->where($areaOwner, $area);
        }

        return $this->toArray($query->get());
    }

    public function getLoanRequests(array $filters = [], array $include = []): array
    {
        $table = $this->table('loan_requests');
        $id = $this->requiredColumn('loan_requests', 'id');
        $statusColumn = $this->column('loan_requests', 'status');
        $areaColumn = $this->column('loan_requests', 'area') ?? $this->column('loan_requests', 'peminjam_area');

        $query = $this->connection()
            ->table($table)
            ->select($this->selectColumns('loan_requests'))
            ->orderBy($id, 'desc');

        if (!empty($filters['status']) && $statusColumn) {
            $query->where($statusColumn, $filters['status']);
        }

        if (!empty($filters['area']) && $areaColumn) {
            $query->where($areaColumn, $filters['area']);
        }

        $rows = $this->toArray($query->get());

        if (in_array('items', $include, true) || in_array('audit', $include, true)) {
            foreach ($rows as &$row) {
                if (in_array('items', $include, true)) {
                    $row['items'] = $this->getLoanItems((int) $row['id']);
                }
                if (in_array('audit', $include, true)) {
                    $row['audit'] = $this->getLoanAudit((int) $row['id']);
                }
                $this->hydrateLoanJsonFields($row);
            }
            unset($row);
        }

        return $rows;
    }

    public function getLoanRequest(int $id): ?array
    {
        $table = $this->table('loan_requests');
        $idColumn = $this->requiredColumn('loan_requests', 'id');

        $row = $this->connection()
            ->table($table)
            ->select($this->selectColumns('loan_requests'))
            ->where($idColumn, $id)
            ->first();

        if (!$row) {
            return null;
        }

        $loan = (array) $row;
        $this->hydrateLoanJsonFields($loan);
        $loan['items'] = $this->getLoanItems($id);
        $loan['audit'] = $this->getLoanAudit($id);

        return $loan;
    }

    public function createLoanRequest(array $payload, array $actor): array
    {
        $table = $this->table('loan_requests');
        $idColumn = $this->requiredColumn('loan_requests', 'id');
        $requestNoColumn = $this->requiredColumn('loan_requests', 'request_no');
        $areaColumn = $this->requiredColumn('loan_requests', 'area');
        $projectLeaderColumn = $this->requiredColumn('loan_requests', 'project_leader');
        $siteColumn = $this->requiredColumn('loan_requests', 'site');
        $purposeColumn = $this->requiredColumn('loan_requests', 'purpose');
        $statusColumn = $this->requiredColumn('loan_requests', 'status');

        $loanId = $this->nextId('loan_requests', 'id');
        $requestNo = $this->makeRequestNo($loanId);

        $data = [
            $idColumn => $loanId,
            $requestNoColumn => $requestNo,
            $areaColumn => $payload['area'],
            $projectLeaderColumn => $payload['project_leader'],
            $siteColumn => $payload['site'],
            $purposeColumn => $payload['purpose'],
            $statusColumn => 'DRAFT',
        ];

        $this->applyOptionalColumn($data, 'loan_requests', 'peminjam_area', $payload['area']);
        $this->applyOptionalColumn($data, 'loan_requests', 'pemilik_area', $payload['area']);
        $this->applyOptionalTimestamp($data, 'loan_requests', 'created_at');
        $this->applyOptionalTimestamp($data, 'loan_requests', 'updated_at');

        $this->connection()->transaction(function () use ($table, $data, $payload, $loanId, $actor): void {
            $this->connection()->table($table)->insert($data);
            $this->insertLoanItems($loanId, $payload['tools']);
            $this->insertLoanAudit($loanId, '-', 'DRAFT', 'Draft dibuat', $actor);
        });

        $created = $this->getLoanRequest($loanId);
        if (!$created) {
            throw new RuntimeException('Failed to load created loan request.');
        }

        return $created;
    }

    public function transitionLoanRequest(int $id, string $fromStatus, string $toStatus, string $notes, array $actor): array
    {
        $table = $this->table('loan_requests');
        $idColumn = $this->requiredColumn('loan_requests', 'id');
        $statusColumn = $this->requiredColumn('loan_requests', 'status');

        $current = $this->connection()
            ->table($table)
            ->select([$statusColumn])
            ->where($idColumn, $id)
            ->first();

        if (!$current) {
            throw new RuntimeException('Loan request not found.');
        }

        $currentStatus = is_object($current) ? $current->{$statusColumn} : null;
        if ($currentStatus !== $fromStatus) {
            throw new RuntimeException('Invalid status transition.');
        }

        $updates = [$statusColumn => $toStatus];
        $this->applyOptionalTimestamp($updates, 'loan_requests', 'updated_at');

        $this->connection()->transaction(function () use ($table, $updates, $idColumn, $id, $currentStatus, $toStatus, $notes, $actor): void {
            $this->connection()->table($table)->where($idColumn, $id)->update($updates);
            $this->insertLoanAudit($id, (string) $currentStatus, $toStatus, $notes, $actor);
        });

        $loan = $this->getLoanRequest($id);
        if (!$loan) {
            throw new RuntimeException('Failed to load updated loan request.');
        }

        return $loan;
    }

    public function prepareLoanRequest(int $id, array $payload, array $actor): array
    {
        $table = $this->table('loan_requests');
        $idColumn = $this->requiredColumn('loan_requests', 'id');
        $statusColumn = $this->requiredColumn('loan_requests', 'status');

        $current = $this->connection()
            ->table($table)
            ->select([$statusColumn])
            ->where($idColumn, $id)
            ->first();

        if (!$current) {
            throw new RuntimeException('Loan request not found.');
        }

        $currentStatus = is_object($current) ? $current->{$statusColumn} : null;
        if ($currentStatus !== 'PREPARING') {
            throw new RuntimeException('Invalid status transition.');
        }

        $updates = [$statusColumn => 'READY_TO_SEND'];
        $this->applyOptionalTimestamp($updates, 'loan_requests', 'updated_at');
        $this->applyOptionalColumn($updates, 'loan_requests', 'surat_jalan_json', json_encode($payload['surat_jalan']));
        $this->applyOptionalColumn($updates, 'loan_requests', 'logsheet_json', json_encode($payload['logsheet']));

        $this->connection()->transaction(function () use ($table, $updates, $idColumn, $id, $currentStatus, $actor): void {
            $this->connection()->table($table)->where($idColumn, $id)->update($updates);
            $this->insertLoanAudit($id, (string) $currentStatus, 'READY_TO_SEND', 'Logsheet diisi dan siap dikirim', $actor);
        });

        $loan = $this->getLoanRequest($id);
        if (!$loan) {
            throw new RuntimeException('Failed to load updated loan request.');
        }

        return $loan;
    }

    private function getLoanItems(int $loanId): array
    {
        $table = $this->table('loan_items');
        $loanIdColumn = $this->requiredColumn('loan_items', 'loan_id');

        $rows = $this->connection()
            ->table($table)
            ->select($this->selectColumns('loan_items'))
            ->where($loanIdColumn, $loanId)
            ->get();

        return $this->toArray($rows);
    }

    private function getLoanAudit(int $loanId): array
    {
        $table = $this->table('loan_audit');
        $loanIdColumn = $this->requiredColumn('loan_audit', 'loan_id');
        $timeColumn = $this->column('loan_audit', 'time');

        $query = $this->connection()
            ->table($table)
            ->select($this->selectColumns('loan_audit'))
            ->where($loanIdColumn, $loanId);

        if ($timeColumn) {
            $query->orderBy($timeColumn);
        }

        return $this->toArray($query->get());
    }

    private function insertLoanItems(int $loanId, array $toolIds): void
    {
        $table = $this->table('loan_items');
        $loanIdColumn = $this->requiredColumn('loan_items', 'loan_id');

        $toolIdColumn = $this->column('loan_items', 'tool_id');
        $toolKodeColumn = $this->column('loan_items', 'tool_kode');
        $toolNamaColumn = $this->column('loan_items', 'tool_nama');
        $serialColumn = $this->column('loan_items', 'serial');

        $toolsById = $this->getToolsByIds($toolIds);
        $items = [];

        foreach ($toolIds as $toolId) {
            $toolId = (int) $toolId;
            $tool = $toolsById[$toolId] ?? [];

            $itemId = $this->nextId('loan_items', 'id');
            $item = [
                $this->requiredColumn('loan_items', 'id') => $itemId,
                $loanIdColumn => $loanId,
            ];

            if ($toolIdColumn) {
                $item[$toolIdColumn] = $toolId;
            }
            if ($toolKodeColumn && isset($tool['kode'])) {
                $item[$toolKodeColumn] = $tool['kode'];
            }
            if ($toolNamaColumn && isset($tool['nama'])) {
                $item[$toolNamaColumn] = $tool['nama'];
            }
            if ($serialColumn && isset($tool['serial'])) {
                $item[$serialColumn] = $tool['serial'];
            }

            $items[] = $item;
        }

        if (!empty($items)) {
            $this->connection()->table($table)->insert($items);
        }
    }

    private function insertLoanAudit(int $loanId, string $from, string $to, string $notes, array $actor): void
    {
        $table = $this->table('loan_audit');
        $idColumn = $this->requiredColumn('loan_audit', 'id');
        $loanIdColumn = $this->requiredColumn('loan_audit', 'loan_id');

        $data = [
            $idColumn => $this->nextId('loan_audit', 'id'),
            $loanIdColumn => $loanId,
            $this->requiredColumn('loan_audit', 'time') => now()->format('Y-m-d H:i'),
            $this->requiredColumn('loan_audit', 'actor_role') => $actor['role'] ?? 'System',
            $this->requiredColumn('loan_audit', 'actor_name') => $actor['name'] ?? 'System',
            $this->requiredColumn('loan_audit', 'from') => $from,
            $this->requiredColumn('loan_audit', 'to') => $to,
            $this->requiredColumn('loan_audit', 'notes') => $notes,
        ];

        $this->connection()->table($table)->insert($data);
    }

    private function getToolsByIds(array $toolIds): array
    {
        $table = $this->table('tools');
        $idColumn = $this->requiredColumn('tools', 'id');

        if (empty($toolIds)) {
            return [];
        }

        $rows = $this->connection()
            ->table($table)
            ->select($this->selectColumns('tools'))
            ->whereIn($idColumn, $toolIds)
            ->get();

        $tools = [];
        foreach ($this->toArray($rows) as $tool) {
            $tools[(int) $tool['id']] = $tool;
        }

        return $tools;
    }

    private function hydrateLoanJsonFields(array &$loan): void
    {
        if (array_key_exists('logsheet_json', $loan)) {
            $loan['logsheet'] = $loan['logsheet_json']
                ? json_decode((string) $loan['logsheet_json'], true)
                : null;
            unset($loan['logsheet_json']);
        }

        if (array_key_exists('surat_jalan_json', $loan)) {
            $loan['surat_jalan'] = $loan['surat_jalan_json']
                ? json_decode((string) $loan['surat_jalan_json'], true)
                : null;
            unset($loan['surat_jalan_json']);
        }
    }

    private function applyOptionalColumn(array &$data, string $tableKey, string $alias, mixed $value): void
    {
        $column = $this->column($tableKey, $alias);
        if ($column !== null) {
            $data[$column] = $value;
        }
    }

    private function applyOptionalTimestamp(array &$data, string $tableKey, string $alias): void
    {
        $column = $this->column($tableKey, $alias);
        if ($column !== null) {
            $data[$column] = now();
        }
    }

    private function makeRequestNo(int $id): string
    {
        $prefix = (string) config('itools.oracle.request_prefix', 'REQ-OH-');
        $pad = (int) config('itools.oracle.request_pad', 4);

        return $prefix . str_pad((string) $id, $pad, '0', STR_PAD_LEFT);
    }

    private function nextId(string $tableKey, string $alias): int
    {
        $sequence = config("itools.oracle.sequences.$tableKey");
        if ($sequence) {
            $row = $this->connection()->selectOne('select '.$sequence.'.NEXTVAL as id from dual');
            return (int) ($row?->id ?? 0);
        }

        $table = $this->table($tableKey);
        $idColumn = $this->requiredColumn($tableKey, $alias);
        $row = $this->connection()->table($table)->selectRaw('max('.$idColumn.') as max_id')->first();
        $maxId = $row?->max_id ?? 0;

        return (int) $maxId + 1;
    }

    private function connection()
    {
        return DB::connection((string) config('itools.oracle.connection', 'oracle'));
    }

    private function table(string $key): string
    {
        $table = config('itools.oracle.tables.' . $key);
        if (!$table) {
            throw new RuntimeException('Missing table mapping for '.$key.'.');
        }

        return $table;
    }

    private function requiredColumn(string $tableKey, string $alias): string
    {
        $column = $this->column($tableKey, $alias);
        if (!$column) {
            throw new RuntimeException('Missing column mapping for '.$tableKey.'.'.$alias.'.');
        }

        return $column;
    }

    private function column(string $tableKey, string $alias): ?string
    {
        return config('itools.oracle.columns.' . $tableKey . '.' . $alias);
    }

    private function selectColumns(string $tableKey, ?array $only = null): array
    {
        $columns = config('itools.oracle.columns.' . $tableKey, []);
        if ($only) {
            $columns = array_intersect_key($columns, array_flip($only));
        }

        $select = [];
        foreach ($columns as $alias => $column) {
            if (!$column) {
                continue;
            }
            $safeAlias = str_replace('"', '', (string) $alias);
            $select[] = DB::raw($column.' as "'.$safeAlias.'"');
        }

        return $select;
    }

    private function toArray($rows): array
    {
        return collect($rows)->map(static fn ($row) => (array) $row)->all();
    }
}
