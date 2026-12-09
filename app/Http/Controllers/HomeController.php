<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)->with('category')->get();
        $categories = Category::all();
        $milkTeaProducts = Product::whereHas('category', function($query) {
            $query->where('name', 'Milk Tea');
        })->get();
        $signatureTeaProducts = Product::whereHas('category', function($query) {
            $query->where('name', 'Signature Tea');
        })->get();
        $fruityTeaProducts = Product::whereHas('category', function($query) {
            $query->where('name', 'Fruity Tea');
        })->get();
        
        return view('home', compact('featuredProducts', 'categories', 'milkTeaProducts', 'signatureTeaProducts', 'fruityTeaProducts'));
    }

    public function about()
    {
        return view('about');
    }

    public function products()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();
        
        return view('products.index', compact('products', 'categories'));
    }

    public function productsByCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)->get();
        $categories = Category::all();
        
        return view('products.category', compact('products', 'category', 'categories'));
    }

    public function productDetail($slug)
    {
        $product = Product::where('slug', $slug)->with('category')->firstOrFail();
        $relatedProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $product->id)
                                  ->get();
        
        return view('products.detail', compact('product', 'relatedProducts'));
    }
}