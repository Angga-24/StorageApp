 //
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // 🔹 Tampilkan form tambah karyawan
    public function create()
    {
        return view('users.create');
    }

    // 🔹 Simpan data karyawan baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'Username' => 'required|unique:users,Username',
            'password' => 'required',
        ]);

        User::create([
            'name' => $request->name,
            'Username' => $request->Username,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('users.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    // 🔹 Tampilkan form edit karyawan
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    // 🔹 Update data karyawan
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:150',
            'Username' => 'required|unique:users,Username,' . $user->id,
            'password' => 'nullable',
        ]);

        $data = [
            'name' => $request->name,
            'Username' => $request->Username,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    // 🔹 Hapus karyawan
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Karyawan berhasil dihapus.');
    }



    public function editPassword()
    {
        return view('users.edit-password');
    }

    /**
     * Proses ubah password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed',
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();

        // Cek password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }

        // Update password baru
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password berhasil diubah.');
    }