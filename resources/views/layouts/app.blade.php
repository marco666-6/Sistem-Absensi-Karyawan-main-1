<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased" style="background-color: #0a2416;">

<div x-data="{ sidebarOpen: window.innerWidth > 768 }"
     @resize.window="sidebarOpen = window.innerWidth > 768"
     class="flex h-screen">

    {{-- SIDEBAR --}}
    <aside
        class="fixed inset-y-0 left-0 z-40 w-64 transform transition-transform duration-300 ease-in-out"
        style="background-color: #052e1b; color: #d1fae5;"
        :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">


        {{-- MENU --}}
        <nav class="flex-1 px-4 py-4 space-y-2">

            <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('*.dashboard')">
                <x-heroicon-s-home class="w-6 h-6 mr-3"/>
                <span>Dashboard</span>
            </x-sidebar-link>

            @if(auth()->user()->isKaryawan())
                <x-sidebar-link :href="route('karyawan.overtime.index')" :active="request()->routeIs('karyawan.overtime.*')">
                    <x-heroicon-s-clock class="w-6 h-6 mr-3"/>
                    <span>Lembur</span>
                </x-sidebar-link>

                <x-sidebar-link :href="route('karyawan.leaves.index')" :active="request()->routeIs('karyawan.leaves.*')">
                    <x-heroicon-s-document-text class="w-6 h-6 mr-3"/>
                    <span>Cuti & Izin</span>
                </x-sidebar-link>
            @endif

            @if(auth()->user()->isAtasan())
                <p class="px-4 pt-4 font-semibold text-xs uppercase"
                   style="color: rgba(167,243,208,0.5);">Persetujuan</p>

                <x-sidebar-link :href="route('atasan.overtime.index')" :active="request()->routeIs('atasan.overtime.*')">
                    <x-heroicon-s-clock class="w-6 h-6 mr-3"/>
                    <span>Persetujuan Lembur</span>
                </x-sidebar-link>

                <x-sidebar-link :href="route('atasan.leaves.index')" :active="request()->routeIs('atasan.leaves.*')">
                    <x-heroicon-s-document-text class="w-6 h-6 mr-3"/>
                    <span>Persetujuan Cuti</span>
                </x-sidebar-link>
            @endif

            @if(auth()->user()->isAtasan() || auth()->user()->isAdmin())
                <p class="px-4 pt-4 font-semibold text-xs uppercase"
                   style="color: rgba(167,243,208,0.5);">Manajemen</p>

                <x-sidebar-link :href="route('laporan.absensi.index')" :active="request()->routeIs('laporan.absensi.*')">
                    <x-heroicon-s-chart-bar class="w-6 h-6 mr-3"/>
                    <span>Laporan Absensi</span>
                </x-sidebar-link>
            @endif

            @if(auth()->user()->isAdmin())

                <x-sidebar-link :href="route('admin.payroll.index')" :active="request()->routeIs('admin.payroll.*')">
                    <x-heroicon-s-currency-dollar class="w-6 h-6 mr-3"/>
                    <span>Penggajian</span>
                </x-sidebar-link>

                <x-sidebar-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    <x-heroicon-s-users class="w-6 h-6 mr-3"/>
                    <span>Manajemen User</span>
                </x-sidebar-link>

                <x-sidebar-link :href="route('admin.audit-logs.index')" :active="request()->routeIs('admin.audit-logs.*')">
                    <x-heroicon-s-shield-check class="w-6 h-6 mr-3"/>
                    <span>Audit Log</span>
                </x-sidebar-link>

                <p class="px-4 pt-4 font-semibold text-xs uppercase"
                   style="color: rgba(167,243,208,0.5);">Sistem</p>

                <x-sidebar-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')">
                    <x-heroicon-s-cog-6-tooth class="w-6 h-6 mr-3"/>
                    <span>Pengaturan</span>
                </x-sidebar-link>

            @endif

        </nav>
    </aside>

    {{-- BACKDROP --}}
    <div x-show="sidebarOpen"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-black opacity-50 z-30 md:hidden"></div>

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col overflow-hidden transition-all duration-300"
         :class="{'md:ml-64': sidebarOpen}">

        {{-- HEADER --}}
        <header class="flex justify-between items-center p-4 border-b"
                style="background-color: #0d3320; border-color: rgba(167,243,208,0.15);">

            <button @click="sidebarOpen = !sidebarOpen" style="color: #a7f3d0;">
                <svg class="h-6 w-6" fill="none">
                    <path d="M4 6h16M4 12h16M4 18h16"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"/>
                </svg>
            </button>

            <div class="font-semibold text-xl ml-4" style="color: #ecfdf5;">
                {{ $header ?? '' }}
            </div>

            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button style="color: #a7f3d0;">
                        {{ Auth::user()->name }}
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">
                        Profile
                    </x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            Log Out
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>

        </header>

        {{-- CONTENT --}}
        <main class="flex-1 overflow-y-auto p-6"
              style="background-color: #0a2416;">
            {{ $slot }}
        </main>

    </div>
</div>

@stack('scripts')
</body>
</html>