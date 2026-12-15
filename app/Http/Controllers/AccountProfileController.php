<?php

namespace App\Http\Controllers;

use App\Services\WebsiteContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AccountProfileController extends Controller
{
    public function __construct(
        protected WebsiteContentService $websiteService
    ) {}

    public function show()
    {
        $user = Auth::user();

        return view('account.profile', [
            'settings' => $this->websiteService->getSettings(),
            'user' => $user,
            'layout' => $user->role === 'guru' ? 'layouts.guru' : 'layouts.admin',
            'roleLabel' => $user->role === 'guru' ? 'Guru' : 'Administrator',
            'dashboardRoute' => $user->role === 'guru' ? 'guru.dashboard' : 'dashboard',
            'updateRoute' => $user->role === 'guru' ? 'guru.profile.update' : 'admin.profile.update',
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:users,nip,'.$user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'current_password' => ['nullable', 'current_password:web'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sesuai.',
        ]);

        if ($request->filled('password') && ! $request->filled('current_password')) {
            return back()
                ->withErrors(['current_password' => 'Masukkan kata sandi saat ini untuk mengubah kata sandi.'])
                ->withInput();
        }

        $user->name = $validated['name'];
        $user->nip = $validated['nip'] ?: null;
        $user->email = $validated['email'];

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route($user->role === 'guru' ? 'guru.profile' : 'admin.profile')
            ->with('success', 'Profil akun berhasil diperbarui.');
    }
}
