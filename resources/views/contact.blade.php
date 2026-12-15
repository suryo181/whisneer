<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minta Penawaran Proyek - WHISNEER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased selection:bg-amber-500 selection:text-slate-950 min-h-screen flex items-center justify-center py-12 px-6">

    <!-- Kotak Utama Form Penawaran -->
    <div class="w-full max-w-2xl bg-slate-900 border border-slate-800 rounded-3xl p-8 sm:p-12 shadow-2xl relative">
        
        <!-- Logo & Header Singkat -->
        <div class="text-center mb-8">
            <a href="{{ url('/') }}" class="inline-flex w-12 h-12 rounded-xl bg-amber-500 items-center justify-center font-black text-slate-950 text-2xl shadow-lg shadow-amber-500/20 mb-4">
                W
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white mb-2">Minta Penawaran Proyek</h1>
            <p class="text-slate-400 text-sm">Isi formulir di bawah ini untuk mendiskusikan spesifikasi sistem kontrol atau pengadaan panel industri Anda.</p>
        </div>

        <!-- Notifikasi Sukses -->
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm text-center font-medium">
                <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Form Input -->
        <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500 transition" placeholder="Masukkan nama Anda">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Nama Perusahaan</label>
                    <input type="text" name="company" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500 transition" placeholder="PT Tambang Sejahtera">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Alamat Email Bisnis</label>
                <input type="email" name="email" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500 transition" placeholder="email@perusahaan.com">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Detail Kebutuhan / Spesifikasi Proyek</label>
                <textarea name="message" rows="4" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500 transition" placeholder="Jelaskan kebutuhan control panel atau meter system Anda..."></textarea>
            </div>

            <div class="pt-2 space-y-3">
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold px-8 py-3.5 rounded-xl transition shadow-lg shadow-amber-500/20 text-sm">
                    Kirim Permintaan Penawaran <i class="fa-solid fa-paper-plane ml-2 text-xs"></i>
                </button>
                
                <a href="{{ url('/') }}" class="block w-full text-center bg-slate-950 hover:bg-slate-800 text-slate-300 border border-slate-800 font-medium px-8 py-3 rounded-xl transition text-sm">
                    <i class="fa-solid fa-arrow-left mr-2 text-xs"></i> Kembali ke Beranda
                </a>
            </div>
        </form>

    </div>

</body>
</html>