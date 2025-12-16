<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produks = Product::all();
        return view('produk.index', compact('produks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. **Validasi Data** (Sangat Penting!)
        $validated = $request->validate([
            'nama_product' => 'required|max:150',
            'harga' => 'required|integer|min:1000',
            'deskripsi_product' => 'required',
            'kategori_id' => 'required|exists:kategoris,id', // Pastikan ID kategori ada di tabel 'kategoris'
        ]);


        // 2. **Menyimpan Data ke Database**
        Product::create($validated);

        // 3. **Redirect**
        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $produks = Product::find($id);
        if ($produks) {
            $produks->delete();
        }
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
        // return redirect()->back();

    }
}
