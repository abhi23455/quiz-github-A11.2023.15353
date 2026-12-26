<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('auth.password');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
        ]);

        $user = Auth::user();
        $user->password = $validated['password'];
        $user->save();

        return redirect()
            ->route('password.edit')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
