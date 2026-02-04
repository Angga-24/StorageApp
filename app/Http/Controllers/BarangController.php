<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::latest()->get();

        return view('barang.index', [
            'menu' => 'barang',
            'barangs' => $barangs
        ]);
    }

    public function create()
    {
        return view('barang.create', [
            'menu' => 'barang'
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_barang' => 'required|unique:barangs',
            'nama_barang' => 'required',
            'stok' => 'required|integer|min:0',
            'merek' => 'nullable',
            'kondisi' => 'required',
            'tgl' => 'nullable|date',
            'deskripsi' => 'nullable',
        ]);

        Barang::create($data);

        return redirect()->route('barang.index');
    }

    public function show($id)
    {
        $barang = Barang::findOrFail($id);

        return view('barang.show', [
            'menu' => 'barang',
            'barang' => $barang
        ]);
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);

        return view('barang.edit', [
            'menu' => 'barang',
            'barang' => $barang
        ]);
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $data = $request->validate([
            'nama_barang' => 'required',
            'merek' => 'nullable',
            'kondisi' => 'required',
            'tgl' => 'nullable|date',
            'deskripsi' => 'nullable',
        ]);

        $barang->update($data);

        return redirect()->route('barang.index');
    }

    public function destroy($id)
    {
        Barang::findOrFail($id)->delete();

        return back();
    }
}
