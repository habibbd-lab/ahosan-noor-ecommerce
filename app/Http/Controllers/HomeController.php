<?php

namespace App\Http\Controllers;

use App\Services\StaticDataService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $banners = StaticDataService::getBanners();
        $categories = StaticDataService::getCategories();
        $featuredProducts = StaticDataService::getFeaturedProducts(8);
        $bestSellers = StaticDataService::getBestSellers(8);
        $newArrivals = StaticDataService::getNewArrivals(8);
        $flashDeals = StaticDataService::getFlashDeals(8);
        $brands = StaticDataService::getBrands();
        $reviews = StaticDataService::getReviews();
        $settings = StaticDataService::getSettings();
        $allProducts = StaticDataService::getProducts();

        return view('home.index', compact(
            'banners',
            'categories',
            'featuredProducts',
            'bestSellers',
            'newArrivals',
            'flashDeals',
            'brands',
            'reviews',
            'settings',
            'allProducts'
        ));
    }
}
