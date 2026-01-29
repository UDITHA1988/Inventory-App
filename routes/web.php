<?php
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function(){
    Route::get('/items',[ItemController::class, 'index'])->name('items.index');
    Route::get('/items/add',[ItemController::class, 'add'])->name('items.add');
    Route::post('/items',[ItemController::class, 'store'])->name('items.store');
    Route::delete('/items/{id}', [ItemController::class, 'destroy'])->name('items.destroy');
});

require __DIR__.'/settings.php';
