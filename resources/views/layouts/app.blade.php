<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', sidebarOpen: false }"
      x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'IT Operations Portal' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
<div class="flex min-h-screen">
    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
         class="fixed inset-0 z-30 bg-slate-950/60 lg:hidden" style="display: none;"></div>

    <!-- Dark Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-slate-900 text-slate-200 transition-transform duration-200 lg:static lg:translate-x-0">
        <div class="flex h-16 items-center justify-between border-b border-slate-800 px-5">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-sm font-bold text-white">IT</div>
                <div>
                    <div class="text-sm font-semibold text-white">IT Ops Portal</div>
                    <div class="text-[11px] text-slate-400">Internal Operations</div>
                </div>
            </a>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm">
            @can('dashboard.view')
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>Dashboard</span>
                </a>
            @endcan

            @if(auth()->user()->can('servers.view') || auth()->user()->can('vms.view'))
                <div x-data="{ open: {{ request()->routeIs('servers.*', 'vms.*') ? 'true' : 'false' }} }" class="pt-2">
                    <button @click="open = !open" type="button"
                            class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
                        <span>Infrastructure</span>
                        <svg :class="open ? 'rotate-90' : ''" class="h-4 w-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div x-show="open" class="mt-1 space-y-1 pl-4" style="display: none;">
                        @can('servers.view')
                            <a href="{{ route('servers.index') }}"
                               class="block rounded-lg px-3 py-1.5 {{ request()->routeIs('servers.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Physical Servers
                            </a>
                        @endcan
                        @can('vms.view')
                            <a href="{{ route('vms.index') }}"
                               class="block rounded-lg px-3 py-1.5 {{ request()->routeIs('vms.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Virtual Machines
                            </a>
                        @endcan
                    </div>
                </div>
            @endif

            @can('members.view')
                <a href="{{ route('members.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('members.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>IT Members</span>
                </a>
            @endcan

            @can('assignments.view')
                <a href="{{ route('assignments.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('assignments.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>Assignments</span>
                </a>
            @endcan

            @can('activity_logs.view')
                <a href="{{ route('activity-logs.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('activity-logs.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>Activity Logs</span>
                </a>
            @endcan

            @if(auth()->user()->can('users.manage') || auth()->user()->can('roles.manage') || auth()->user()->can('permissions.manage'))
                <div x-data="{ open: {{ request()->routeIs('access-control.*') ? 'true' : 'true' }} }" class="pt-2">
                    <button @click="open = !open" type="button"
                            class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
                        <span>Access Control</span>
                        <svg :class="open ? 'rotate-90' : ''" class="h-4 w-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div x-show="open" class="mt-1 space-y-1 pl-4">
                        @can('users.manage')
                            <a href="{{ route('access-control.users') }}"
                               class="block rounded-lg px-3 py-1.5 {{ request()->routeIs('access-control.users') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Users
                            </a>
                        @endcan
                        @can('roles.manage')
                            <a href="{{ route('access-control.roles') }}"
                               class="block rounded-lg px-3 py-1.5 {{ request()->routeIs('access-control.roles') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Roles
                            </a>
                        @endcan
                        @can('permissions.manage')
                            <a href="{{ route('access-control.permissions') }}"
                               class="block rounded-lg px-3 py-1.5 {{ request()->routeIs('access-control.permissions') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Permissions
                            </a>
                        @endcan
                    </div>
                </div>
            @endif

            @can('settings.view')
                <a href="{{ route('settings.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('settings.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>Settings</span>
                </a>
            @endcan
        </nav>

        <div class="border-t border-slate-800 p-4 text-xs text-slate-400">
            <div>Signed in as <span class="font-medium text-slate-200">{{ auth()->user()->name }}</span></div>
            <div class="mt-0.5 truncate text-[11px]">{{ auth()->user()->getRoleNames()->implode(', ') }}</div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex flex-1 flex-col min-w-0">
        <!-- Top Navigation -->
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden dark:hover:bg-slate-800">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <nav class="text-sm text-slate-500 dark:text-slate-400">
                    <span class="font-medium text-slate-900 dark:text-slate-100">{{ $breadcrumb ?? ($title ?? 'Dashboard') }}</span>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <button @click="darkMode = !darkMode" type="button" title="Toggle dark mode"
                        class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                    <span x-show="!darkMode">Dark</span>
                    <span x-show="darkMode" style="display: none;">Light</span>
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                        Sign out
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6">
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/60 dark:text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900 dark:bg-rose-950/60 dark:text-rose-200">
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>
@livewireScripts
</body>
</html>
