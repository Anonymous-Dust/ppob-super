<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\View;
use App\Models\Product;

class HomeController
{
    public function index(Request $request): void
    {
        $categories = Product::categories();
        View::send('public', 'home', [
            'title' => 'Beranda',
            'categories' => $categories,
            'isLoggedIn' => Auth::check(),
        ]);
    }
}
