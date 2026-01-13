@extends('layouts.app')

@section('content')
    @if (($tab ?? null) === 'inbox')
        <div class="mb-4">
            <h2 class="itool-page-title">Inbox</h2>
            <div class="itool-subtitle">Permintaan yang membutuhkan tindak lanjut</div>
        </div>

        @if (!$canInbox)
            <div class="alert alert-danger">Access denied</div>
        @else
            <div class="itool-table-wrap itool-box">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <div>
                        <div class="itool-section-title mb-1">Request Masuk</div>
                        <div class="itool-section-subtitle">Total {{ count($inboxItems) }} request</div>
                    </div>
                    <span class="itool-status-pill">Inbox</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-xs">Request No</th>
                                <th class="text-uppercase text-xs">Area</th>
                                <th class="text-uppercase text-xs">Usulan</th>
                                <th class="text-uppercase text-xs">Jumlah Tool</th>
                                <th class="text-uppercase text-xs">Status</th>
                                <th class="text-uppercase text-xs">Update</th>
                                <th class="text-uppercase text-xs">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($inboxItems as $item)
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
                                    <td colspan="7" class="text-center text-muted">Belum ada request masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @elseif (($tab ?? null) === 'pengembalian')
        <div class="mb-4">
            <h2 class="itool-page-title">Pengembalian</h2>
            <div class="itool-subtitle">Daftar alat yang sedang dipinjam dan siap dikembalikan</div>
        </div>

        @if (!$canPengembalian)
            <div class="alert alert-danger">Access denied</div>
        @else
            <div class="itool-table-wrap itool-box">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <div>
                        <div class="itool-section-title mb-1">Pengembalian Aktif</div>
                        <div class="itool-section-subtitle">Total {{ count($returnItems) }} request</div>
                    </div>
                    <span class="itool-status-pill">Pengembalian</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-xs">Request No</th>
                                <th class="text-uppercase text-xs">Area</th>
                                <th class="text-uppercase text-xs">Usulan</th>
                                <th class="text-uppercase text-xs">Jumlah Tool</th>
                                <th class="text-uppercase text-xs">Status</th>
                                <th class="text-uppercase text-xs">Update</th>
                                <th class="text-uppercase text-xs">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($returnItems as $item)
                                <tr>
                                    <td class="font-semibold text-blue-300">{{ $item['request_no'] }}</td>
                                    <td>{{ $item['area'] }}</td>
                                    <td>{{ $item['purpose'] }}</td>
                                    <td>{{ $item['tool_count'] }} tool</td>
                                    <td><span class="badge-neon">{{ $item['status'] }}</span></td>
                                    <td class="text-gray-300 text-sm">{{ $item['last_update'] }}</td>
                                    <td>
                                        @if ($canReturn && $item['status'] === 'MOBILIZED')
                                            <form method="POST" action="{{ route('peminjaman.return', $item['id']) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">Konfirmasi</button>
                                            </form>
                                        @else
                                            <a class="btn btn-sm btn-light" href="{{ route('peminjaman.show', $item['id']) }}">Detail</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada pengembalian aktif.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @else
        <div class="mb-4">
            <h2 class="itool-page-title">Menu Utama</h2>
            <div class="itool-subtitle">Pilih shortcut untuk memulai proses</div>
        </div>

        <div class="row g-3">
            @foreach ($tiles as $tile)
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ $tile['link'] }}" class="itool-tile itool-box">
                        <div class="itool-tile-icon">{{ $tile['icon'] }}</div>
                        <div class="itool-tile-content">
                            <div class="itool-tile-title">{{ $tile['title'] }}</div>
                            <div class="itool-tile-subtitle">{{ $tile['subtitle'] }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
@endsection
