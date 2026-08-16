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
            $rawProducts = self::loadJson('products');
            self::$products = array_map(function ($p) {
                $primaryImage = $p['image'] ?? ($p['images'][0] ?? 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=600');
                $p['image'] = $primaryImage;
                if (empty($p['images'])) {
                    $p['images'] = [$primaryImage];
                }
                $p['sku'] = $p['sku'] ?? $p['SKU'] ?? ('BK-ALB-00' . ($p['id'] ?? 1));
                $p['stock_quantity'] = $p['stock_quantity'] ?? $p['stock_qty'] ?? 25;
                $p['reviews_count'] = $p['reviews_count'] ?? $p['review_count'] ?? 10;
                $p['category_name'] = $p['category_name'] ?? $p['category'] ?? 'Islamic Goods';
                $p['original_price'] = $p['original_price'] ?? $p['price'] ?? 0;
                return $p;
            }, $rawProducts);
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

    protected static ?array $orders = null;
    protected static ?array $customers = null;
    protected static ?array $coupons = null;

    public static function getOrders(): array
    {
        if (self::$orders === null) {
            self::$orders = self::loadJson('orders');
        }
        return self::$orders;
    }

    public static function getCustomers(): array
    {
        if (self::$customers === null) {
            self::$customers = self::loadJson('customers');
        }
        return self::$customers;
    }

    public static function getCoupons(): array
    {
        if (self::$coupons === null) {
            self::$coupons = self::loadJson('coupons');
        }
        return self::$coupons;
    }

    public static function getLowStockProducts(int $threshold = 15): array
    {
        $products = self::getProducts();
        $lowStock = array_filter($products, fn($p) => ($p['stock_quantity'] ?? 0) <= $threshold);
        return array_values($lowStock);
    }

    public static function getTopSellingProducts(int $limit = 5): array
    {
        $products = self::getProducts();
        usort($products, fn($a, $b) => ($b['reviews_count'] ?? 0) <=> ($a['reviews_count'] ?? 0));
        return array_slice($products, 0, $limit);
    }

    public static function getDashboardStats(): array
    {
        $orders = self::getOrders();
        $products = self::getProducts();
        $customers = self::getCustomers();

        $totalRevenue = array_reduce($orders, fn($sum, $o) => $sum + ($o['total'] ?? 0), 0);
        $totalOrders = count($orders);
        $totalProducts = count($products);
        $totalCustomers = count($customers);

        $pendingOrders = count(array_filter($orders, fn($o) => strtolower($o['order_status'] ?? '') === 'pending'));
        $processingOrders = count(array_filter($orders, fn($o) => strtolower($o['order_status'] ?? '') === 'processing'));
        $deliveredOrders = count(array_filter($orders, fn($o) => strtolower($o['order_status'] ?? '') === 'delivered'));

        return [
            'total_revenue' => $totalRevenue,
            'revenue_growth' => '+18.4%',
            'total_orders' => $totalOrders,
            'orders_growth' => '+12.6%',
            'total_products' => $totalProducts,
            'low_stock_count' => count(self::getLowStockProducts(15)),
            'total_customers' => $totalCustomers,
            'customers_growth' => '+9.2%',
            'pending_orders' => $pendingOrders,
            'processing_orders' => $processingOrders,
            'delivered_orders' => $deliveredOrders,
            'avg_order_value' => $totalOrders > 0 ? round($totalRevenue / $totalOrders) : 0,
        ];
    }
}
