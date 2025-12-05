<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProductController extends Controller
{
    // --- FITUR UTAMA: DASHBOARD ADMIN ---
    public function index(Request $request)
    {
        // 1. Ambil Tanggal dari Kalender (Default hari ini kalau tidak ada yang dipilih)
        $date = $request->input('date', date('Y-m-d'));
        
        // 2. Hitung Statistik Sesuai Tanggal Tersebut
        $transaksiHariIni = Transaction::whereDate('tanggal', $date)->count();
        $penjualanHariIni = Transaction::whereDate('tanggal', $date)->sum('total_bayar');
        $totalProduk = Product::count();
        $stokMenipis = Product::where('stok', '<', 10)->count(); 

        // 3. Data untuk Grafik (7 Hari Terakhir)
        $chartLabels = [];
        $chartData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::parse($date)->subDays($i);
            $chartLabels[] = $d->format('d M'); 
            
            // Hitung total penjualan per hari itu
            $omset = Transaction::whereDate('tanggal', $d->format('Y-m-d'))->sum('total_bayar');
            $chartData[] = $omset;
        }

        // 4. Data Produk (Untuk tabel dashboard jika perlu)
        $products = Product::all();

        return view('admin.dashboard', compact(
            'products', 
            'date', 
            'transaksiHariIni', 
            'penjualanHariIni', 
            'totalProduk', 
            'stokMenipis',
            'chartLabels',
            'chartData'
        ));
    }

    // --- FITUR BARU: HALAMAN LIST PRODUK (Dipindah ke dalam Class) ---
    public function products(Request $request)
    {
        // 1. Fitur Pencarian (Search)
        $query = Product::query();
        if ($request->has('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        // 2. Ambil data dengan Pagination (10 barang per halaman)
        $products = $query->latest()->paginate(10);

        return view('admin.products', compact('products'));
    }

    // --- FITUR TAMBAHAN: CRUD PRODUK (Simpan, Update, Hapus) ---
    
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_barang' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|numeric',
            'kategori' => 'required',
        ]);

        Product::create($request->all());

        return redirect()->back()->with('success', 'Barang berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        $product->update($request->all());

        return redirect()->back()->with('success', 'Data barang diperbarui!');
    }

    public function destroy($id)
    {
        Product::destroy($id);
        return redirect()->back()->with('success', 'Barang dihapus!');
    }

    // --- FITUR ADMIN: REQUEST RESTOCK (TIDAK LANGSUNG NAMBAH) ---
    public function requestRestock(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'jumlah' => 'required|numeric|min:1'
        ]);

        // Simpan ke tabel Restock (Pending)
        \App\Models\Restock::create([
            'product_id' => $request->product_id,
            'jumlah' => $request->jumlah,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Request stok dikirim ke Pemilik untuk konfirmasi.');
    }

    // --- FITUR OWNER: HALAMAN PRODUK (MIRIP ADMIN TAPI BISA EDIT) ---
    public function ownerProducts(Request $request)
    {
        // Ambil Data Produk
        $query = Product::query();
        if ($request->has('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }
        $products = $query->latest()->paginate(10);

        // Ambil Data Request Stok yang Masih PENDING (Notifikasi)
        $pendingRestocks = \App\Models\Restock::where('status', 'pending')->with('product')->get();

        return view('pemilik.products', compact('products', 'pendingRestocks'));
    }

    // --- FITUR OWNER: APPROVE STOK ---
    public function approveRestock($id)
    {
        $restock = \App\Models\Restock::find($id);
        
        // 1. Tambahkan Stok ke Produk Asli
        $product = Product::find($restock->product_id);
        $product->increment('stok', $restock->jumlah);

        // 2. Ubah Status Jadi Approved
        $restock->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'Stok berhasil ditambahkan!');
    }

    // --- FITUR OWNER: UPDATE PRODUK (FULL EDIT) ---
    public function ownerUpdate(Request $request, $id)
    {
        $product = Product::find($id);
        $product->update([
            'nama_barang' => $request->nama_barang,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            // Stok tidak diupdate disini biar aman, harus lewat restock
        ]);
        return redirect()->back()->with('success', 'Data produk berhasil diubah!');
    }
} 
// <-- Kurung kurawal penutup Class ada di SINI