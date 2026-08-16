<?php

namespace App\Http\Controllers;

use App\Services\StaticDataService;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function profile()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        $allProducts = StaticDataService::getProducts();

        return view('account.index', compact('categories', 'settings', 'allProducts'));
    }

    public function orders()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();

        // Sample demo orders
        $orders = [
            [
                "id" => "ORD-20260815-4821",
                "date" => "2026-08-15",
                "items_count" => 3,
                "total" => 3440,
                "status" => "Processing",
                "payment_method" => "Cash on Delivery",
                "shipping_address" => "House 42, Road 11, Banani, Dhaka"
            ],
            [
                "id" => "ORD-20260720-9102",
                "date" => "2026-07-20",
                "items_count" => 1,
                "total" => 1550,
                "status" => "Delivered",
                "payment_method" => "bKash Demo",
                "shipping_address" => "House 42, Road 11, Banani, Dhaka"
            ]
        ];

        return view('account.orders', compact('categories', 'settings', 'orders'));
    }

    public function orderDetail($id)
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        $allProducts = StaticDataService::getProducts();

        $order = [
            "id" => $id,
            "date" => "2026-08-15",
            "status" => "Processing",
            "payment_method" => "Cash on Delivery",
            "payment_status" => "Pending",
            "customer_name" => "Ahmed Zubair",
            "email" => "ahmed.zubair@example.com",
            "phone" => "+880 1711-223344",
            "address" => "House 42, Road 11, Block D, Banani",
            "city" => "Dhaka",
            "area" => "Banani",
            "subtotal" => 3360,
            "shipping" => 80,
            "discount" => 0,
            "total" => 3440,
            "items" => [
                [
                    "product" => StaticDataService::getProductById(101),
                    "quantity" => 1,
                    "price" => 990
                ],
                [
                    "product" => StaticDataService::getProductById(201),
                    "quantity" => 1,
                    "price" => 1950
                ],
                [
                    "product" => StaticDataService::getProductById(202),
                    "quantity" => 1,
                    "price" => 420
                ]
            ]
        ];

        return view('account.order-detail', compact('categories', 'settings', 'order', 'allProducts'));
    }

    public function wishlist()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        $allProducts = StaticDataService::getProducts();

        return view('account.wishlist', compact('categories', 'settings', 'allProducts'));
    }

    public function compare()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        $allProducts = StaticDataService::getProducts();

        return view('account.compare', compact('categories', 'settings', 'allProducts'));
    }
}
