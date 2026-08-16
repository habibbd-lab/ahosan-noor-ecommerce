<?php

namespace App\Http\Controllers;

use App\Services\StaticDataService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = StaticDataService::getProductBySlug($slug);

        if (!$product) {
            abort(404, 'Product not found');
        }

        $allProducts = StaticDataService::getProducts();
        $relatedProducts = [];
        if (!empty($product['related_products'])) {
            foreach ($product['related_products'] as $relId) {
                $relItem = StaticDataService::getProductById($relId);
                if ($relItem) {
                    $relatedProducts[] = $relItem;
                }
            }
        }

        // Fallback related products if none defined
        if (count($relatedProducts) < 4) {
            foreach ($allProducts as $item) {
                if ($item['id'] !== $product['id'] && ($item['category_slug'] ?? '') === ($product['category_slug'] ?? '')) {
                    if (!in_array($item, $relatedProducts)) {
                        $relatedProducts[] = $item;
                    }
                }
                if (count($relatedProducts) >= 4) break;
            }
        }

        $reviews = StaticDataService::getReviews();
        $productReviews = array_filter($reviews, fn($r) => ($r['product_id'] ?? 0) == $product['id']);
        if (empty($productReviews)) {
            // Default sample review if none custom
            $productReviews = [
                [
                    "id" => 999,
                    "user_name" => "Abdullah Rahman",
                    "rating" => 5,
                    "date" => "2026-08-12",
                    "title" => "Excellent quality & fast delivery!",
                    "comment" => "Alhamdulillah, the product exceeded my expectations. Very fast shipping and original packaging."
                ]
            ];
        }

        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();

        return view('products.show', compact('product', 'relatedProducts', 'productReviews', 'categories', 'settings', 'allProducts'));
    }
}
