<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'produk' => Produk::with('kategori')->orderBy('id', 'desc')->get(),
            'kategori' => Kategori::all(),
            'content' => 'admin.produk.index',
        ];
        return view('admin.layouts.wrapper', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'kategori' => Kategori::all(),
            'content' => 'admin.produk.create',
        ];
        return view('admin.layouts.wrapper', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama' => 'required',
            'slug' => 'required|unique:produk,slug',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
        ]);

        Produk::create($data);

        return redirect('/admin/produk')->with('success', 'Data Produk Telah Ditambahkan!!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = [
            'produk' => Produk::find($id),
            'kategori' => Kategori::all(),
            'content' => 'admin.produk.create',
        ];
        return view('admin.layouts.wrapper', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = Produk::find($id);

        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama' => 'required',
            'slug' => 'required|unique:produk,slug,' . $produk->id,
            'harga' => 'required|integer',
            'stok' => 'required|integer',
        ]);

        $produk->update($data);

        return redirect('/admin/produk')->with('success', 'Data Produk Telah Diupdate!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Produk::find($id);
        $produk->delete();

        return redirect('/admin/produk')->with('success', 'Data Produk Telah Dihapus!!');
    }
}
