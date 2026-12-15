<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog & Portofolio Produk - WHISNEER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased selection:bg-amber-500 selection:text-slate-950 flex flex-col min-h-screen">

    <!-- Header / Navbar Minimalis -->
    <header class="bg-slate-900/90 backdrop-blur-md border-b border-slate-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            
            <!-- Logo Brand -->
            <div class="flex items-center space-x-3">
                <a href="{{ url('/') }}" class="w-10 h-10 rounded-lg bg-amber-500 flex items-center justify-center font-black text-slate-950 text-xl shadow-lg shadow-amber-500/20">
                    W
                </a>
                <div>
                    <a href="{{ url('/') }}" class="text-xl font-extrabold tracking-wider block leading-none text-white">WHISNEER</a>
                    <span class="text-[10px] font-bold text-amber-400 tracking-widest uppercase">Industrial Control Systems</span>
                </div>
            </div>

            <!-- Navigasi Kanan -->
            <div class="flex items-center space-x-4">
                <a href="{{ route('contact.show') }}" class="hidden sm:inline-block bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-5 py-2.5 rounded-lg text-sm transition shadow-md shadow-amber-500/20">
                    Minta Penawaran
                </a>
                <a href="{{ url('/') }}" class="inline-flex items-center text-xs font-semibold text-slate-300 hover:text-white bg-slate-900 border border-slate-800 px-4 py-2.5 rounded-xl transition shadow">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Beranda
                </a>
            </div>

        </div>
    </header>

    <!-- Konten Utama Katalog -->
    <main class="flex-grow py-16 px-6 max-w-7xl mx-auto w-full">
        
        <!-- Header Judul -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-amber-400 text-xs font-bold uppercase tracking-widest mb-2 block">Portofolio & Spesifikasi Sistem</span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white mb-4">Katalog Produk & Solusi Industri</h1>
            <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                Jelajahi lini produk unggulan dan sistem kendali berstandar tinggi yang telah teruji andal di berbagai sektor pertambangan dan manufaktur berat.
            </p>
        </div>

        <!-- Form Pencarian & Filter Kategori -->
        <div class="mb-12">
            <form action="{{ route('catalog.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-center justify-between bg-slate-900 border border-slate-800 p-4 rounded-2xl shadow-xl">
                
                <!-- Input Search -->
                <div class="relative w-full md:w-96">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama panel atau sistem..." class="w-full bg-slate-950 border border-slate-800 rounded-xl pl-11 pr-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500 transition">
                </div>

                <!-- Filter Kategori & Tombol Aksi -->
                <div class="flex items-center gap-3 w-full md:w-auto">
                    <select name="category" class="bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-slate-300 text-sm focus:outline-none focus:border-amber-500 transition w-full md:w-auto">
                        <option value="">Semua Kategori</option>
                        <option value="Mining Site Operations" {{ request('category') == 'Mining Site Operations' ? 'selected' : '' }}>Mining Site Operations</option>
                        <option value="Electrical Substations" {{ request('category') == 'Electrical Substations' ? 'selected' : '' }}>Electrical Substations</option>
                        <option value="Heavy Manufacturing Plants" {{ request('category') == 'Heavy Manufacturing Plants' ? 'selected' : '' }}>Heavy Manufacturing Plants</option>
                    </select>

                    <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-6 py-3 rounded-xl transition text-sm whitespace-nowrap shadow-md shadow-amber-500/20">
                        Filter
                    </button>

                    @if(request('search') || request('category'))
                        <a href="{{ route('catalog.index') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-4 py-3 rounded-xl transition text-sm text-center" title="Reset Filter">
                            <i class="fa-solid fa-rotate-right"></i>
                        </a>
                    @endif
                </div>

            </form>
        </div>

        <!-- Grid Produk / Portofolio -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($products as $product)
                <div class="bg-slate-900 border border-slate-800 hover:border-amber-500/40 rounded-3xl overflow-hidden shadow-2xl transition flex flex-col group">
                    
                    <!-- Gambar Unit / Ilustrasi -->
                    <div class="h-52 overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent z-10"></div>
                        <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-4 left-4 z-20 bg-slate-950/80 backdrop-blur-md border border-slate-700/80 text-amber-400 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                            {{ $product['category'] }}
                        </span>
                    </div>

                    <!-- Informasi Produk -->
                    <div class="p-6 sm:p-8 flex-grow flex flex-col justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-white mb-3">{{ $product['title'] }}</h3>
                            <p class="text-slate-400 text-sm leading-relaxed mb-6">
                                {{ $product['desc'] }}
                            </p>
                        </div>

                        <div class="border-t border-slate-800/80 pt-4 mt-auto">
                            <div class="text-xs text-slate-300 font-medium mb-4">
                                <strong class="text-amber-400 block mb-1">Spesifikasi Utama:</strong>
                                <span class="text-slate-400">{{ $product['specs'] }}</span>
                            </div>

                            <a href="{{ route('contact.show') }}" class="block text-center w-full bg-slate-950 hover:bg-amber-500 hover:text-slate-950 text-amber-400 border border-slate-800 font-bold py-2.5 rounded-xl transition text-xs">
                                Ajukan Kustomisasi Proyek <i class="fa-solid fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-3 py-16 text-center bg-slate-900/50 border border-slate-800 rounded-3xl">
                    <i class="fa-solid fa-box-open text-4xl text-slate-600 mb-3 block"></i>
                    <p class="text-slate-400 text-base font-semibold">Tidak ada produk atau sistem yang sesuai dengan pencarian Anda.</p>
                    <a href="{{ route('catalog.index') }}" class="inline-block mt-4 text-xs font-bold text-amber-400 hover:underline">Reset Pencarian</a>
                </div>
            @endforelse
        </div>

    </main>

</body>
</html>