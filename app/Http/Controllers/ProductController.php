<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProductController extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (Auth::check() && (string)Auth::user()->role_id === '2') {
                    return redirect()->route('dashboard.index')->with('error', 'អ្នកគ្មានសិទ្ធិចូលទៅកាន់ទំព័រនេះឡើយ!');
                }
                return $next($request);
            }),
        ];
    }

    public function index(Request $request)
    {

        $query = Product::with('category')->whereHas('category', function ($q) {
            $q->where('status', 1);
        });

        // មុខងារស្វែងរក (Search functionality)
        if ($request->filled('search')) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . request('search') . '%')
                    ->orWhere('barcode', 'like', '%' . request('search') . '%')
                    ->orWhereHas('category', function ($cq) {
                        $cq->where('name', 'like', '%' . request('search') . '%');
                    });
            });
        }

        // រៀបចំតាមផលិតផលដែលចូលថ្មីមុន និងធ្វើ Pagination
        $products = $query->latest()->paginate(5);

        // ទាញយកប្រភេទដែលសកម្មសម្រាប់បង្ហាញក្នុង Select Option (Modal បន្ថែម/កែប្រែ)
        $categories = Category::where('status', 1)->orderBy('name')->get();

        return view('pages.products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'   => 'nullable|exists:categories,id',
            'barcode'       => 'nullable|unique:products,barcode',
            'name'          => 'required|max:255',
            'cost_price'    => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_qty'     => 'required|integer|min:0',
            'alert_qty'     => 'required|integer|min:0',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'        => 'required|in:active,inactive'
        ]);

        $filename = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
        }

        Product::create([
            'category_id'   => $request->category_id,
            'barcode'       => $request->barcode,
            'name'          => $request->name,
            'cost_price'    => $request->cost_price,
            'selling_price' => $request->selling_price,
            'stock_qty'     => $request->stock_qty,
            'alert_qty'     => $request->alert_qty,
            'image'         => $filename,
            'status'        => $request->status,
        ]);

        return redirect()->back()->with('success', 'បន្ថែមផលិតផលជោគជ័យ');
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id'   => 'nullable|exists:categories,id',
            'barcode'       => 'nullable|unique:products,barcode,' . $id,
            'name'          => 'required|max:255',
            'cost_price'    => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_qty'     => 'required|integer|min:0',
            'alert_qty'     => 'required|integer|min:0',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'        => 'required|in:active,inactive'
        ]);

        $filename = $product->image;

        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
                unlink(public_path('uploads/products/' . $product->image));
            }

            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
        }

        $product->update([
            'category_id'   => $request->category_id,
            'barcode'       => $request->barcode,
            'name'          => $request->name,
            'cost_price'    => $request->cost_price,
            'selling_price' => $request->selling_price,
            'stock_qty'     => $request->stock_qty,
            'alert_qty'     => $request->alert_qty,
            'image'         => $filename,
            'status'        => $request->status,
        ]);

        return redirect()->back()->with('success', 'កែប្រែជោគជ័យ');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
            unlink(public_path('uploads/products/' . $product->image));
        }

        $product->delete();

        return redirect()->back()->with('success', 'លុបជោគជ័យ');
    }
}
