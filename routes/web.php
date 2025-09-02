<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

Route::get('/', function () {
    return view('accueil');
});

Route::get('/a-propos', function () {
    return view('a-propos');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/espace-prive', function () {
        return view('prive');
    });
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Routes pour les pages de services
Route::get('/analyse-concurrentielle', function () {
    return view('services.analyse-concurrentielle');
});

Route::get('/analyse-marche', function () {
    return view('services.analyse-marche');
});

Route::get('/analyse-donnees', function () {
    return view('services.analyse-donnees');
});

Route::get('/analyse-financiere', function () {
    return view('services.analyse-financiere');
});

Route::get('/formule-premium', function () {
    return view('services.formule-premium');
});

Route::get('/partenariat', function () {
    return view('services.partenariat');
});
