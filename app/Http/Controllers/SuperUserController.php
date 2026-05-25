<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class SuperUserController extends Controller
{
    public function index()
    {
        $users = User::select('id', 'name', 'email', 'role', 'permissions', 'created_at')->paginate(20);
        return view('inventory.superuser.users.index', compact('users'));
    }

    public function create()
    {
        return view('inventory.superuser.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|max:255|unique:users',
            'password'              => 'required|string|min:8|confirmed',
            'role'                  => 'required|string|max:50',
            'permissions'           => 'nullable|array',
            'permissions.*'         => 'boolean',
        ]);

        $perms = [];
        foreach (array_keys(User::$allPermissions) as $key) {
            $perms[$key] = (bool) ($request->input("permissions.$key", false));
        }

        User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => $request->password,
            'role'        => $request->role,
            'permissions' => $perms,
        ]);

        return redirect()->route('inventory.superuser.users')->with('success', 'User berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('inventory.superuser.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255|unique:users,email,' . $user->id,
            'role'          => 'required|string|max:50',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'boolean',
            'password'      => 'nullable|string|min:8|confirmed',
        ]);

        $perms = [];
        foreach (array_keys(User::$allPermissions) as $key) {
            $perms[$key] = (bool) ($request->input("permissions.$key", false));
        }

        $data = [
            'name'        => $request->name,
            'email'       => $request->email,
            'role'        => $request->role,
            'permissions' => $perms,
        ];
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $user->update($data);

        return redirect()->route('inventory.superuser.users')->with('success', 'User berhasil diupdate.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Tidak bisa hapus akun yang sedang digunakan.');
        }

        DB::transaction(function () use ($user) {
            $replacementUserId = auth()->id();

            $user->stockMasuks()->update(['user_id' => $replacementUserId]);
            $user->stockKeluars()->update(['user_id' => $replacementUserId]);

            DB::table('stock_masuks')
                ->where('approved_by', $user->id)
                ->update(['approved_by' => null]);

            DB::table('stock_keluars')
                ->where('approved_by', $user->id)
                ->update(['approved_by' => null]);

            $user->delete();
        });

        return redirect()->route('inventory.superuser.users')->with('success', 'User berhasil dihapus.');
    }
}
