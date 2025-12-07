<?php

use App\Http\Controllers\Productos\ProductoController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'perfil.sucursal'])
    ->name('dashboard');


Route::middleware(['auth']) // solo usuarios logueados
    ->group(function () {

        // Selector de cuenta/perfil/sucursal
        Volt::route('/selector', 'selectorsucursal')
            ->name('selector.index');

    });

Route::middleware(['auth', 'perfil.sucursal'])->group(function () {

    Route::get('productos', [ProductoController::class, 'index'])
        ->name('productos');

    Route::get('vender', [VentaController::class, 'vender'])
        ->name('vender');

    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
