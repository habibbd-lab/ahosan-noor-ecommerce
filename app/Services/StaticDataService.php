<?php

namespace App\Services;

class StaticDataService
{
    protected static ?array $products = null;
    protected static ?array $categories = null;
    protected static ?array $brands = null;
    protected static ?array $banners = null;
    protected static ?array $reviews = null;
    protected static ?array $settings = null;

    protected static function loadJson(string $filename): array
    {
        $path = resource_path("data/{$filename}.json");
        if (!file_exists($path)) {
            return [];
        }
        $json = file_get_contents($path);
        return json_decode($json, true) ?? [];
    }

    public static function getProducts(): array
    {
        if (self::$products === null) {
            self::$products = self::loadJson('products');
        }
        return self::$products;
    }

    public static function getProductBySlug(string $slug): ?array
    {
        $products = self::getProducts();
        foreach ($products as $product) {
            if (($product['slug'] ?? '') === $slug) {
                return $product;
            }
        }
        return null;
    }

    public static function getProductById(int $id): ?array
    {
        $products = self::getProducts();
        foreach ($products as $product) {
            if (($product['id'] ?? 0) === $id) {
                return $product;
            }
        }
        return null;
    }

    public static function getCategories(): array
    {
        if (self::$categories === null) {
            self::$categories = self::loadJson('categories');
        }
        return self::$categories;
    }

    public static function getCategoryBySlug(string $slug): ?array
    {
        $categories = self::getCategories();
        foreach ($categories as $cat) {
            if (($cat['slug'] ?? '') === $slug) {
                return $cat;
            }
        }
        return null;
    }

    public static function getBrands(): array
    {
        if (self::$brands === null) {
            self::$brands = self::loadJson('brands');
        }
        return self::$brands;
    }

    public static function getBanners(): array
    {
        if (self::$banners === null) {
            self::$banners = self::loadJson('banners');
        }
        return self::$banners;
    }

    public static function getReviews(): array
    {
        if (self::$reviews === null) {
            self::$reviews = self::loadJson('reviews');
        }
        return self::$reviews;
    }

    public static function getSettings(): array
    {
        if (self::$settings === null) {
            self::$settings = self::loadJson('settings');
        }
        return self::$settings;
    }

    public static function getFeaturedProducts(int $limit = 8): array
    {
        $products = array_filter(self::getProducts(), fn($p) => !empty($p['featured']));
        return array_slice(array_values($products), 0, $limit);
    }

    public static function getBestSellers(int $limit = 8): array
    {
        $products = array_filter(self::getProducts(), fn($p) => !empty($p['bestseller']));
        return array_slice(array_values($products), 0, $limit);
    }

    public static function getNewArrivals(int $limit = 8): array
    {
        $products = array_filter(self::getProducts(), fn($p) => !empty($p['new_arrival']));
        if (empty($products)) {
            $products = self::getProducts();
        }
        return array_slice(array_values($products), 0, $limit);
    }

    public static function getFlashDeals(int $limit = 8): array
    {
        $products = array_filter(self::getProducts(), fn($p) => ($p['discount_percentage'] ?? 0) >= 18);
        return array_slice(array_values($products), 0, $limit);
    }
}
