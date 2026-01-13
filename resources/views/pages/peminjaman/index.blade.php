@extends('layouts.app')

@php
    use App\Services\FakeData;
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
@endphp

@section('content')
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <h2 class="itool-page-title">Daftar Peminjaman</h2>
            <div class="itool-subtitle">Peminjaman Tool Intra Area (OH)</div>
        </div>
        @if (FakeData::can('loan.create'))
            <a href="{{ route('peminjaman.create') }}" class="btn btn-light">Buat Peminjaman</a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if (!$canView)
        <div class="alert alert-danger">Access denied</div>
    @else
        <div class="itool-table-wrap itool-box">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="itool-section-title">Request Peminjaman</div>
                <div class="itool-section-subtitle">Total {{ count($requests) }} request</div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Request No</th>
                            <th>Area</th>
                            <th>Project Leader</th>
                            <th>Status</th>
                            <th>Jumlah Tool</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $request)
                            <tr>
                                <td>{{ $request['request_no'] }}</td>
                                <td>{{ $request['area'] }}</td>
                                <td>{{ $request['project_leader'] }}</td>
                                <td>
                                    <span class="badge bg-{{ $badgeMap[$request['status']] ?? 'secondary' }}">{{ $request['status'] }}</span>
                                </td>
                                <td>{{ count($request['items']) }}</td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('peminjaman.show', $request['id']) }}">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada request peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
