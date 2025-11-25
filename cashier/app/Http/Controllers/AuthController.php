<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showLoginForm()
    {
        // Redirect to dashboard if user is already logged in
        if (Auth::check()) {
            $user = Auth::user();
            $role = $user->role ?? 'cashier';
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('cashier.dashboard');
        }
        
        return view('auth.login');
    }

    /**
     * Show the admin login form.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showAdminLoginForm()
    {
        // Redirect to dashboard if user is already logged in
        if (Auth::check()) {
            $user = Auth::user();
            $role = $user->role ?? 'cashier';
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
        }
        
        return view('auth.admin-login');
    }

    /**
     * Show the cashier login form.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showCashierLoginForm()
    {
        // Redirect to dashboard if user is already logged in
        if (Auth::check()) {
            $user = Auth::user();
            $role = $user->role ?? 'cashier';
            if ($role === 'cashier') {
                return redirect()->route('cashier.dashboard');
            }
        }
        
        return view('auth.cashier-login');
    }

    /**
     * Show the register form.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showRegisterForm()
    {
        // Redirect to dashboard if user is already logged in
        if (Auth::check()) {
            $user = Auth::user();
            $role = $user->role ?? 'cashier';
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('cashier.dashboard');
        }
        
        return view('auth.register');
    }

    /**
     * Handle login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validate the request
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'role' => ['required', 'in:admin,cashier'],
        ]);

        // Attempt to login
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $user = Auth::user();
            $userRole = $user->role ?? 'cashier';
            
            // Check if user role matches the selected role
            if ($userRole !== $request->role) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => __('Anda tidak memiliki akses untuk login sebagai ' . $request->role . '.'),
                ]);
            }
            
            $request->session()->regenerate();

            // Redirect based on role
            if ($userRole === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('cashier.dashboard');
        }

        // Throw validation exception if login fails
        throw ValidationException::withMessages([
            'email' => __('The provided credentials do not match our records.'),
        ]);
    }

    /**
     * Handle admin login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function adminLogin(Request $request)
    {
        // Validate the request
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to login
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $user = Auth::user();
            $userRole = $user->role ?? 'cashier';
            
            // Check if user is admin
            if ($userRole !== 'admin') {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => __('Anda tidak memiliki akses sebagai admin.'),
                ]);
            }
            
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        // Throw validation exception if login fails
        throw ValidationException::withMessages([
            'email' => __('The provided credentials do not match our records.'),
        ]);
    }

    /**
     * Handle cashier login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cashierLogin(Request $request)
    {
        // Validate the request
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to login
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $user = Auth::user();
            $userRole = $user->role ?? 'cashier';
            
            // Check if user is cashier
            if ($userRole !== 'cashier') {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => __('Anda tidak memiliki akses sebagai cashier.'),
                ]);
            }
            
            $request->session()->regenerate();
            return redirect()->route('cashier.dashboard');
        }

        // Throw validation exception if login fails
        throw ValidationException::withMessages([
            'email' => __('The provided credentials do not match our records.'),
        ]);
    }

    /**
     * Handle register request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['nullable', 'in:admin,cashier'],
        ]);

        // Create new user
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => $validatedData['role'] ?? 'cashier',
        ]);

        // Login the user
        Auth::login($user);

        // Regenerate session
        $request->session()->regenerate();

        // Redirect based on role
        $userRole = $user->role ?? 'cashier';
        if ($userRole === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang! Akun Anda berhasil dibuat.');
        }
        return redirect()->route('cashier.dashboard')->with('success', 'Selamat datang! Akun Anda berhasil dibuat.');
    }

    /**
     * Handle logout request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil keluar dari akun.');
    }
}
