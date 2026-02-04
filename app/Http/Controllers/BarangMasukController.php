<?php

namespace App\Http\Controllers;
use App\Models\barang_masuk;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
     public function index()
    {
        $data = barang_masuk::with(['barang', 'creator'])->latest()->get();

        return view('barang_masuk.index', [
            'data' => $data,
            'menu' => 'barang-masuk'
        ]);
    }

    public function create()
    {
        return view('barang_masuk.create', [
            'barangs' => Barang::all(),
            'menu' => 'barang-masuk'
        ]);
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'barang_id' => 'required|exists:barangs,id',
        'tanggal_masuk' => 'required|date',
        'jumlah' => 'required|integer|min:1',
        'keterangan' => 'nullable'
    ]);

    DB::transaction(function () use ($data) {

        // simpan barang masuk
        $data['created_by'] = Auth::id();
        barang_masuk::create($data);

        // update stok barang
        $barang = Barang::findOrFail($data['barang_id']);
        $barang->stok += $data['jumlah'];
        $barang->save();
    });

    return redirect()->route('barang-masuk.index');
}

    public function show($id)
    {
        return view('barang_masuk.show', [
            'item' => barang_masuk::with(['barang', 'creator'])->findOrFail($id),
            'menu' => 'barang-masuk'
        ]);
    }

    public function edit($id)
    {
        return view('barang_masuk.edit', [
            'item' => barang_masuk::findOrFail($id),
            'barangs' => Barang::all(),
            'menu' => 'barang-masuk'
        ]);
    }

   public function update(Request $request, $id)
{
    $item = barang_masuk::findOrFail($id);

    $data = $request->validate([
        'barang_id' => 'required|exists:barangs,id',
        'tanggal_masuk' => 'required|date',
        'jumlah' => 'required|integer|min:1',
        'keterangan' => 'nullable'
    ]);

    DB::transaction(function () use ($item, $data) {

        // rollback stok lama
        $barangLama = Barang::findOrFail($item->barang_id);
        $barangLama->stok -= $item->jumlah;
        $barangLama->save();

        // update transaksi
        $item->update($data);

        // tambah stok baru
        $barangBaru = Barang::findOrFail($data['barang_id']);
        $barangBaru->stok += $data['jumlah'];
        $barangBaru->save();
    });

    return redirect()->route('barang-masuk.index');
}


   public function destroy($id)
{
    $item = barang_masuk::findOrFail($id);

    DB::transaction(function () use ($item) {
        $barang = Barang::findOrFail($item->barang_id);
        $barang->stok -= $item->jumlah;
        $barang->save();

        $item->delete();
    });

    return back();
}


 public function userIndex()
    {
        $data = barang_masuk::with(['barang', 'creator'])
            ->where('created_by', Auth::id())
            ->latest()
            ->get();

        return view('barang_masuk_user.index', [
            'data' => $data,
            'menu' => 'barang-masuk'
        ]);
    }

    public function userCreate()
    {
        return view('barang_masuk_user.create', [
            'barangs' => Barang::all(),
            'menu' => 'barang-masuk'
        ]);
    }

    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_masuk' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable'
        ]);

        DB::transaction(function () use ($validated) {
            $validated['created_by'] = Auth::id();
            barang_masuk::create($validated);

            $barang = Barang::lockForUpdate()->findOrFail($validated['barang_id']);
            $barang->stok += $validated['jumlah'];
            $barang->save();
        });

        return redirect()->route('user.barang-masuk.index');
    }

    public function userShow($id)
    {
        $item = barang_masuk::with(['barang','creator'])->findOrFail($id);

        // ownership check
        if ($item->created_by !== Auth::id()) {
            abort(403);
        }

        return view('barang_masuk_user.show', [
            'item' => $item,
            'menu' => 'barang-masuk'
        ]);
    }

    public function userEdit($id)
    {
        $item = barang_masuk::findOrFail($id);

        if ($item->created_by !== Auth::id()) {
            abort(403);
        }

        return view('barang_masuk_user.edit', [
            'item' => $item,
            'barangs' => Barang::all(),
            'menu' => 'barang-masuk'
        ]);
    }

    public function userUpdate(Request $request, $id)
    {
        $item = barang_masuk::findOrFail($id);

        if ($item->created_by !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_masuk' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable'
        ]);

        DB::transaction(function () use ($item, $data) {
            // rollback stok lama (subtract old jumlah)
            $barangLama = Barang::lockForUpdate()->findOrFail($item->barang_id);
            $barangLama->stok -= $item->jumlah;
            $barangLama->save();

            // update transaksi
            $item->update($data);

            // tambah stok baru (could be same barang id)
            $barangBaru = Barang::lockForUpdate()->findOrFail($data['barang_id']);
            $barangBaru->stok += $data['jumlah'];
            $barangBaru->save();
        });

        return redirect()->route('user.barang-masuk.index');
    }

    public function userDestroy($id)
    {
        $item = barang_masuk::findOrFail($id);

        if ($item->created_by !== Auth::id()) {
            abort(403);
        }

        DB::transaction(function () use ($item) {
            $barang = Barang::lockForUpdate()->findOrFail($item->barang_id);
            $barang->stok -= $item->jumlah;
            $barang->save();

            $item->delete();
        });

        return back();
    }

}
