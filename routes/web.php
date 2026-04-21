<?php

use App\Http\Controllers\AnimeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EpisodeController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', fn() => view('auth.register'))->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/', [AnimeController::class, 'index'])->name('home');
Route::post('/favorites/{anime}', [FavoriteController::class, 'toggle'])
    ->name('favorite.toggle')
    ->middleware('auth');
Route::get('/favorites', [FavoriteController::class, 'index'])
    ->name('favorites.index')
    ->middleware('auth');
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/episodes/create', [EpisodeController::class, 'create'])->name('episodes.create');
    Route::post('/episodes', [EpisodeController::class, 'store'])->name('episodes.store');
    Route::get('/animes/create', [AnimeController::class, 'create'])->name('animes.create');
    Route::post('/animes', [AnimeController::class, 'store'])->name('animes.store');
    Route::get('/animes/{anime}/edit', [AnimeController::class, 'edit'])->name('animes.edit');
    Route::put('/animes/{anime}', [AnimeController::class, 'update'])->name('animes.update');
    Route::delete('/animes/{anime}', [AnimeController::class, 'destroy'])->name('animes.destroy');

});
Route::get('/animes', [AnimeController::class, 'index'])->name('animes.index');
Route::get('/animes/{anime}', [AnimeController::class, 'show'])->name('animes.show');
Route::resource('episodes', EpisodeController::class)->only(['show']);
Route::get('/animes/{id}/watch', [AnimeController::class, 'watch'])->name('animes.watch');
Route::delete('/episodes/{episode}', [EpisodeController::class, 'destroy'])
    ->name('episodes.destroy')
    ->middleware(['auth', 'admin']);
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn() => "Bienvenido")->name('dashboard');
    Route::get('/users', function () {
        $users = User::all();
        return view('users.index', compact('users'));
    });
    Route::middleware(['admin'])->group(function () {
        Route::delete('/users/{id}', function ($id) {
            User::findOrFail($id)->delete();
            return redirect('/users');
        });
    });
});