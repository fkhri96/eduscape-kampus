<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\ProfilePhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

// Pengaturan akun milik pengguna yang sedang masuk
class AccountController extends Controller
{
    public function edit(Request $request)
    {
        return view('account.edit', ['user' => $request->user()]);
    }

    // Nama dosen dan mahasiswa mengikuti data kampus, jadi hanya admin yang bisa mengubah namanya
    public function update(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->role === 'admin';

        $data = $request->validateWithBag('profile', [
            'name' => $isAdmin ? ['required', 'string', 'max:255'] : ['exclude'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'email_password' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Tulis email yang lengkap, misalnya nama@kampus.ac.id.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'max' => 'Maksimal :max karakter.',
        ]);

        // Email dipakai untuk masuk, jadi menggantinya perlu password
        if ($data['email'] !== $user->email) {
            $this->checkPassword($request, 'email_password', 'profile');
        }

        $user->fill(collect($data)->only(['name', 'email'])->all())->save();

        return redirect()->route('account.edit')->with('success', 'Data akun berhasil disimpan.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Isi password yang sekarang.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal :min karakter.',
            'password.max' => 'Password maksimal :max karakter.',
            'password.confirmed' => 'Ulangi password tidak sama.',
            'password.different' => 'Password baru harus berbeda dari yang sekarang.',
        ]);

        $this->checkPassword($request, 'current_password', 'password');

        // Perangkat lain otomatis keluar lewat middleware AuthenticateSession
        $request->user()->update(['password' => $data['password']]);

        return redirect()->route('account.edit')->with('success', 'Password berhasil diganti.');
    }

    public function updatePhoto(Request $request)
    {
        $side = ProfilePhoto::MAX_SIDE;

        $data = Validator::make($request->all(), [
            'photo' => ['bail', 'required', 'file', 'max:' . ProfilePhoto::MAX_MB * 1024, 'mimetypes:image/jpeg,image/png,image/webp', "dimensions:max_width={$side},max_height={$side}"],
            'crop_x' => ['nullable', 'numeric', 'between:0,1'],
            'crop_y' => ['nullable', 'numeric', 'between:0,1'],
            'crop_size' => ['nullable', 'numeric', 'between:0.2,1'],
        ], [
            'photo.required' => 'Pilih fotonya dulu.',
            'photo.uploaded' => 'Foto gagal diunggah. Ukurannya mungkin terlalu besar.',
            'photo.max' => 'Ukuran foto maksimal ' . ProfilePhoto::MAX_MB . ' MB.',
            'photo.mimetypes' => 'Pakai foto JPG, PNG, atau WebP.',
            'photo.dimensions' => "Sisi foto maksimal {$side} piksel.",
        ])->validateWithBag('photo');

        $this->replacePhoto($request->user(), ProfilePhoto::store($request->file('photo'), $data));

        return redirect()->route('account.edit')->with('success', 'Foto profil berhasil disimpan.');
    }

    public function destroyPhoto(Request $request)
    {
        $this->replacePhoto($request->user(), null);

        return redirect()->route('account.edit')->with('success', 'Foto profil berhasil dihapus.');
    }

    // Foto terlihat oleh pemiliknya, admin, dan dosen yang mengajarnya
    public function photo(Request $request, User $user)
    {
        $viewer = $request->user();

        abort_unless(
            $viewer->is($user) || $viewer->role === 'admin'
                || $user->enrolledCourses()->where('lecturer_id', $viewer->id)->exists(),
            403,
            'Kamu tidak bisa melihat foto ini.'
        );
        abort_unless($user->photo_path && ProfilePhoto::disk()->exists($user->photo_path), 404);

        return ProfilePhoto::disk()->response($user->photo_path, 'foto.jpg', [
            'Content-Type' => 'image/jpeg',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    private function replacePhoto(User $user, ?string $path): void
    {
        $old = $user->photo_path;
        $user->forceFill(['photo_path' => $path])->save();
        ProfilePhoto::delete($old);
    }

    // Dibatasi 5 kali salah per menit supaya password tidak bisa ditebak dari komputer yang ditinggal terbuka
    private function checkPassword(Request $request, string $field, string $bag): void
    {
        $key = 'akun:' . $request->user()->id;

        $error = match (true) {
            RateLimiter::tooManyAttempts($key, 5) => 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($key) . ' detik.',
            ! $request->filled($field) => 'Isi password untuk mengganti email.',
            ! Hash::check((string) $request->input($field), $request->user()->password) => 'Password yang sekarang salah.',
            default => null,
        };

        if ($error) {
            RateLimiter::hit($key);
            throw ValidationException::withMessages([$field => $error])->errorBag($bag);
        }

        RateLimiter::clear($key);
    }
}
