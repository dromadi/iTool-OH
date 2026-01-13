@php
    $currentUser = \App\Services\FakeData::getCurrentUser();
    $currentRoleKey = session('role', 'admin');
    $currentRoleLabel = \App\Services\FakeData::getRoleLabel($currentRoleKey);
    $roles = \App\Services\FakeData::roles();
    $areas = \App\Services\FakeData::getAreas();
    $demoArea = session('demo_area');
    $activeArea = $demoArea ?: ($currentUser['area'] ?? null);
@endphp

<header class="itool-topbar py-3 sticky-top" style="z-index: 1020;">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between gap-4 flex-wrap">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
                    <i class="bi bi-list"></i> Menu
                </button>
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-xl p-2 flex items-center justify-center" style="background: linear-gradient(135deg, #1f8bff 0%, #2ee3ff 100%); width: 45px; height: 45px;">
                        <i class="bi bi-tools text-white text-xl"></i>
                    </div>
                    <div>
                        <div class="text-white font-bold" style="font-size: 1.1rem;">iTool OH</div>
                        <div class="text-gray-300 text-xs">Internal Tool Control</div>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3 flex-wrap justify-content-end">
                <div class="dropdown">
                    <button id="themeToggle" class="btn btn-sm theme-toggle me-2" type="button" title="Toggle futuristic theme">
                        <i class="bi bi-brightness-high"></i>
                    </button>
                    <button class="btn btn-sm btn-light dropdown-toggle font-semibold me-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background: rgba(12, 26, 45, 0.55); border: 1px solid rgba(53, 184, 255, 0.35); color: #e9f5ff;">
                        <i class="bi bi-geo-alt"></i> Area: {{ $activeArea ?? '-' }}
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-2" style="background: rgba(6, 16, 30, 0.95); border: 1px solid rgba(53, 184, 255, 0.2); backdrop-filter: blur(10px); border-radius: 12px;">
                        <div class="small text-gray-300 mb-2 px-2">Pilih Area</div>
                        @foreach ($areas as $area)
                            @php
                                $isActive = $activeArea === $area['code'];
                            @endphp
                            <form method="POST" action="{{ route('set-area') }}" class="mb-1">
                                @csrf
                                <input type="hidden" name="area" value="{{ $area['code'] }}">
                                <button type="submit" class="dropdown-item w-100 text-left px-3 py-2 rounded-lg text-gray-200 {{ $isActive ? 'active text-white font-semibold' : 'hover:bg-white/10' }}" style="{{ $isActive ? 'background: linear-gradient(135deg, rgba(53, 184, 255, 0.35) 0%, rgba(65, 242, 182, 0.35) 100%);' : '' }}">
                                    {{ $area['code'] }} - {{ $area['name'] }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                    <button class="btn btn-sm btn-light dropdown-toggle font-semibold" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background: rgba(12, 26, 45, 0.55); border: 1px solid rgba(53, 184, 255, 0.35); color: #e9f5ff;">
                        <i class="bi bi-person-circle"></i> Role: {{ $currentRoleLabel }}
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-2" style="background: rgba(6, 16, 30, 0.95); border: 1px solid rgba(53, 184, 255, 0.2); backdrop-filter: blur(10px); border-radius: 12px;">
                        <div class="small text-gray-300 mb-2 px-2">Pilih Role</div>
                        @foreach ($roles as $role)
                            <form method="POST" action="{{ route('set-role') }}" class="mb-1">
                                @csrf
                                <input type="hidden" name="role" value="{{ $role['key'] }}">
                                @php $isActive = $role['key'] === $currentRoleKey; @endphp
                                <button type="submit" class="dropdown-item w-100 text-left px-3 py-2 rounded-lg text-gray-200 {{ $isActive ? 'active text-white font-semibold' : 'hover:bg-white/10' }}" style="{{ $isActive ? 'background: linear-gradient(135deg, rgba(53, 184, 255, 0.35) 0%, rgba(65, 242, 182, 0.35) 100%);' : '' }}">
                                    {{ $role['label'] }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
                <div class="d-flex gap-4">
                    <div>
                        <div class="text-white font-bold text-sm">Danantara</div>
                        <div class="text-gray-300 text-xs">Indonesia</div>
                    </div>
                    <div>
                        <div class="text-white font-bold text-sm">PLN</div>
                        <div class="text-gray-300 text-xs">Indonesia Power</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
