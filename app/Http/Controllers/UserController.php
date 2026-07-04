<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        // Hanya menampilkan user dengan role kasir
        $users = User::where('role', 'kasir')->get();
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Role selalu kasir
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'kasir',
        ]);

        return redirect()->route('user.index')->with('success', 'Kasir berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        // Pastikan hanya bisa melihat user dengan role kasir
        if ($user->role !== 'kasir') {
            return redirect()->route('user.index')->with('error', 'Akses ditolak.');
        }

        return view('admin.user.show', compact('user'));
    }

    public function edit(User $user)
    {
        // Pastikan hanya bisa mengedit user dengan role kasir
        if ($user->role !== 'kasir') {
            return redirect()->route('user.index')->with('error', 'Akses ditolak.');
        }

        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Pastikan hanya bisa mengubah user dengan role kasir
        if ($user->role !== 'kasir') {
            return redirect()->route('user.index')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'kasir', // Tetap menjaga role sebagai kasir
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route('user.index')->with('success', 'Data Kasir berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        // Pastikan hanya bisa menghapus user dengan role kasir
        if ($user->role !== 'kasir') {
            return redirect()->route('user.index')->with('error', 'Akses ditolak.');
        }

        // Cegah menghapus diri sendiri jika kasir sedang login (walaupun biasanya admin yang mengelola ini)
        if (auth()->id() === $user->id) {
            return redirect()->route('user.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('user.index')->with('success', 'Kasir berhasil dihapus.');
    }
}
