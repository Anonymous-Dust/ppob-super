<?php
/** @var \App\Core\Router $router */

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Controllers\TransactionController;
use App\Controllers\DepositController;
use App\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Controllers\Admin\ProductController as AdminProductController;
use App\Controllers\Admin\UserController as AdminUserController;
use App\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Controllers\Admin\DepositController as AdminDepositController;
use App\Controllers\Api\ProductController as ApiProductController;
use App\Controllers\Api\H2HController as ApiH2HController;

// Public
$router->get('/', [HomeController::class, 'index']);

// Auth
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);

// User (authenticated)
$router->group(['middleware' => ['AuthMiddleware']], function ($r) {
    $r->get('/dashboard', [UserController::class, 'dashboard']);
    $r->get('/profile', [UserController::class, 'profile']);
    $r->post('/profile', [UserController::class, 'updateProfile']);
    $r->post('/profile/api-key', [UserController::class, 'rotateApiKey']);

    $r->get('/catalog', [TransactionController::class, 'catalog']);
    $r->get('/catalog/{category}', [TransactionController::class, 'category']);
    $r->get('/buy/{code}', [TransactionController::class, 'showBuy']);
    $r->post('/buy/{code}', [TransactionController::class, 'buy']);
    $r->get('/history', [TransactionController::class, 'history']);
    $r->get('/transaction/{ref}', [TransactionController::class, 'show']);

    $r->get('/deposit', [DepositController::class, 'index']);
    $r->post('/deposit', [DepositController::class, 'create']);
    $r->get('/deposit/{ref}', [DepositController::class, 'show']);
});

// Admin
$router->group(['prefix' => '/admin', 'middleware' => ['AdminMiddleware']], function ($r) {
    $r->get('', [AdminDashboardController::class, 'index']);
    $r->get('/products', [AdminProductController::class, 'index']);
    $r->get('/products/create', [AdminProductController::class, 'create']);
    $r->post('/products/create', [AdminProductController::class, 'store']);
    $r->get('/products/{id}/edit', [AdminProductController::class, 'edit']);
    $r->post('/products/{id}/edit', [AdminProductController::class, 'update']);
    $r->post('/products/{id}/delete', [AdminProductController::class, 'delete']);

    $r->get('/users', [AdminUserController::class, 'index']);
    $r->get('/users/{id}/edit', [AdminUserController::class, 'edit']);
    $r->post('/users/{id}/edit', [AdminUserController::class, 'update']);
    $r->post('/users/{id}/topup', [AdminUserController::class, 'topup']);

    $r->get('/transactions', [AdminTransactionController::class, 'index']);
    $r->get('/transactions/{id}', [AdminTransactionController::class, 'show']);
    $r->post('/transactions/{id}/status', [AdminTransactionController::class, 'updateStatus']);

    $r->get('/deposits', [AdminDepositController::class, 'index']);
    $r->post('/deposits/{id}/approve', [AdminDepositController::class, 'approve']);
    $r->post('/deposits/{id}/reject', [AdminDepositController::class, 'reject']);
});

// Public API (H2H)
$router->group(['prefix' => '/api', 'middleware' => ['ApiAuthMiddleware']], function ($r) {
    $r->get('/products', [ApiProductController::class, 'index']);
    $r->get('/balance', [ApiH2HController::class, 'balance']);
    $r->post('/transaction', [ApiH2HController::class, 'transaction']);
    $r->get('/transaction/{ref}', [ApiH2HController::class, 'status']);
});
