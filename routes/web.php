<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/donors', [DonorController::class, 'index'])->name('donors.index');
Route::get('/donors/{id}', [DonorController::class, 'show'])->whereNumber('id')->name('donors.show');
Route::get('/donar', [DonorController::class, 'index'])->name('donar.index');
Route::get('/donar/{id}', [DonorController::class, 'show'])->whereNumber('id')->name('donar.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{id}', [BlogController::class, 'show'])->whereNumber('id')->name('blog.show');
Route::post('/blog/{id}/comments', [BlogController::class, 'storeComment'])
    ->whereNumber('id')
    ->middleware('throttle:public-forms')
    ->name('blog.comments.store');

Route::get('/manual', [PageController::class, 'manual'])->name('page.manual');
Route::get('/manuel', [PageController::class, 'manual'])->name('page.manuel');
Route::get('/about-us', [PageController::class, 'about'])->name('page.about');
Route::get('/contact-us', [PageController::class, 'contact'])->name('page.contact');
Route::post('/contact-us', [PageController::class, 'submitContact'])
    ->middleware('throttle:public-forms')
    ->name('page.contact.submit');

// Guest authentication routes
Route::middleware('guest')->group(function (): void {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])
        ->middleware('throttle:login')
        ->name('auth.login');

    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register'])
        ->middleware('throttle:public-forms')
        ->name('auth.register');

    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('auth.password.reset');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:public-forms')
        ->name('auth.password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// Authenticated account & dashboard routes
Route::middleware('auth')->group(function (): void {
    Route::post('logout', [LoginController::class, 'logout'])->name('auth.logout');

    Route::get('change_password', [ChangePasswordController::class, 'showChangePasswordForm'])->name('auth.change_password');
    Route::patch('change_password', [ChangePasswordController::class, 'changePassword'])->name('auth.change_password.update');

    Route::prefix('admin')->as('admin.')->group(function (): void {
        Route::get('/home', [DashboardController::class, 'index'])->name('home');

        // Donor profiles (admins manage all; donors manage their own)
        Route::resource('profiles', ProfileController::class);
        Route::post('profiles_mass_destroy', [ProfileController::class, 'massDestroy'])->name('profiles.mass_destroy');
        Route::post('profiles_restore/{id}', [ProfileController::class, 'restore'])->whereNumber('id')->name('profiles.restore');
        Route::delete('profiles_perma_del/{id}', [ProfileController::class, 'forceDestroy'])->whereNumber('id')->name('profiles.perma_del');

        // Administrator-only management
        Route::middleware('can:admin')->group(function (): void {
            Route::resource('roles', RoleController::class);
            Route::post('roles_mass_destroy', [RoleController::class, 'massDestroy'])->name('roles.mass_destroy');

            Route::resource('users', UserController::class);
            Route::post('users_mass_destroy', [UserController::class, 'massDestroy'])->name('users.mass_destroy');

            Route::resource('blogs', AdminBlogController::class);
            Route::post('blogs_mass_destroy', [AdminBlogController::class, 'massDestroy'])->name('blogs.mass_destroy');
            Route::post('blogs_restore/{id}', [AdminBlogController::class, 'restore'])->whereNumber('id')->name('blogs.restore');
            Route::delete('blogs_perma_del/{id}', [AdminBlogController::class, 'forceDestroy'])->whereNumber('id')->name('blogs.perma_del');

            Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
        });
    });
});
