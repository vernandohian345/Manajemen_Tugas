<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Data User',
            'menuAdminUser' => 'active',
            'users' => User::orderBy('jabatan', 'asc')->get(),
        ];
        return view('admin.users.index', $data);
    }
    
    public function create()
    {
        $data = [
            'title' => 'Tambah User',
            'menuAdminUser' => 'active',
            'users' => User::get(),
        ];
        return view('admin.users.create', $data);
    }

    public function store(Request $request){
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'jabatan' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ],[
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'jabatan' => $request->jabatan,
            'is_tugas' => false,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('users')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $data = [
            'title' => 'Edit User',
            'menuAdminUser' => 'active',
            'user' => $user,
        ];
        return view('admin.users.edit', $data);
    }

    public function update(Request $request, $id){
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'jabatan' => 'required',
            'password' => 'nullable|string|min:8|confirmed',
        ],[
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        User::findOrFail($id)->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'jabatan' => $request->jabatan,
            'password' => $request->password ? bcrypt($request->password) : User::findOrFail($id)->password,
        ]);

        return redirect()->route('users')->with('success', 'User berhasil diupdate.');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('users')->with('success', 'User berhasil dihapus.');
    }
}
