@extends('layouts.app')

@section('content')
    <div class="itool-dashboard">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-6 itool-dashboard-hero animate-fade-in-up">
            <div>
                <h2 class="itool-page-title text-white mb-2" style="font-size: 2.5rem; font-weight: 800; background: linear-gradient(135deg, #35b8ff 0%, #41f2b6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Dashboard</h2>
                <div class="text-gray-300">Ringkasan tools dan request terbaru</div>
            </div>
            <div class="px-4 py-2 rounded-full text-white text-sm font-semibold" style="background: linear-gradient(135deg, #35b8ff 0%, #41f2b6 100%); box-shadow: 0 10px 30px rgba(53, 184, 255, 0.3);">
                Internal Tool Control for Overhaul
            </div>
        </div>

        @php
            $statCards = [
                ['label' => 'Total Tools', 'value' => $summary['total'], 'icon' => 'bi-wrench', 'class' => ''],
                ['label' => 'Available', 'value' => $summary['available'], 'icon' => 'bi-box-seam', 'class' => 'stat-available'],
                ['label' => 'Borrowed', 'value' => $summary['borrowed'], 'icon' => 'bi-arrow-left-right', 'class' => 'stat-borrowed'],
                ['label' => 'Maintenance', 'value' => $summary['maintenance'], 'icon' => 'bi-gear', 'class' => 'stat-maintenance'],
            ];
        @endphp

        <div class="row g-4 mb-6 itool-dashboard-stats">
            @foreach ($statCards as $card)
                <div class="col-6 col-lg-3 animate-fade-in-up">
                    <div class="itool-stat-card {{ $card['class'] }}">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div class="stat-label">{{ $card['label'] }}</div>
                            <div style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, rgba(53, 184, 255, 0.35) 0%, rgba(65, 242, 182, 0.3) 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(53, 184, 255, 0.12);">
                                <i class="bi {{ $card['icon'] }} text-xl" style="color: #04121f;"></i>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="stat-value">{{ $card['value'] }}</div>
                            <svg class="stat-sparkline" viewBox="0 0 100 40" preserveAspectRatio="none" aria-hidden="true">
                                <polyline points="0,30 10,22 20,26 30,18 40,12 50,20 60,10 70,14 80,8 100,20" class="sparkline-accent"></polyline>
                            </svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="itool-box p-6 animate-fade-in-up">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h3 class="mb-1 text-white font-bold text-lg">Request Terbaru</h3>
                    <div class="text-gray-400 text-sm">Menampilkan {{ count($latestRequests) }} request</div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-uppercase text-xs">Request No</th>
                            <th class="text-uppercase text-xs">Area Peminjam</th>
                            <th class="text-uppercase text-xs">Area Pemilik</th>
                            <th class="text-uppercase text-xs">Status</th>
                            <th class="text-uppercase text-xs">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestRequests as $request)
                            <tr>
                                <td class="font-semibold text-blue-300">{{ $request['request_no'] }}</td>
                                <td class="text-gray-300">{{ $request['peminjam_area'] }}</td>
                                <td class="text-gray-300">{{ $request['pemilik_area'] }}</td>
                                <td>
                                    @php $pulse = in_array(strtolower($request['status']), ['review', 'approved', 'mobilized']); @endphp
                                    <span class="badge badge-neon {{ $pulse ? 'pulse' : '' }}">{{ $request['status'] }}</span>
                                </td>
                                <td class="text-gray-400 text-sm">{{ $request['tanggal'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="itool-box p-6 mt-6 animate-fade-in-up itool-user-context">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-4">
                <div>
                    <h3 class="itool-section-title mb-1">User Context</h3>
                    <div class="itool-section-subtitle">Logged in as: <strong class="text-blue-300">{{ $currentUser['name'] }}</strong></div>
                </div>
                <div class="d-flex gap-3 flex-wrap">
                    <div class="itool-context-pill itool-context-pill-muted">
                        Area: <strong class="text-cyan-300">{{ \App\Services\FakeData::getAreaName($currentUser['area']) }}</strong>
                    </div>
                    <div class="itool-context-pill itool-context-pill-orange">
                        Role: <strong class="text-orange-300">{{ $currentRoleLabel }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
