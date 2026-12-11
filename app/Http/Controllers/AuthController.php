<?php

namespace App\Http\Controllers;

use App\Models\User;
use Closure;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['bail', 'required', 'string', $this->passwordLength(...)],
        ], $this->messages());

        if (! Auth::guard('web')->attempt($credentials)) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('tasks.index'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['bail', 'required', 'email', 'max:255', 'unique:users'],
            'password' => ['bail', 'required', 'string', 'min:8', 'confirmed', $this->passwordLength(...)],
        ], $this->messages());

        try {
            $user = User::create($data);
        } catch (UniqueConstraintViolationException) {
            return back()->withErrors(['email' => 'Email sudah digunakan.'])->withInput($request->only('name', 'email'));
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return to_route('tasks.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login');
    }

    private function passwordLength(string $attribute, string $value, Closure $fail): void
    {
        if (strlen($value) > 72 || str_contains($value, "\0")) {
            $fail('Kata sandi terlalu panjang atau memuat karakter yang tidak didukung.');
        }
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi harus berupa teks.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi harus sama.',
        ];
    }
}
