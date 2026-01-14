<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iTool OH - Internal Tool Control for Overhaul</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    @include('partials.topbar')

    <div class="itool-bg-accents" aria-hidden="true">
        <div class="bg-blob blob-1" aria-hidden="true"></div>
        <div class="bg-blob blob-2" aria-hidden="true"></div>
        <div class="bg-blob blob-3" aria-hidden="true"></div>
    </div>

    <main class="container-fluid itool-main">
        <div class="row g-4 align-items-start">
            <div class="col-lg-3 col-xl-2 d-none d-lg-block sidebar-col">
                @include('partials.sidebar')
            </div>
            <div class="col-12 col-lg-9 col-xl-10 main-col">
                <section class="itool-content itool-box">
                    <div class="itool-content-inner">
                        @yield('content')
                    </div>
                </section>
            </div>
        </div>
    </main>

    <div class="offcanvas offcanvas-start itool-offcanvas" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="sidebarOffcanvasLabel">Menu</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            @include('partials.sidebar')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            const body = document.body;
            const toggleBtn = document.getElementById('sidebarToggle');
            const storageKey = 'itool-sidebar-collapsed-v2';
            localStorage.removeItem('itool-sidebar-collapsed');
            const applyState = (collapsed) => {
                if (collapsed) {
                    body.classList.add('sidebar-collapsed');
                } else {
                    body.classList.remove('sidebar-collapsed');
                }
            };
            const setIcon = (collapsed) => {
                const icon = toggleBtn?.querySelector('.sidebar-toggle-icon');
                if (icon) icon.textContent = collapsed ? '»' : '«';
            };
            const initialCollapsed = localStorage.getItem(storageKey) === '1';
            applyState(initialCollapsed);
            setIcon(initialCollapsed);
            if (toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    const next = !body.classList.contains('sidebar-collapsed');
                    applyState(next);
                    setIcon(next);
                    localStorage.setItem(storageKey, next ? '1' : '0');
                });
            }

            // Submenu toggle functionality with event delegation
            const submenuCollapseKey = 'itool-submenu-collapsed';
            
            // Load saved submenu states
            const loadSubmenuStates = () => {
                const saved = localStorage.getItem(submenuCollapseKey);
                const collapsed = saved ? JSON.parse(saved) : null;

                document.querySelectorAll('.itool-nav-toggle').forEach(btn => {
                    const group = btn.dataset.group;
                    const navGroup = btn.closest('.itool-nav-group');
                    const isCollapsed = collapsed ? collapsed[group] !== false : true;

                    if (isCollapsed) {
                        navGroup.classList.add('submenu-collapsed');
                        btn.classList.add('collapsed');
                        btn.setAttribute('aria-expanded', 'false');
                    } else {
                        navGroup.classList.remove('submenu-collapsed');
                        btn.classList.remove('collapsed');
                        btn.setAttribute('aria-expanded', 'true');
                    }
                });
            };

            // Initialize submenu states on page load
            loadSubmenuStates();

            // Use event delegation for submenu toggle buttons
            document.addEventListener('click', (e) => {
                const btn = e.target.closest('.itool-nav-toggle');
                if (!btn) return;
                
                e.preventDefault();
                e.stopPropagation();
                
                    const group = btn.dataset.group;
                const navGroup = btn.closest('.itool-nav-group');
                
                if (!group) return;

                // Toggle ALL instances of this group (desktop and offcanvas)
                const groups = document.querySelectorAll(`.itool-nav-group[data-group="${group}"]`);
                const buttons = document.querySelectorAll(`.itool-nav-toggle[data-group="${group}"]`);

                // Determine next state (if any group is collapsed, we will expand; otherwise collapse)
                const anyCollapsed = Array.from(groups).some(g => g.classList.contains('submenu-collapsed'));
                const shouldCollapse = !anyCollapsed;

                groups.forEach(g => {
                    if (shouldCollapse) g.classList.add('submenu-collapsed');
                    else g.classList.remove('submenu-collapsed');
                });
                buttons.forEach(b => {
                    b.classList.toggle('collapsed', shouldCollapse);
                    b.setAttribute('aria-expanded', (!shouldCollapse).toString());
                });

                // Save state to localStorage
                const saved = localStorage.getItem(submenuCollapseKey);
                const collapsed = saved ? JSON.parse(saved) : {};
                collapsed[group] = shouldCollapse;
                localStorage.setItem(submenuCollapseKey, JSON.stringify(collapsed));
            });

            // Re-initialize when offcanvas is shown (mobile sidebar)
            const offcanvasEl = document.getElementById('sidebarOffcanvas');
            if (offcanvasEl) {
                offcanvasEl.addEventListener('show.bs.offcanvas', () => {
                    // Delay to ensure DOM is ready
                    setTimeout(() => {
                        loadSubmenuStates();
                    }, 100);
                });
            }

            // Theme toggle (futuristic <-> classic)
            const themeKey = 'itool-theme';
            const themeToggleBtn = document.getElementById('themeToggle');
            const applyTheme = (theme) => {
                if (theme === 'classic') {
                    document.body.classList.add('theme-classic');
                } else {
                    document.body.classList.remove('theme-classic');
                }
                if (themeToggleBtn) {
                    themeToggleBtn.innerHTML = theme === 'classic' ? '<i class="bi bi-moon-stars"></i>' : '<i class="bi bi-brightness-high"></i>';
                }
            };

            const initialTheme = localStorage.getItem(themeKey) || 'future';
            applyTheme(initialTheme);

            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', () => {
                    const current = localStorage.getItem(themeKey) || 'future';
                    const next = current === 'future' ? 'classic' : 'future';
                    localStorage.setItem(themeKey, next);
                    applyTheme(next);
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
