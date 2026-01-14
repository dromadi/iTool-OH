@extends('layouts.app')

@section('content')
    @php
        $activeTab = $tab ?? 'tools';
    @endphp

    <div class="mb-4">
        <h2 class="itool-page-title">Admin Area</h2>
        <div class="itool-subtitle">Inventori tools dan pengaturan area</div>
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

    <div class="itool-table-wrap itool-box mb-4">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a class="btn btn-sm {{ $activeTab === 'tools' ? 'btn-light' : 'btn-outline-light' }}"
               href="{{ route('admin', ['tab' => 'tools', 'area' => $selectedArea]) }}">
                Inventori Tools
            </a>
            <a class="btn btn-sm {{ $activeTab === 'jenis' ? 'btn-light' : 'btn-outline-light' }}"
               href="{{ route('admin', ['tab' => 'jenis']) }}">
                Tambah Jenis Tool
            </a>
            <a class="btn btn-sm {{ $activeTab === 'pengguna' ? 'btn-light' : 'btn-outline-light' }}"
               href="{{ route('admin', ['tab' => 'pengguna']) }}">
                Tambah Pengguna
            </a>
            <a class="btn btn-sm {{ $activeTab === 'server' ? 'btn-light' : 'btn-outline-light' }}"
               href="{{ route('admin', ['tab' => 'server']) }}">
                Tambah Server
            </a>
        </div>
    </div>

    @if ($activeTab === 'pengguna')
        <div class="row g-4">
            <div class="col-12 col-lg-5">
                <div class="itool-table-wrap itool-box">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <div class="itool-section-title mb-1">Tambah Pengguna</div>
                            <div class="itool-section-subtitle">Lengkapi data pengguna baru</div>
                        </div>
                    </div>
                    @if (!$canAddUser)
                        <div class="alert alert-danger mb-0">Access denied</div>
                    @else
                        <form method="POST" action="{{ route('admin.users.store') }}" class="row g-3">
                            @csrf
                            <div class="col-12">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Area</label>
                                <select class="form-select" name="area" required>
                                    <option value="">Pilih Area</option>
                                    @foreach ($areas as $area)
                                        <option value="{{ $area['code'] }}" {{ old('area') === $area['code'] ? 'selected' : '' }}>
                                            {{ $area['code'] }} - {{ $area['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Role</label>
                                <select class="form-select" name="role_key" required>
                                    <option value="">Pilih Role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role['key'] }}" {{ old('role_key') === $role['key'] ? 'selected' : '' }}>
                                            {{ $role['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100">Simpan Pengguna</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
            <div class="col-12 col-lg-7">
                <div class="itool-table-wrap itool-box">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="itool-section-title">Daftar Pengguna</div>
                        <div class="itool-section-subtitle">Total {{ count($users) }} pengguna</div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Area</th>
                                    <th>Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr>
                                        <td>{{ $user['name'] }}</td>
                                        <td>{{ $user['area'] }}</td>
                                        <td>
                                            @if ($canChangeUserRole)
                                                <form method="POST" action="{{ route('admin.users.role', $user['id']) }}" class="d-flex flex-wrap align-items-center gap-2">
                                                    @csrf
                                                    <select class="form-select form-select-sm" name="role_key" style="min-width: 140px;" required>
                                                        @foreach ($roles as $role)
                                                            <option value="{{ $role['key'] }}" {{ ($user['role_key'] ?? '') === $role['key'] ? 'selected' : '' }}>
                                                                {{ $role['label'] }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-outline-primary">Ubah</button>
                                                </form>
                                            @else
                                                {{ $user['role'] }}
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">Belum ada pengguna.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @elseif ($activeTab === 'jenis')
        <div class="row g-4">
            <div class="col-12 col-lg-5">
                <div class="itool-table-wrap itool-box">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <div class="itool-section-title mb-1">Tambah Jenis Tool</div>
                            <div class="itool-section-subtitle">Definisikan jenis tool baru</div>
                        </div>
                    </div>
                    @if (!$canAddToolType)
                        <div class="alert alert-danger mb-0">Access denied</div>
                    @else
                        <form method="POST" action="{{ route('admin.tool-types.store') }}" class="row g-3">
                            @csrf
                            <div class="col-12">
                                <label class="form-label">Nama Jenis Tool</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Kategori</label>
                                <input type="text" name="category" class="form-control" value="{{ old('category') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100">Simpan Jenis Tool</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
            <div class="col-12 col-lg-7">
                <div class="itool-table-wrap itool-box">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="itool-section-title">Daftar Jenis Tool</div>
                        <div class="itool-section-subtitle">Total {{ count($toolTypes) }} jenis</div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($toolTypes as $type)
                                    <tr>
                                        <td>{{ $type['name'] }}</td>
                                        <td>{{ $type['category'] }}</td>
                                        <td>{{ $type['description'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">Belum ada jenis tool.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @elseif ($activeTab === 'server')
        <div class="row g-4">
            <div class="col-12 col-lg-5">
                <div class="itool-table-wrap itool-box">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <div class="itool-section-title mb-1">Tambah Server</div>
                            <div class="itool-section-subtitle">Simpan data server internal</div>
                        </div>
                    </div>
                    @if (!$canAddServer)
                        <div class="alert alert-danger mb-0">Access denied</div>
                    @else
                        <form method="POST" action="{{ route('admin.servers.store') }}" class="row g-3">
                            @csrf
                            <div class="col-12">
                                <label class="form-label">Nama Server</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">IP Address</label>
                                <input type="text" name="ip_address" class="form-control" value="{{ old('ip_address') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Lokasi</label>
                                <input type="text" name="location" class="form-control" value="{{ old('location') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="Active" {{ old('status') === 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Standby" {{ old('status') === 'Standby' ? 'selected' : '' }}>Standby</option>
                                    <option value="Maintenance" {{ old('status') === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100">Simpan Server</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
            <div class="col-12 col-lg-7">
                <div class="itool-table-wrap itool-box">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="itool-section-title">Daftar Server</div>
                        <div class="itool-section-subtitle">Total {{ count($servers) }} server</div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>IP Address</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($servers as $server)
                                    <tr>
                                        <td>{{ $server['name'] }}</td>
                                        <td>{{ $server['ip_address'] }}</td>
                                        <td>{{ $server['location'] }}</td>
                                        <td>{{ $server['status'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Belum ada server.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="itool-filter itool-box mb-4">
            <form method="GET" action="{{ route('admin') }}" class="row g-3 align-items-end">
                <input type="hidden" name="tab" value="tools">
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
                <div class="itool-section-title">Inventori Tools</div>
                <div class="itool-section-subtitle">Total {{ count($tools) }} tools</div>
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
                        @forelse ($tools as $tool)
                            <tr>
                                <td>{{ $tool['kode'] }}</td>
                                <td>{{ $tool['nama'] }}</td>
                                <td>{{ $tool['serial'] }}</td>
                                <td>{{ $tool['area_owner'] }}</td>
                                <td>
                                    <span class="badge itool-badge-status">{{ $tool['status'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada tools untuk area ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
