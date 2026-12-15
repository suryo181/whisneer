<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WHISNEER - Industrial Control Panel & Meter Systems</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Pustaka Animasi AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased selection:bg-amber-500 selection:text-slate-950">

    <!-- Header / Navbar Industrial Tech -->
    <header class="bg-slate-900/90 backdrop-blur-md border-b border-slate-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex justify-between items-center gap-2">
            
            <!-- Logo Brand -->
            <div class="flex items-center space-x-2.5">
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-lg bg-amber-500 flex items-center justify-center font-black text-slate-950 text-lg sm:text-xl shadow-lg shadow-amber-500/20 shrink-0">
                    W
                </div>
                <div>
                    <span class="text-base sm:text-xl font-extrabold tracking-wider block leading-none text-white">WHISNEER</span>
                    <span class="text-[9px] sm:text-[10px] font-bold text-amber-400 tracking-widest uppercase">Industrial Systems</span>
                </div>
            </div>

            <!-- Menu Navigasi -->
            <nav class="hidden md:flex items-center space-x-8 text-sm font-medium text-slate-300">
                <a href="#" class="hover:text-amber-400 transition">Beranda</a>
                <a href="#fitur" class="hover:text-amber-400 transition">Keunggulan</a>
                <a href="#sektor" class="hover:text-amber-400 transition">Sektor Industri</a>
                <a href="#produk" class="hover:text-amber-400 transition">Produk Utama</a>
                <a href="#alur" class="hover:text-amber-400 transition">Alur Kerja</a>
                <a href="#faq" class="hover:text-amber-400 transition">FAQ</a>
                <a href="#kontak" class="hover:text-amber-400 transition">Kontak</a>
            </nav>

            <!-- Tombol Aksi Kanan -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('catalog.index') }}" class="hidden sm:inline-block text-sm font-medium text-slate-300 hover:text-white transition">Katalog</a>
                <a href="{{ route('contact.show') }}" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-3.5 py-2 sm:px-5 sm:py-2.5 rounded-lg text-xs sm:text-sm transition shadow-md shadow-amber-500/20 shrink-0">
                    Minta Penawaran
                </a>
            </div>

        </div>
    </header>

    <!-- 1. Hero Section -->
    <section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden px-6 py-20">
        <div class="absolute inset-0 z-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1563770660941-20978e870e26?auto=format&fit=crop&w=1920&q=80');"></div>
        <div class="absolute inset-0 bg-slate-950/85 backdrop-blur-[2px] z-0"></div>

        <div class="relative z-10 max-w-5xl mx-auto text-center">
            
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-900/90 border border-slate-700/80 text-amber-400 text-xs font-semibold mb-8 shadow-xl">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                Standar Keandalan Industri Berat & Pertambangan
            </div>

            <h1 class="text-4xl sm:text-7xl lg:text-8xl font-black tracking-tighter text-white uppercase leading-[0.95] mb-8 select-none drop-shadow-2xl">
                <span class="block text-slate-100">ENGINEERING</span>
                <span class="block text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-500 py-2">THE NEW ERA</span>
                <span class="block text-slate-100">OF INDUSTRIAL</span>
            </h1>

            <p class="text-slate-300 text-base sm:text-lg max-w-2xl mx-auto mb-10 leading-relaxed font-normal drop-shadow">
                Menghadirkan sistem kendali (*control panel*) dan pemantauan meteran berteknologi tinggi yang dirancang khusus untuk ketahanan ekstra di sektor pertambangan dan pabrik skala besar.
            </p>

            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                <a href="{{ route('catalog.index') }}" class="w-full sm:w-auto bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-8 py-4 rounded-xl transition shadow-xl shadow-amber-500/30 text-sm tracking-wide">
                    Lihat Katalog Produk <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                </a>
                <a href="{{ route('contact.show') }}" class="w-full sm:w-auto bg-slate-900/90 hover:bg-slate-800 text-slate-200 border border-slate-700 font-semibold px-8 py-4 rounded-xl transition shadow-lg text-sm">
                    Konsultasi Kebutuhan Proyek
                </a>
            </div>

        </div>
    </section>

    <!-- 2. Section Statistik Perusahaan -->
    <section class="border-y border-slate-900 bg-slate-900/40 py-12 px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <span class="text-3xl sm:text-4xl font-black text-amber-400 block mb-1">50+</span>
                <span class="text-slate-400 text-xs sm:text-sm uppercase tracking-wider font-medium">Proyek Industri Selesai</span>
            </div>
            <div>
                <span class="text-3xl sm:text-4xl font-black text-amber-400 block mb-1">99.9%</span>
                <span class="text-slate-400 text-xs sm:text-sm uppercase tracking-wider font-medium">Akurasi Sistem Meter</span>
            </div>
            <div>
                <span class="text-3xl sm:text-4xl font-black text-amber-400 block mb-1">24/7</span>
                <span class="text-slate-400 text-xs sm:text-sm uppercase tracking-wider font-medium">Dukungan Teknis Lapangan</span>
            </div>
            <div>
                <span class="text-3xl sm:text-4xl font-black text-amber-400 block mb-1">100%</span>
                <span class="text-slate-400 text-xs sm:text-sm uppercase tracking-wider font-medium">Standar Durabilitas Tinggi</span>
            </div>
        </div>
    </section>

    <!-- 3. Section Keunggulan -->
    <section id="fitur" class="py-20 px-6 max-w-7xl mx-auto overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-5" data-aos="fade-right">
                <h2 class="text-amber-400 text-xs font-bold uppercase tracking-widest mb-3">Mengapa Memilih WHISNEER</h2>
                <p class="text-3xl sm:text-4xl font-extrabold text-white mb-6 leading-tight">
                    Dirancang untuk Performa & Keamanan Maksimal
                </p>
                <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                    Setiap unit sistem kendali dan meter kami dibangun menggunakan standar industri berat untuk menjamin operasional pabrik serta area pertambangan tetap berjalan aman tanpa hambatan.
                </p>
            </div>

            <div class="lg:col-span-7 space-y-6 bg-slate-900/40 border border-slate-800/80 p-8 sm:p-10 rounded-3xl" data-aos="fade-left">
                <div class="flex items-start gap-4">
                    <div class="text-amber-400 text-xl mt-1"><i class="fa-solid fa-circle-check"></i></div>
                    <div>
                        <strong class="text-white block mb-1">High Precision Control</strong>
                        <p class="text-slate-400 text-sm leading-relaxed">Sistem kendali terpusat yang menawarkan akurasi tinggi dalam memonitor kelistrikan, operasional mesin, dan aliran data secara real-time.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 pt-4 border-t border-slate-800">
                    <div class="text-amber-400 text-xl mt-1"><i class="fa-solid fa-circle-check"></i></div>
                    <div>
                        <strong class="text-white block mb-1">Industrial Grade Durability</strong>
                        <p class="text-slate-400 text-sm leading-relaxed">Komponen berkualitas tinggi yang tahan terhadap suhu ekstrem, getaran konstan, serta debu khas area pertambangan dan pabrik berat.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 pt-4 border-t border-slate-800">
                    <div class="text-amber-400 text-xl mt-1"><i class="fa-solid fa-circle-check"></i></div>
                    <div>
                        <strong class="text-white block mb-1">Real-Time Meter Monitoring</strong>
                        <p class="text-slate-400 text-sm leading-relaxed">Pencatatan meteran listrik dan parameter produksi secara akurat untuk meminimalisir downtime dan mengoptimalkan efisiensi energi.</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 4. Section Sektor Industri -->
    <section id="sektor" class="py-20 px-6 bg-slate-950 border-t border-slate-900 relative overflow-hidden">
        <div class="max-w-7xl mx-auto">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 sm:mb-16 gap-4" data-aos="fade-up">
                <div>
                    <span class="text-amber-400 text-xs font-bold uppercase tracking-widest mb-2 block">Aplikasi Lapangan</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-white">Diterapkan di Berbagai Sektor Industri Berat</h2>
                </div>
                <p class="text-slate-400 text-xs sm:text-sm max-w-md leading-relaxed">
                    Sistem dirancang khusus untuk menghadapi kondisi lingkungan operasional yang paling menantang sekalipun dengan standar keandalan tertinggi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                
                <div class="relative rounded-3xl overflow-hidden border border-slate-800 hover:border-amber-500/50 transition-all duration-500 group shadow-2xl min-h-[340px] sm:min-h-[380px] flex flex-col justify-end p-6 sm:p-8" data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute inset-0 z-0 bg-cover bg-center group-hover:scale-110 transition duration-700" style="background-image: url('https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/85 to-slate-950/30 z-10"></div>
                    <div class="relative z-20">
                        <span class="text-amber-400 font-black text-xs uppercase tracking-widest block mb-2">Sektor 01</span>
                        <h3 class="text-lg sm:text-xl font-extrabold text-white mb-2 sm:mb-3 group-hover:text-amber-400 transition">Mining Site Operations</h3>
                        <p class="text-slate-300 text-xs leading-relaxed">
                            Sistem kendali terpusat yang tahan terhadap debu pekat, getaran alat berat, dan cuaca ekstrem di area tambang.
                        </p>
                    </div>
                </div>

                <div class="relative rounded-3xl overflow-hidden border border-slate-800 hover:border-amber-500/50 transition-all duration-500 group shadow-2xl min-h-[340px] sm:min-h-[380px] flex flex-col justify-end p-6 sm:p-8" data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute inset-0 z-0 bg-cover bg-center group-hover:scale-110 transition duration-700" style="background-image: url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/85 to-slate-950/30 z-10"></div>
                    <div class="relative z-20">
                        <span class="text-amber-400 font-black text-xs uppercase tracking-widest block mb-2">Sektor 02</span>
                        <h3 class="text-lg sm:text-xl font-extrabold text-white mb-2 sm:mb-3 group-hover:text-amber-400 transition">Heavy Manufacturing Plants</h3>
                        <p class="text-slate-300 text-xs leading-relaxed">
                            Otomasi lini produksi pabrik skala besar dengan akurasi tinggi untuk menjaga kelancaran operasional non-stop 24/7.
                        </p>
                    </div>
                </div>

                <div class="relative rounded-3xl overflow-hidden border border-slate-800 hover:border-amber-500/50 transition-all duration-500 group shadow-2xl min-h-[340px] sm:min-h-[380px] flex flex-col justify-end p-6 sm:p-8" data-aos="fade-up" data-aos-delay="300">
                    <div class="absolute inset-0 z-0 bg-cover bg-center group-hover:scale-110 transition duration-700" style="background-image: url('https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=800&q=80');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/85 to-slate-950/30 z-10"></div>
                    <div class="relative z-20">
                        <span class="text-amber-400 font-black text-xs uppercase tracking-widest block mb-2">Sektor 03</span>
                        <h3 class="text-lg sm:text-xl font-extrabold text-white mb-2 sm:mb-3 group-hover:text-amber-400 transition">Electrical Substations</h3>
                        <p class="text-slate-300 text-xs leading-relaxed">
                            Unit pemantau meteran dan proteksi lonjakan arus listrik untuk memastikan distribusi daya gardu induk yang stabil.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- 5. Section Portofolio Produk (Dengan Fitur Interactive Spec Inspector) -->
    <section id="produk" class="py-20 px-6 bg-slate-950 border-t border-slate-900">
        <div class="max-w-7xl mx-auto">
            <div class="text-center max-w-2xl mx-auto mb-12" data-aos="fade-up">
                <span class="text-amber-400 text-xs font-bold uppercase tracking-widest mb-2 block">Portofolio Sistem</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white">Produk Unggulan Utama</h2>
            </div>

            <!-- Kartu Produk Utama -->
            <div class="bg-slate-900 border border-slate-800 hover:border-amber-500/40 rounded-3xl overflow-hidden shadow-2xl grid grid-cols-1 lg:grid-cols-12 items-center transition duration-500 group" data-aos="fade-up">
                
                <!-- Kolom Kiri: Informasi Produk -->
                <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
                    <span class="inline-block bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-widest w-max mb-4">
                        Flagship Control System
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-white mb-4 leading-tight">
                        WHISNEER Heavy-Duty Main Panel
                    </h3>
                    <p class="text-slate-400 text-sm sm:text-base leading-relaxed mb-6">
                        Panel kontrol pusat berstandar tinggi yang dirancang khusus untuk otomatisasi mesin berat dan sistem distribusi daya area tambang dengan durabilitas maksimum terhadap debu, suhu ekstrem, dan getaran konstan.
                    </p>

                    <!-- Kotak Output Inspector Interaktif -->
                    <div id="inspector-box" class="bg-slate-950/80 border border-amber-500/40 rounded-2xl p-4 sm:p-5 mb-8 transition-all">
                        <div class="flex items-center gap-3 mb-1">
                            <i id="inspector-icon" class="fa-solid fa-microchip text-amber-400"></i>
                            <h4 id="inspector-title" class="text-white font-bold text-sm">Klik Titik Komponen di Samping</h4>
                        </div>
                        <p id="inspector-desc" class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                            Pilih salah satu titik indikator pada gambar unit untuk melihat spesifikasi teknis komponen jeroan control panel secara real-time.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('contact.show') }}" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-6 py-3.5 rounded-xl transition text-sm shadow-lg shadow-amber-500/20">
                            Minta Penawaran <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                        </a>
                        <a href="{{ route('catalog.index') }}" class="bg-slate-950 hover:bg-slate-800 text-slate-300 border border-slate-800 font-semibold px-6 py-3.5 rounded-xl transition text-sm">
                            Lihat Katalog Lainnya
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Gambar Produk dengan Hotspot Interaktif -->
                <div class="lg:col-span-5 h-80 sm:h-96 lg:h-full min-h-[360px] relative overflow-hidden bg-slate-950">
                    <div class="absolute inset-0 bg-slate-950/20 z-10"></div>
                    <img src="https://images.unsplash.com/photo-1563770660941-20978e870e26?auto=format&fit=crop&w=1000&q=80" alt="WHISNEER Heavy-Duty Main Panel" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">

                    <!-- Titik Hotspot 1 -->
                    <button onclick="inspectComponent('breaker')" class="absolute top-1/3 left-1/3 z-20 w-8 h-8 rounded-full bg-amber-500 text-slate-950 flex items-center justify-center font-black shadow-lg shadow-amber-500/50 hover:scale-125 transition cursor-pointer">
                        <span class="text-xs font-black">1</span>
                    </button>

                    <!-- Titik Hotspot 2 -->
                    <button onclick="inspectComponent('plc')" class="absolute top-1/2 left-1/2 z-20 w-8 h-8 rounded-full bg-amber-500 text-slate-950 flex items-center justify-center font-black shadow-lg shadow-amber-500/50 hover:scale-125 transition cursor-pointer">
                        <span class="text-xs font-black">2</span>
                    </button>

                    <!-- Titik Hotspot 3 -->
                    <button onclick="inspectComponent('meter')" class="absolute bottom-1/3 right-1/3 z-20 w-8 h-8 rounded-full bg-amber-500 text-slate-950 flex items-center justify-center font-black shadow-lg shadow-amber-500/50 hover:scale-125 transition cursor-pointer">
                        <span class="text-xs font-black">3</span>
                    </button>

                    <div class="absolute bottom-4 left-4 right-4 z-20 bg-slate-950/80 backdrop-blur-md border border-slate-800 px-4 py-2 rounded-xl text-center text-[11px] text-slate-300 font-medium tracking-wide">
                        🔍 Klik Angka <span class="text-amber-400 font-bold">1</span>, <span class="text-amber-400 font-bold">2</span>, atau <span class="text-amber-400 font-bold">3</span> pada panel untuk inspeksi komponen.
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 6. Section Alur Kerja -->
    <section id="alur" class="py-24 px-6 bg-slate-950 border-t border-slate-900 relative overflow-hidden">
        
        <div class="absolute inset-0 z-0 bg-cover bg-center opacity-10" style="background-image: url('https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1920&q=80');"></div>
        <div class="absolute inset-0 bg-slate-950/90 z-10"></div>

        <div class="relative z-20 max-w-7xl mx-auto">
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <span class="text-amber-400 text-xs font-bold uppercase tracking-widest mb-2 block">Layanan Profesional</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white">Alur Kemitraan & Pengadaan Sistem</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="bg-slate-900/80 backdrop-blur-md border border-slate-800 hover:border-amber-500/50 p-8 rounded-3xl relative transition-all duration-500 group shadow-2xl hover:-translate-y-1" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-amber-400 font-black text-3xl tracking-tighter">01</span>
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-sm group-hover:bg-amber-500 group-hover:text-slate-950 transition">
                            <i class="fa-solid fa-comments"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 group-hover:text-amber-400 transition">Konsultasi Kebutuhan</h3>
                    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                        Diskusikan spesifikasi teknis, kapasitas daya, dan kebutuhan operasional lapangan Anda bersama tim engineering berpengalaman.
                    </p>
                </div>

                <div class="bg-slate-900/80 backdrop-blur-md border border-slate-800 hover:border-amber-500/50 p-8 rounded-3xl relative transition-all duration-500 group shadow-2xl hover:-translate-y-1" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-amber-400 font-black text-3xl tracking-tighter">02</span>
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-sm group-hover:bg-amber-500 group-hover:text-slate-950 transition">
                            <i class="fa-solid fa-gears"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 group-hover:text-amber-400 transition">Perancangan & Perakitan</h3>
                    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                        Unit *control panel* dan *meter system* dirakit presisi menggunakan komponen berkualitas tinggi dan uji kendali mutu ketat.
                    </p>
                </div>

                <div class="bg-slate-900/80 backdrop-blur-md border border-slate-800 hover:border-amber-500/50 p-8 rounded-3xl relative transition-all duration-500 group shadow-2xl hover:-translate-y-1" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-amber-400 font-black text-3xl tracking-tighter">03</span>
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-sm group-hover:bg-amber-500 group-hover:text-slate-950 transition">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 group-hover:text-amber-400 transition">Pengiriman & Integrasi</h3>
                    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                        Pengiriman aman ke lokasi proyek dengan dukungan teknis penuh untuk instalasi dan integrasi sistem hingga beroperasi optimal.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Section Interactive FAQ (Eksklusif Accordion: Otomatis Menutup yang Lain) -->
    <section id="faq" class="py-24 px-6 bg-slate-950 border-t border-slate-900">
        <div class="max-w-7xl mx-auto">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                
                <!-- Kolom Kiri -->
                <div class="lg:col-span-5 lg:sticky lg:top-28" data-aos="fade-right">
                    <span class="text-amber-400 text-xs font-bold uppercase tracking-widest mb-2 block">Pusat Informasi</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-6 leading-tight">
                        Pertanyaan yang Sering Diajukan
                    </h2>
                    <p class="text-slate-400 text-sm sm:text-base leading-relaxed mb-8">
                        Temukan jawaban lengkap seputar spesifikasi teknis, estimasi waktu perakitan, garansi, hingga prosedur pengiriman logistik industri berat kami.
                    </p>

                    <div class="bg-slate-900/80 border border-slate-800 p-6 sm:p-8 rounded-3xl shadow-xl">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-lg mb-4">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <h3 class="text-white font-bold text-base mb-2">Butuh Konsultasi Khusus Proyek?</h3>
                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed mb-6">
                            Tim *engineering* kami siap membantu merancang spesifikasi custom sesuai kebutuhan pabrik atau area tambang Anda.
                        </p>
                        <a href="{{ route('contact.show') }}" class="inline-flex items-center justify-center w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-5 py-3 rounded-xl transition text-sm shadow-lg shadow-amber-500/20">
                            Hubungi Tim Ahli <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: 6 Daftar FAQ Eksklusif -->
                <div class="lg:col-span-7 space-y-4" data-aos="fade-left">
                    
                    <!-- FAQ Item 1 -->
                    <div class="border border-slate-800 bg-slate-900/60 rounded-2xl overflow-hidden transition">
                        <button onclick="toggleFaq(1)" class="w-full p-5 sm:p-6 text-left flex justify-between items-center gap-4 font-bold text-white text-sm sm:text-base focus:outline-none">
                            <span>Berapa lama estimasi perakitan custom control panel?</span>
                            <i id="faq-icon-1" class="fa-solid fa-chevron-down text-amber-400 transition-transform duration-300 shrink-0"></i>
                        </button>
                        <div id="faq-content-1" class="hidden px-5 sm:px-6 pb-6 text-slate-400 text-xs sm:text-sm leading-relaxed border-t border-slate-800/60 pt-4">
                            Estimasi waktu perakitan dan uji mutu (*quality control*) berkisar antara 14 hingga 30 hari kerja, tergantung pada kompleksitas spesifikasi teknis dan kapasitas daya yang dibutuhkan oleh proyek Anda.
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="border border-slate-800 bg-slate-900/60 rounded-2xl overflow-hidden transition">
                        <button onclick="toggleFaq(2)" class="w-full p-5 sm:p-6 text-left flex justify-between items-center gap-4 font-bold text-white text-sm sm:text-base focus:outline-none">
                            <span>Apakah WHISNEER melayani pengiriman dan instalasi ke luar pulau?</span>
                            <i id="faq-icon-2" class="fa-solid fa-chevron-down text-amber-400 transition-transform duration-300 shrink-0"></i>
                        </button>
                        <div id="faq-content-2" class="hidden px-5 sm:px-6 pb-6 text-slate-400 text-xs sm:text-sm leading-relaxed border-t border-slate-800/60 pt-4">
                            Ya, kami melayani pengiriman logistik berat ke seluruh wilayah Indonesia (termasuk area pertambangan di Kalimantan, Sumatra, dan Sulawesi) lengkap dengan opsi pendampingan teknisi lapangan untuk proses integrasi sistem.
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="border border-slate-800 bg-slate-900/60 rounded-2xl overflow-hidden transition">
                        <button onclick="toggleFaq(3)" class="w-full p-5 sm:p-6 text-left flex justify-between items-center gap-4 font-bold text-white text-sm sm:text-base focus:outline-none">
                            <span>Bagaimana cara mengajukan penawaran resmi untuk proyek perusahaan?</span>
                            <i id="faq-icon-3" class="fa-solid fa-chevron-down text-amber-400 transition-transform duration-300 shrink-0"></i>
                        </button>
                        <div id="faq-content-3" class="hidden px-5 sm:px-6 pb-6 text-slate-400 text-xs sm:text-sm leading-relaxed border-t border-slate-800/60 pt-4">
                            Anda dapat mengklik tombol "Minta Penawaran" di bagian atas atau mengunjungi halaman kontak kami untuk mengisi formulir spesifikasi kebutuhan proyek. Tim engineering kami akan merespons dengan proposal resmi beserta estimasi RAB dalam 1x24 jam kerja.
                        </div>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div class="border border-slate-800 bg-slate-900/60 rounded-2xl overflow-hidden transition">
                        <button onclick="toggleFaq(4)" class="w-full p-5 sm:p-6 text-left flex justify-between items-center gap-4 font-bold text-white text-sm sm:text-base focus:outline-none">
                            <span>Apakah setiap produk dilengkapi garansi resmi?</span>
                            <i id="faq-icon-4" class="fa-solid fa-chevron-down text-amber-400 transition-transform duration-300 shrink-0"></i>
                        </button>
                        <div id="faq-content-4" class="hidden px-5 sm:px-6 pb-6 text-slate-400 text-xs sm:text-sm leading-relaxed border-t border-slate-800/60 pt-4">
                            Semua produk sistem kendali dan meteran WHISNEER dilengkapi garansi resmi pabrik selama 1 tahun mencakup komponen elektrikal dan dukungan pemeliharaan operasional standar.
                        </div>
                    </div>

                    <!-- FAQ Item 5 -->
                    <div class="border border-slate-800 bg-slate-900/60 rounded-2xl overflow-hidden transition">
                        <button onclick="toggleFaq(5)" class="w-full p-5 sm:p-6 text-left flex justify-between items-center gap-4 font-bold text-white text-sm sm:text-base focus:outline-none">
                            <span>Dapatkah spesifikasi panel disesuaikan (custom) dengan mesin pabrik kami?</span>
                            <i id="faq-icon-5" class="fa-solid fa-chevron-down text-amber-400 transition-transform duration-300 shrink-0"></i>
                        </button>
                        <div id="faq-content-5" class="hidden px-5 sm:px-6 pb-6 text-slate-400 text-xs sm:text-sm leading-relaxed border-t border-slate-800/60 pt-4">
                            Sangat bisa. Layanan utama kami adalah perancangan kustom (*custom engineering*) yang disesuaikan secara presisi dengan kebutuhan voltase, jenis mesin berat, dan layout ruang kontrol di lokasi Anda.
                        </div>
                    </div>

                    <!-- FAQ Item 6 -->
                    <div class="border border-slate-800 bg-slate-900/60 rounded-2xl overflow-hidden transition">
                        <button onclick="toggleFaq(6)" class="w-full p-5 sm:p-6 text-left flex justify-between items-center gap-4 font-bold text-white text-sm sm:text-base focus:outline-none">
                            <span>Apakah tersedia layanan pemeliharaan (maintenance) berkala?</span>
                            <i id="faq-icon-6" class="fa-solid fa-chevron-down text-amber-400 transition-transform duration-300 shrink-0"></i>
                        </button>
                        <div id="faq-content-6" class="hidden px-5 sm:px-6 pb-6 text-slate-400 text-xs sm:text-sm leading-relaxed border-t border-slate-800/60 pt-4">
                            Ya, kami menyediakan kontrak layanan pemeliharaan berkala serta dukungan teknis darurat 24/7 guna memastikan performa sistem tetap optimal dan meminimalisir risiko *downtime* produksi.
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- 7. Footer / Kontak Lengkap -->
    <footer id="kontak" class="bg-slate-900 border-t border-slate-800 py-16 px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 mb-12">
            <div>
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-amber-500 flex items-center justify-center font-black text-slate-950 text-base">
                        W
                    </div>
                    <span class="text-lg font-extrabold tracking-wider text-white">WHISNEER</span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Solusi handal dan terpercaya untuk sistem kontrol industri dan pertambangan berstandar tinggi.
                </p>
            </div>

            <div>
                <h4 class="text-white font-bold text-base mb-4 tracking-wide">Hubungi Kami</h4>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li class="flex items-start space-x-3">
                        <i class="fa-solid fa-location-dot text-amber-400 mt-1"></i>
                        <span>Jl. Industri Raya No. 45, Kawasan Komersial & Pertambangan, Yogyakarta</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fa-solid fa-phone text-amber-400"></i>
                        <span>+62 821-3456-7890</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fa-solid fa-envelope text-amber-400"></i>
                        <span>support@whisneer-systems.com</span>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold text-base mb-4 tracking-wide">Jam Operasional</h4>
                <p class="text-slate-400 text-sm leading-relaxed mb-2">
                    Senin - Jumat: 08:00 - 17:00 WIB
                </p>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Sabtu - Minggu: Tutup (Layanan Darurat Proyek Tersedia)
                </p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto pt-8 border-t border-slate-800/80 flex flex-col md:flex-row justify-between items-center gap-4 text-center text-slate-500 text-xs">
            <div>
                &copy; 2026 WHISNEER Systems. Hak Cipta Dilindungi.
            </div>

            <div class="flex items-center space-x-5 text-slate-400 text-sm">
                <a href="https://linkedin.com" target="_blank" class="hover:text-amber-400 transition flex items-center gap-1.5" title="LinkedIn Korporat">
                    <i class="fa-brands fa-linkedin-in"></i> <span class="text-xs">LinkedIn</span>
                </a>
                <a href="https://x.com" target="_blank" class="hover:text-amber-400 transition flex items-center gap-1.5" title="X / Twitter">
                    <i class="fa-brands fa-x-twitter"></i> <span class="text-xs">X (Twitter)</span>
                </a>
                <a href="mailto:support@whisneer-systems.com" class="hover:text-amber-400 transition flex items-center gap-1.5" title="Email Korporat">
                    <i class="fa-solid fa-envelope"></i> <span class="text-xs">Inquiry</span>
                </a>
            </div>

            <div class="space-x-4">
                <a href="{{ route('legal.privacy') }}" class="hover:text-slate-300 transition">Kebijakan Privasi</a>
                <a href="{{ route('legal.terms') }}" class="hover:text-slate-300 transition">Syarat & Ketentuan</a>
                <a href="{{ route('admin.messages') }}" class="text-amber-500 hover:text-amber-400 font-bold transition ml-2">
                    <i class="fa-solid fa-lock mr-1 text-[10px]"></i> Admin Panel
                </a>
            </div>
        </div>
    </footer>

    <!-- Pustaka Animasi AOS JS & Skrip Interaktif -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
        });

        // Fungsi Toggle FAQ Eksklusif (Otomatis menutup item lain saat satu dibuka)
        function toggleFaq(id) {
            const totalFaq = 6; // Total jumlah item FAQ saat ini

            for (let i = 1; i <= totalFaq; i++) {
                const content = document.getElementById(`faq-content-${i}`);
                const icon = document.getElementById(`faq-icon-${i}`);
                
                if (i === id) {
                    // Jika ini yang diklik, ubah statusnya (buka/tutup)
                    if (content.classList.contains('hidden')) {
                        content.classList.remove('hidden');
                        icon.classList.add('rotate-180');
                    } else {
                        content.classList.add('hidden');
                        icon.classList.remove('rotate-180');
                    }
                } else {
                    // Jika ini bukan yang diklik, pastikan tertutup otomatis
                    content.classList.add('hidden');
                    icon.classList.remove('rotate-180');
                }
            }
        }

        // Fungsi untuk Interactive Spec Inspector (Komponen Produk Utama)
        function inspectComponent(type) {
            const titleEl = document.getElementById('inspector-title');
            const descEl = document.getElementById('inspector-desc');
            const iconEl = document.getElementById('inspector-icon');
            const boxEl = document.getElementById('inspector-box');

            boxEl.classList.add('border-amber-400', 'bg-slate-900');
            setTimeout(() => {
                boxEl.classList.remove('border-amber-400', 'bg-slate-900');
            }, 300);

            if (type === 'breaker') {
                iconEl.className = "fa-solid fa-bolt text-amber-400";
                titleEl.textContent = "Komponen 1: Industrial Main Circuit Breaker";
                descEl.textContent = "Dilengkapi sistem proteksi otomatis terhadap lonjakan arus ekstrem, korsleting, dan pemutusan daya darurat secara instan untuk mengamankan seluruh unit mesin pabrik.";
            } else if (type === 'plc') {
                iconEl.className = "fa-solid fa-microchip text-amber-400";
                titleEl.textContent = "Komponen 2: High-Performance PLC Controller";
                descEl.textContent = "Otak pemrosesan pusat berbasis mikrokontroler industri berat yang memonitor sensor suhu, getaran, dan aliran data real-time tanpa jeda.";
            } else if (type === 'meter') {
                iconEl.className = "fa-solid fa-gauge-high text-amber-400";
                titleEl.textContent = "Komponen 3: Smart Digital Meter & Power Display";
                descEl.textContent = "Layar pemantau parameter kelistrikan digital dengan tingkat akurasi tinggi (99.9%) untuk pencatatan tegangan, ampere, dan efisiensi energi harian.";
            }
        }
    </script>
</body>
</html>