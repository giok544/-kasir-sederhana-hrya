<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminTransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $query = Transaksi::with(['user', 'produk'])->orderBy('id', 'desc');

        // User biasa hanya melihat transaksi milik sendiri
        if ($user && $user->role === 'user') {
            $query->where('user_id', $user->id);
        }

        $data = [
            'transaksi' => $query->paginate(10),
            'produk' => Produk::paginate(10),
            'user' => User::all(),
            'content' => 'admin.transaksi.index',
        ];
        return view('admin.layouts.wrapper', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $data = [
            'produk' => Produk::all(),
            'users' => User::all(),
            'content' => 'admin.transaksi.create',
        ];
        return view('admin.layouts.wrapper', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_transaksi' => 'required|date',
            'harga' => 'required|integer',
            'total_harga' => 'required|integer',
        ]);

        $produk = Produk::find($data['produk_id']);

        // Kurangi stok produk
        if ($produk->stok < $data['jumlah']) {
            return back()->with('error', 'Stok produk tidak mencukupi!');
        }

        $produk->decrement('stok', $data['jumlah']);

        Transaksi::create([
            'user_id' => $user->id,
            'produk_id' => $data['produk_id'],
            'jumlah' => $data['jumlah'],
            'total_harga' => $data['total_harga'],
            'tanggal_transaksi' => $data['tanggal_transaksi'],
        ]);

        return redirect('/admin/transaksi')->with('success', 'Transaksi Telah Ditambahkan!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaksi = Transaksi::find($id);
        $transaksi->delete();

        return redirect('/admin/transaksi')->with('success', 'Data Transaksi Telah Dihapus!!');
    }

    /**
     * Cetak struk transaksi.
     */
    public function cetak(string $id)
    {
        $user = Auth::user();
        $transaksi = Transaksi::with(['user', 'produk'])->findOrFail($id);

        // User biasa hanya bisa cetak transaksi milik sendiri
        if ($user->role === 'user' && $transaksi->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mencetak struk transaksi ini.');
        }

        return view('admin.transaksi.cetak', compact('transaksi'));
    }

    /**
     * Cetak semua struk transaksi.
     */
    public function cetakAll()
    {
        $user = Auth::user();
        $query = Transaksi::with(['user', 'produk'])->orderBy('id', 'desc');

        if ($user->role === 'user') {
            $query->where('user_id', $user->id);
        }

        $transaksi = $query->get();

        return view('admin.transaksi.cetak-all', compact('transaksi'));
    }
}
