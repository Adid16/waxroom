<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\AuthViewController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/',function(){
    if(Auth::check()){
        return redirect()->route('dashboard');
    }
    return redirect()->route('home.main');
});

require __DIR__.'/auth.php';

// ============================================
// GUEST ROUTES (belum login)
// ============================================
Route::middleware('guest')->group(function () {
    
    // GET - Show Forms (Custom Views)
    Route::get('login', [AuthViewController::class, 'showLogin'])
        ->name('login');
    
    Route::get('register', [AuthViewController::class, 'showRegister'])
        ->name('register');
    
    Route::get('forgot-password', [AuthViewController::class, 'showForgotPassword'])
        ->name('password.request');
    
    Route::get('reset-password/{token}', [AuthViewController::class, 'showResetPassword'])
        ->name('password.reset');

    // POST - Handle Logic (Breeze Controllers)
    Route::post('register', [RegisteredUserController::class, 'store'])
        ->name('register.store');
    
    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');
    
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');
    
    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.update');

    Route::prefix('home')->group(function(){

        Route::get('/',function(){
            return view('home.main');
        })->name('home.main');

        Route::get('/products',function(){
            return view('home.products');
        })->name('home.products');

        Route::get('/divisions',function(){
            return view('home.divisions');
        })->name('home.divisions');

        Route::get('/facilities',function(){
            return view('home.facilities');
        })->name('home.facilities');

        Route::get('/gallery',function(){
            return view('home.galleries');
        })->name('home.gallery');

    });
});




// ============================================
// Auth ROUTES (sudah login)
// ============================================

Route::middleware(['auth'])->group(function(){

    // Rute pembagi dashboard berdasarkan role
    Route::get('/dashboard', function () {
        $role = Auth::user()->role;

        if ($role === 'Admin Waxroom') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'Supervisor Waxroom') {
            return redirect()->route('supervisor.dashboard');
        } elseif ($role === 'Operator Waxroom') {
            return redirect()->route('operator.dashboard');
        }

        return abort(403, 'Role tidak dikenali');
    })->name('dashboard');

    // Rute halaman dashboard masing-masing role
    Route::get('/admin/dashboard', function () {
        if (Auth::user()->role !== 'Admin Waxroom') abort(403);
        return view('admin.dashboard'); // Ganti dengan view mazer admin
    })->name('admin.dashboard');

    Route::get('/supervisor/dashboard', function () {
        if (Auth::user()->role !== 'Supervisor Waxroom') abort(403);
        return view('supervisor.dashboard'); // Ganti dengan view mazer supervisor
    })->name('supervisor.dashboard');

    Route::get('/operator/dashboard', function () {
        if (Auth::user()->role !== 'Operator Waxroom') abort(403);
        return view('operator.dashboard'); // Ganti dengan view mazer operator
    })->name('operator.dashboard');

    //machining process (tetap biarkan kode ini)
    Route::prefix('machining')->name('machining.')->group(function(){

        //monitoring
        Route::prefix('monitoring')->name('monitoring.')->group(function(){

            Route::get('/',function(){
                return view('machining.monitoring.index');
            })->name('index');

        });

    });

  Route::prefix('admin')->group(function () {
    Route::get('/data-user', function () { return view('admin.data-user'); });
    Route::get('/data-mesin', function () { return view('admin.data-mesin'); });
    Route::get('/data-produk', function () { return view('admin.data-produk'); });
    Route::get('/monitor-injection', function () { return view('admin.monitor-injection'); });
    Route::get('/laporan-produksi', function () { return view('admin.laporan-produksi'); });
});

Route::prefix('operator')->group(function () {
    Route::get('/input-hasil', function () { return view('operator.input-hasil'); });
    Route::get('/update-status', function () { return view('operator.update-status'); });
    Route::get('/proses-kerja', function () { return view('operator.proses-kerja'); });
    Route::get('/laporan-kendala', function () { return view('operator.laporan-kendala'); });
});

Route::prefix('supervisor')->group(function () {
    Route::get('/monitor-produksi', function () { return view('supervisor.monitor-produksi'); });
    Route::get('/laporan-produksi', function () { return view('supervisor.laporan-produksi'); });
    Route::get('/approval-laporan', function () { return view('supervisor.approval-laporan'); });
    Route::get('/standar-perusahaan', function () { return view('supervisor.standar-perusahaan'); });
});

    

});

