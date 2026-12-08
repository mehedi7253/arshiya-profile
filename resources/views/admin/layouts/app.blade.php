<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Arshiya Technology — Admin Control Center</title>

    <!-- Google Fonts & Bootstrap 5 -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #0B132B;
            --sidebar-hover: rgba(255, 255, 255, 0.06);
            --brand-cyan: #38B6C9;
            --brand-cyan-dark: #0E9AA7;
            --body-bg: #F4F7FA;
            --sidebar-width: 265px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--body-bg);
            color: #1E293B;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Desktop Sidebar */
       .admin-sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #0B132B 0%, #101C3D 100%);
            height: 100vh;
            height: 100dvh; /* মোবাইল ব্রাউজার অ্যাড্রেস বারের জন্য পারফেক্ট হাইট */
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            overflow-y: auto; /* পুরো সাইডবার স্ক্রলযোগ্য করবে */
            overscroll-behavior: contain;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            transition: transform 0.3s ease;
        }

        .admin-sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(56, 182, 201, 0.35);
            border-radius: 10px;
        }

        .sidebar-nav {
            padding: 16px 14px;
            flex: 1 0 auto; /* যাতে আইটেমগুলো সংকুচিত না হয়ে নিচে স্ক্রল হয় */
        }

        /* Main Content Wrapper */
        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        /* Mobile Responsive Breakpoint */
        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .admin-main {
                margin-left: 0;
            }
            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(11, 19, 43, 0.55);
                backdrop-filter: blur(2px);
                z-index: 1035;
                display: none;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }

        /* Brand Header inside Sidebar */
        .sidebar-brand {
            padding: 22px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand-logo-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--brand-cyan), var(--brand-cyan-dark));
            color: #0B132B;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        /* Navigation Links (Single Line, Clean Hover & Active Glow) */
        .sidebar-nav {
            padding: 16px 14px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .nav-section-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748B;
            font-weight: 700;
            padding: 8px 12px 6px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 14px;
            margin-bottom: 4px;
            border-radius: 10px;
            color: #CBD5E1;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .sidebar-link-left {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .sidebar-link i {
            font-size: 1.1rem;
            color: #94A3B8;
            transition: color 0.2s ease;
        }

        .sidebar-link:hover {
            background-color: var(--sidebar-hover);
            color: #ffffff;
        }

        .sidebar-link:hover i {
            color: var(--brand-cyan);
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, #38B6C9 0%, #2AA3B5 100%);
            color: #0B132B;
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(56, 182, 201, 0.28);
        }

        .sidebar-link.active i {
            color: #0B132B;
        }

        /* Top Sticky Navbar */
        .admin-topbar {
            background: #ffffff;
            border-bottom: 1px solid #E2E8F0;
            padding: 14px 24px;
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Polished Cards & Buttons */
        .card {
            border: 1px solid #E2E8F0 !important;
            border-radius: 16px !important;
        }

        .btn-info {
            background-color: var(--brand-cyan);
            border-color: var(--brand-cyan);
            color: #0B132B;
            font-weight: 600;
        }

        .btn-info:hover {
            background-color: var(--brand-cyan-dark);
            border-color: var(--brand-cyan-dark);
            color: #ffffff;
        }
    </style>
</head>
<body>

    <!-- Mobile Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <div class="d-flex align-items-center gap-2">
                <div class="brand-logo-box">AT</div>
                <div>
                    <span class="text-white fw-bold d-block lh-1" style="font-size: 1.05rem;">Arshiya CMS</span>
                    <small style="color: var(--brand-cyan); font-size: 0.72rem;">Control Center</small>
                </div>
            </div>
            <button class="btn btn-sm text-white d-lg-none" onclick="toggleSidebar()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="sidebar-nav">
            <div class="nav-section-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="sidebar-link-left"><i class="bi bi-grid-1x2-fill"></i> Dashboard</span>
            </a>
            <a href="{{ route('admin.rfq.index') }}" class="sidebar-link {{ request()->routeIs('admin.rfq.*') ? 'active' : '' }}">
                <span class="sidebar-link-left"><i class="bi bi-file-earmark-text-fill"></i> RFQ Quotes</span>
                @php $pendingCount = \App\Models\RfqRequest::where('status', 'pending')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="badge bg-danger rounded-pill">{{ $pendingCount }}</span>
                @endif
            </a>

            <div class="nav-section-label mt-2">Website Content</div>
            <a href="{{ route('admin.banners.index') }}" class="sidebar-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                <span class="sidebar-link-left"><i class="bi bi-images"></i> Hero Banners</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <span class="sidebar-link-left"><i class="bi bi-printer-fill"></i> Products & Toners</span>
            </a>
            <a href="{{ route('admin.clients.index') }}" class="sidebar-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                <span class="sidebar-link-left"><i class="bi bi-building-fill"></i> Corporate Clients</span>
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="sidebar-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <span class="sidebar-link-left"><i class="bi bi-star-fill"></i> Client Reviews</span>
            </a>

            <div class="nav-section-label mt-2">Configuration</div>
            <a href="{{ route('admin.settings.edit') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <span class="sidebar-link-left"><i class="bi bi-sliders"></i> Site & Mail Settings</span>
            </a>
        </div>

        <!-- Bottom Action Links -->
        <div class="p-3 border-top border-secondary border-opacity-25">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-info btn-sm w-100 mb-2 fw-semibold">
                <i class="bi bi-box-arrow-up-right me-1"></i> Visit Live Website
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger bg-opacity-75 w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="admin-main">
        <!-- Sticky Topbar -->
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border d-lg-none" onclick="toggleSidebar()" aria-label="Toggle Menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <span class="fw-bold text-dark d-none d-sm-inline">Arshiya Technology</span>
                    <span class="text-muted small d-none d-md-inline ms-2">/ Admin Panel</span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-light border d-none d-sm-inline-flex align-items-center gap-1">
                    <i class="bi bi-globe text-info"></i> Live Site
                </a>
                <div class="dropdown">
                    <button class="btn btn-light border rounded-pill px-3 py-1 d-flex align-items-center gap-2 dropdown-toggle" data-bs-toggle="dropdown">
                        <div class="rounded-circle bg-dark text-info fw-bold d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 0.8rem;">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <span class="small fw-semibold">{{ auth()->user()->name ?? 'Admin' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li><a class="dropdown-item small" href="{{ route('admin.settings.edit') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item small text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Body -->
        <main class="p-3 p-md-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('adminSidebar').classList.toggle('show');
            document.getElementById('sidebarBackdrop').classList.toggle('show');
        }
    </script>
</body>
</html>
