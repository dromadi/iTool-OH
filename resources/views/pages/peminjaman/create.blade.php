@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h2 class="itool-page-title">Buat Peminjaman</h2>
        <div class="itool-subtitle">Intra-area only, pilih tool dari area sendiri.</div>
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

            <hr>

            @php
                $oldSelected = old('tools', []);
                $availabilityCounts = [];
                foreach ($tools as $toolItem) {
                    $key = $toolItem['nama'];
                    $availabilityCounts[$key] = ($availabilityCounts[$key] ?? 0)
                        + (strtolower($toolItem['status']) === 'available' ? 1 : 0);
                }
            @endphp

            <div class="itool-peminjaman-layout">
                <div class="itool-tool-panel">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <div class="itool-section-title mb-0">Pilih Tool (Area {{ $currentUser['area'] }})</div>
                            <div class="itool-section-subtitle">Intra-area only</div>
                        </div>
                        <div class="small text-muted">{{ count($tools) }} tool tersedia</div>
                    </div>
                    <div class="itool-tool-grid">
                        @forelse ($tools as $tool)
                            @php
                                $isSelected = in_array($tool['id'], $oldSelected);
                                $availableCount = $availabilityCounts[$tool['nama']] ?? 0;
                                $qtyClass = $availableCount > 0 ? 'itool-tool-qty' : 'itool-tool-qty itool-tool-qty-empty';
                            @endphp
                            <article class="itool-tool-card" data-tool-id="{{ $tool['id'] }}" data-tool-name="{{ $tool['nama'] }}" data-tool-code="{{ $tool['kode'] }}" data-tool-serial="{{ $tool['serial'] }}" data-tool-status="{{ $tool['status'] }}">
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

            <div id="selected-tools-inputs"></div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Draft</button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Kembali</a>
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
                    const toolData = @json($tools);
                    const initialSelection = @json($oldSelected);
                    const toolMap = new Map(toolData.map(tool => [String(tool.id), tool]));
                    const selectedTools = new Map();
                    const menuLinks = document.querySelectorAll('.itool-nav-group[data-group="menu"] .itool-submenu-link');

                    const setButtonState = (toolId, disabled) => {
                        const button = document.querySelector(`.itool-add-to-cart[data-tool-id="${toolId}"]`);
                        if (button) {
                            button.disabled = Boolean(disabled);
                            button.classList.toggle('disabled', Boolean(disabled));
                        }
                    };

                    const setCartMenuActive = (active) => {
                        const currentPath = window.location.pathname;
                        menuLinks.forEach((link) => {
                            let url;
                            try {
                                url = new URL(link.href, window.location.origin);
                            } catch (error) {
                                return;
                            }
                            if (url.pathname !== currentPath) return;
                            const isCart = url.searchParams.get('tab') === 'keranjang';
                            link.classList.toggle('active', active ? isCart : !isCart);
                        });
                    };

                    const setCartTab = (active) => {
                        const url = new URL(window.location.href);
                        if (active) {
                            url.searchParams.set('tab', 'keranjang');
                        } else {
                            url.searchParams.delete('tab');
                        }
                        history.replaceState(null, '', url);
                    };

                    const focusCart = () => {
                        setCartMenuActive(true);
                        setCartTab(true);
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
                        if (shouldFocus) {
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

                    initialSelection.forEach((toolId) => {
                        addTool(toolId, false);
                    });

                    if (new URL(window.location.href).searchParams.get('tab') === 'keranjang') {
                        setCartMenuActive(true);
                        if (cartPanel) {
                            cartPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    }
                });
            </script>
        @endpush
    @endif
@endsection
