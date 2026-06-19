<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\EntityController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InboxController;
use Illuminate\Support\Facades\Route;

// Rotas de autenticação (guest = não logado)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Rota de logout (requer auth)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rotas protegidas (requer login)
Route::middleware('auth')->group(function () {

    // Home / Dashboard
    Route::get('/', [TicketController::class, 'index'])->name('home');

    // Tickets (todos os utilizadores autenticados)
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/change-status', [TicketController::class, 'changeStatus'])->name('tickets.change-status');
    Route::post('/tickets/{ticket}/assign-operator', [TicketController::class, 'assignOperator'])->name('tickets.assign-operator');
    Route::resource('tickets', TicketController::class);

    // Entidades (apenas operadores)
    Route::middleware('is_operator')->group(function () {
        Route::resource('entities', EntityController::class);

        // Contactos (apenas operadores)
        Route::resource('contacts', ContactController::class);

        // Inboxes (apenas operadores)
        Route::resource('inboxes', InboxController::class);
    });
});
