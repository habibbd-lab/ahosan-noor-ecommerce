<?php

namespace App\Http\Controllers;

use App\Services\StaticDataService;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $products = StaticDataService::getProducts();
        $categories = StaticDataService::getCategories();
        $brands = StaticDataService::getBrands();
        $settings = StaticDataService::getSettings();

        // Selected filter values for initial page load if query params passed
        $selectedCategory = $request->query('category', '');
        $selectedSubcategory = $request->query('subcategory', '');
        $searchQuery = $request->query('search', '');
        $sort = $request->query('sort', 'default');

        return view('products.index', compact(
            'products',
            'categories',
            'brands',
            'settings',
            'selectedCategory',
            'selectedSubcategory',
            'searchQuery',
            'sort'
        ));
    }

    public function deals()
    {
        $products = StaticDataService::getFlashDeals(16);
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        $pageTitle = "Flash Deals & Special Offers";

        return view('products.index', compact('products', 'categories', 'settings', 'pageTitle'));
    }

    public function newArrivals()
    {
        $products = StaticDataService::getNewArrivals(16);
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        $pageTitle = "New Arrivals Collection";

        return view('products.index', compact('products', 'categories', 'settings', 'pageTitle'));
    }

    public function bestSellers()
    {
        $products = StaticDataService::getBestSellers(16);
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        $pageTitle = "Best Selling Islamic Products";

        return view('products.index', compact('products', 'categories', 'settings', 'pageTitle'));
    }
}
