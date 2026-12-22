<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CguController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ErrorController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', HomeController::class)->name('home.index');
Route::get('/cgu', CguController::class)->name('cgu.index');
Route::get('/contact', ContactController::class)->name('contact.index');
Route::get('/about', AboutController::class)->name('about.index');
Route::get('/error', ErrorController::class)->name('error.index');

Route::get('/cars', \App\Http\Controllers\Car\IndexController::class)->name('cars.index');
Route::get('/cars/mustang', [\App\Http\Controllers\Redirect\RedirectController::class, 'fordRedirect']);
Route::get('/cars/c7', [\App\Http\Controllers\Redirect\RedirectController::class, 'C7Redirect']);
Route::get('/cars/firebird', [\App\Http\Controllers\Redirect\RedirectController::class, 'firebirdRedirect']);
Route::get('/cars/chevrolet-corvette-c7', [\App\Http\Controllers\Redirect\RedirectController::class, 'C7Redirect']);
Route::get('/cars/{car:slug}', \App\Http\Controllers\Car\ShowController::class)->name('cars.show');

/*
| Espace compte (connexion, inscription, dashboard) : désactivé en production
| depuis la suspension Google. Possible uniquement en local et pendant les tests,
| avec ACCOUNT_ENABLED=true. Sinon, /login annonce que l'espace client arrive.
*/
if (config('account.enabled') && app()->environment('local', 'testing')) {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'create'])->name('login');
        Route::post('/login', [LoginController::class, 'store'])->name('login.store');

        Route::get('/register', [RegisterController::class, 'create'])->name('register');
        Route::post('/register', [RegisterController::class, 'store'])
            ->middleware('throttle:register')
            ->name('register.store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('/account', [AccountController::class, 'update'])->name('account.update');
        Route::put('/account/password', [AccountController::class, 'updatePassword'])
            ->middleware('throttle:password')
            ->name('account.password');
    });
} else {
    Route::view('/login', 'auth.soon.index')->name('login');
    Route::redirect('/register', '/login');
}
