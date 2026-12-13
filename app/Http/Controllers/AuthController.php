<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('pesan.create'));
        }
        return back()->withErrors(['email' => 'Email atau kata sandi tidak cocok.'])->onlyInput('email');
    }
    public function showRegister()
    {
        return view('auth.register');
    }
    public function register(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);
        $email = strtolower(trim($data['email']));
        User::create([
            'name' => $email,
            'email' => $email,
            'password' => Hash::make($data['password']),
        ]);
        return redirect()->route('login')->with('status', 'Akun berhasil dibuat. Silakan login untuk melanjutkan pemesanan.');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('kamar.index')->with('status', 'Kamu berhasil keluar, semoga betah di kosan melati apa bila menetap.');
    }
}