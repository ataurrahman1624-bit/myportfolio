<?php

use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExpertiseController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

// Public portfolio home page & resume download
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/resume', [ResumeController::class, 'download'])->name('resume.download');

// Public contact form submission (CSRF + validation + honeypot + rate limiting)
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

// Admin authentication (no registration or password reset routes)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])
        ->middleware('throttle:login')
        ->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected Admin Panel
Route::middleware('admin')
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');

        Route::get('/messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{contactMessage}', [ContactMessageController::class, 'show'])->name('messages.show');
        Route::patch('/messages/{contactMessage}/toggle-read', [ContactMessageController::class, 'toggleRead'])->name('messages.toggle-read');
        Route::delete('/messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

        $orderedResources = [
            'projects' => [ProjectController::class, 'project'],
            'expertises' => [ExpertiseController::class, 'expertise'],
            'skills' => [SkillController::class, 'skill'],
            'testimonials' => [TestimonialController::class, 'testimonial'],
            'social-links' => [SocialLinkController::class, 'social_link'],
        ];

        foreach ($orderedResources as $uri => [$controller, $param]) {
            Route::resource($uri, $controller)->except(['show']);
            Route::patch("{$uri}/{{$param}}/move/{direction}", [$controller, 'move'])
                ->whereIn('direction', ['up', 'down'])
                ->name("{$uri}.move");
            Route::patch("{$uri}/{{$param}}/toggle", [$controller, 'toggle'])
                ->name("{$uri}.toggle");
        }
    });
