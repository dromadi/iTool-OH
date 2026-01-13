@extends('layouts.app')

@php
    use App\Services\FakeData;
@endphp

@section('content')
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <h2 class="itool-page-title">Detail Peminjaman</h2>
            <div class="itool-subtitle">Request {{ $loan['request_no'] ?? '-' }}</div>
        </div>
        <span class="badge bg-{{ $badgeClass }} itool-status-badge">{{ $loan['status'] }}</span>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!$canView)
        <div class="alert alert-danger">Access denied</div>
    @else
        <div class="row g-3">
            <div class="col-lg-7">
                <div class="itool-table-wrap itool-box mb-3">
                    <div class="itool-section-title">Informasi Request</div>
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <th class="w-50">Request No</th>
                                <td>{{ $loan['request_no'] }}</td>
                            </tr>
                            <tr>
                                <th>Area</th>
                                <td>{{ $loan['area'] }}</td>
                            </tr>
                            <tr>
                                <th>Project Leader</th>
                                <td>{{ $loan['project_leader'] }}</td>
                            </tr>
                            <tr>
                                <th>Site</th>
                                <td>{{ $loan['site'] }}</td>
                            </tr>
                            <tr>
                                <th>Usulan Peminjaman</th>
                                <td>{{ $loan['purpose'] }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="itool-table-wrap itool-box mb-3">
                    <div class="itool-section-title">Daftar Tool</div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Serial</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($loan['items'] as $item)
                                    <tr>
                                        <td>{{ $item['tool_kode'] }}</td>
                                        <td>{{ $item['tool_nama'] }}</td>
                                        <td>{{ $item['serial'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="itool-table-wrap itool-box mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="itool-section-title">Surat Jalan</div>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">Print</button>
                    </div>
                    @if (!empty($loan['surat_jalan']))
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <th class="w-50">Nomor</th>
                                    <td>{{ $loan['surat_jalan']['nomor'] }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>{{ $loan['surat_jalan']['tanggal'] }}</td>
                                </tr>
                                <tr>
                                    <th>Tujuan</th>
                                    <td>{{ $loan['surat_jalan']['tujuan'] }}</td>
                                </tr>
                            </table>
                        </div>
                    @else
                        <div class="text-muted">Surat jalan belum dibuat.</div>
                    @endif
                </div>

                <div class="itool-table-wrap itool-box">
                    <div class="itool-section-title">Logsheet Peminjaman</div>
                    @if (!empty($loan['logsheet']))
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <th class="w-50">Tanggal</th>
                                    <td>{{ $loan['logsheet']['tanggal'] }}</td>
                                </tr>
                                <tr>
                                    <th>Pengirim</th>
                                    <td>{{ $loan['logsheet']['pengirim'] }}</td>
                                </tr>
                                <tr>
                                    <th>Penerima</th>
                                    <td>{{ $loan['logsheet']['penerima'] }}</td>
                                </tr>
                                <tr>
                                    <th>Catatan</th>
                                    <td>{{ $loan['logsheet']['catatan'] }}</td>
                                </tr>
                            </table>
                        </div>
                    @else
                        <div class="text-muted">Logsheet belum diisi.</div>
                    @endif
                </div>
            </div>

            <div class="col-lg-5">
                <div class="itool-table-wrap itool-box mb-3">
                    <div class="itool-section-title">Timeline Status</div>
                    <div class="itool-timeline mt-2">
                        @foreach ($timelineSteps as $step)
                            <div class="itool-timeline-step {{ in_array($step['key'], $reachedStatuses, true) ? 'active' : '' }}">
                                {{ $step['label'] }}
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="itool-table-wrap itool-box">
                    <div class="itool-section-title">Aksi</div>
                    <div class="mt-2">
                        @if ($loan['status'] === 'DRAFT' && FakeData::can('loan.submit'))
                            <form method="POST" action="{{ route('peminjaman.submit', $loan['id']) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">Ajukan Peminjaman</button>
                            </form>
                        @elseif ($loan['status'] === 'SUBMITTED')
                            @if (FakeData::can('loan.approve'))
                                <form method="POST" action="{{ route('peminjaman.approve', $loan['id']) }}" class="mb-2">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100">Approve</button>
                                </form>
                            @endif
                            @if (FakeData::can('loan.reject'))
                                <form method="POST" action="{{ route('peminjaman.reject', $loan['id']) }}">
                                    @csrf
                                    <div class="mb-2">
                                        <input type="text" name="reason" class="form-control" placeholder="Alasan penolakan" required>
                                    </div>
                                    <button type="submit" class="btn btn-outline-danger w-100">Reject</button>
                                </form>
                            @endif
                        @elseif ($loan['status'] === 'APPROVED' && FakeData::can('loan.availability'))
                            <form method="POST" action="{{ route('peminjaman.availability', $loan['id']) }}">
                                @csrf
                                <button type="submit" class="btn btn-info w-100">Mulai Cek Ketersediaan</button>
                            </form>
                        @elseif ($loan['status'] === 'AVAIL_CHECK')
                            @if (FakeData::can('loan.mark_available'))
                                <form method="POST" action="{{ route('peminjaman.mark-available', $loan['id']) }}" class="mb-2">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100">Tool Tersedia</button>
                                </form>
                            @endif
                            @if (FakeData::can('loan.mark_unavailable'))
                                <form method="POST" action="{{ route('peminjaman.mark-unavailable', $loan['id']) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-warning w-100">Tool Tidak Tersedia</button>
                                </form>
                            @endif
                        @elseif ($loan['status'] === 'NOT_AVAILABLE')
                            <div class="alert alert-warning">Tool tidak tersedia. Substitusi atau revisi keranjang diperlukan.</div>
                            <button class="btn btn-outline-secondary w-100" disabled>Peminjaman antar area (Out of scope)</button>
                        @elseif ($loan['status'] === 'PREPARING' && FakeData::can('loan.prepare'))
                            <form method="POST" action="{{ route('peminjaman.prepare', $loan['id']) }}">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label">Nomor Surat Jalan</label>
                                    <input type="text" name="surat_jalan_nomor" class="form-control" value="{{ old('surat_jalan_nomor', $loan['surat_jalan']['nomor'] ?? '') }}" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Tanggal Surat Jalan</label>
                                    <input type="text" name="surat_jalan_tanggal" class="form-control" value="{{ old('surat_jalan_tanggal', $loan['surat_jalan']['tanggal'] ?? '') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tujuan</label>
                                    <input type="text" name="surat_jalan_tujuan" class="form-control" value="{{ old('surat_jalan_tujuan', $loan['surat_jalan']['tujuan'] ?? '') }}" required>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label">Tanggal Logsheet</label>
                                    <input type="text" name="logsheet_tanggal" class="form-control" value="{{ old('logsheet_tanggal') }}" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Pengirim</label>
                                    <input type="text" name="logsheet_pengirim" class="form-control" value="{{ old('logsheet_pengirim') }}" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Penerima</label>
                                    <input type="text" name="logsheet_penerima" class="form-control" value="{{ old('logsheet_penerima') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Catatan</label>
                                    <textarea name="logsheet_catatan" class="form-control" rows="2">{{ old('logsheet_catatan') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Simpan Logsheet</button>
                            </form>
                        @elseif ($loan['status'] === 'READY_TO_SEND' && FakeData::can('loan.mobilize'))
                            <form method="POST" action="{{ route('peminjaman.mobilize', $loan['id']) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">Mobilisasi ke Toolbox/Site</button>
                            </form>
                        @elseif ($loan['status'] === 'COMPLETED')
                            <div class="alert alert-success mb-0">Peminjaman sudah selesai.</div>
                        @else
                            <div class="text-muted">Tidak ada aksi untuk status ini.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="itool-table-wrap itool-box mt-3">
            <div class="itool-section-title">Audit Trail</div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Timestamp</th>
                            <th>Actor</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loan['audit'] as $audit)
                            <tr>
                                <td>{{ $audit['time'] }}</td>
                                <td>{{ $audit['actor_name'] }} ({{ $audit['actor_role'] }})</td>
                                <td>{{ $audit['from'] }}</td>
                                <td>{{ $audit['to'] }}</td>
                                <td>{{ $audit['notes'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
