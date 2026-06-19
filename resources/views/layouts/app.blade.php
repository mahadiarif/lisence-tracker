<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Business License Tracking' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Tyro Dashboard Theme Styles -->
    @include('tyro-dashboard::partials.styles')
    
    <!-- Custom stylesheet override -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <style>
        /* Custom style overrides to merge LicenseTrack branding with Tyro Theme */
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--sidebar-foreground);
        }
        .sidebar-logo-text {
            font-weight: 800;
            font-size: 18px;
        }
        .sidebar-logo-text span {
            color: var(--primary);
        }
        .active-business-pill {
            background-color: var(--primary-light);
            border: 1px solid var(--border);
            color: var(--foreground);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            max-width: 300px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .active-business-pill-text {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .active-business-pill.danger {
            background-color: var(--destructive-foreground);
            border-color: var(--destructive);
            color: var(--destructive);
        }
        /* Make sure custom icons align nicely */
        .sidebar-link svg {
            width: 18px;
            height: 18px;
            stroke-width: 2;
            flex-shrink: 0;
        }
        .main-content {
            min-width: 0;
            overflow-x: hidden;
        }
        /* Collapsed Sidebar Override */
        @media (min-width: 1025px) {
            .sidebar.collapsed {
                width: 70px !important;
                overflow-x: hidden;
            }
            .sidebar.collapsed ~ .main-content {
                margin-left: 70px !important;
            }
            .sidebar.collapsed .sidebar-header {
                display: flex !important;
                justify-content: center;
                padding: 1.25rem 0.5rem;
                position: relative;
            }
            .sidebar.collapsed .sidebar-logo-text,
            .sidebar.collapsed .sidebar-section-title {
                display: none !important;
            }
            .sidebar.collapsed .sidebar-logo {
                justify-content: center;
            }
            .sidebar.collapsed .sidebar-logo-icon {
                margin: 0;
                transition: opacity 0.2s ease;
            }
            .sidebar.collapsed .sidebar-collapse-btn {
                display: none !important;
            }
            .sidebar.collapsed .sidebar-expand-btn {
                display: flex !important;
                opacity: 0;
                transition: opacity 0.2s ease;
                pointer-events: none;
                width: 36px;
                height: 36px;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
            }
            .sidebar.collapsed .sidebar-header:hover .sidebar-logo-icon {
                opacity: 0;
            }
            .sidebar.collapsed .sidebar-header:hover .sidebar-expand-btn {
                opacity: 1;
                pointer-events: auto;
            }
            .sidebar.collapsed .sidebar-link {
                opacity: 1 !important;
                visibility: visible !important;
                justify-content: center;
                padding: 0.75rem 0;
                margin: 0.25rem 0.5rem;
            }
            .sidebar.collapsed .sidebar-link svg {
                margin: 0;
                opacity: 1 !important;
            }
            .sidebar.collapsed .sidebar-link-text {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    @include('tyro-dashboard::partials.admin-bar')

    <div class="dashboard-layout">
        <!-- Sidebar Navigation -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('dashboard') }}" class="sidebar-logo">
                    <div class="sidebar-logo-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2L3 5v6c0 5.5 3.8 10.1 9 11c5.2-.9 9-5.5 9-11V5l-9-3z"/></svg>
                    </div>
                    <span class="sidebar-logo-text">License<span>Track</span></span>
                </a>
                <button class="sidebar-collapse-btn" onclick="toggleSidebarCollapse()" aria-label="Collapse sidebar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button class="sidebar-expand-btn" onclick="toggleSidebarCollapse()" aria-label="Expand sidebar" style="display: none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
            
            <nav class="sidebar-nav sidebar-accordion" data-sidebar-accordion data-sidebar-accordion-compact="false">
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Menu</div>
                    
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span class="sidebar-link-text">Dashboard</span>
                    </a>
                    
                    <a href="{{ route('mother-businesses.index') }}" class="sidebar-link {{ request()->routeIs('mother-businesses.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span class="sidebar-link-text">Mother Businesses</span>
                    </a>
                    
                    <a href="{{ route('businesses.index') }}" class="sidebar-link {{ request()->routeIs('businesses.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1M9 15h1m-1 4h1m4-4h1"/></svg>
                        <span class="sidebar-link-text">Businesses / Branches</span>
                    </a>
                    
                    <a href="{{ route('documents.index') }}" class="sidebar-link {{ request()->routeIs('documents.index') || request()->routeIs('documents.create') || request()->routeIs('documents.edit') || request()->routeIs('documents.show') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span class="sidebar-link-text">Documents & Licenses</span>
                    </a>
                    
                    <a href="{{ route('documents.expiring') }}" class="sidebar-link {{ request()->routeIs('documents.expiring') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span class="sidebar-link-text">Expiring Soon</span>
                    </a>
                    
                    <a href="{{ route('documents.expired') }}" class="sidebar-link {{ request()->routeIs('documents.expired') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                        <span class="sidebar-link-text">Expired</span>
                    </a>
                    
                    <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span class="sidebar-link-text">Reports</span>
                    </a>
                    
                    <a href="{{ route('settings.index') }}" class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="sidebar-link-text">Settings</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Wrapper -->
        <div class="main-content">
            <!-- Sticky Header -->
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="mobile-menu-btn" onclick="toggleSidebar()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 24px; height: 24px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <nav class="breadcrumb">
                        @if(Auth::user() && Auth::user()->motherBusiness)
                            <span class="active-business-pill">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <span class="active-business-pill-text">{{ Auth::user()->motherBusiness->name }}</span>
                            </span>
                        @else
                            <span class="active-business-pill danger">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span class="active-business-pill-text">No Active Mother Business</span>
                            </span>
                        @endif
                    </nav>
                </div>
                
                <div class="topbar-right">
                    <!-- Theme Toggle -->
                    <button type="button" class="topbar-btn" onclick="toggleTheme()" aria-label="Toggle theme">
                        <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none; width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    <!-- User Dropdown -->
                    <div class="user-dropdown" id="userDropdown">
                        <button type="button" class="user-dropdown-btn" onclick="toggleUserDropdown()">
                            <div class="user-avatar">
                                {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="user-info">
                                <div class="user-name">{{ Auth::user()->name ?? 'Guest User' }}</div>
                                <div class="user-role">{{ strtoupper(str_replace('_', ' ', Auth::user()->role)) }}</div>
                            </div>
                            <svg class="user-dropdown-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        
                        <div class="user-dropdown-menu">
                            <div class="user-dropdown-menu-header" style="padding: 12px 16px; border-bottom: 1px solid var(--border); font-size: 13px;">
                                <div style="font-weight: 600; color: var(--foreground);">{{ Auth::user()->name ?? 'Guest User' }}</div>
                                <div style="color: var(--muted-foreground); font-size: 11px;">{{ Auth::user()->email ?? '' }}</div>
                            </div>
                            <a href="{{ route('settings.index') }}" class="dropdown-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px; margin-right: 8px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Edit Profile / Settings
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="dropdown-item dropdown-item-danger" style="width: 100%; border: none; background: none; text-align: left; cursor: pointer; display: flex; align-items: center; font-size: 14px;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px; margin-right: 8px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dynamic Main Content -->
            <main class="page-content">
                @if(session('success'))
                    <div class="alert alert-success" id="successAlert" style="display: flex; justify-content: space-between; align-items: center; background-color: var(--success-light); border: 1px solid var(--success); color: var(--success); padding: 12px 16px; border-radius: var(--radius); margin-bottom: 20px; font-size: 14px;">
                        <span>{{ session('success') }}</span>
                        <button class="alert-close" onclick="document.getElementById('successAlert').remove()" style="border: none; background: none; font-size: 18px; color: inherit; cursor: pointer; line-height: 1;">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger" id="errorAlert" style="display: flex; justify-content: space-between; align-items: center; background-color: var(--destructive-foreground); border: 1px solid var(--destructive); color: var(--destructive); padding: 12px 16px; border-radius: var(--radius); margin-bottom: 20px; font-size: 14px;">
                        <span>{{ session('error') }}</span>
                        <button class="alert-close" onclick="document.getElementById('errorAlert').remove()" style="border: none; background: none; font-size: 18px; color: inherit; cursor: pointer; line-height: 1;">&times;</button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- Tyro Scripts -->
    @include('tyro-dashboard::partials.scripts')
    @stack('scripts')
</body>
</html>
