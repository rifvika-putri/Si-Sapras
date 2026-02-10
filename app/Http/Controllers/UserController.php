<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
  public function index()
{
    // Mengambil semua data dari tabel users
    $users = \App\Models\User::all(); 
    
    // Mengirim data tersebut ke file blade
    return view('users.index', compact('users'));
}

    public function create() {
        return view('users.create');
    }

    public function store(Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
        'role' => 'required',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => strtolower($request->role), // Pakai strtolower supaya otomatis jadi huruf kecil
    ]);

    // Pastikan diarahkan balik ke tabel user
    return redirect()->route('users.index')->with('success', 'Petugas baru berhasil ditambahkan!');
}

    // --- FITUR EDIT ---
  public function edit($id)
{
    $user = \App\Models\User::findOrFail($id);
    return view( 'users.edit', compact('user'));
}

public function update(Request $request, $id)
{
    $user = \App\Models\User::findOrFail($id);

    // Pastikan validasi hanya menerima pilihan yang ada di database kamu
    $request->validate([
        'name'  => 'required',
        'email' => 'required|email|unique:users,email,' . $id,
        'role'  => 'required', 
    ]);

    // Update manual agar kita yakin apa yang dikirim ke database
    $user->name = $request->name;
    $user->email = $request->email;
    $user->role = trim(strtolower($request->role)); // Pakai trim() untuk hapus spasi liar

    if ($request->filled('password')) {
        $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('users.index')->with('success', 'User berhasil diupdate!');
}
    // --- FITUR HAPUS ---
    public function destroy(User $user) {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }
}