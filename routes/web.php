<?php

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

$staticPreviewMiddleware = [
    StartSession::class,
    ShareErrorsFromSession::class,
    ValidateCsrfToken::class,
];

Route::view('/', 'pages.landing')
    ->withoutMiddleware($staticPreviewMiddleware);

Route::view('/dashboard', 'pages.dashboard')
    ->withoutMiddleware($staticPreviewMiddleware)
    ->name('dashboard');

Route::view('/attendance', 'pages.attendance')
    ->withoutMiddleware($staticPreviewMiddleware)
    ->name('attendance');

Route::view('/members', 'pages.members')
    ->withoutMiddleware($staticPreviewMiddleware)
    ->name('members');

Route::view('/music', 'pages.music')
    ->withoutMiddleware($staticPreviewMiddleware)
    ->name('music');

Route::redirect('/pdfs', '/music')
    ->withoutMiddleware($staticPreviewMiddleware);

Route::view('/downloads', 'pages.downloads')
    ->withoutMiddleware($staticPreviewMiddleware)
    ->name('downloads');

Route::view('/workspace', 'pages.workspace')
    ->withoutMiddleware($staticPreviewMiddleware)
    ->name('workspace');

Route::view('/instruments', 'pages.instruments')
    ->withoutMiddleware($staticPreviewMiddleware)
    ->name('instruments');

Route::view('/inventory', 'pages.inventory')
    ->withoutMiddleware($staticPreviewMiddleware)
    ->name('inventory');

Route::view('/assets', 'pages.assets')
    ->withoutMiddleware($staticPreviewMiddleware)
    ->name('assets');

Route::view('/inspections', 'pages.inspections')
    ->withoutMiddleware($staticPreviewMiddleware)
    ->name('inspections');

Route::view('/settings', 'pages.settings')
    ->withoutMiddleware($staticPreviewMiddleware)
    ->name('settings');
