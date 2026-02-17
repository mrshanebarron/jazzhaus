<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\DashboardController;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');

// Events & Tickets
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/{id}/checkout', [EventController::class, 'checkout'])->name('events.checkout');
Route::get('/events/{id}/confirmation', [EventController::class, 'confirmation'])->name('events.confirmation');

// Menu
Route::get('/menu', [MenuController::class, 'index'])->name('menu');

// Admin Dashboard
Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/events', [DashboardController::class, 'events'])->name('admin.events');
Route::get('/admin/tickets', [DashboardController::class, 'tickets'])->name('admin.tickets');
Route::get('/admin/reservations', [DashboardController::class, 'reservations'])->name('admin.reservations');
