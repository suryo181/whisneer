<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use App\Mail\NewInquiryNotification;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Menampilkan halaman khusus form penawaran
    public function show()
    {
        return view('contact');
    }

    // Menyimpan data form ke database & kirim email notifikasi ke admin
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Simpan data ke database
        $inquiry = ContactMessage::create($validated);

        // Kirim email notifikasi otomatis ke admin
        try {
            Mail::to('admin@whisneer-systems.com')->send(new NewInquiryNotification($inquiry));
        } catch (\Exception $e) {
            // Abaikan jika mail server lokal belum aktif/offline saat testing
        }

        return back()->with('success', 'Terima kasih! Permintaan penawaran dan pesan Anda telah dikirim ke tim engineering WHISNEER.');
    }

    // 1. Tampilkan halaman form PIN/Password Admin
    public function showAdminLogin()
    {
        // Kalau sudah pernah login (session aktif), langsung lempar ke dashboard pesan
        if (session('admin_logged_in')) {
            return redirect()->route('admin.messages');
        }
        return view('admin.login');
    }

    // 2. Cek password yang diketik admin
    public function processAdminLogin(Request $request)
    {
        $request->validate(['password' => 'required']);

        // Ganti 'rahasia123' dengan password/PIN yang kamu inginkan
        if ($request->password === 'rahasia123') {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.messages');
        }

        return back()->with('error', 'PIN atau Password admin salah!');
    }

    // 3. Menampilkan daftar pesan (dengan penjagaan session)
    public function index()
    {
        // Cek apakah sudah login, kalau belum tendang ke halaman login
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $messages = ContactMessage::latest()->get();
        return view('admin.messages', compact('messages'));
    }

    // 5. Mengubah status penanganan pesan klien
public function updateStatus(Request $request, $id)
{
    // Cek keamanan session admin
    if (!session('admin_logged_in')) {
        return redirect()->route('admin.login');
    }

    $request->validate([
        'status' => 'required|string|in:Belum Dihubungi,Sedang Ditinjau,Selesai'
    ]);

    $message = ContactMessage::findOrFail($id);
    $message->status = $request->status;
    $message->save();

    return back()->with('success', 'Status penanganan pesan berhasil diperbarui.');
}

    // 4. Tombol Logout Admin
    public function adminLogout()
    {
        session()->forget('admin_logged_in');
        return redirect()->route('admin.login');
    }
}