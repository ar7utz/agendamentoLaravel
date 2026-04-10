<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BarberPanelController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [BookingController::class, 'create'])->name('home');

Route::get('/agendamento', [BookingController::class, 'create'])->name('agendamento.create');
Route::post('/agendamento', [BookingController::class, 'store'])->name('agendamentos.store');
Route::get('/agendamento/disponibilidade/datas', [BookingController::class, 'availableDates'])->name('agendamentos.available-dates');
Route::get('/agendamento/disponibilidade/agenda-dia', [BookingController::class, 'availableScheduleByDate'])->name('agendamentos.available-by-date');

Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
Route::post('/admin/barbeiros', [AdminController::class, 'storeBarber'])->name('admin.barbers.store');
Route::put('/admin/barbeiros/{barbeiro}', [AdminController::class, 'updateBarber'])->name('admin.barbers.update');
Route::delete('/admin/barbeiros/{barbeiro}', [AdminController::class, 'destroyBarber'])->name('admin.barbers.destroy');

Route::post('/admin/servicos', [AdminController::class, 'storeService'])->name('admin.services.store');
Route::put('/admin/servicos/{servico}', [AdminController::class, 'updateService'])->name('admin.services.update');
Route::delete('/admin/servicos/{servico}', [AdminController::class, 'destroyService'])->name('admin.services.destroy');

Route::post('/admin/configuracoes/dias-funcionamento', [AdminController::class, 'updateWorkingDays'])->name('admin.settings.working-days.update');

Route::get('/barbeiro/{barbeiro}/painel', [BarberPanelController::class, 'show'])->name('barbeiro.painel');
