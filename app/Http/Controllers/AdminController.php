<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StaticDataService;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = StaticDataService::getDashboardStats();
        $recentOrders = array_slice(StaticDataService::getOrders(), 0, 5);
        $topProducts = StaticDataService::getTopSellingProducts(5);
        $lowStockProducts = StaticDataService::getLowStockProducts(5);
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();

        // Sample sales chart data (Last 7 Days)
        $salesChart = [
            'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            'revenue' => [12500, 18400, 15200, 22800, 31000, 42500, 38900],
            'orders' => [14, 22, 18, 26, 35, 48, 41]
        ];

        // Category distribution data
        $categoryChart = [
            'labels' => array_slice(array_column($categories, 'name'), 0, 5),
            'data' => [35, 25, 20, 12, 8]
        ];

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'topProducts',
            'lowStockProducts',
            'categories',
            'settings',
            'salesChart',
            'categoryChart'
        ));
    }

    public function products()
    {
        $products = StaticDataService::getProducts();
        $categories = StaticDataService::getCategories();
        return view('admin.products', compact('products', 'categories'));
    }

    public function categories()
    {
        $categories = StaticDataService::getCategories();
        return view('admin.categories', compact('categories'));
    }

    public function orders()
    {
        $orders = StaticDataService::getOrders();
        return view('admin.orders', compact('orders'));
    }

    public function customers()
    {
        $customers = StaticDataService::getCustomers();
        return view('admin.customers', compact('customers'));
    }

    public function coupons()
    {
        $coupons = StaticDataService::getCoupons();
        return view('admin.coupons', compact('coupons'));
    }

    public function reviews()
    {
        $reviews = StaticDataService::getReviews();
        $products = StaticDataService::getProducts();
        return view('admin.reviews', compact('reviews', 'products'));
    }

    public function banners()
    {
        $bannerData = StaticDataService::getBanners();
        $banners = array_merge(
            $bannerData['hero_sliders'] ?? [],
            $bannerData['promo_banners'] ?? []
        );
        return view('admin.banners', compact('banners'));
    }

    public function reports()
    {
        $stats = StaticDataService::getDashboardStats();
        $orders = StaticDataService::getOrders();
        $categories = StaticDataService::getCategories();
        return view('admin.reports', compact('stats', 'orders', 'categories'));
    }

    public function settings()
    {
        $settings = StaticDataService::getSettings();
        return view('admin.settings', compact('settings'));
    }

    public function storeManagement()
    {
        $stats = StaticDataService::getDashboardStats();
        $lowStockProducts = StaticDataService::getLowStockProducts(10);
        return view('admin.store-management', compact('stats', 'lowStockProducts'));
    }
}
