<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Message;
use App\Models\PageView;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin')->except(['login', 'authenticate']);
    }
    
    public function login()
    {
        return view('admin.login');
    }
    
    public function authenticate(Request $request)
    {
        // 简单的登录验证，实际项目中应该使用Laravel的认证系统
        if ($request->email === 'admin@example.com' && $request->password === 'password') {
            // 这里应该使用Laravel的认证系统，这里只是临时实现
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard');
        }
        
        return redirect()->back()->with('error', 'Invalid credentials');
    }
    
    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect()->route('admin.login');
    }
    
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalMessages = Message::count();
        $unreadMessages = Message::where('read', false)->count();
        $totalPageViews = PageView::count();
        
        $recentPageViews = PageView::orderBy('created_at', 'desc')->take(10)->get();
        
        return view('admin.dashboard', compact('totalProducts', 'totalMessages', 'unreadMessages', 'totalPageViews', 'recentPageViews'));
    }
    
    // Category Management
    public function categories()
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.categories', compact('categories'));
    }
    
    public function addCategory(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required',
                'slug' => 'required|unique:categories'
            ]);
            
            Category::create($request->all());
            return redirect()->back()->with('success', 'Category added successfully');
        }
        
        return view('admin.add_category');
    }
    
    public function editCategory($id, Request $request)
    {
        $category = Category::findOrFail($id);
        
        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required',
                'slug' => 'required|unique:categories,slug,' . $id
            ]);
            
            $category->update($request->all());
            return redirect()->route('admin.categories')->with('success', 'Category updated successfully');
        }
        
        return view('admin.edit_category', compact('category'));
    }
    
    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->back()->with('success', 'Category deleted successfully');
    }
    
    // Product Management
    public function products()
    {
        $products = Product::with('category')->orderBy('sort_order')->get();
        return view('admin.products', compact('products'));
    }
    
    public function addProduct(Request $request)
    {
        $categories = Category::where('status', true)->get();
        
        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required',
                'slug' => 'required|unique:products',
                'category_id' => 'required',
                'price' => 'required|numeric',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);
            
            $imagePath = $request->file('image')->store('products', 'public');
            
            $data = $request->all();
            if ($request->has('features')) {
                $data['features'] = array_filter(explode(PHP_EOL, $request->features));
            }
            
            $product = new Product($data);
            $product->image = $imagePath;
            $product->save();
            
            return redirect()->route('admin.products')->with('success', 'Product added successfully');
        }
        
        return view('admin.add_product', compact('categories'));
    }
    
    public function editProduct($id, Request $request)
    {
        $product = Product::findOrFail($id);
        $categories = Category::where('status', true)->get();
        
        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required',
                'slug' => 'required|unique:products,slug,' . $id,
                'category_id' => 'required',
                'price' => 'required|numeric',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);
            
            if ($request->hasFile('image')) {
                // Delete old image
                if ($product->image) {
                    Storage::delete('public/' . $product->image);
                }
                // Upload new image
                $imagePath = $request->file('image')->store('products', 'public');
                $product->image = $imagePath;
            }
            
            $data = $request->all();
            if ($request->has('features')) {
                $data['features'] = array_filter(explode(PHP_EOL, $request->features));
            }
            
            $product->update($data);
            return redirect()->route('admin.products')->with('success', 'Product updated successfully');
        }
        
        return view('admin.edit_product', compact('product', 'categories'));
    }
    
    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        
        // Delete image
        if ($product->image) {
            Storage::delete('public/' . $product->image);
        }
        
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully');
    }
    
    // Message Management
    public function messages()
    {
        $messages = Message::orderBy('created_at', 'desc')->get();
        return view('admin.messages', compact('messages'));
    }
    
    public function markMessageAsRead($id)
    {
        $message = Message::findOrFail($id);
        $message->update(['read' => true]);
        return redirect()->back();
    }
    
    public function exportMessages()
    {
        $messages = Message::all();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=messages.csv',
        ];
        
        $callback = function() use ($messages) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Email', 'Company', 'Phone', 'Message', 'Read', 'Created At']);
            
            foreach ($messages as $message) {
                fputcsv($file, [
                    $message->id,
                    $message->name,
                    $message->email,
                    $message->company,
                    $message->phone,
                    $message->message,
                    $message->read ? 'Yes' : 'No',
                    $message->created_at
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    // Page Views
    public function pageViews()
    {
        $pageViews = PageView::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.page_views', compact('pageViews'));
    }
}
