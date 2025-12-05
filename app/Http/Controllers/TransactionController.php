<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Expenditure;
use Carbon\Carbon;
 

class TransactionController extends Controller
{
    // 1. Tampilkan Halaman Kasir
    public function index()
    {
        $products = Product::all();
        $cart = session()->get('cart', []); // Ambil data keranjang dari session
        
        // Hitung total belanja
        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        return view('kasir.transaksi', compact('products', 'cart', 'total'));
    }

    // 2. Tambah Barang ke Keranjang
// Jangan lupa import Request di paling atas: use Illuminate\Http\Request;
public function addToCart(Request $request, $id)
{
    $product = Product::find($id);
    $cart = session()->get('cart', []);
    
    // Ambil jumlah dari input desain kamu (default 1 kalo gak diisi)
    $qty = $request->query('qty', 1); 

    // Cek stok
    if($product->stok < $qty) {
        return redirect()->back()->with('error', 'Stok tidak cukup!');
    }

    if(isset($cart[$id])) {
        $cart[$id]['quantity'] += $qty;
    } else {
        $cart[$id] = [
            "name" => $product->nama_barang,
            "quantity" => $qty,
            "price" => $product->harga_jual,
            "photo" => $product->photo
        ];
    }

    session()->put('cart', $cart);
    return redirect()->back(); // Gak usah pakai flash message biar cepet transaksinya kayak di desain
}

    // 3. Hapus Barang dari Keranjang
    public function removeCart($id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Barang dihapus!');
    }

