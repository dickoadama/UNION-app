<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Routes publiques
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Routes d'authentification
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Routes protégées pour les utilisateurs authentifiés
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Routes du profil utilisateur
    Route::get('/profile', [App\Http\Controllers\UserController::class, 'profile'])->name('profile.show');
    Route::get('/profile/edit', [App\Http\Controllers\UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\UserController::class, 'updateProfile'])->name('profile.update');
    
    // Routes d'administration (réservées aux administrateurs)
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
        
        // Routes CRUD pour les utilisateurs
        Route::resource('/admin/users', App\Http\Controllers\UserController::class)->names([
            'index' => 'admin.users.index',
            'create' => 'admin.users.create',
            'store' => 'admin.users.store',
            'show' => 'admin.users.show',
            'edit' => 'admin.users.edit',
            'update' => 'admin.users.update',
            'destroy' => 'admin.users.destroy',
        ]);
        
        // Routes CRUD pour les associations
        Route::resource('/admin/associations', App\Http\Controllers\AssociationController::class)->names([
            'index' => 'admin.associations.index',
            'create' => 'admin.associations.create',
            'store' => 'admin.associations.store',
            'show' => 'admin.associations.show',
            'edit' => 'admin.associations.edit',
            'update' => 'admin.associations.update',
            'destroy' => 'admin.associations.destroy',
        ]);
        
        // Routes CRUD pour les rôles
        Route::resource('/admin/roles', App\Http\Controllers\RoleController::class)->names([
            'index' => 'admin.roles.index',
            'create' => 'admin.roles.create',
            'store' => 'admin.roles.store',
            'show' => 'admin.roles.show',
            'edit' => 'admin.roles.edit',
            'update' => 'admin.roles.update',
            'destroy' => 'admin.roles.destroy',
        ]);
    });
    
    // Routes réservées au super admin
    Route::middleware(['super_admin'])->group(function () {
        Route::get('/super-admin/dashboard', function () {
            return view('admin.super_admin');
        })->name('super_admin.dashboard');
        
        // Routes pour gérer les administrateurs
        Route::get('/super-admin/admins', [App\Http\Controllers\UserController::class, 'admins'])->name('super_admin.admins.index');
        Route::get('/super-admin/admins/create', [App\Http\Controllers\UserController::class, 'createAdmin'])->name('super_admin.admins.create');
        Route::post('/super-admin/admins', [App\Http\Controllers\UserController::class, 'storeAdmin'])->name('super_admin.admins.store');
        
        // Routes pour le suivi des utilisateurs
        Route::get('/super-admin/users', [App\Http\Controllers\SuperAdminController::class, 'index'])->name('super_admin.users.index');
        Route::put('/super-admin/users/{user}/role', [App\Http\Controllers\SuperAdminController::class, 'updateUserRole'])->name('super_admin.users.updateRole');
        Route::put('/super-admin/users/{user}/password', [App\Http\Controllers\SuperAdminController::class, 'resetUserPassword'])->name('super_admin.users.resetPassword');
        Route::delete('/super-admin/users/{user}', [App\Http\Controllers\SuperAdminController::class, 'destroyUser'])->name('super_admin.users.destroy');
    });
});
