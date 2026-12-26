<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Menampilkan daftar pengguna dengan pencarian dan tab per peran
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));
        $found = fn () => User::when($search !== '', fn ($query) => $query->where(
            fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")
        ));

        return view('admin.users.index', [
            'users' => $found()
                ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
                ->latest()->latest('id')
                ->paginate(10)
                ->withQueryString(),
            // Jumlah di tiap tab mengikuti kata pencarian
            'totals' => $found()->selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role'),
            'search' => $search,
        ]);
    }

    // Menampilkan form tambah pengguna
    public function create()
    {
        return view('admin.users.create', ['user' => new User()]);
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $data = $this->validateUser($request);

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;

        User::create($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan!');
    }

    // Menampilkan form edit pengguna
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Memperbarui data pengguna
    public function update(Request $request, User $user)
    {
        $data = $this->validateUser($request, $user);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui!');
    }

    // Menghapus pengguna
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Kamu tidak dapat menghapus akun sendiri.'
            );
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil dihapus!');
    }

    private function validateUser(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            // Saat edit, password kosong berarti tidak diganti
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'email.email' => 'Tulis email yang lengkap, misalnya nama@kampus.ac.id.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'role.required' => 'Pilih peran pengguna.',
            'role.in' => 'Pilih peran dari daftar.',
            'password.min' => 'Password minimal :min karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ], [
            'name' => 'Nama lengkap',
            'email' => 'Email',
            'password' => 'Password',
        ]);
    }
}
