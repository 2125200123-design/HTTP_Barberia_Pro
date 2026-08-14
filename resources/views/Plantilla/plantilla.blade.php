<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.site.title'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0b0b0b] text-white min-h-screen">

    <header class="border-b border-zinc-800 bg-[#111111]">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 py-5 flex flex-wrap items-center justify-between gap-4">

            <div class="flex items-center gap-4 flex-shrink-0">
                <div class="flex items-center space-x-3">
                    <a href="/inicio" class="block">
                        <img src="{{ asset('img/Logo_Kraneos_Studio.jpeg') }}"alt="Logo DOS KRANEOS"
                            class="w-10 h-10 sm:w-12 sm:h-12 object-contain" />
                    </a>
                </div>

                <div class="min-w-0">
                    <h1 class="tracking-[6px] text-sm text-zinc-300 uppercase truncate">
                        DOS KRANEOS STUDIO
                    </h1>
                </div>
            </div>

            @php $role = session('role'); @endphp

            <button id="mobileMenuButton" type="button"
                class="md:hidden inline-flex items-center justify-center rounded-full border border-zinc-700 bg-zinc-900 p-3 text-white hover:bg-zinc-800 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M3 5h14a1 1 0 010 2H3a1 1 0 110-2zm0 4h14a1 1 0 010 2H3a1 1 0 110-2zm0 4h14a1 1 0 010 2H3a1 1 0 110-2z"
                        clip-rule="evenodd" />
                </svg>
            </button>

            <div class="hidden md:flex items-center gap-3">
                <nav class="flex flex-wrap items-center gap-3">

                    @if (!$role)
                        <a href="/inicio" class="btn btn-outline px-4 py-2 gap-2">
                            <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>{{ __('messages.nav.inicio') }}</span>

                            <a href="/barberos" class="btn btn-outline px-4 py-2 gap-2">
                                <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0zM3 21l6-6m6 0l6 6M9 5l6 6" />
                                </svg>
                                <span>{{ __('messages.nav.barberos') }}</span>
                            </a>

                            <a href="/productos" class="btn btn-outline px-4 py-2 gap-2">
                                <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3h18v4H3V3zm2 7h14v11H5V10z" />
                                </svg>
                                <span>{{ __('messages.nav.productos') }}</span>
                            </a>
                            <a href="/carrito" class="btn btn-outline px-4 py-2 gap-2">
                                <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.2 6.3A1 1 0 0 0 7 21h10a1 1 0 0 0 .98-.8L19 13M7 13h10" />
                                </svg>
                                <span>{{ __('messages.nav.carrito') }}</span>
                            </a>
                            <a href="/login" class="btn btn-outline px-4 py-2 gap-2">
                                <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12H3m12 0l-4-4m4 4-4 4M21 12v7a2 2 0 0 1-2 2H7" />
                                </svg>
                                <span>{{ __('messages.nav.login') }}</span>
                            </a>
                        @elseif($role === 'cliente')
                            <a href="/inicio" class="btn btn-outline px-4 py-2 gap-2">
                                <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span>{{ __('messages.nav.inicio') }}</span>

                                <a href="/barberos" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0zM3 21l6-6m6 0l6 6M9 5l6 6" />
                                    </svg>
                                    <span>{{ __('messages.nav.barberos') }}</span>
                                </a>

                                <a href="/citas" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z" />
                                    </svg>
                                    <span>{{ __('messages.nav.agendar_citas') }}</span>
                                </a>
                                <a href="/productos" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h18v4H3V3zm2 7h14v11H5V10z" />
                                    </svg>
                                    <span>{{ __('messages.nav.productos') }}</span>
                                </a>
                                <a href="/carrito" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.2 6.3A1 1 0 0 0 7 21h10a1 1 0 0 0 .98-.8L19 13M7 13h10" />
                                    </svg>
                                    <span>{{ __('messages.nav.carrito') }}</span>
                                </a>
                            @elseif($role === 'usuario')
                                <a href="/barberos" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0zM3 21l6-6m6 0l6 6M9 5l6 6" />
                                    </svg>
                                    <span>{{ __('messages.nav.barberos') }}</span>
                                </a>

                                <a href="/citas" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z" />
                                    </svg>
                                    <span>{{ __('messages.nav.agendar_citas') }}</span>
                                </a>
                                <a href="/productos" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h18v4H3V3zm2 7h14v11H5V10z" />
                                    </svg>
                                    <span>{{ __('messages.nav.productos') }}</span>
                                </a>
                                <a href="/carrito" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.2 6.3A1 1 0 0 0 7 21h10a1 1 0 0 0 .98-.8L19 13M7 13h10" />
                                    </svg>
                                    <span>{{ __('messages.nav.carrito') }}</span>
                                </a>
                                <a href="/Gestion_de_citas" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 17v-6a3 3 0 0 1 3-3h0a3 3 0 0 1 3 3v6M5 21h14" />
                                    </svg>
                                    <span>{{ __('messages.nav.gestionar_citas') }}</span>
                                </a>
                            @elseif(in_array($role, ['administrador', 'gerente']))
                                <a href="/barberos" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0zM3 21l6-6m6 0l6 6M9 5l6 6" />
                                    </svg>
                                    <span>{{ __('messages.nav.barberos') }}</span>
                                </a>

                                <a href="/citas" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z" />
                                    </svg>
                                    <span>{{ __('messages.nav.agendar_citas') }}</span>
                                </a>
                                <a href="/productos" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h18v4H3V3zm2 7h14v11H5V10z" />
                                    </svg>
                                    <span>{{ __('messages.nav.productos') }}</span>
                                </a>
                                <a href="/carrito" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.2 6.3A1 1 0 0 0 7 21h10a1 1 0 0 0 .98-.8L19 13M7 13h10" />
                                    </svg>
                                    <span>{{ __('messages.nav.carrito') }}</span>
                                </a>
                                <a href="/Gestion_de_citas" class="btn btn-outline px-4 py-2 gap-2">
                                    <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 17v-6a3 3 0 0 1 3-3h0a3 3 0 0 1 3 3v6M5 21h14" />
                                    </svg>
                                    <span>{{ __('messages.nav.gestionar_citas') }}</span>
                                </a>
                                @if ($role === 'gerente')
                                    <a href="/admin#crear-usuario"
                                        class="btn btn-primary hover:bg-amber-400 border border-amber-500">{{ __('messages.nav.agregar_usuario') }}</a>
                                @endif
                    @endif
                </nav>

                @if (session('role') === 'cliente')
                    <a href="{{ route('mis.citas') }}" class="btn btn-outline px-4 py-2 gap-2">
                        <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10m-12 6h14a2 2 0 002-2V7a2 2 0 00-2-2h-1V3m-10 2V3H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 16l2 2 4-4" />

                        </svg>

                        <span>{{ __('messages.nav.mis_citas') }}</span>
                    </a>
                @endif

                <div class="flex items-center gap-2">

                    <a href="{{ url('/locale/es') }}"
                        class="btn btn-outline px-3 py-2 {{ app()->getLocale() === 'es' ? 'bg-amber-500 text-black hover:bg-amber-400' : '' }}">
                        ES
                    </a>

                    <a href="{{ url('/locale/en') }}"
                        class="btn btn-outline px-3 py-2 {{ app()->getLocale() === 'en' ? 'bg-amber-500 text-black hover:bg-amber-400' : '' }}">
                        EN
                    </a>

                </div>

                @if ($role)
                    <a href="/logout"
                        class="btn btn-danger hover:bg-red-500">{{ __('messages.nav.cerrar_sesion') }}</a>
                @endif
            </div>
        </div>

        <div id="mobileNav" class="hidden border-t border-zinc-800 bg-[#111111]">
            <nav class="flex flex-col gap-2 px-4 py-4">
                <a href="/inicio" class="btn btn-secondary w-full text-center">{{ __('messages.nav.inicio') }}</a>

                @if (!$role)
                    <a href="/citas"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.agendar_citas') }}</a>
                    <a href="/productos"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.productos') }}</a>
                    <a href="/carrito"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.carrito') }}</a>
                    <a href="/login" class="btn btn-secondary w-full text-center">{{ __('messages.nav.login') }}</a>
                @elseif($role === 'cliente')
                    <a href="/barberos"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.barberos') }}</a>
                    <a href="/citas"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.agendar_citas') }}</a>
                    <a href="/productos"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.productos') }}</a>
                    <a href="/carrito"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.carrito') }}</a>
                @elseif($role === 'usuario')
                    <a href="/barberos"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.barberos') }}</a>
                    <a href="/citas"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.agendar_citas') }}</a>
                    <a href="/productos"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.productos') }}</a>
                    <a href="/carrito"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.carrito') }}</a>
                    <a href="/Gestion_de_citas"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.gestionar_citas') }}</a>
                @elseif(in_array($role, ['administrador', 'gerente']))
                    <a href="/barberos"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.barberos') }}</a>
                    <a href="/citas"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.agendar_citas') }}</a>
                    <a href="/productos"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.productos') }}</a>
                    <a href="/carrito"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.carrito') }}</a>
                    <a href="/Gestion_de_citas"
                        class="btn btn-secondary w-full text-center">{{ __('messages.nav.gestionar_citas') }}</a>
                    @if ($role === 'gerente')
                        <a href="/admin#crear-usuario"
                            class="btn btn-primary w-full text-center">{{ __('messages.nav.agregar_usuario') }}</a>
                    @endif
                @endif

                @if ($role)
                    <a href="/logout"
                        class="btn btn-danger w-full text-center">{{ __('messages.nav.cerrar_sesion') }}</a>
                @endif
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-8 py-8">

        @if (session('success') || session('error'))
            <div class="mb-6 rounded-3xl border p-5 text-white"
                style="background: linear-gradient(90deg, rgba(34,197,94,0.14), rgba(16,185,129,0.14)); border-color: #374151;">
                @if (session('success'))
                    <p class="text-green-300">{{ session('success') }}</p>
                @endif
                @if (session('error'))
                    <p class="text-red-300">{{ session('error') }}</p>
                @endif
            </div>
        @endif

        <section class="mt-10 rounded-3xl border border-zinc-800 bg-white dark:bg-[#121212] p-8">

            @yield('content')

        </section>

    </main>

    @stack('scripts')
    <script>
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileNav = document.getElementById('mobileNav');

        if (mobileMenuButton && mobileNav) {
            mobileMenuButton.addEventListener('click', function() {
                mobileNav.classList.toggle('hidden');
            });
        }
    </script>
    <script>
        (function() {
            const html = document.documentElement;
            const storageKey = 'site-theme';
            const btn = document.getElementById('themeToggle');
            const icon = document.getElementById('themeIcon');

            const prefersDark = () => window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const getStored = () => localStorage.getItem(storageKey);

            const apply = (theme) => {
                const isDark = theme === 'dark';
                html.classList.toggle('dark', isDark);
                if (btn) btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                if (icon) {
                    // show moon when light, sun when dark (sun indicates switch to light)
                    const sun =
                        '<circle cx="12" cy="12" r="5"></circle><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>';
                    const moon = '<path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>';
                    icon.innerHTML = isDark ? sun : moon;
                }
            };

            // init
            const stored = getStored();
            apply(stored || (prefersDark() ? 'dark' : 'light'));

            window.toggleTheme = function() {
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem(storageKey, isDark ? 'dark' : 'light');
                if (btn) btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                apply(isDark ? 'dark' : 'light');
            };

            if (btn) btn.addEventListener('click', window.toggleTheme);
        })();
    </script>
</body>

</html>
