<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:admin'];
    }

    public function index(Request $request)
    {
        $search = $request->search ? $request->search : null;

        $users = User::with(['roles'])
        ->when($search, function ($query, $search) {
            $query->where('name', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%');
        })
        ->oldest()->paginate()->withQueryString();

        return view('user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = new User();

        return view('user.create', compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:50',
                'unique:users',
                'regex:/\.com$/', // harus berakhiran .com
            ],
            'role' => 'required|in:admin,petugas', // Validasi role
            'password' => 'required|string|min:8|confirmed',
        ], [
            // Custom error messages dalam Bahasa Indonesia
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 50 karakter.',
            'email.unique' => 'Email sudah terdaftar.',
            'email.regex' => 'Email harus berakhiran .com',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role harus admin atau petugas.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        // Simpan role sebelum create user
        $role = $validated['role'];
        unset($validated['role']); // Hapus role dari array validated

        $user = User::create($validated);

        // Assign role yang dipilih
        $user->assignRole($role);

        return redirect()->route('user.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:50',
                'unique:users,email,' . $user->id,
                'regex:/\.com$/', // harus berakhiran .com
            ],
            'role' => 'required|in:admin,petugas', // Validasi role
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            // Custom error messages dalam Bahasa Indonesia
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 50 karakter.',
            'email.unique' => 'Email sudah terdaftar.',
            'email.regex' => 'Email harus berakhiran .com',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role harus admin atau petugas.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($request->password) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Simpan role sebelum update user
        $role = $validated['role'];
        unset($validated['role']); // Hapus role dari array validated

        $user->update($validated);

        // Sync role (mengganti role lama dengan role baru)
        $user->syncRoles([$role]);

        return redirect()->route('user.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('user.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('user.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}