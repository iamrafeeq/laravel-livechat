<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LiveChat') — LiveChat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .mono { font-family: 'DM Mono', monospace; }

        /* Sidebar gradient */
        .sidebar-bg {
            background: linear-gradient(180deg, #0f172a 0%, #0f1f3d 50%, #0f172a 100%);
        }

        .sidebar-panel {
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        .sidebar-panel.sidebar-closed {
            transform: translateX(-100%);
            opacity: 0;
            pointer-events: none;
        }

        /* Active nav glow */
        .nav-active {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }

        .nav-active-agent {
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.35);
        }

        /* Hover state */
        .nav-item:hover:not(.nav-active):not(.nav-active-agent) {
            background: rgba(255,255,255,0.07);
            transform: translateX(2px);
        }
        .nav-item { transition: all 0.18s ease; }

        /* Brand glow */
        .brand-icon {
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            box-shadow: 0 0 20px rgba(99,102,241,0.5);
        }
        .brand-icon-agent {
            background: linear-gradient(135deg, #10b981, #0ea5e9);
            box-shadow: 0 0 20px rgba(16,185,129,0.4);
        }

        /* Sidebar separator */
        .sidebar-sep {
            border-color: rgba(255,255,255,0.07);
        }

        /* Top bar shadow */
        .topbar { box-shadow: 0 1px 0 rgba(0,0,0,0.06), 0 4px 20px rgba(0,0,0,0.04); }

        /* Avatar gradient */
        .avatar-admin { background: linear-gradient(135deg, #3b82f6, #6366f1); }
        .avatar-agent { background: linear-gradient(135deg, #10b981, #0ea5e9); }

        /* Online dot pulse */
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.5); }
            50% { box-shadow: 0 0 0 4px rgba(52, 211, 153, 0); }
        }
        .online-dot { animation: pulse-dot 2s infinite; }

        /* Content fade in */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.4s ease forwards; }

        /* Flash message */
        .flash-bar {
            background: linear-gradient(135deg, #ecfdf5, #f0fdf4);
            border-left: 3px solid #10b981;
        }

        /* Main bg pattern */
        .main-bg {
            background-color: #f8fafc;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* Logout button */
        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.08);
            border-color: rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }
        .logout-btn { transition: all 0.2s ease; }

        /* Section label */
        .section-label {
            font-size: 10px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(148, 163, 184, 0.7);
            font-weight: 700;
        }

        /* Badge */
        .badge-admin {
            background: rgba(99,102,241,0.2);
            border: 1px solid rgba(99,102,241,0.35);
            color: #a5b4fc;
            font-size: 10px;
            letter-spacing: 0.05em;
        }
        .badge-agent {
            background: rgba(16,185,129,0.2);
            border: 1px solid rgba(16,185,129,0.35);
            color: #6ee7b7;
            font-size: 10px;
            letter-spacing: 0.05em;
        }

        /* Sidebar border right */
        aside {
            border-right: 1px solid rgba(255,255,255,0.05);
        }

        /* Scrollbar */
        nav::-webkit-scrollbar { width: 3px; }
        nav::-webkit-scrollbar-track { background: transparent; }
        nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    </style>
</head>

<body class="main-bg min-h-screen">
    @php($currentRole = auth()->user()->role->value)

    <!-- ═══════════════ SIDEBAR ═══════════════ -->
    <aside id="dashboard-sidebar"
           class="sidebar-bg sidebar-panel sidebar-closed fixed inset-y-0 left-0 w-64 flex flex-col z-30">

        <!-- Brand -->
        <div class="flex items-center h-16 px-5 flex-shrink-0 border-b sidebar-sep">
            <div class="{{ $currentRole === 'admin' ? 'brand-icon' : 'brand-icon-agent' }} w-8 h-8 rounded-xl flex items-center justify-center mr-3 flex-shrink-0">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"/>
                    <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z"/>
                </svg>
            </div>
            <div>
                <span class="text-white font-bold text-sm tracking-tight">LiveChat</span>
                <div class="text-xs text-slate-500 mono">v2.0</div>
            </div>
            @if($currentRole === 'admin')
                <span class="ml-auto badge-admin px-2 py-0.5 rounded-md font-semibold uppercase tracking-wider">Admin</span>
            @else
                <span class="ml-auto badge-agent px-2 py-0.5 rounded-md font-semibold uppercase tracking-wider">Agent</span>
            @endif
        </div>

        <!-- Nav -->
        <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
            <p class="section-label px-3 mb-3">Main Menu</p>

            @if($currentRole === 'admin')

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'nav-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-4a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1v-7z"/>
                    </svg>
                    Dashboard
                </a>


                <a href="{{ route('admin.agents.index') }}"
                   class="nav-item {{ request()->routeIs('admin.agents.*') ? 'nav-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('admin.agents.*') ? 'text-white' : 'text-slate-400' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    Agents
                </a>


                <a href="{{ route('admin.conversations.index') }}"
                   class="nav-item {{ request()->routeIs('admin.conversations.*') ? 'nav-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('admin.conversations.*') ? 'text-white' : 'text-slate-400' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    Conversations
                </a>

            @else

                <!-- Agent Dashboard -->
                <a href="{{ route('agent.dashboard') }}"
                   class="nav-item {{ request()->routeIs('agent.dashboard') ? 'nav-active-agent' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('agent.dashboard') ? 'text-white' : 'text-slate-400' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-4a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1v-7z"/>
                    </svg>
                    Dashboard
                </a>

                <!-- My Conversations -->
                <a href="{{ route('agent.dashboard') }}"
                   class="nav-item {{ request()->routeIs('agent.conversations.*') ? 'nav-active-agent' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('agent.conversations.*') ? 'text-white' : 'text-slate-400' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    My Conversations
                </a>

            @endif
        </nav>

        <!-- User footer -->
        <div class="flex-shrink-0 px-4 py-4 border-t sidebar-sep">
            <div class="flex items-center gap-3">
                <div class="{{ $currentRole === 'admin' ? 'avatar-admin' : 'avatar-agent' }} w-9 h-9 rounded-xl flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">{{ $currentRole === 'admin' ? 'Administrator' : 'Agent' }}</p>
                </div>
                <div class="w-2 h-2 rounded-full bg-emerald-400 online-dot flex-shrink-0"></div>
            </div>
        </div>
    </aside>

    <!-- ═══════════════ MAIN COLUMN ═══════════════ -->
    <div id="dashboard-main" class="flex flex-col min-h-screen transition-all duration-200 ease-in-out ml-0">

        <!-- Top bar -->
        <header class="topbar sticky top-0 z-20 bg-white/90 backdrop-blur-md border-b border-slate-200/80 flex-shrink-0">
            <div class="flex items-center h-16 px-6 gap-4">

                <!-- Hamburger -->
                <button type="button"
                        id="sidebar-toggle"
                        class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Page title -->
                <div class="flex-1">
                    <h1 class="text-base font-bold text-slate-800">@yield('page-title', 'Overview')</h1>
                    <p class="text-xs text-slate-400 mono">{{ now()->format('l, j F Y') }}</p>
                </div>

                <!-- Right side -->
                <div class="flex items-center gap-3 flex-shrink-0">

                    <!-- Notification bell -->
                    <button class="relative p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>

                    <!-- Divider -->
                    <div class="w-px h-6 bg-slate-200"></div>

                    <!-- User dropdown -->
                    <div class="relative" x-data="{ dropOpen: false }" @click.outside="dropOpen = false">
                        <button @click="dropOpen = !dropOpen"
                                class="hidden sm:flex items-center gap-2.5 px-2 py-1.5 rounded-xl hover:bg-slate-100 transition-all focus:outline-none">
                            <div class="{{ $currentRole === 'admin' ? 'avatar-admin' : 'avatar-agent' }} w-8 h-8 rounded-xl flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="hidden md:block text-left">
                                <p class="text-sm font-semibold text-slate-700 leading-tight">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-400">{{ $currentRole === 'admin' ? 'Admin' : 'Agent' }}</p>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 hidden md:block transition-transform duration-150"
                                 :class="dropOpen ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="dropOpen"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-1.5 z-50"
                             style="display:none;">
                            <div class="px-4 py-3 border-b border-slate-100">
                                <p class="text-xs font-bold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 transition-colors">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                My Profile
                            </a>
                            <div class="border-t border-slate-100 mx-2 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="flex items-center gap-2.5 w-full px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash message -->
        @if(session('success'))
        <div class="mx-6 mt-5 fade-up" x-data x-init="setTimeout(() => $el.remove(), 4000)">
            <div class="flash-bar flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-emerald-800">
                <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        </div>
        @endif

        <!-- Page content -->
        <main class="flex-1 p-6 fade-up">
            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('dashboard-sidebar');
            const main = document.getElementById('dashboard-main');
            const toggle = document.getElementById('sidebar-toggle');

            if (!sidebar || !main || !toggle) return;

            const setSidebarOpen = (isOpen) => {
                sidebar.classList.toggle('sidebar-closed', !isOpen);
                main.classList.toggle('ml-64', isOpen);
                main.classList.toggle('ml-0', !isOpen);
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            };

            toggle.setAttribute('aria-controls', 'dashboard-sidebar');
            toggle.setAttribute('aria-expanded', 'false');

            toggle.addEventListener('click', () => {
                setSidebarOpen(sidebar.classList.contains('sidebar-closed'));
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    setSidebarOpen(false);
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
