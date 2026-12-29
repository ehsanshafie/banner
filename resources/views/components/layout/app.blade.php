<!DOCTYPE html>
<html lang="fa" dir="rtl">
<body class="bg-base-200 min-h-screen antialiased">
    {{-- DaisyUI 5 theme controller: light / dark themes --}}
    <input type="radio" id="theme-light" name="theme-dropdown" class="theme-controller sr-only" value="light" checked />
    <input type="radio" id="theme-dark" name="theme-dropdown" class="theme-controller sr-only" value="dark" />
    <script>
        (() => {
            const light = document.getElementById('theme-light');
            const dark = document.getElementById('theme-dark');
            const saved = localStorage.getItem('theme');
            if (saved === 'dark' && dark) dark.checked = true;
            if (saved === 'light' && light) light.checked = true;
            if (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches && dark) dark.checked = true;
        })();
    </script>

    <div class="drawer lg:drawer-open" x-data="{ open: false }" x-cloak>
        {{-- Sidebar --}}
        <input type="checkbox" id="sidebar-toggle" class="drawer-toggle" />
        <label for="sidebar-toggle" class="drawer-overlay"></label>

        <aside class="drawer-content bg-base-100 border-s border-base-300 min-h-screen w-72 p-4 flex flex-col">
            <div class="flex items-center gap-3 mb-8">
                <div class="badge badge-primary badge-lg">Banner PM</div>
            </div>

            <nav class="menu menu-md gap-1" aria-label="navigation">
                <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'menu-active' : '' }}" aria-current="page">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    داشبورد
                </a>
                <a href="{{ route('projects.index') }}" class="menu-item {{ request()->routeIs('projects.*') ? 'menu-active' : '' }}" aria-current="page">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2zM3 7V5a2 2 0 012-2h14a2 2 0 012 2v2M8 13a2 2 0 100 4 2 2 0 000-4z" /></svg>
                    پروژه‌ها
                </a>
                <a href="{{ route('todos.index') }}" class="menu-item {{ request()->routeIs('todos.*') ? 'menu-active' : '' }}" aria-current="page">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                    تودوهای من
                </a>
            </nav>

            <div class="mt-auto pt-4 border-t border-base-300">
                @auth
                    <div class="flex items-center gap-3">
                        <div class="avatar">
                            <div class="w-10 rounded-full bg-primary/20 flex items-center justify-center text-primary font-semibold" aria-hidden="true">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        </div>
                        <div class="text-sm">
                            <div class="font-medium">{{ auth()->user()->name }}</div>
                            <div class="text-base-content/60 text-xs">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm w-full justify-start">خروج</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm w-full">ورود / ثبت‌نام</a>
                @endauth
            </div>
        </aside>

        {-- Main content --}
        <main class="drawer-side min-h-screen w-full">
            <label for="sidebar-toggle" class="drawer-overlay"></label>
            <div class="bg-base-200 min-h-screen w-full px-4 sm:px-6 lg:px-10 py-8">
                {{ $slot }}
            </div>
        </main>
    </div>

    {{-- Dark mode toggle (auto follows system by default) --}}
    <div class="fixed top-4 inline-flex left-4 z-50 dropdown">
        <button type="button" class="btn btn-circle btn-ghost btn-sm"
                aria-label="تغییر تم"
                x-on:click="open = !open" aria-expanded="false">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
        </button>
        <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-50 p-2 shadow-lg bg-base-100 rounded-box w-52" x-show="open" x-cloak @click.outside="open = false">
            <li><button type="button" class="menu-item" onclick="document.getElementById('theme-light').checked=true; localStorage.setItem('theme','light')">روشن</button></li>
            <li><button type="button" class="menu-item" onclick="document.getElementById('theme-dark').checked=true; localStorage.setItem('theme','dark')">تاریک</button></li>
            <li><button type="button" class="menu-item" onclick="localStorage.removeItem('theme'); location.reload()">روی system تنظیم</button></li>
        </ul>
    </div>

    @livewireStyles
    @livewireScripts
    <script type="module" src="@vite('resources/js/app.js')"></script>

    <livewire:toast />
</body>
</html>
