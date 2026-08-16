<?php

namespace App\Http\Controllers;

use App\Services\StaticDataService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        $allProducts = StaticDataService::getProducts();

        return view('cart.index', compact('categories', 'settings', 'allProducts'));
    }
}
