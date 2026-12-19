
<?php

use App\Models\User;
use App\Http\Controllers\StudentRegistrationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;


// ==========================================
// HOMEPAGE
// ==========================================

Route::get('/', function () {
    return view('home');
})->name('home');


// ==========================================
// LOGIN PAGE
// ==========================================

Route::get('/login', function () {
    return view('auth.login');
})->name('login');


// EMAIL AND PASSWORD LOGIN

Route::post('/login', function (Request $request) {

    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {

        $request->session()->regenerate();

        // Redirect administrators to admin dashboard
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Redirect students and staff to homepage
        return redirect()->route('home');
    }

    return back()
        ->withErrors([
            'email' => 'The email or password you entered is incorrect.',
        ])
        ->onlyInput('email');

})->name('login.submit');


// ==========================================
// REGISTRATION PAGE
// ==========================================

Route::get('/register', function () {
    return view('auth.register');
})->name('register');


// ==========================================
// STUDENT REGISTRATION AND EMAIL OTP
// ==========================================

// Send OTP to student's email
Route::post('/register/send-otp', [
    StudentRegistrationController::class,
    'sendOtp'
])->middleware('throttle:3,1')->name('register.sendOtp');


// Verify OTP and create student account
Route::post('/register/verify-otp', [
    StudentRegistrationController::class,
    'verifyOtp'
])->middleware('throttle:10,1')->name('register.verifyOtp');


// ==========================================
// GOOGLE AUTHENTICATION
// ==========================================

// Redirect to Google
Route::get('/auth/google/redirect', function () {
    return Socialite::driver('google')->redirect();
})->name('google.redirect');


// Handle Google callback
Route::get('/auth/google/callback', function () {

    $googleUser = Socialite::driver('google')->user();

    $email = $googleUser->getEmail();

    if (!$email || !($googleUser->user['email_verified'] ?? false)) {
        return redirect()->route('login')
            ->withErrors([
                'email' => 'Your Google email could not be verified.',
            ]);
    }

    // Find existing CampusHub account
    $user = User::where('email', $email)->first();

    if (!$user) {
        return redirect()->route('login')
            ->withErrors([
                'email' => 'Please register your CampusHub account first.',
            ]);
    }

    Auth::login($user, true);

    request()->session()->regenerate();

    // Redirect administrators to admin dashboard
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home');

})->name('google.callback');


// ==========================================
// ADMIN DASHBOARD
// ==========================================

Route::get('/admin', function () {

    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->role !== 'admin') {
        abort(403, 'You are not authorized to access the admin portal.');
    }

    return view('admin.dashboard', [

        'studentCount' => User::where('role', 'student')->count(),

        'staffCount' => User::where('role', 'staff')->count(),

        'adminCount' => User::where('role', 'admin')->count(),

    ]);

})->middleware('auth')->name('admin.dashboard');


// ==========================================
// LOGOUT
// ==========================================

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('login');

})->middleware('auth')->name('logout');
