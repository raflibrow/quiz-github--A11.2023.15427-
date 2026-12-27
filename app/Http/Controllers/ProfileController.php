<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        return view('profile.show', ['user' => Auth::user()]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password_baru' => [
                'required',
                'string',
                Password::min(8),
                'different:password_lama',
            ],
            'konfirmasi_password' => ['required', 'same:password_baru'],
        ], [
            'password_lama.current_password' => 'Password lama tidak sesuai.',
            'password_baru.different' => 'Password baru harus berbeda dari password lama.',
            'konfirmasi_password.same' => 'Konfirmasi password tidak sama.',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($validated['password_baru']);
        $user->save();

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
