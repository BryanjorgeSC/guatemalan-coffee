<?php
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('productos.index');
    }

    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::resource('productos', ProductoController::class)->except(['edit, update', 'destroy']);

    Route::middleware(AdminMiddleware::class)->group(function () {
        Route::get('productos/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
        Route::put('productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
        Route::patch('productos/{producto}', [ProductoController::class, 'update'])->name('productos.patch');
        Route::delete('productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');
    });
});

require __DIR__.'/auth.php';
