<?php

use App\Http\Controllers\AarticleController;
use App\Http\Controllers\Admin\BlogsController;
use App\Http\Controllers\Admin\MessagesController;
use App\Http\Controllers\Admin\ProfilesController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DonarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Public frontend routes
Route::get('/', [AarticleController::class, 'home'])->name('article.home');

Route::get('/donar', [DonarController::class, 'index'])->name('donar.index');
Route::get('/donors', [DonarController::class, 'index'])->name('donors.index');
Route::get('/donar/{id}', [DonarController::class, 'show'])->whereNumber('id')->name('donar.show');
Route::get('/donors/{id}', [DonarController::class, 'show'])->whereNumber('id')->name('donors.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{id}', [BlogController::class, 'show'])->whereNumber('id')->name('blog.show');
Route::post('/blog/{id}/comments', [BlogController::class, 'storeComment'])->whereNumber('id')->name('blog.comments.store');

Route::get('/manuel', [PageController::class, 'manuel'])->name('page.manuel');
Route::get('/manual', [PageController::class, 'manuel'])->name('page.manual');
Route::get('/about-us', [PageController::class, 'about'])->name('page.about');
Route::get('/contact-us', [PageController::class, 'contact'])->name('page.contact');
Route::post('/contact-us', [PageController::class, 'submitContact'])->name('page.contact.submit');

// Authentication routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('auth.login');
Route::post('logout', [LoginController::class, 'logout'])->name('auth.logout');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register'])->name('auth.register');

// Change password routes
Route::get('change_password', [ChangePasswordController::class, 'showChangePasswordForm'])->name('auth.change_password');
Route::patch('change_password', [ChangePasswordController::class, 'changePassword'])->name('auth.change_password.update');

// Password reset routes
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('auth.password.reset');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('auth.password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Authenticated dashboard & admin routes
Route::group(['middleware' => ['auth'], 'prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::resource('roles', RolesController::class);
    Route::post('roles_mass_destroy', [RolesController::class, 'massDestroy'])->name('roles.mass_destroy');

    Route::resource('users', UsersController::class);
    Route::post('users_mass_destroy', [UsersController::class, 'massDestroy'])->name('users.mass_destroy');

    Route::resource('profiles', ProfilesController::class);
    Route::post('profiles_mass_destroy', [ProfilesController::class, 'massDestroy'])->name('profiles.mass_destroy');
    Route::post('profiles_restore/{id}', [ProfilesController::class, 'restore'])->whereNumber('id')->name('profiles.restore');
    Route::delete('profiles_perma_del/{id}', [ProfilesController::class, 'perma_del'])->whereNumber('id')->name('profiles.perma_del');

    Route::resource('blogs', BlogsController::class);
    Route::post('blogs_mass_destroy', [BlogsController::class, 'massDestroy'])->name('blogs.mass_destroy');
    Route::post('blogs_restore/{id}', [BlogsController::class, 'restore'])->whereNumber('id')->name('blogs.restore');
    Route::delete('blogs_perma_del/{id}', [BlogsController::class, 'perma_del'])->whereNumber('id')->name('blogs.perma_del');

    Route::resource('messages', MessagesController::class)->only(['index', 'show', 'destroy']);
});
