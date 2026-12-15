<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesan Masuk - Admin WHISNEER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen py-10 px-6">

    <div class="max-w-7xl mx-auto">
        
        <!-- Header Dashboard -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-8 pb-6 border-b border-slate-800 gap-4">
            <div>
                <span class="text-amber-400 text-xs font-bold uppercase tracking-widest mb-1 block">Panel Admin WHISNEER</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Daftar Permintaan Penawaran Masuk</h1>
            </div>
            
            <!-- Tombol Navigasi Admin -->
            <div class="flex items-center space-x-3">
                <a href="{{ url('/') }}" class="bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-300 px-4 py-2.5 rounded-xl text-xs font-semibold transition">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Website
                </a>
                <a href="{{ route('admin.logout') }}" class="bg-rose-500/10 border border-rose-500/30 hover:bg-rose-500 hover:text-white text-rose-400 px-4 py-2.5 rounded-xl text-xs font-semibold transition">
                    <i class="fa-solid fa-right-from-bracket mr-1"></i> Keluar
                </a>
            </div>
        </div>

        <!-- Notifikasi Sukses (Auto-hide setelah 3 detik) -->
        @if(session('success'))
            <div id="alert-box" class="mb-6 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-xl text-sm flex items-center gap-3 transition-opacity duration-500">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>

            <script>
                setTimeout(function() {
                    const alertBox = document.getElementById('alert-box');
                    if (alertBox) {
                        alertBox.style.opacity = '0'; // Efek pudar perlan-pelan
                        setTimeout(() => alertBox.remove(), 500); // Hapus elemen dari DOM setelah 0.5 detik
                    }
                }, 3000); // 3000 milidetik = 3 detik
            </script>
        @endif

        <!-- Tabel Pesan -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/60 border-b border-slate-800 text-slate-400 text-xs uppercase tracking-wider">
                            <th class="py-4 px-6">Waktu</th>
                            <th class="py-4 px-6">Pengirim & Perusahaan</th>
                            <th class="py-4 px-6">Email Bisnis</th>
                            <th class="py-4 px-6">Detail Kebutuhan Proyek</th>
                            <th class="py-4 px-6 text-center">Status CRM</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-sm">
                        @forelse($messages as $msg)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="py-4 px-6 text-slate-400 whitespace-nowrap text-xs">
                                    {{ $msg->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <strong class="text-white block">{{ $msg->name }}</strong>
                                    <span class="text-xs text-amber-400 font-semibold">{{ $msg->company }}</span>
                                </td>
                                <td class="py-4 px-6 text-slate-300 whitespace-nowrap">
                                    <a href="mailto:{{ $msg->email }}" class="hover:underline text-amber-300">{{ $msg->email }}</a>
                                </td>
                                <td class="py-4 px-6 text-slate-300 max-w-xs leading-relaxed text-xs">
                                    {{ $msg->message }}
                                </td>
                                <td class="py-4 px-6 text-center whitespace-nowrap">
                                    <form action="{{ route('admin.messages.status', $msg->id) }}" method="POST">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" class="text-xs font-semibold px-3 py-1.5 rounded-lg border focus:outline-none transition 
                                            @if($msg->status == 'Belum Dihubungi') bg-rose-500/10 border-rose-500/30 text-rose-400 
                                            @elseif($msg->status == 'Sedang Ditinjau') bg-amber-500/10 border-amber-500/30 text-amber-400 
                                            @else bg-emerald-500/10 border-emerald-500/30 text-emerald-400 @endif">
                                            <option value="Belum Dihubungi" {{ $msg->status == 'Belum Dihubungi' ? 'selected' : '' }}>Belum Dihubungi</option>
                                            <option value="Sedang Ditinjau" {{ $msg->status == 'Sedang Ditinjau' ? 'selected' : '' }}>Sedang Ditinjau</option>
                                            <option value="Selesai" {{ $msg->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-500 text-sm">
                                    <i class="fa-regular fa-folder-open text-3xl mb-2 block"></i>
                                    Belum ada permintaan penawaran yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html> 