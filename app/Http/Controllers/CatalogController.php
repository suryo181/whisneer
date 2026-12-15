<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        // Data tiruan (dummy) produk & portofolio industrial WHISNEER
        $products = [
            [
                'title' => 'WHISNEER Heavy-Duty Main Panel',
                'category' => 'Mining Site Operations',
                'desc' => 'Panel kontrol pusat berstandar tinggi yang dirancang khusus untuk otomatisasi mesin berat dan sistem distribusi daya area tambang dengan durabilitas maksimum terhadap debu dan getaran.',
                'specs' => 'IP65, PLC Integrated, 380V - 415V, Dual Power Backup',
                'image' => 'https://images.unsplash.com/photo-1563770660941-20978e870e26?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'title' => 'Smart Substation Meter Hub',
                'category' => 'Electrical Substations',
                'desc' => 'Unit pemantau meteran digital dan proteksi lonjakan arus listrik real-time untuk memastikan distribusi daya gardu induk yang stabil, akurat, dan aman dari gangguan.',
                'specs' => 'Class 0.2S Accuracy, Modbus/TCP, IoT Monitoring Ready',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'title' => 'Manufacturing Automation Rack',
                'category' => 'Heavy Manufacturing Plants',
                'desc' => 'Sistem kendali terpusat untuk lini produksi pabrik skala besar. Menjamin kelancaran operasional non-stop 24/7 dengan sistem fail-safe otomatis.',
                'specs' => 'Redundant Controller, Touchscreen HMI 15-inch, Heavy-gauge Steel',
                'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80'
            ],
        ];

        // Ambil input pencarian & kategori dari URL
        $search = $request->input('search');
        $category = $request->input('category');

        // Filter data array berdasarkan pencarian (title/desc)
        if ($search) {
            $products = array_filter($products, function ($item) use ($search) {
                return stripos($item['title'], $search) !== false || stripos($item['desc'], $search) !== false;
            });
        }

        // Filter data array berdasarkan kategori
        if ($category) {
            $products = array_filter($products, function ($item) use ($category) {
                return $item['category'] === $category;
            });
        }

        return view('catalog', compact('products', 'search', 'category'));
    }

    // Menampilkan Halaman Kebijakan Privasi
    public function privacyPolicy()
    {
        return view('legal.privacy');
    }

    // Menampilkan Halaman Syarat & Ketentuan
    public function terms()
    {
        return view('legal.terms');
    }
}