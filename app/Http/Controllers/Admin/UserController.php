<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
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
            fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")->orWhere('nim', 'like', "%{$search}%")
        ));

        // Mahasiswa dipisah per program studi. "kosong" berarti prodinya belum diisi.
        $students = $request->input('role') === 'mahasiswa';
        $prodi = $students ? (string) $request->input('prodi') : '';

        return view('admin.users.index', [
            'users' => $found()->with('studyProgram')
                ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
                ->when($prodi === 'kosong', fn ($query) => $query->whereNull('study_program_id'))
                ->when($prodi !== '' && $prodi !== 'kosong', fn ($query) => $query->where('study_program_id', (int) $prodi))
                ->when($students, fn ($query) => $query
                    ->orderByRaw('study_program_id is null')
                    ->orderBy(StudyProgram::select('name')->whereColumn('study_programs.id', 'users.study_program_id'))
                    ->orderBy('study_program_id')->orderBy('name'))
                ->latest()->latest('id')
                // Satu prodi cukup dilihat di satu halaman
                ->paginate($prodi !== '' ? 50 : 10)
                ->withQueryString(),
            'prodi' => $prodi,
            'programs' => $students ? $this->studyPrograms() : collect(),
            'programTotals' => $students
                ? $found()->where('role', 'mahasiswa')->selectRaw('study_program_id, count(*) as total')->groupBy('study_program_id')->pluck('total', 'study_program_id')
                : collect(),
            // Jumlah di tiap tab mengikuti kata pencarian
            'totals' => $found()->selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role'),
            'search' => $search,
        ]);
    }

    // Menampilkan form tambah pengguna
    public function create()
    {
        return view('admin.users.create', ['user' => new User(), 'studyPrograms' => $this->studyPrograms()]);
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
        return view('admin.users.edit', ['user' => $user, 'studyPrograms' => $this->studyPrograms()]);
    }

    // Memperbarui data pengguna
    public function update(Request $request, User $user)
    {
        $data = $this->validateUser($request, $user);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];
        $user->fill(collect($data)->only(['nim', 'study_program_id'])->all());

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        // Admin yang mengganti password akunnya sendiri tidak ikut dikeluarkan
        if ($user->is($request->user())) {
            auth()->setUser($user);
        }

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

    private function studyPrograms()
    {
        return StudyProgram::orderBy('name')->orderBy('degree')->get();
    }

    private function validateUser(Request $request, ?User $user = null): array
    {
        // NIM dan prodi hanya untuk mahasiswa
        if ($request->input('role') !== 'mahasiswa') {
            $request->merge(['nim' => null, 'study_program_id' => null]);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'nim' => ['sometimes', 'nullable', 'string', 'max:30', Rule::unique('users', 'nim')->ignore($user)],
            'study_program_id' => ['sometimes', 'nullable', Rule::exists('study_programs', 'id')],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            // Saat edit, password kosong berarti tidak diganti
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'email.email' => 'Tulis email yang lengkap, misalnya nama@kampus.ac.id.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'nim.unique' => 'NIM ini sudah dipakai akun lain.',
            'study_program_id.exists' => 'Program studi yang dipilih tidak ditemukan.',
            'role.required' => 'Pilih peran pengguna.',
            'role.in' => 'Pilih peran dari daftar.',
            'password.min' => 'Password minimal :min karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ], [
            'name' => 'Nama lengkap',
            'email' => 'Email',
            'nim' => 'NIM',
            'password' => 'Password',
        ]);
    }
}
