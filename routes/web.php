<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

// Public Routes - No Authentication Required
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Article routes - Public
Route::get('/article/{article:slug}', [App\Http\Controllers\ArticleController::class, 'show'])->name('article.show');

// Category routes - Public
Route::get('/category/{category:slug}', [App\Http\Controllers\CategoryController::class, 'show'])->name('category.show');

// Search - Public
Route::get('/search', [App\Http\Controllers\SearchController::class, 'index'])->name('search');

// Comments - Public (can be posted by anyone)
Route::post('/comments', [App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');

// Static pages - Public
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');

// Public Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Public logout route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Authentication Routes
Route::prefix('adminnusapass')->name('admin.')->group(function () {
    // Admin login routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showAdminLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'adminLogin'])->name('login.post');
    });
    
    // Admin logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
    
    // Admin Profile
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
        Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    });
});

// Development/Test Routes
Route::middleware('web')->group(function () {
    Route::view('/test-animations', 'test-animations')->name('test.animations');
    Route::view('/test-dark-mode', 'test-dark-mode')->name('test.dark-mode');
});
