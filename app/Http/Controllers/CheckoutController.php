<?php

namespace App\Http\Controllers;

use App\Services\StaticDataService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        $allProducts = StaticDataService::getProducts();

        return view('checkout.index', compact('categories', 'settings', 'allProducts'));
    }

    public function success(Request $request)
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        $orderId = "ORD-" . date('Ymd') . "-" . rand(1000, 9999);

        return view('checkout.success', compact('categories', 'settings', 'orderId'));
    }
}
