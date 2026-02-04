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
        return view('barangs.index', compact('barangs'));
    }

    public function create()
    {
        return view('barangs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang',
            'nama_barang' => 'required',
            'stok'        => 'required|integer|min:0',
            'kondisi'     => 'required',
            'tgl'         => 'nullable|date',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }

        Barang::create($data);

        return redirect()->route('barangs.index')
            ->with('success', 'Data barang berhasil ditambahkan');
    }

    public function show(Barang $barang)
    {
        return view('barangs.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        return view('barangs.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required',
            'stok'        => 'required|integer|min:0',
            'kondisi'     => 'required',
            'tgl'         => 'nullable|date',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang->update($data);

        return redirect()->route('barangs.index')
            ->with('success', 'Data barang berhasil diupdate');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();

        return redirect()->route('barangs.index')
            ->with('success', 'Data barang berhasil dihapus');
    }




    public function laporan(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('tanggal')) {
            $query->whereDate('tgl', $request->tanggal);
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('tgl', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tgl', $request->tahun);
        }
        $barangs = $query->get();
        return view('barangs.laporan', compact('barangs'));
    }
}


// Route::get('/users', [UserController::class, 'index'])->name('users.index')->middleware('auth');
// Route::get('/users/create', [UserController::class, 'create'])->name('users.create')->middleware('auth');
// Route::post('/users', [UserController::class, 'store'])->name('users.store')->middleware('auth');
// Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit')->middleware('auth');
// Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update')->middleware('auth');
// Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy')->middleware('auth');


// Route::get('/laporan-barang', [BarangController::class, 'laporan'])
//     ->name('barangs.laporan');

// Route::get('/dashboard', [DashboardController::class, 'index'])
//     ->name('dashboard');

// Route::get('/', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
// Route::post('/login', [AuthController::class, 'login'])->name('login.post');
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');



    
