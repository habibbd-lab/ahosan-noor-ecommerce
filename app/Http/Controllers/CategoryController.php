<?php

namespace App\Http\Controllers;

use App\Services\StaticDataService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        $allProducts = StaticDataService::getProducts();

        return view('categories.index', compact('categories', 'settings', 'allProducts'));
    }

    public function show($slug)
    {
        $category = StaticDataService::getCategoryBySlug($slug);
        if (!$category) {
            abort(404, 'Category not found');
        }

        $allProducts = StaticDataService::getProducts();
        $products = array_filter($allProducts, fn($p) => ($p['category_slug'] ?? '') === $slug);
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        $pageTitle = $category['name'];

        return view('products.index', compact('products', 'categories', 'category', 'settings', 'pageTitle'));
    }

    public function subcategory($catSlug, $subSlug)
    {
        $category = StaticDataService::getCategoryBySlug($catSlug);
        if (!$category) {
            abort(404, 'Category not found');
        }

        $allProducts = StaticDataService::getProducts();
        $products = array_filter($allProducts, fn($p) => ($p['category_slug'] ?? '') === $catSlug && ($p['subcategory_slug'] ?? '') === $subSlug);
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();

        // Find subcategory title
        $subName = ucfirst(str_replace('-', ' ', $subSlug));
        foreach ($category['subcategories'] as $sub) {
            if ($sub['slug'] === $subSlug) {
                $subName = $sub['name'];
                break;
            }
        }
        $pageTitle = $category['name'] . ' - ' . $subName;

        return view('products.index', compact('products', 'categories', 'category', 'settings', 'pageTitle'));
    }
}
