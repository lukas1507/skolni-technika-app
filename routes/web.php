<?php

use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Admin\EquipmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('katalog');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/katalog', [ReservationController::class, 'catalog'])->name('katalog');
    Route::get('/zarizeni/{equipment}', [ReservationController::class, 'showEquipment'])->name('zarizeni.show');
    
    Route::get('/rezervace', [ReservationController::class, 'create'])->name('rezervace.create');
    Route::post('/rezervace', [ReservationController::class, 'store'])->name('rezervace.store');
});

Route::middleware(['auth', 'role:spravce'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [EquipmentController::class, 'index'])->name('index');
    
    Route::patch('/rezervace/{reservation}/schvalit', [ReservationController::class, 'approve'])->name('rezervace.approve');
    Route::patch('/rezervace/{reservation}/zamitnout', [ReservationController::class, 'reject'])->name('rezervace.reject');
    
    Route::post('/technika', [EquipmentController::class, 'store'])->name('technika.store');
    Route::put('/technika/{equipment}', [EquipmentController::class, 'update'])->name('technika.update');
});

require __DIR__.'/auth.php';