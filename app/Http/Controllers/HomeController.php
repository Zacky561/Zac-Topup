<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('home', compact('categories'));
    }

    public function detail($slug)
    {
        $category = Category::where('slug', $slug)->with('products')->firstOrFail();

        return view('detail', compact('category'));
    }
}
