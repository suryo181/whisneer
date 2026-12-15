<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - WHISNEER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex items-center justify-center px-6">

    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">
        
        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-xl bg-amber-500 inline-flex items-center justify-center font-black text-slate-950 text-xl shadow-lg shadow-amber-500/20 mb-3">
                W
            </div>
            <h1 class="text-xl font-bold text-white">Otorisasi Admin WHISNEER</h1>
            <p class="text-slate-400 text-xs mt-1">Masukkan PIN atau password untuk mengakses data pesan masuk.</p>
        </div>

        @if(session('error'))
            <div class="mb-4 p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs text-center font-medium">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">PIN Admin</label>
                <input type="password" name="password" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-amber-500 transition" placeholder="Masukkan password...">
            </div>

            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold py-3 rounded-xl transition text-sm shadow-lg shadow-amber-500/20">
                Masuk ke Dashboard <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ url('/') }}" class="text-xs text-slate-500 hover:text-slate-300 transition">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Website Utama
            </a>
        </div>

    </div>

</body>
</html>