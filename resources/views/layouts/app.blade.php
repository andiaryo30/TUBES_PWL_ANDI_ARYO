<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIAKAD UNSUR')</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen font-sans">
    <div class="flex flex-col md:flex-row min-h-screen">
        <!-- Sidebar Navigation -->
        <aside class="w-full md:w-64 bg-gradient-to-b from-[#0b2e24] to-[#05221a] text-white shrink-0 p-6 flex flex-col justify-between">
            <div>
                <!-- Brand logo -->
                <div class="flex items-center gap-3.5 mb-6">
                    <div class="w-10 h-10 bg-white/10 border border-white/20 rounded-xl flex items-center justify-center backdrop-blur-md">
                        <svg class="w-5 h-5 stroke-white fill-none" viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/>
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold tracking-wide bg-gradient-to-r from-white to-emerald-200 bg-clip-text text-transparent">SIAKAD UNSUR</span>
                </div>

                <!-- User Profile info card -->
                <div class="mb-6 p-4 bg-white/5 border border-white/10 rounded-2xl flex items-center gap-3 backdrop-blur-md">
                    <!-- Initials circle -->
                    <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center font-bold text-white shadow-inner shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'G', 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="font-semibold text-sm truncate text-white leading-normal" title="{{ auth()->user()->name ?? 'Guest' }}">
                            {{ auth()->user()->name ?? 'Guest' }}
                        </div>
                        @auth
                            <div class="text-[10px] text-emerald-300 font-extrabold uppercase tracking-wider mt-0.5">
                                {{ auth()->user()->role }}
                            </div>
                        @endauth
                    </div>
                </div>

                @auth
                    <!-- Navigation links -->
                    <nav class="nav flex flex-col gap-1.5">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-emerald-100 hover:bg-white/10 hover:text-white transition-all duration-200">
                            <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="9"/>
                                <rect x="14" y="3" width="7" height="5"/>
                                <rect x="14" y="12" width="7" height="9"/>
                                <rect x="3" y="16" width="7" height="5"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('dosens.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-emerald-100 hover:bg-white/10 hover:text-white transition-all duration-200">
                                <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                                <span>Dosen</span>
                            </a>
                            <a href="{{ route('mahasiswas.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-emerald-100 hover:bg-white/10 hover:text-white transition-all duration-200">
                                <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                                <span>Mahasiswa</span>
                            </a>
                            <a href="{{ route('mata-kuliahs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-emerald-100 hover:bg-white/10 hover:text-white transition-all duration-200">
                                <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                                </svg>
                                <span>Mata Kuliah</span>
                            </a>
                        @endif
                        <a href="{{ route('jadwals.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-emerald-100 hover:bg-white/10 hover:text-white transition-all duration-200">
                            <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            <span>Jadwal</span>
                        </a>
                        <a href="{{ route('krs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-emerald-100 hover:bg-white/10 hover:text-white transition-all duration-200">
                            <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                                <polyline points="10 9 9 9 8 9"/>
                            </svg>
                            <span>KRS</span>
                        </a>
                    </nav>
                @endauth
            </div>

            @auth
                <!-- Logout action button -->
                <div class="mt-8 border-t border-white/10 pt-6">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-red-200 hover:bg-red-500/10 hover:text-red-300 transition-all duration-200 cursor-pointer">
                            <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <polyline points="16 17 21 12 16 7"/>
                                <line x1="21" y1="12" x2="9" y2="12"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            @endauth
        </aside>

        <!-- Main Workspace Area -->
        <main class="flex-1 p-6 md:p-8 overflow-x-hidden">
            <!-- Alert success notifications -->
            @if(session('success'))
                <div class="alert success">
                    <svg class="w-5 h-5 fill-emerald-800 shrink-0" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Alert error notifications -->
            @if($errors->any())
                <div class="alert error">
                    <svg class="w-5 h-5 fill-red-800 shrink-0" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                    <span>Periksa kembali input yang belum valid.</span>
                </div>
            @endif

            <!-- Yielding content of children views -->
            @yield('content')
        </main>
    </div>

    <!-- Active Navigation link script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const currentUrl = window.location.href;
            document.querySelectorAll('.nav a').forEach(link => {
                // If it is the exact match or starts with it (for nested pages like create/edit)
                if (currentUrl === link.href || (link.href !== "{{ route('dashboard') }}" && currentUrl.startsWith(link.href))) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
