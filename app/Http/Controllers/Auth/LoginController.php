<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller {
    public function showLogin() { return view('auth.login'); }

    public function login(Request $request) {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if (Auth::attempt($data, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = auth()->user();
            if ($user->isBuilder()) {
                return redirect()->intended('/builder/dashboard');
            } elseif ($user->isAgent()) {
                return redirect()->intended('/agent/dashboard');
            } elseif ($user->isCustomer()) {
                return redirect()->intended('/customer/dashboard');
            }
        }
        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
