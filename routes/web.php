<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LgaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Staff\IntakeController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\Staff\RoadblockCaseController;
use App\Http\Controllers\Staff\SearchController;

use Illuminate\Support\Facades\Route;


// Public portal
Route::get('/', [ReportController::class, 'create'])->name('report.create');
Route::post('/report', [ReportController::class, 'store'])->middleware('throttle:report')->name('report.store');
Route::get('/report/received', [ReportController::class, 'received'])->name('report.received');

Route::get('/status', [StatusController::class, 'form'])->name('status.form');
Route::post('/status', [StatusController::class, 'lookup'])->middleware('throttle:status')->name('status.lookup');

Route::get('/states/{state}/lgas', LgaController::class)->whereNumber('state')->name('lgas.index');

// Staff routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('staff')->name('staff.')->group(function () {
        Route::get('/intakes', [IntakeController::class, 'index'])->name('intakes.index');
        Route::get('/intakes/create', [IntakeController::class, 'create'])->name('intakes.create');
        Route::post('/intakes', [IntakeController::class, 'store'])->name('intakes.store');
        Route::get('/intakes/triage', [IntakeController::class, 'triage'])->name('intakes.triage');
        Route::get('/intakes/{intake}', [IntakeController::class, 'show'])->whereNumber('intake')->name('intakes.show');
        Route::get('/intakes/{intake}/edit', [IntakeController::class, 'edit'])->whereNumber('intake')->name('intakes.edit');
        Route::patch('/intakes/{intake}', [IntakeController::class, 'update'])->whereNumber('intake')->name('intakes.update');
        Route::delete('/intakes/{intake}', [IntakeController::class, 'destroy'])->whereNumber('intake')->name('intakes.destroy');

        Route::post('/intakes/{intake}/convert', [IntakeController::class, 'convertToCase'])->whereNumber('intake')->name('intakes.convert');
        Route::post('/intakes/{intake}/dismiss', [IntakeController::class, 'dismiss'])->whereNumber('intake')->name('intakes.dismiss');

        Route::get('/intakes/{intake}/attachments/{attachment}', [IntakeController::class, 'attachment'])
            ->whereNumber(['intake', 'attachment'])
            ->middleware('signed')
            ->name('intakes.attachments.show');



        // Cases CRUD & workflow actions
        Route::get('/cases', [RoadblockCaseController::class, 'index'])->name('cases.index');
        Route::get('/cases/create', [RoadblockCaseController::class, 'create'])->name('cases.create');
        Route::post('/cases', [RoadblockCaseController::class, 'store'])->name('cases.store');
        Route::get('/cases/{case}', [RoadblockCaseController::class, 'show'])->whereNumber('case')->name('cases.show');
        Route::get('/cases/{case}/edit', [RoadblockCaseController::class, 'edit'])->whereNumber('case')->name('cases.edit');
        Route::patch('/cases/{case}', [RoadblockCaseController::class, 'update'])->whereNumber('case')->name('cases.update');
        Route::delete('/cases/{case}', [RoadblockCaseController::class, 'destroy'])->whereNumber('case')->name('cases.destroy');

        Route::post('/cases/{case}/resolve', [RoadblockCaseController::class, 'resolve'])->whereNumber('case')->name('cases.resolve');
        Route::post('/cases/{case}/close', [RoadblockCaseController::class, 'close'])->whereNumber('case')->name('cases.close');
        Route::post('/cases/{case}/reopen', [RoadblockCaseController::class, 'reopen'])->whereNumber('case')->name('cases.reopen');

        // search
        Route::get('/search', [SearchController::class, 'index'])->name('search');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';