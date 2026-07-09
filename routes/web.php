<?php

use App\Livewire\Admin\Akun;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Event;
use App\Livewire\Admin\Feedback;
use App\Livewire\Admin\Invoice;
use App\Livewire\Admin\Lapangan;
use App\Livewire\Admin\Laporan;
use App\Livewire\Admin\Transaksi;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Landing;
use App\Livewire\User\Beranda;
use App\Livewire\User\Event as UserEvent;
use App\Livewire\User\Riwayat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', landing::class)->name('landing');

Route::get('/', Landing::class)->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

// Route Terproteksi (Wajib Login)
Route::middleware('auth')->group(function (){
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', Dashboard::class)->name('dashboard');
        Route::get('/laporan', Laporan::class)->name('laporan');
        Route::get('/lapangan', Lapangan::class)->name('lapangan');
        Route::get('/akun', Akun::class)->name('akun');
        Route::get('/event', Event::class)->name('event');
        Route::get('/transaksi', Transaksi::class)->name('transaksi');
        Route::get('/invoice', Invoice::class)->name('invoice');
        Route::get('/feedback', Feedback::class)->name('feedback');
    });
    Route::middleware('role:user')->group(function () {
        Route::get('/beranda', Beranda::class)->name('beranda');
        Route::get('/event', UserEvent::class)->name('events');
        Route::get('/riwayat', Riwayat::class)->name('riwayat');
    });
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
// Route::get('', ::class)->name('');