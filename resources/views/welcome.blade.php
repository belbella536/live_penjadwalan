<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penjadwalan Sidang - FTIK UIN Sunan Kudus</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            900: '#0f172a', // Dark slate for the secondary button
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Subtle background gradient to match the image */
        body {
            background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
        }
    </style>
</head>
<!-- Perubahan: h-screen overflow-hidden dihapus agar bisa scroll di mobile -->

<body class="min-h-screen flex flex-col text-slate-800">

    <!-- Navbar -->
    <!-- Perubahan: Padding responsif -->
    <nav
        class="flex justify-between items-center px-4 sm:px-6 lg:px-10 py-4 sm:py-6 shrink-0 bg-white/50 backdrop-blur-sm sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <!-- Logo UIN (Placeholder) -->
            <div>
                <img src="{{ asset('images/logo/uin.jpg') }}" alt="" class="w-10 h-15">
            </div>
            <div class="leading-tight">
                <h1 class="font-bold text-slate-900 text-base sm:text-lg">Sidang Go</h1>
                <p class="text-[10px] sm:text-xs text-brand-600 font-medium">FTIK UIN Sunan Kudus</p>
            </div>
        </div>
        <!-- Perubahan: Gap responsif, teks tombol sedikit disesuaikan untuk layar kecil -->
        <div class="flex items-center gap-3 sm:gap-6">
            <a href="{{ route('filament.admin.auth.login') }}"
                class="text-xs sm:text-sm font-medium bg-brand-600 text-white px-4 sm:px-6 py-2 sm:py-2.5 rounded-full hover:bg-brand-700 transition-colors shadow-sm">
                Masuk
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <!-- Perubahan: Padding responsif, items-center dihapus agar tumpukan di mobile mulai dari atas -->
    <main class="flex-1 flex justify-center px-4 sm:px-6 lg:px-10 py-10 sm:py-16">
        <!-- Perubahan: Gap responsif antara teks dan kartu -->
        <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-2 gap-10 md:gap-16 items-center">

            <!-- Left Column: Hero Copy -->
            <!-- Perubahan: text-align center di mobile, left di desktop (opsional, di sini tetap left agar konsisten dengan badge) -->
            <div class="max-w-xl mx-auto lg:mx-0 text-left">
                <!-- Badge -->
                <div
                    class="inline-flex items-center gap-2 bg-brand-100 text-brand-700 px-4 py-1.5 rounded-full text-xs font-semibold mb-6 tracking-wide shadow-inner border border-brand-200/50">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
                    Sistem Terintegrasi
                </div>

                <!-- Heading -->
                <!-- Perubahan: Ukuran teks responsif -->
                <h1
                    class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 leading-tight mb-4 tracking-tight">
                    Kemudahan Pantau <br>
                    <span class="text-brand-500">Jadwal Sidang</span>
                </h1>

                <!-- Subtitle -->
                <p class="text-slate-500 text-sm sm:text-base mb-8 sm:mb-10 leading-relaxed max-w-md">
                    Digitalisasi layanan administrasi yang memudahkan mahasiswa dalam memproses dan memantau jadwal
                    sidang skripsi secara efektif, cepat, dan real-time.
                </p>

                <!-- CTA Button -->
                <a href="#"
                    class="inline-flex items-center justify-center bg-brand-600 text-white px-6 sm:px-8 py-3 sm:py-3.5 rounded-full font-medium hover:bg-brand-700 transition-colors shadow-lg shadow-brand-500/30 text-sm sm:text-base w-full sm:w-auto">
                    Mulai Pengajuan
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>

            <!-- Right Column: Interactive Card -->
            <!-- Perubahan: mt-10 pada mobile agar ada jarak saat menumpuk -->
            <div class="relative mt-10 lg:mt-0 w-full max-w-sm mx-auto lg:ml-auto lg:mr-0">
                <!-- Decorative background blur -->
                <div
                    class="absolute inset-0 bg-brand-100 rounded-[2.5rem] blur-3xl opacity-70 transform translate-x-4 translate-y-4">
                </div>

                <!-- The Card -->
                <!-- Perubahan: Padding kartu responsif -->
                <div
                    class="relative bg-white/90 backdrop-blur-sm p-6 sm:p-8 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-slate-100 w-full">

                    <!-- Card Icon -->
                    <div
                        class="w-10 h-10 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center mb-6 border border-brand-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                            </path>
                        </svg>
                    </div>

                    <!-- Card Content -->
                    <h2 class="text-lg font-bold text-slate-900 mb-2">Cek Status Cepat</h2>
                    <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                        Masukkan NIM Anda untuk melihat jadwal atau progress pengajuan sidang secara langsung.
                    </p>

                    <!-- Form / Input Area -->
                    <form action="#" method="GET" class="space-y-4">
                        <!-- Pseudo Dashed Area -->
                        <div
                            class="border-2 border-dashed border-brand-200 bg-brand-50/50 rounded-xl p-1.5 transition-colors hover:border-brand-300 focus-within:border-brand-500 focus-within:bg-white focus-within:ring-2 focus-within:ring-brand-100">
                            <input type="text" name="nim" placeholder="Masukkan NIM (contoh: 191051...)"
                                class="w-full bg-transparent border-none text-sm text-center text-slate-700 placeholder-slate-400 focus:ring-0 py-3 px-2"
                                required>
                        </div>

                        <!-- Dark Action Button -->
                        <button type="submit"
                            class="w-full bg-brand-900 text-white rounded-xl py-3 sm:py-3.5 font-medium text-sm hover:bg-slate-800 transition-colors flex items-center justify-center gap-2 shadow-md">
                            Cek Jadwal Sekarang
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <!-- Perubahan: Padding responsif -->
    <footer class="py-6 px-4 shrink-0 text-center border-t border-slate-100 bg-white/30">
        <p class="text-[10px] sm:text-xs text-slate-400">
            &copy; 2026 FTIK UIN Sunan Kudus. Semua hak cipta dilindungi.
        </p>
    </footer>

</body>

</html>
