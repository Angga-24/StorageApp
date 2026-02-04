<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\barang_keluar;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;


class BarangKeluarController extends Controller
{
      public function index()
    {
        $data = barang_keluar::with(['barang', 'creator'])->latest()->get();

        return view('barang_keluar.index', [
            'data' => $data,
            'menu' => 'barang-keluar'
        ]);
    }

    public function create()
    {
        return view('barang_keluar.create', [
            'barangs' => Barang::all(),
            'menu' => 'barang-keluar'
        ]);
    }

  public function store(Request $request)
{
    $data = $request->validate([
        'barang_id' => 'required|exists:barangs,id',
        'tanggal_keluar' => 'required|date',
        'tujuan' => 'nullable|string',
        'kondisi_saat_keluar' => 'nullable|in:baik,rusak,perlu perbaikan',
        'keterangan' => 'nullable|string',
    ]);

    DB::transaction(function () use ($data) {

        $barang = Barang::lockForUpdate()->findOrFail($data['barang_id']);

        //  validasi stok
        if ($barang->stok < 1) {
            abort(400, 'Stok barang habis');
        }

        // simpan barang keluar
        $data['created_by'] = Auth::id();
        barang_keluar::create($data);

        // kurangi stok 1
        $barang->stok -= 1;
        $barang->save();
    });

    return redirect()->route('barang-keluar.index');
}
    public function show($id)
    {
        $item = barang_keluar::with(['barang', 'creator'])->findOrFail($id);

        return view('barang_keluar.show', [
            'item' => $item,
            'menu' => 'barang-keluar'
        ]);
    }

    public function edit($id)
    {
        $item = barang_keluar::findOrFail($id);

        return view('barang_keluar.edit', [
            'item' => $item,
            'barangs' => Barang::all(),
            'menu' => 'barang-keluar'
        ]);
    }

public function update(Request $request, $id)
{
    $item = barang_keluar::findOrFail($id);

    $data = $request->validate([
        'barang_id' => 'required|exists:barangs,id',
        'tanggal_keluar' => 'required|date',
        'tujuan' => 'nullable|string',
        'kondisi_saat_keluar' => 'nullable|in:baik,rusak,perlu perbaikan',
        'keterangan' => 'nullable|string',
    ]);

    DB::transaction(function () use ($item, $data) {

        // kalau barang diganti
        if ($item->barang_id != $data['barang_id']) {

            // balikin stok barang lama
            $barangLama = Barang::lockForUpdate()->findOrFail($item->barang_id);
            $barangLama->stok += 1;
            $barangLama->save();

            // cek stok barang baru
            $barangBaru = Barang::lockForUpdate()->findOrFail($data['barang_id']);

            if ($barangBaru->stok < 1) {
                abort(400, 'Stok barang baru habis');
            }

            // kurangi stok barang baru
            $barangBaru->stok -= 1;
            $barangBaru->save();
        }

        // update data barang keluar
        $item->update($data);
    });

    return redirect()->route('barang-keluar.index');
}


  public function destroy($id)
{
    $item = barang_keluar::findOrFail($id);

    DB::transaction(function () use ($item) {

        $barang = Barang::lockForUpdate()->findOrFail($item->barang_id);

        // balikin stok
        $barang->stok += 1;
        $barang->save();

        $item->delete();
    });

    return back();
}


// USER: list only user's entries
public function userIndex()
{
    $data = barang_keluar::with(['barang', 'creator'])
        ->where('created_by', Auth::id())
        ->latest()
        ->get();

    return view('barang_keluar_user.index', [
        'data' => $data,
        'menu' => 'barang-keluar'
    ]);
}

public function userCreate()
{
    return view('barang_keluar_user.create', [
        'barangs' => Barang::all(),
        'menu' => 'barang-keluar'
    ]);
}

public function userStore(Request $request)
{
    $validated = $request->validate([
        'barang_id' => 'required|exists:barangs,id',
        'tanggal_keluar' => 'required|date',
        'tujuan' => 'nullable|string',
        'kondisi_saat_keluar' => 'nullable|in:baik,rusak,perlu perbaikan',
        'keterangan' => 'nullable|string',
    ]);

    DB::transaction(function () use ($validated) {
        $barang = Barang::lockForUpdate()->findOrFail($validated['barang_id']);

        if ($barang->stok < 1) {
            abort(400, 'Stok barang habis');
        }

        $validated['created_by'] = Auth::id();
        barang_keluar::create($validated);

        $barang->stok -= 1;
        $barang->save();
    });

    return redirect()->route('user.barang-keluar.index');
}

public function userShow($id)
{
    $item = barang_keluar::with(['barang', 'creator'])->findOrFail($id);

    if ($item->created_by !== Auth::id()) {
        abort(403);
    }

    return view('barang_keluar_user.show', [
        'item' => $item,
        'menu' => 'barang-keluar'
    ]);
}

public function userEdit($id)
{
    $item = barang_keluar::findOrFail($id);

    if ($item->created_by !== Auth::id()) {
        abort(403);
    }

    return view('barang_keluar_user.edit', [
        'item' => $item,
        'barangs' => Barang::all(),
        'menu' => 'barang-keluar'
    ]);
}

public function userUpdate(Request $request, $id)
{
    $item = barang_keluar::findOrFail($id);

    if ($item->created_by !== Auth::id()) {
        abort(403);
    }

    $data = $request->validate([
        'barang_id' => 'required|exists:barangs,id',
        'tanggal_keluar' => 'required|date',
        'tujuan' => 'nullable|string',
        'kondisi_saat_keluar' => 'nullable|in:baik,rusak,perlu perbaikan',
        'keterangan' => 'nullable|string',
    ]);

    DB::transaction(function () use ($item, $data) {
        // if barang changed => restore old +1 and decrement new -1
        if ($item->barang_id != $data['barang_id']) {
            // restore stok barang lama
            $barangLama = Barang::lockForUpdate()->findOrFail($item->barang_id);
            $barangLama->stok += 1;
            $barangLama->save();

            // reduce stok barang baru
            $barangBaru = Barang::lockForUpdate()->findOrFail($data['barang_id']);
            if ($barangBaru->stok < 1) {
                abort(400, 'Stok barang baru habis');
            }
            $barangBaru->stok -= 1;
            $barangBaru->save();
        }

        // update record
        $item->update($data);
    });

    return redirect()->route('user.barang-keluar.index');
}

public function userDestroy($id)
{
    $item = barang_keluar::findOrFail($id);

    if ($item->created_by !== Auth::id()) {
        abort(403);
    }

    DB::transaction(function () use ($item) {
        $barang = Barang::lockForUpdate()->findOrFail($item->barang_id);

        // restore stok
        $barang->stok += 1;
        $barang->save();

        $item->delete();
    });

    return back();
}

}
