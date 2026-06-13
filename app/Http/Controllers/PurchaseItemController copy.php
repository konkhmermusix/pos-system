<?php

namespace App\Http\Controllers;

use App\Models\PurchaseItem;
use App\Models\Purchase;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class PurchaseItemController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                // បើជា Cashier (2) គឺដេញចេញភ្លាម
                if (Auth::check() && (string)Auth::user()->role_id === '2') {
                    return redirect()->route('dashboard.index')->with('error', 'អ្នកគ្មានសិទ្ធិចូលទៅកាន់ទំព័រនេះឡើយ!');
                }
                return $next($request);
            }),
        ];
    }

    public function index(Request $request)
    {
        $query = PurchaseItem::with(['purchase.supplier', 'product']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($mainQuery) use ($search) {
                $mainQuery->whereHas('purchase', function ($q) use ($search) {
                    $q->where('reference_no', 'like', "%{$search}%")
                        ->orWhereHas('supplier', function ($q2) use ($search) {
                            $q2->where('name', 'like', "%{$search}%");
                        });
                })
                    ->orWhereHas('product', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $items = $query->latest()->paginate(5);

        $purchases = Purchase::latest()->get();
        $products = Product::orderBy('name', 'asc')->get();

        return view('pages.purchase_items.index', compact('items', 'purchases', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'product_id'  => 'required|exists:products,id',
            'qty'         => 'required|integer|min:1',
            'cost_price'  => 'required|numeric|min:0',
        ]);

        $subtotal = $request->qty * $request->cost_price;

        DB::transaction(function () use ($request, $subtotal) {
            // 1. បញ្ចូល ទិន្នន័យទិញចូល
            PurchaseItem::create([
                'purchase_id' => $request->purchase_id,
                'product_id'  => $request->product_id,
                'qty'         => $request->qty,
                'cost_price'  => $request->cost_price,
                'subtotal'    => $subtotal,
            ]);

            // 2. បូកបញ្ចូលស្តុកផលិតផលស្វ័យប្រវត្ត
            $product = Product::findOrFail($request->product_id);
            $product->increment('stock_qty', $request->qty);
        });

        return redirect()->back()->with('success', 'បានបញ្ចូលទិន្នន័យទិញចូល និងធ្វើបច្ចុប្បន្នភាពស្តុកដោយជោគជ័យ');
    }

    public function update(Request $request, $id)
    {
        $item = PurchaseItem::findOrFail($id);

        $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'product_id'  => 'required|exists:products,id',
            'qty'         => 'required|integer|min:1',
            'cost_price'  => 'required|numeric|min:0',
        ]);

        $oldQty = $item->qty;
        $newQty = $request->qty;
        $diff   = $newQty - $oldQty;
        $subtotal = $newQty * $request->cost_price;

        DB::transaction(function () use ($item, $request, $diff, $subtotal) {
            // 1. Update ទិន្នន័យទិញចូល
            $item->update([
                'purchase_id' => $request->purchase_id,
                'product_id'  => $request->product_id,
                'qty'         => $request->qty,
                'cost_price'  => $request->cost_price,
                'subtotal'    => $subtotal,
            ]);

            // 2. Update ស្តុកផលិតផលឡើងវិញតាមផលខុសគ្នា
            $product = Product::find($request->product_id);
            if ($product) {
                $product->increment('stock_qty', $diff);
            }
        });

        return redirect()->back()->with('success', 'បានកែប្រែទិន្នន័យទិញចូល និងស្តុកដោយជោគជ័យ');
    }

    public function destroy($id)
    {
        $item = PurchaseItem::findOrFail($id);

        DB::transaction(function () use ($item) {
            // ដកស្តុកចេញវិញ មុនពេលលុបចោល
            $product = Product::find($item->product_id);
            if ($product) {
                $product->decrement('stock_qty', $item->qty);
            }
            $item->delete();
        });

        return redirect()->back()->with('success', 'បានលុបទិន្នន័យទិញចូល និងកែសម្រួលស្តុកថយក្រោយជោគជ័យ');
    }
}
