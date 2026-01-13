@extends('layouts.app')

@section('content')
    @php
        $activeTab = $tab ?? 'summary';
    @endphp

    <div class="mb-4">
        <h2 class="itool-page-title">Report</h2>
        <div class="itool-subtitle">Rekap status permintaan dan aktivitas</div>
    </div>

    <div class="itool-table-wrap itool-box mb-4">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a class="btn btn-sm {{ $activeTab === 'summary' ? 'btn-light' : 'btn-outline-light' }}"
               href="{{ route('report', ['tab' => 'summary']) }}">
                Rekap Status
            </a>
            <a class="btn btn-sm {{ $activeTab === 'histori' ? 'btn-light' : 'btn-outline-light' }}"
               href="{{ route('report', ['tab' => 'histori']) }}">
                Histori Peminjaman
            </a>
            <a class="btn btn-sm {{ $activeTab === 'daftar-tool' ? 'btn-light' : 'btn-outline-light' }}"
               href="{{ route('report', ['tab' => 'daftar-tool']) }}">
                Daftar Tool
            </a>
            <a class="btn btn-sm {{ $activeTab === 'log-peminjaman' ? 'btn-light' : 'btn-outline-light' }}"
               href="{{ route('report', ['tab' => 'log-peminjaman']) }}">
                Log Peminjaman Tool
            </a>
            <a class="btn btn-sm {{ $activeTab === 'daftar-dipinjam' ? 'btn-light' : 'btn-outline-light' }}"
               href="{{ route('report', ['tab' => 'daftar-dipinjam']) }}">
                Daftar Tool Dipinjam
            </a>
            <a class="btn btn-sm {{ $activeTab === 'log-kerusakan' ? 'btn-light' : 'btn-outline-light' }}"
               href="{{ route('report', ['tab' => 'log-kerusakan']) }}">
                Log Kerusakan Tool
            </a>
            <a class="btn btn-sm {{ $activeTab === 'log-penambahan' ? 'btn-light' : 'btn-outline-light' }}"
               href="{{ route('report', ['tab' => 'log-penambahan']) }}">
                Log Penambahan Tool
            </a>
        </div>
    </div>

    @if ($activeTab === 'histori')
        <div class="mb-4">
            <div class="itool-section-title mb-1">Histori Peminjaman</div>
            <div class="itool-section-subtitle">Riwayat request berdasarkan area</div>
        </div>

        @if (!$canHistori)
            <div class="alert alert-danger">Access denied</div>
        @else
            <div class="itool-table-wrap itool-box">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="itool-section-title">Daftar Request</div>
                    <div class="itool-section-subtitle">Total {{ count($historyItems) }} request</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Request No</th>
                                <th>Area</th>
                                <th>Usulan</th>
                                <th>Jumlah Tool</th>
                                <th>Status</th>
                                <th>Update</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($historyItems as $item)
                                <tr>
                                    <td class="font-semibold text-blue-300">{{ $item['request_no'] }}</td>
                                    <td>{{ $item['area'] }}</td>
                                    <td>{{ $item['purpose'] }}</td>
                                    <td>{{ $item['tool_count'] }} tool</td>
                                    <td><span class="badge-neon">{{ $item['status'] }}</span></td>
                                    <td class="text-gray-300 text-sm">{{ $item['last_update'] }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-light" href="{{ route('peminjaman.show', $item['id']) }}">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada histori peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @elseif ($activeTab === 'daftar-tool')
        <div class="mb-3">
            <div class="itool-section-title mb-1">Daftar Tool</div>
            <div class="itool-section-subtitle">Inventori tool berdasarkan area</div>
        </div>

        @if (!$canDaftarTool)
            <div class="alert alert-danger">Access denied</div>
        @else
            <div class="itool-filter itool-box mb-4">
                <form method="GET" action="{{ route('report') }}" class="row g-3 align-items-end">
                    <input type="hidden" name="tab" value="daftar-tool">
                    <div class="col-12 col-md-6 col-lg-4">
                        <label class="form-label itool-form-label">Filter Area</label>
                        <select class="form-select" name="area">
                            <option value="">Semua Area</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area['code'] }}" {{ $selectedArea === $area['code'] ? 'selected' : '' }}>
                                    {{ $area['code'] }} - {{ $area['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 col-lg-2">
                        <button type="submit" class="btn btn-light w-100">Tampilkan</button>
                    </div>
                    <div class="col-12 col-lg-6 text-lg-end itool-filter-info">
                        Area aktif: <strong>{{ $selectedAreaName }}</strong>
                    </div>
                </form>
            </div>

            <div class="itool-table-wrap itool-box">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="itool-section-title">Inventori Tool</div>
                    <div class="itool-section-subtitle">Total {{ count($daftarTools) }} tool</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Serial</th>
                                <th>Area Owner</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarTools as $tool)
                                <tr>
                                    <td>{{ $tool['kode'] }}</td>
                                    <td>{{ $tool['nama'] }}</td>
                                    <td>{{ $tool['serial'] }}</td>
                                    <td>{{ $tool['area_owner'] }}</td>
                                    <td><span class="badge itool-badge-status">{{ $tool['status'] }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada tool untuk area ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @elseif ($activeTab === 'log-peminjaman')
        <div class="mb-3">
            <div class="itool-section-title mb-1">Log Peminjaman Tool</div>
            <div class="itool-section-subtitle">Riwayat transaksi peminjaman tool</div>
        </div>

        @if (!$canLogPeminjaman)
            <div class="alert alert-danger">Access denied</div>
        @else
            <div class="itool-table-wrap itool-box">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="itool-section-title">Daftar Log</div>
                    <div class="itool-section-subtitle">Total {{ count($logItems) }} request</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Request No</th>
                                <th>Area</th>
                                <th>Usulan</th>
                                <th>Jumlah Tool</th>
                                <th>Status</th>
                                <th>Update</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logItems as $item)
                                <tr>
                                    <td class="font-semibold text-blue-300">{{ $item['request_no'] }}</td>
                                    <td>{{ $item['area'] }}</td>
                                    <td>{{ $item['purpose'] }}</td>
                                    <td>{{ $item['tool_count'] }} tool</td>
                                    <td><span class="badge-neon">{{ $item['status'] }}</span></td>
                                    <td class="text-gray-300 text-sm">{{ $item['last_update'] }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-light" href="{{ route('peminjaman.show', $item['id']) }}">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada log peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @elseif ($activeTab === 'daftar-dipinjam')
        <div class="mb-3">
            <div class="itool-section-title mb-1">Daftar Tool Dipinjam</div>
            <div class="itool-section-subtitle">Tool yang masih dalam proses peminjaman</div>
        </div>

        @if (!$canDaftarDipinjam)
            <div class="alert alert-danger">Access denied</div>
        @else
            <div class="itool-filter itool-box mb-4">
                <form method="GET" action="{{ route('report') }}" class="row g-3 align-items-end">
                    <input type="hidden" name="tab" value="daftar-dipinjam">
                    <div class="col-12 col-md-6 col-lg-4">
                        <label class="form-label itool-form-label">Filter Area</label>
                        <select class="form-select" name="area">
                            <option value="">Semua Area</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area['code'] }}" {{ $selectedArea === $area['code'] ? 'selected' : '' }}>
                                    {{ $area['code'] }} - {{ $area['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 col-lg-2">
                        <button type="submit" class="btn btn-light w-100">Tampilkan</button>
                    </div>
                    <div class="col-12 col-lg-6 text-lg-end itool-filter-info">
                        Area aktif: <strong>{{ $selectedAreaName }}</strong>
                    </div>
                </form>
            </div>

            <div class="itool-table-wrap itool-box">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="itool-section-title">Tool Dipinjam</div>
                    <div class="itool-section-subtitle">Total {{ count($borrowedItems) }} tool</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Request No</th>
                                <th>Area</th>
                                <th>Kode</th>
                                <th>Nama Tool</th>
                                <th>Serial</th>
                                <th>Status</th>
                                <th>Update</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($borrowedItems as $item)
                                <tr>
                                    <td class="font-semibold text-blue-300">{{ $item['request_no'] }}</td>
                                    <td>{{ $item['area'] }}</td>
                                    <td>{{ $item['tool_kode'] }}</td>
                                    <td>{{ $item['tool_nama'] }}</td>
                                    <td>{{ $item['serial'] }}</td>
                                    <td><span class="badge-neon">{{ $item['status'] }}</span></td>
                                    <td class="text-gray-300 text-sm">{{ $item['last_update'] }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-light" href="{{ route('peminjaman.show', $item['request_id']) }}">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Belum ada tool yang dipinjam.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @elseif ($activeTab === 'log-kerusakan')
        <div class="mb-3">
            <div class="itool-section-title mb-1">Log Kerusakan Tool</div>
            <div class="itool-section-subtitle">Catatan tool rusak dan status penanganan</div>
        </div>

        @if (!$canLogKerusakan)
            <div class="alert alert-danger">Access denied</div>
        @else
            <div class="itool-filter itool-box mb-4">
                <form method="GET" action="{{ route('report') }}" class="row g-3 align-items-end">
                    <input type="hidden" name="tab" value="log-kerusakan">
                    <div class="col-12 col-md-6 col-lg-4">
                        <label class="form-label itool-form-label">Filter Area</label>
                        <select class="form-select" name="area">
                            <option value="">Semua Area</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area['code'] }}" {{ $selectedArea === $area['code'] ? 'selected' : '' }}>
                                    {{ $area['code'] }} - {{ $area['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 col-lg-2">
                        <button type="submit" class="btn btn-light w-100">Tampilkan</button>
                    </div>
                    <div class="col-12 col-lg-6 text-lg-end itool-filter-info">
                        Area aktif: <strong>{{ $selectedAreaName }}</strong>
                    </div>
                </form>
            </div>

            <div class="itool-table-wrap itool-box">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="itool-section-title">Daftar Kerusakan</div>
                    <div class="itool-section-subtitle">Total {{ count($damageLogs) }} laporan</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Tool</th>
                                <th>Serial</th>
                                <th>Area</th>
                                <th>Dilaporkan Oleh</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($damageLogs as $log)
                                <tr>
                                    <td>{{ $log['tool_kode'] }}</td>
                                    <td>{{ $log['tool_nama'] }}</td>
                                    <td>{{ $log['serial'] }}</td>
                                    <td>{{ $log['area'] }}</td>
                                    <td>{{ $log['reported_by'] }}</td>
                                    <td class="text-gray-300 text-sm">{{ $log['reported_at'] }}</td>
                                    <td><span class="badge-neon">{{ $log['status'] }}</span></td>
                                    <td>{{ $log['notes'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Belum ada laporan kerusakan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @elseif ($activeTab === 'log-penambahan')
        <div class="mb-3">
            <div class="itool-section-title mb-1">Log Penambahan Tool</div>
            <div class="itool-section-subtitle">Riwayat penambahan tool ke inventori</div>
        </div>

        @if (!$canLogPenambahan)
            <div class="alert alert-danger">Access denied</div>
        @else
            <div class="itool-filter itool-box mb-4">
                <form method="GET" action="{{ route('report') }}" class="row g-3 align-items-end">
                    <input type="hidden" name="tab" value="log-penambahan">
                    <div class="col-12 col-md-6 col-lg-4">
                        <label class="form-label itool-form-label">Filter Area</label>
                        <select class="form-select" name="area">
                            <option value="">Semua Area</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area['code'] }}" {{ $selectedArea === $area['code'] ? 'selected' : '' }}>
                                    {{ $area['code'] }} - {{ $area['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 col-lg-2">
                        <button type="submit" class="btn btn-light w-100">Tampilkan</button>
                    </div>
                    <div class="col-12 col-lg-6 text-lg-end itool-filter-info">
                        Area aktif: <strong>{{ $selectedAreaName }}</strong>
                    </div>
                </form>
            </div>

            <div class="itool-table-wrap itool-box">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="itool-section-title">Daftar Penambahan</div>
                    <div class="itool-section-subtitle">Total {{ count($additionLogs) }} penambahan</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Tool</th>
                                <th>Serial</th>
                                <th>Area</th>
                                <th>Ditambahkan Oleh</th>
                                <th>Tanggal</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($additionLogs as $log)
                                <tr>
                                    <td>{{ $log['tool_kode'] }}</td>
                                    <td>{{ $log['tool_nama'] }}</td>
                                    <td>{{ $log['serial'] }}</td>
                                    <td>{{ $log['area'] }}</td>
                                    <td>{{ $log['added_by'] }}</td>
                                    <td class="text-gray-300 text-sm">{{ $log['added_at'] }}</td>
                                    <td>{{ $log['notes'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada log penambahan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @else
        <div class="row g-3 mb-4">
            @foreach ($reportSummary['counts'] as $status => $count)
                <div class="col-6 col-lg-4">
                    <div class="itool-stat-card itool-box">
                        <div class="itool-stat-label">{{ $status }}</div>
                        <div class="itool-stat-value">{{ $count }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="itool-table-wrap itool-box">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="itool-section-title">Rekap Status Request</div>
                <div class="itool-section-subtitle">Total {{ $reportSummary['total'] }} request</div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Status</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reportSummary['rows'] as $row)
                            <tr>
                                <td>{{ $row['status'] }}</td>
                                <td>{{ $row['count'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
