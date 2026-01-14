@extends('layouts.app')

@section('content')
    @php
        $isCartView = request()->query('tab') === 'keranjang';
    @endphp

    <div class="itool-page-header mb-4">
        <h2 class="itool-page-title">{{ $isCartView ? 'Cek Keranjang' : 'Buat Peminjaman' }}</h2>
        <div class="itool-subtitle">
            {{ $isCartView ? 'Tinjau daftar tool yang sudah dipilih.' : 'Intra-area only, pilih tool dari area sendiri.' }}
        </div>
    </div>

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

    @if (!$canCreate)
        <div class="alert alert-danger">Access denied</div>
    @else
        <form method="POST" action="{{ route('peminjaman.store') }}" class="itool-table-wrap itool-box">
            @csrf
            @php
                $oldSelected = old('tools', []);
                $availabilityCounts = [];
                foreach ($tools as $toolItem) {
                    $key = $toolItem['nama'];
                    $availabilityCounts[$key] = ($availabilityCounts[$key] ?? 0)
                        + (strtolower($toolItem['status']) === 'available' ? 1 : 0);
                }
            @endphp

            @if ($isCartView)
                <div class="itool-cart-only">
                    <div class="itool-cart-panel" id="itool-cart-panel">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="itool-section-title mb-0">Keranjang</div>
                            <span class="itool-cart-count">0</span>
                        </div>
                        <div class="itool-cart-wrapper">
                            <ul class="list-unstyled mb-0 itool-cart-list"></ul>
                            <div class="text-muted itool-cart-empty">Belum ada tool yang dipilih.</div>
                        </div>
                        <div class="text-muted small mt-2">Keranjang disimpan di browser.</div>
                    </div>
                </div>
            @else
                <div class="itool-peminjaman-grid">
                    <div class="itool-tool-panel">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div>
                                <div class="itool-section-title mb-0">Pilih Tool (Area {{ $currentUser['area'] }})</div>
                                <div class="itool-section-subtitle">Intra-area only</div>
                            </div>
                            <div class="small text-muted" id="toolCountLabel">{{ count($tools) }} tool tersedia</div>
                        </div>
                        <div class="itool-tool-filter-bar">
                            <div class="itool-tool-filter">
                                <input type="search" id="toolSearch" class="form-control form-control-sm" placeholder="Cari nama/kode/serial">
                            </div>
                            <div class="itool-tool-filter">
                                <select id="toolStatusFilter" class="form-select form-select-sm">
                                    <option value="">Semua status</option>
                                    <option value="available">Available</option>
                                    <option value="borrowed">Borrowed</option>
                                    <option value="maintenance">Maintenance</option>
                                </select>
                            </div>
                            <div class="itool-tool-filter">
                                <select id="toolAvailabilityFilter" class="form-select form-select-sm">
                                    <option value="">Semua ketersediaan</option>
                                    <option value="available">Tersedia</option>
                                    <option value="not_available">Tidak tersedia</option>
                                </select>
                            </div>
                            <button type="button" class="btn btn-light btn-sm" id="toolFilterReset">Reset</button>
                        </div>
                        <div class="itool-tool-grid">
                            @forelse ($tools as $tool)
                                @php
                                    $isSelected = in_array($tool['id'], $oldSelected);
                                    $availableCount = $availabilityCounts[$tool['nama']] ?? 0;
                                    $qtyClass = $availableCount > 0 ? 'itool-tool-qty' : 'itool-tool-qty itool-tool-qty-empty';
                                @endphp
                                <article class="itool-tool-card" data-tool-id="{{ $tool['id'] }}" data-tool-name="{{ $tool['nama'] }}" data-tool-code="{{ $tool['kode'] }}" data-tool-serial="{{ $tool['serial'] }}" data-tool-status="{{ $tool['status'] }}" data-tool-available="{{ strtolower($tool['status']) === 'available' ? '1' : '0' }}">
                                    <div class="itool-tool-body">
                                        <div class="itool-tool-top">
                                            <div class="itool-tool-name">{{ $tool['nama'] }}</div>
                                            <span class="{{ $qtyClass }}">Tersedia: {{ $availableCount }}</span>
                                        </div>
                                        <div class="itool-tool-meta">
                                            <div class="itool-tool-code">{{ $tool['kode'] }} &middot; {{ $tool['serial'] }}</div>
                                            <span class="badge itool-tool-status">{{ $tool['status'] }}</span>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-light itool-add-to-cart {{ $isSelected ? 'disabled' : '' }}" data-tool-id="{{ $tool['id'] }}" aria-label="Tambah {{ $tool['nama'] }}">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </article>
                            @empty
                                <p class="text-muted mb-0">Tidak ada tool untuk area ini.</p>
                            @endforelse
                        </div>
                        <div class="itool-tool-empty text-muted" id="toolEmptyState">Tidak ada tool yang sesuai filter.</div>
                    </div>

                    <div class="itool-form-stack">
                        <div class="itool-form-panel">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Project Leader</label>
                                    <input type="text" name="project_leader" class="form-control" value="{{ old('project_leader') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Site</label>
                                    <input type="text" name="site" class="form-control" value="{{ old('site') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Area</label>
                                    <input type="text" class="form-control" value="{{ $currentUser['area'] }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Pemohon</label>
                                    <input type="text" class="form-control" value="{{ $currentUser['name'] }}" readonly>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Usulan Peminjaman</label>
                                    <textarea name="purpose" class="form-control" rows="3">{{ old('purpose') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="itool-cart-panel" id="itool-cart-panel">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="itool-section-title mb-0">Keranjang</div>
                                <span class="itool-cart-count">0</span>
                            </div>
                            <div class="itool-cart-wrapper">
                                <ul class="list-unstyled mb-0 itool-cart-list"></ul>
                                <div class="text-muted itool-cart-empty">Belum ada tool yang dipilih.</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div id="selected-tools-inputs"></div>

            <div class="mt-3 d-flex gap-2">
                @if ($isCartView)
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">Lanjut Isi Form</a>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Kembali</a>
                @else
                    <button type="submit" class="btn btn-primary">Simpan Draft</button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Kembali</a>
                @endif
            </div>
        </form>
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const addButtons = document.querySelectorAll('.itool-add-to-cart');
                    const cartList = document.querySelector('.itool-cart-list');
                    const cartEmpty = document.querySelector('.itool-cart-empty');
                    const cartCount = document.querySelector('.itool-cart-count');
                    const inputsContainer = document.getElementById('selected-tools-inputs');
                    const cartPanel = document.getElementById('itool-cart-panel');
                    const isCartView = @json($isCartView);
                    const toolData = @json($tools);
                    const storageKey = 'itool-cart-items';
                    const toolMap = new Map(toolData.map(tool => [String(tool.id), tool]));
                    const selectedTools = new Map();
                    const toolSearch = document.getElementById('toolSearch');
                    const toolStatusFilter = document.getElementById('toolStatusFilter');
                    const toolAvailabilityFilter = document.getElementById('toolAvailabilityFilter');
                    const toolFilterReset = document.getElementById('toolFilterReset');
                    const toolCards = document.querySelectorAll('.itool-tool-card');
                    const toolCountLabel = document.getElementById('toolCountLabel');
                    const toolEmptyState = document.getElementById('toolEmptyState');
                    const totalTools = toolCards.length;
                    const readStoredSelection = () => {
                        try {
                            const raw = localStorage.getItem(storageKey);
                            const parsed = raw ? JSON.parse(raw) : [];
                            return Array.isArray(parsed) ? parsed : [];
                        } catch (error) {
                            return [];
                        }
                    };
                    const normalizeSelection = (ids) => ids
                        .map((id) => String(id))
                        .filter((id) => toolMap.has(id));
                    const persistSelection = () => {
                        const ids = Array.from(selectedTools.keys());
                        if (ids.length === 0) {
                            localStorage.removeItem(storageKey);
                            return;
                        }
                        localStorage.setItem(storageKey, JSON.stringify(ids));
                    };
                    const initialSelection = normalizeSelection([
                        ...@json($oldSelected),
                        ...readStoredSelection(),
                    ]);

                    const setButtonState = (toolId, disabled) => {
                        const button = document.querySelector(`.itool-add-to-cart[data-tool-id="${toolId}"]`);
                        if (button) {
                            button.disabled = Boolean(disabled);
                            button.classList.toggle('disabled', Boolean(disabled));
                        }
                    };

                    const focusCart = () => {
                        if (cartPanel) {
                            cartPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    };

                    const renderCart = () => {
                        cartList.innerHTML = '';
                        inputsContainer.innerHTML = '';
                        if (selectedTools.size === 0) {
                            cartEmpty.classList.remove('d-none');
                            cartCount.textContent = '0';
                            return;
                        }

                        cartEmpty.classList.add('d-none');
                        cartCount.textContent = selectedTools.size;

                        selectedTools.forEach((tool) => {
                            const li = document.createElement('li');
                            li.className = 'itool-cart-item';
                            li.innerHTML = `
                                <div>
                                    <strong>${tool.nama}</strong>
                                    <div class="text-muted small">${tool.kode} &middot; ${tool.serial}</div>
                                </div>
                                <button type="button" class="btn btn-link text-danger itool-cart-remove" data-tool-id="${tool.id}" aria-label="Hapus ${tool.nama}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            `;
                            cartList.appendChild(li);

                            const hidden = document.createElement('input');
                            hidden.type = 'hidden';
                            hidden.name = 'tools[]';
                            hidden.value = tool.id;
                            inputsContainer.appendChild(hidden);
                        });
                    };

                    const updateToolCountLabel = (visibleCount) => {
                        if (!toolCountLabel) {
                            return;
                        }
                        toolCountLabel.textContent = `${visibleCount} dari ${totalTools} tool`;
                    };

                    const applyToolFilters = () => {
                        if (!toolCards.length) {
                            return;
                        }

                        const query = (toolSearch?.value || '').trim().toLowerCase();
                        const status = (toolStatusFilter?.value || '').toLowerCase();
                        const availability = toolAvailabilityFilter?.value || '';
                        let visibleCount = 0;

                        toolCards.forEach((card) => {
                            const name = (card.dataset.toolName || '').toLowerCase();
                            const code = (card.dataset.toolCode || '').toLowerCase();
                            const serial = (card.dataset.toolSerial || '').toLowerCase();
                            const cardStatus = (card.dataset.toolStatus || '').toLowerCase();
                            const isAvailable = card.dataset.toolAvailable === '1';

                            const matchesQuery = !query || name.includes(query) || code.includes(query) || serial.includes(query);
                            const matchesStatus = !status || cardStatus === status;
                            const matchesAvailability = !availability
                                || (availability === 'available' && isAvailable)
                                || (availability === 'not_available' && !isAvailable);

                            const shouldShow = matchesQuery && matchesStatus && matchesAvailability;
                            card.style.display = shouldShow ? '' : 'none';
                            if (shouldShow) {
                                visibleCount += 1;
                            }
                        });

                        if (toolEmptyState) {
                            toolEmptyState.style.display = visibleCount === 0 ? 'block' : 'none';
                        }
                        updateToolCountLabel(visibleCount);
                    };

                    const addTool = (toolId, shouldFocus = true) => {
                        if (selectedTools.has(String(toolId))) {
                            return;
                        }

                        const tool = toolMap.get(String(toolId));
                        if (!tool) {
                            return;
                        }

                        selectedTools.set(String(toolId), tool);
                        setButtonState(toolId, true);
                        renderCart();
                        persistSelection();
                        if (shouldFocus && isCartView) {
                            focusCart();
                        }
                    };

                    const removeTool = (toolId) => {
                        if (!selectedTools.has(String(toolId))) {
                            return;
                        }

                        selectedTools.delete(String(toolId));
                        setButtonState(toolId, false);
                        renderCart();
                        persistSelection();
                    };

                    cartList.addEventListener('click', (event) => {
                        const button = event.target.closest('.itool-cart-remove');
                        if (button) {
                            const toolId = button.dataset.toolId;
                            removeTool(toolId);
                        }
                    });

                    addButtons.forEach((button) => {
                        button.addEventListener('click', () => {
                            const toolId = button.dataset.toolId;
                            addTool(toolId);
                        });
                    });

                    if (toolSearch) {
                        toolSearch.addEventListener('input', applyToolFilters);
                    }
                    if (toolStatusFilter) {
                        toolStatusFilter.addEventListener('change', applyToolFilters);
                    }
                    if (toolAvailabilityFilter) {
                        toolAvailabilityFilter.addEventListener('change', applyToolFilters);
                    }
                    if (toolFilterReset) {
                        toolFilterReset.addEventListener('click', () => {
                            if (toolSearch) toolSearch.value = '';
                            if (toolStatusFilter) toolStatusFilter.value = '';
                            if (toolAvailabilityFilter) toolAvailabilityFilter.value = '';
                            applyToolFilters();
                        });
                    }

                    initialSelection.forEach((toolId) => {
                        addTool(toolId, false);
                    });

                    applyToolFilters();

                    if (new URL(window.location.href).searchParams.get('tab') === 'keranjang' && isCartView) {
                        if (cartPanel) {
                            cartPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    }
                });
            </script>
        @endpush
    @endif
@endsection
