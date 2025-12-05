<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Expenditure; // Pastikan ini ada biar ga error "Undefined type"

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

    // --- FITUR BARU: HALAMAN LIST PRODUK ---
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
    
    // UPDATE: Fungsi Store yang sudah digabung dengan Pencatatan Pengeluaran
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'nama_barang' => 'required',
            'kategori'    => 'required',
            'harga_beli'  => 'required|integer', // Pakai integer/numeric biar aman
            'harga_jual'  => 'required|integer',
            'stok'        => 'required|integer',
        ]);

        // 2. Simpan Produk Baru
        $product = Product::create([
            'nama_barang' => $request->nama_barang,
            'kategori'    => $request->kategori,
            'harga_beli'  => $request->harga_beli,
            'harga_jual'  => $request->harga_jual,
            'stok'        => $request->stok,
        ]);

        // --- BAGIAN BARU: CATAT SEBAGAI PENGELUARAN (MODAL AWAL) ---
        // Hitung total modal: Harga Beli x Stok Awal
        $totalModal = $request->harga_beli * $request->stok;

        if(class_exists(\App\Models\Expenditure::class)) {
            \App\Models\Expenditure::create([
                'description'  => 'Modal Awal Produk Baru: ' . $product->nama_barang,
                'amount'       => $totalModal, // Ini otomatis masuk ke Laporan Pengeluaran
                'expense_date' => now(),
            ]);
        }
        // ------------------------------------------------------------

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan!');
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

    // --- FITUR QUICK RESTOCK (TAMBAH STOK CEPAT + CATAT PENGELUARAN) ---
    public function addStock(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty'        => 'required|integer|min:1',
            'total_beli' => 'required|integer|min:0',
        ]);

        // 2. Cari Produk & Update Stok
        $product = Product::find($request->product_id);
        
        // Pakai 'stok' bukan 'stock'
        $product->stok += $request->qty; 
        $product->save();

        // 3. Catat Pengeluaran
        if(class_exists(\App\Models\Expenditure::class)) {
            \App\Models\Expenditure::create([
                // Pakai 'nama_barang' bukan 'name'
                'description'  => 'Restock: ' . $product->nama_barang . ' (' . $request->qty . ' pcs)',
                'amount'       => $request->total_beli,
                'expense_date' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Stok berhasil ditambahkan & Pengeluaran tercatat!');
    }
}