    // 4. Reset Keranjang (Batal)
    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->back();
    }

    // 5. PROSES BAYAR (Checkout)
    public function checkout(Request $request)
    {
        $cart = session()->get('cart');
        if(!$cart) {
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        // Validasi uang bayar
        $total_belanja = $request->total_semua;
        $uang_bayar = $request->bayar;

        if($uang_bayar < $total_belanja) {
            return redirect()->back()->with('error', 'Uang pembayaran kurang!');
        }

        // Mulai Transaksi Database
        DB::transaction(function() use ($cart, $total_belanja, $uang_bayar) {
            // A. Simpan Header Transaksi
            $trx = Transaction::create([
                'no_transaksi' => 'TRX-' . time(),
                'user_id' => auth()->id(),
                'total_bayar' => $total_belanja,
                'bayar' => $uang_bayar,
                'kembalian' => $uang_bayar - $total_belanja,
                'tanggal' => now(),
            ]);

            // B. Simpan Detail & Kurangi Stok
            foreach($cart as $id => $details) {
                TransactionDetail::create([
                    'transaction_id' => $trx->id,
                    'product_id' => $id,
                    'jumlah_beli' => $details['quantity'],
                    'harga_saat_beli' => $details['price'],
                    'subtotal' => $details['price'] * $details['quantity']
                ]);

                // Kurangi Stok di Database
                Product::where('id', $id)->decrement('stok', $details['quantity']);
            }
        });

        // Hapus session keranjang setelah berhasil
        session()->forget('cart');

        return redirect()->back()->with('success', 'Transaksi Berhasil Disimpan!');
    }

    // --- FITUR BARU: LAPORAN PENJUALAN ---
    public function salesReport(Request $request)
    {
        // 1. Filter Tanggal (Default hari ini)
        $startDate = $request->input('start_date', date('Y-m-d'));
        $endDate = $request->input('end_date', date('Y-m-d'));

        // 2. Query Transaksi Berdasarkan Tanggal
        $transactions = Transaction::whereBetween('tanggal', [$startDate, $endDate])
                        ->with('details.product') // Load detail barang biar bisa hitung laba
                        ->latest()
                        ->paginate(10);

        // 3. Hitung Ringkasan (Card Atas)
        // Ambil semua data (tanpa pagination) untuk hitung total
        $allTrx = Transaction::whereBetween('tanggal', [$startDate, $endDate])->get();
        
        $totalTransaksi = $allTrx->count();
        $totalPendapatan = $allTrx->sum('total_bayar');
        
        // Hitung Laba (Pendapatan - Modal)
        // *Catatan: Idealnya modal disimpan di history transaksi, ini hitungan sederhana dari master produk
        $totalModal = 0;
        foreach($allTrx as $trx) {
            foreach($trx->details as $detail) {
                // Modal = Harga Beli * Jumlah
                $totalModal += ($detail->product->harga_beli * $detail->jumlah_beli);
            }
        }
        $totalLaba = $totalPendapatan - $totalModal;

        return view('admin.reports.sales', compact(
            'transactions', 'startDate', 'endDate', 
            'totalTransaksi', 'totalPendapatan', 'totalLaba'
        ));
    }

    // --- FITUR BARU: PERFORMA KATEGORI (BEST SELLER) ---
    public function categoryPerformance(Request $request)
    {
        // 1. Ambil Filter dari Input
        $periode = $request->input('periode', 'Bulan ini');
        $kategori = $request->input('kategori', 'Semua');

        // 2. Query Dasar: Gabungkan tabel Detail Transaksi, Transaksi, dan Produk
        $query = TransactionDetail::query()
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->select(
                'products.nama_barang',
                'products.kategori',
                DB::raw('SUM(transaction_details.jumlah_beli) as total_terjual'),
                DB::raw('SUM(transaction_details.subtotal) as total_pendapatan')
            )
            ->groupBy('transaction_details.product_id', 'products.nama_barang', 'products.kategori')
            ->orderByDesc('total_terjual'); // Urutkan dari yang paling laku

        // 3. Terapkan Filter Periode
        if ($periode == 'Bulan ini') {
            $query->whereMonth('transactions.tanggal', date('m'))
                  ->whereYear('transactions.tanggal', date('Y'));
        } elseif ($periode == 'Hari ini') {
            $query->whereDate('transactions.tanggal', date('Y-m-d'));
        }
        // Kalau 'Semua', tidak perlu filter tanggal

        // 4. Terapkan Filter Kategori
        if ($kategori != 'Semua') {
            $query->where('products.kategori', $kategori);
        }

        // 5. Ambil Top 5 Data
        $bestSellers = $query->take(5)->get();

        return view('admin.reports.performance', compact('bestSellers', 'periode', 'kategori'));
    }

    // --- FITUR BARU: DASHBOARD OWNER ---
    public function ownerDashboard(Request $request)
    {
        // 1. Ambil Tanggal Filter (Default Hari Ini)
        $date = $request->input('date', date('Y-m-d'));

        // 2. Card Statistik (Berdasarkan Tanggal yang Dipilih)
        $transaksiHariIni = Transaction::whereDate('tanggal', $date)->count();
        $penjualanHariIni = Transaction::whereDate('tanggal', $date)->sum('total_bayar');
        $totalProduk = Product::count();

        // 3. Tabel Laporan Penjualan (Berdasarkan Tanggal)
        $laporan = Transaction::whereDate('tanggal', $date)
                    ->with('details.product')
                    ->latest()
                    ->paginate(5); // Pagination 5 baris sesuai gambar

        // 4. Grafik Mingguan (7 Hari Terakhir dari tanggal terpilih)
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::parse($date)->subDays($i);
            $chartLabels[] = $d->format('d M'); 
            $omset = Transaction::whereDate('tanggal', $d->format('Y-m-d'))->sum('total_bayar');
            $chartData[] = $omset;
        }

        return view('pemilik.dashboard', compact(
            'date', 'transaksiHariIni', 'penjualanHariIni', 'totalProduk',
            'laporan', 'chartLabels', 'chartData'
        ));
    }

    // --- FITUR OWNER: LAPORAN KEUANGAN (FIXED FINAL) ---
    public function ownerReport(Request $request)
    {
        // 1. Ambil Tanggal dari Filter (Default: Hari ini sampai Hari ini)
        $startDate = $request->input('start_date', Carbon::today()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());

        // 2. Hitung Total Omzet (Pemasukan)
        // PERBAIKAN: Menggunakan nama kolom 'tanggal' dan 'total_bayar' sesuai database kamu
        $totalOmzet = Transaction::whereDate('tanggal', '>=', $startDate)
                        ->whereDate('tanggal', '<=', $endDate)
                        ->sum('total_bayar');

        // 3. Hitung Total Pengeluaran (Restock, dll)
        // Pastikan tabel expenditures kolomnya 'expense_date' dan 'amount'
        // Jika tabel expenditures belum ada, jalankan 'php artisan migrate'
        $totalPengeluaran = 0;
        if(class_exists(Expenditure::class)) {
             $totalPengeluaran = Expenditure::whereDate('expense_date', '>=', $startDate)
                            ->whereDate('expense_date', '<=', $endDate)
                            ->sum('amount');
        }

        // 4. Hitung Laba Bersih (Cash Flow: Masuk - Keluar)
        $totalLabaBersih = $totalOmzet - $totalPengeluaran;

        // 5. Ambil Data Transaksi untuk Tabel Rincian
        $transactions = Transaction::whereDate('tanggal', '>=', $startDate)
                        ->whereDate('tanggal', '<=', $endDate)
                        ->with('details.product')
                        ->latest()
                        ->paginate(10);

        return view('pemilik.laporan', compact(
            'transactions',
            'startDate', 
            'endDate', 
            'totalOmzet', 
            'totalPengeluaran', 
            'totalLabaBersih'
        ));
    }
}