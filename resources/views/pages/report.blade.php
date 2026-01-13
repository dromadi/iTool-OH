@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h2 class="itool-page-title">Report</h2>
        <div class="itool-subtitle">Rekap status permintaan dan aktivitas</div>
    </div>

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
@endsection
