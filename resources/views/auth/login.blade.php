<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login SIAKAD - Sistem Informasi Akademik</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex items-center justify-center p-6 antialiased font-sans">
    <div class="grid grid-cols-1 md:grid-cols-2 w-full max-w-5xl bg-white rounded-3xl overflow-hidden shadow-xl border border-slate-200">
        <!-- Brand Left Section -->
        <div class="bg-gradient-to-br from-emerald-950 to-teal-900 p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <!-- Decorative background shapes -->
            <div class="absolute -top-16 -right-16 w-80 h-80 rounded-full bg-[radial-gradient(circle,rgba(52,211,153,0.15)_0%,transparent_70%)] pointer-events-none"></div>
            <div class="absolute -bottom-8 -left-8 w-64 h-64 rounded-full bg-[radial-gradient(circle,rgba(20,184,166,0.12)_0%,transparent_70%)] pointer-events-none"></div>

            <div class="flex items-center gap-3 z-10">
                <div class="w-11 h-11 bg-white/10 border border-white/20 rounded-xl flex items-center justify-center backdrop-blur-md">
                    <svg class="w-6 h-6 stroke-white fill-none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/>
                    </svg>
                </div>
                <span class="text-2xl font-extrabold tracking-wide bg-gradient-to-r from-white to-emerald-200 bg-clip-text text-transparent">SIAKAD UNSUR</span>
            </div>

            <div class="z-10 my-10 flex flex-col items-center text-center">
                <!-- Academic Illustration SVG -->
                <svg class="w-full max-w-[200px] h-auto mb-6 drop-shadow-[0_10px_15px_rgba(0,0,0,0.15)] opacity-95" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="100" cy="100" r="80" fill="url(#glow-grad)" opacity="0.15" />
                    <path d="M40,100 L70,70 L130,70 L160,100 L130,130 L70,130 Z" stroke="rgba(255,255,255,0.12)" stroke-width="1.5" stroke-dasharray="4,4" />
                    <circle cx="40" cy="100" r="3" fill="#a7f3d0" opacity="0.7" />
                    <circle cx="70" cy="70" r="3" fill="#a7f3d0" opacity="0.7" />
                    <circle cx="130" cy="70" r="3" fill="#a7f3d0" opacity="0.7" />
                    <circle cx="160" cy="100" r="3" fill="#a7f3d0" opacity="0.7" />
                    <circle cx="130" cy="130" r="3" fill="#a7f3d0" opacity="0.7" />
                    <circle cx="70" cy="130" r="3" fill="#a7f3d0" opacity="0.7" />

                    <g transform="translate(45, 45)">
                        <!-- Graduation Cap Diamond -->
                        <path d="M55,15 L100,32 L55,49 L10,32 Z" fill="#34d399" />
                        <path d="M55,12 L105,32 L55,52 L5,32 Z" stroke="#ffffff" stroke-width="2.5" stroke-linejoin="round" />

                        <!-- Cap Base -->
                        <path d="M28,39 L28,62 C28,68 40,75 55,75 C70,75 82,68 82,62 L82,39" fill="url(#cap-base-grad)" stroke="#ffffff" stroke-width="2.5" stroke-linejoin="round" />

                        <!-- Tassel -->
                        <path d="M55,32 L15,48 L15,68" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <circle cx="15" cy="70" r="3.5" fill="#a7f3d0" />
                    </g>

                    <defs>
                        <radialGradient id="glow-grad" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" transform="translate(100 100) rotate(90) scale(80)">
                            <stop stop-color="#34d399" />
                            <stop offset="1" stop-color="#34d399" stop-opacity="0" />
                        </radialGradient>
                        <linearGradient id="cap-base-grad" x1="55" y1="39" x2="55" y2="75" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#0b5e4c" />
                            <stop offset="1" stop-color="#053e32" />
                        </linearGradient>
                    </defs>
                </svg>

                <h1 class="text-xl font-bold leading-normal mb-2 text-white">Portal Akademik Terintegrasi</h1>
                <p class="text-sm text-emerald-200 max-w-xs opacity-85 leading-relaxed">Kelola kegiatan perkuliahan, administrasi mahasiswa, dan dosen dengan efisien dalam satu platform.</p>
            </div>

            <div class="z-10 hidden md:block">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-2.5 text-xs text-white/80">
                        <svg class="w-4 h-4 shrink-0 stroke-emerald-400 fill-none" viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Pengisian KRS & Jadwal Kuliah Real-Time</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-xs text-white/80">
                        <svg class="w-4 h-4 shrink-0 stroke-emerald-400 fill-none" viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Manajemen Nilai & Data Mahasiswa/Dosen</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-xs text-white/80">
                        <svg class="w-4 h-4 shrink-0 stroke-emerald-400 fill-none" viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Sistem Keamanan & Akses Terenkripsi</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Right Section -->
        <div class="p-10 md:p-14 flex flex-col justify-center">
            <div class="mb-8">
                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-800 mb-1.5 tracking-tight">Selamat Datang</h2>
                <p class="text-sm text-slate-500">Silakan masukkan kredensial untuk mengakses sistem.</p>
            </div>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <!-- Email Input -->
                <div class="mb-5 relative">
                    <label for="email" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Email</label>
                    <div class="relative flex items-center">
                        <input id="email" class="w-full pl-12 pr-4 py-3 text-sm border border-slate-200 rounded-xl bg-white text-slate-800 outline-none transition-all duration-200 focus:border-primary focus:ring-4 focus:ring-primary-glow placeholder:text-slate-400" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                    </div>
                    @error('email')
                        <div class="text-red-500 text-xs mt-1.5 flex items-center gap-1.5 font-semibold">
                            <svg class="w-3.5 h-3.5 fill-red-500 shrink-0" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="mb-5 relative">
                    <label for="password" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Password</label>
                    <div class="relative flex items-center">
                        <input id="password" class="w-full pl-12 pr-12 py-3 text-sm border border-slate-200 rounded-xl bg-white text-slate-800 outline-none transition-all duration-200 focus:border-primary focus:ring-4 focus:ring-primary-glow placeholder:text-slate-400" name="password" type="password" placeholder="••••••••" required>
                        <button type="button" id="password-toggle" class="absolute right-4 bg-none border-none p-1 cursor-pointer flex items-center justify-center" aria-label="Tampilkan password">
                            <!-- Eye icon -->
                            <svg id="eye-icon" class="w-5 h-5 stroke-slate-400 fill-none hover:stroke-slate-800 transition-colors duration-200" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <!-- Eye off icon -->
                            <svg id="eye-off-icon" class="w-5 h-5 stroke-slate-400 fill-none hover:stroke-slate-800 transition-colors duration-200 hidden" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-red-500 text-xs mt-1.5 flex items-center gap-1.5 font-semibold">
                            <svg class="w-3.5 h-3.5 fill-red-500 shrink-0" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <button type="submit" class="w-full py-3.5 bg-primary hover:bg-primary-light text-white rounded-xl text-sm font-bold cursor-pointer transition-all duration-200 flex items-center justify-center gap-2 mt-6 shadow-md shadow-emerald-950/15 hover:shadow-lg hover:shadow-emerald-950/20 active:translate-y-[1px]">
                    <span>Masuk ke Sistem</span>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>

            <!-- Demo Card -->
            <div class="mt-8 p-4 bg-slate-50 border border-dashed border-slate-200 rounded-2xl flex flex-col gap-2">
                <div class="text-[12.5px] font-bold text-emerald-900 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 fill-emerald-850" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
                    </svg>
                    <span>Akun Demo Administrator</span>
                </div>
                <div class="flex items-center justify-between bg-white border border-slate-100 px-3.5 py-2 rounded-xl text-xs">
                    <span class="text-slate-400 font-medium">Email</span>
                    <div class="flex items-center gap-2">
                        <span id="demo-email" class="font-mono font-semibold text-slate-800">admin@siakad.test</span>
                        <div class="relative group">
                            <span id="tooltip-email" class="invisible opacity-0 absolute bottom-[130%] left-1/2 -translate-x-1/2 bg-slate-900 text-white text-[10px] rounded px-2 py-0.5 transition-all duration-150 whitespace-nowrap shadow">Tersalin!</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between bg-white border border-slate-100 px-3.5 py-2 rounded-xl text-xs">
                    <span class="text-slate-400 font-medium">Password</span>
                    <div class="flex items-center gap-2">
                        <span id="demo-password" class="font-mono font-semibold text-slate-800">password</span>
                        <div class="relative group">
                            <span id="tooltip-pass" class="invisible opacity-0 absolute bottom-[130%] left-1/2 -translate-x-1/2 bg-slate-900 text-white text-[10px] rounded px-2 py-0.5 transition-all duration-150 whitespace-nowrap shadow">Tersalin!</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script for interactive features -->
    <script>
        // Password visibility toggle
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('password-toggle');
        const eyeIcon = document.getElementById('eye-icon');
        const eyeOffIcon = document.getElementById('eye-off-icon');

        toggleButton.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            if (type === 'password') {
                eyeIcon.classList.remove('hidden');
                eyeOffIcon.classList.add('hidden');
                toggleButton.setAttribute('aria-label', 'Tampilkan password');
            } else {
                eyeIcon.classList.add('hidden');
                eyeOffIcon.classList.remove('hidden');
                toggleButton.setAttribute('aria-label', 'Sembunyikan password');
            }
        });

        // Copy credentials to clipboard
        function copyText(elementId, tooltipId) {
            const textToCopy = document.getElementById(elementId).innerText;
            navigator.clipboard.writeText(textToCopy).then(() => {
                const tooltip = document.getElementById(tooltipId);
                tooltip.classList.remove('invisible', 'opacity-0');
                tooltip.classList.add('visible', 'opacity-100', '-translate-y-0.5');
                setTimeout(() => {
                    tooltip.classList.add('invisible', 'opacity-0');
                    tooltip.classList.remove('visible', 'opacity-100', '-translate-y-0.5');
                }, 1500);
            }).catch(err => {
                console.error('Gagal menyalin teks: ', err);
            });
        }
    </script>
</body>
</html>
