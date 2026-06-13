<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Category;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class PosController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (Auth::check() && (string)Auth::user()->role_id === '3') {
                    return redirect()->route('dashboard.index')->with('error', 'អ្នកគ្មានសិទ្ធិចូលទៅកាន់ទំព័រនេះឡើយ!');
                }
                return $next($request);
            }),
        ];
    }

    public function index(Request $request)
    {
        // បន្ថែម whereHas ដើម្បីពិនិត្យ status របស់ category
        $query = Product::with('category')
            ->where('status', 'active')
            ->where('stock_qty', '>', 0)
            ->whereHas('category', function ($q) {
                $q->where('status', 1); // ត្រងយកតែ Category ដែលមាន status = 1
            });

        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('barcode', 'like', "%$search%");
            });
        }

        // Filter Category
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->get();

        // ចំណាំ៖ នៅកន្លែងនេះ បងគួរតែទាញយកតែ Category ណាដែលមាន status = 1 មកបង្ហាញដែរ
        $categories = Category::where('status', 1)->get();

        $customers = Customer::orderBy('name')->get();

        // AJAX Product Grid
        if ($request->ajax()) {
            return view('pages.pos.partials.product_list', compact('products'))->render();
        }

        return view('layouts.apppos', compact(
            'products',
            'categories',
            'customers'
        ));
    }


    public function store(Request $request)
    {
        $data = $request->json()->all();

        if (empty($data['items'])) {
            return response()->json(['success' => false, 'message' => 'មិនមានទំនិញនៅក្នុងកន្ត្រកឡើយ!']);
        }

        DB::beginTransaction();

        try {
            $sale = new Sale();
            $sale->invoice_no     = 'LSSTORE' . date('ymd') . strtoupper(substr(uniqid(), -4));
            $sale->user_id        = auth()->id();
            $sale->customer_id    = $data['customer_id'] ?: null;
            $sale->total_amount   = $data['grand_total'];

            $discountPercent      = $data['discount_percent'];
            $sale->discount_amount = $data['sub_total'] * ($discountPercent / 100);

            $sale->received_amount = $data['received_amount'] ?: 0;

            $change = $sale->received_amount - $sale->total_amount;
            $sale->change_amount   = $change > 0 ? $change : 0;

            $sale->payment_method  = $data['payment_method'];
            $sale->save();


            foreach ($data['items'] as $item) {
                $product = Product::find($item['id']);

                if (!$product) {
                    throw new \Exception("រកមិនឃើញផលិតផលដែលមាន ID: " . $item['id']);
                }

                if ($product->stock_qty < $item['qty']) {
                    throw new \Exception("ផលិតផល [ " . $product->name . " ] មិនមានស្តុកគ្រប់គ្រាន់សម្រាប់ការលក់ឡើយ! (ស្តុកសល់: " . $product->stock_qty . ")");
                }

                $saleItem = new SaleItem();
                $saleItem->sale_id    = $sale->id;
                $saleItem->product_id = $item['id'];
                $saleItem->qty        = $item['qty'];
                $saleItem->unit_price = $item['price'];
                $saleItem->subtotal   = $item['price'] * $item['qty'];
                $saleItem->save();

                $product->decrement('stock_qty', $item['qty']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'ការទូទាត់ប្រាក់ទទួលបានជោគជ័យ!',
                'receipt_url' => route('pos.receipt', $sale->id)
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function scanProduct(Request $request)
    {
        $barcode = $request->barcode;

        \Log::info("Barcode received: [" . $barcode . "]");

        $product = Product::where('barcode', $barcode)->first();

        if (!$product) {
            \Log::warning("Product not found for barcode: " . $barcode);
        }

        if ($product) {
            if ($product->status !== 'active' || $product->stock_qty <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'ផលិតផលនេះអស់ស្តុក ឬត្រូវបានផ្អាកលក់បណ្តោះអាសន្ន!'
                ]);
            }

            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'selling_price' => $product->selling_price
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'រកមិនឃើញផលិតផលដែលមានបាកូដនេះទេ!'
        ]);
    }

    public function scanPage()
    {
        return view('pages.scan.index');
    }


    public function show($id)
    {
        $sale = Sale::with(['customer', 'saleItems.product'])->findOrFail($id);

        $shopName     = Setting::where('key', 'shop_name')->value('value') ?? 'LS STORE MART';
        $shopAddress  = Setting::where('key', 'shop_address')->value('value') ?? 'ខេត្តត្បូងឃ្មុំ, ប្រទេសកម្ពុជា';
        $shopPhone    = Setting::where('key', 'shop_phone')->value('value') ?? '012 345 678 / 098 765 432';
        $exchangeRate = (int) Setting::where('key', 'exchange_rate')->value('value') ?? 4000;

        return view('pages.pos.receipt', compact(
            'sale',
            'shopName',
            'shopAddress',
            'shopPhone',
            'exchangeRate'
        ));
    }
}
