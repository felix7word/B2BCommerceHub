<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Message;
use App\Models\PageView;

class FrontendController extends Controller
{
    public function index()
    {
        // 记录页面浏览
        $this->recordPageView('/');
        
        $categories = Category::where('status', true)->orderBy('sort_order')->get();
        $products = Product::where('status', true)->orderBy('sort_order')->take(8)->get();
        
        return view('frontend.index', compact('categories', 'products'));
    }
    
    public function products($categorySlug = null)
    {
        // 记录页面浏览
        $this->recordPageView('/products/' . $categorySlug);
        
        $categories = Category::where('status', true)->orderBy('sort_order')->get();
        
        if ($categorySlug) {
            $category = Category::where('slug', $categorySlug)->firstOrFail();
            $products = $category->products()->where('status', true)->orderBy('sort_order')->paginate(12);
        } else {
            $products = Product::where('status', true)->orderBy('sort_order')->paginate(12);
        }
        
        return view('frontend.products', compact('categories', 'products', 'categorySlug'));
    }
    
    public function product($slug)
    {
        // 记录页面浏览
        $this->recordPageView('/product/' . $slug);
        
        $product = Product::where('slug', $slug)->firstOrFail();
        
        // 增加浏览次数
        $product->increment('view_count');
        
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', true)
            ->take(4)->get();
        
        return view('frontend.product', compact('product', 'relatedProducts'));
    }
    
    public function contact()
    {
        // 记录页面浏览
        $this->recordPageView('/contact');
        
        return view('frontend.contact');
    }
    
    public function sendMessage(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required'
        ]);
        
        Message::create($request->all());
        
        return redirect()->back()->with('success', 'Message sent successfully!');
    }
    
    private function recordPageView($page)
    {
        PageView::create([
            'page' => $page,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'referer' => request()->headers->get('referer')
        ]);
    }
}
