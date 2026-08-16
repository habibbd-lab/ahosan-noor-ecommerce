<?php

namespace App\Http\Controllers;

use App\Services\StaticDataService;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        return view('pages.about', compact('categories', 'settings'));
    }

    public function contact()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        return view('pages.contact', compact('categories', 'settings'));
    }

    public function faq()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        return view('pages.faq', compact('categories', 'settings'));
    }

    public function privacy()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        return view('pages.privacy-policy', compact('categories', 'settings'));
    }

    public function terms()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        return view('pages.terms', compact('categories', 'settings'));
    }

    public function shipping()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        return view('pages.shipping-policy', compact('categories', 'settings'));
    }

    public function returnPolicy()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        return view('pages.return-policy', compact('categories', 'settings'));
    }

    public function login()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        return view('auth.login', compact('categories', 'settings'));
    }

    public function register()
    {
        $categories = StaticDataService::getCategories();
        $settings = StaticDataService::getSettings();
        return view('auth.register', compact('categories', 'settings'));
    }
}
