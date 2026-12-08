<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', ['users' => User::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User(['role' => 'sales', 'is_active' => true, 'permissions' => User::ROLES['sales']['permissions']])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null);
        $user = User::create($data);

        return redirect()->route('admin.users.index')->with('ok', "Pengguna {$user->name} ditambahkan.");
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user);

        if ($user->is(auth()->user())) {
            // Master tidak boleh mencabut aksesnya sendiri.
            $data['role'] = 'super_admin';
            $data['is_active'] = true;
        } elseif ($user->isSuperAdmin() && $data['role'] !== 'super_admin' && User::where('role', 'super_admin')->count() < 2) {
            return back()->withErrors(['role' => 'Harus ada minimal satu master user.'])->withInput();
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.users.index')->with('ok', "Pengguna {$user->name} diperbarui.");
    }

    public function destroy(User $user)
    {
        if ($user->is(auth()->user())) {
            return back()->withErrors(['user' => 'Anda tidak bisa menghapus akun sendiri.']);
        }
        if ($user->isSuperAdmin() && User::where('role', 'super_admin')->count() < 2) {
            return back()->withErrors(['user' => 'Harus ada minimal satu master user.']);
        }
        $user->delete();

        return redirect()->route('admin.users.index')->with('ok', 'Pengguna dihapus.');
    }

    private function validated(Request $request, ?User $user): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user)],
            'password' => [$user ? 'nullable' : 'required', Password::min(8)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [Rule::in(array_keys(User::PERMISSIONS))],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['permissions'] = $data['role'] === 'super_admin' ? array_keys(User::PERMISSIONS) : array_values($data['permissions'] ?? []);

        return $data;
    }
}
