@extends('layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div class="itool-header-bar">Peminjaman Tool Intra Area (OH)</div>
        <div class="itool-status-pill">Intra-area only</div>
    </div>

    @if (!$canView)
        <div class="alert alert-danger">Access denied</div>
    @else
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="flowchart itool-box">
                    <div class="flow-node">Usulan Peminjaman</div>
                    <div class="flow-arrow">&#8595;</div>
                    <div class="flow-node">Pengajuan Peminjaman</div>
                    <div class="flow-arrow">&#8595;</div>
                    <div class="flow-decision"><span>Persetujuan SP Tool</span></div>

                    <div class="flow-branch">
                        <div class="flow-branch-col">
                            <div class="flow-branch-label">Tidak</div>
                            <div class="flow-node flow-node-muted">Rejected</div>
                        </div>
                        <div class="flow-branch-col">
                            <div class="flow-branch-label">Ya</div>
                            <div class="flow-decision"><span>Ketersediaan Tool</span></div>
                            <div class="flow-branch">
                                <div class="flow-branch-col">
                                    <div class="flow-branch-label">Tidak</div>
                                    <div class="flow-node flow-node-disabled">
                                        Peminjaman antar area
                                        <span class="flow-muted">(Out of scope / disabled)</span>
                                    </div>
                                </div>
                                <div class="flow-branch-col">
                                    <div class="flow-branch-label">Ya</div>
                                    <div class="flow-node">Penyiapan dari Gudang</div>
                                    <div class="flow-arrow">&#8595;</div>
                                    <div class="flow-node">Mobilisasi ke Toolbox/Site</div>
                                    <div class="flow-arrow">&#8595;</div>
                                    <div class="flow-node">Selesai</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="itool-table-wrap itool-box">
                    <div class="itool-section-title">Langkah 1-5</div>
                    <ol class="workflow-steps">
                        <li><strong>Project Leader</strong> membuat usulan peminjaman di awal proyek.</li>
                        <li><strong>Site Co (User)</strong> mengajukan peminjaman dan menyiapkan keranjang tool.</li>
                        <li><strong>SP Tool (Asman)</strong> melakukan review dan approve atau reject.</li>
                        <li><strong>Pic Tool</strong> cek ketersediaan, penyiapan gudang, serta logsheet.</li>
                        <li><strong>Tool Keeper</strong> mobilisasi tool ke toolbox atau site.</li>
                    </ol>
                    <div class="workflow-note">Catatan: Peminjaman antar area ditampilkan sebagai out of scope.</div>
                </div>
            </div>
        </div>
    @endif
@endsection
