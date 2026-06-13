<?php

namespace App\Http\Controllers;

use App\Models\PurchaseItem;
use App\Models\Purchase;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseItemController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseItem::with(['purchase.supplier', 'product']);

        if ($request->search) {
            $search = $request->search;

            $query->whereHas('purchase', function ($q) use ($search) {
                $q->where('reference_no', 'like', "%$search%")
                    ->orWhereHas('supplier', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%$search%");
                    });
            })
                ->orWhereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%");
                });
        }

        $items = $query->latest()->paginate(5);

        $purchases = Purchase::all();
        $products = Product::all();

        return view('pages.purchase_items.index', compact('items', 'purchases', 'products'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'product_id'  => 'required|exists:products,id',
            'qty'         => 'required|integer|min:1',
            'cost_price'  => 'required|numeric',
        ]);

        $subtotal = $request->qty * $request->cost_price;

        DB::transaction(function () use ($request, $subtotal) {

            // 1. បញ្ចូល purchase item
            $item = PurchaseItem::create([
                'purchase_id' => $request->purchase_id,
                'product_id'  => $request->product_id,
                'qty'         => $request->qty,
                'cost_price'  => $request->cost_price,
                'subtotal'    => $subtotal,
            ]);

            // 2. 🔥 AUTO UPDATE STOCK
            $product = Product::find($request->product_id);

            $product->increment('stock_qty', $request->qty);
        });

        return redirect()->back()->with('success', 'បន្ថែម + Stock Update ជោគជ័យ');
    }


    public function update(Request $request, $id)
    {
        $item = PurchaseItem::findOrFail($id);

        $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'product_id'  => 'required|exists:products,id',
            'qty'         => 'required|integer|min:1',
            'cost_price'  => 'required|numeric',
        ]);

        $oldQty = $item->qty;
        $newQty = $request->qty;

        $diff = $newQty - $oldQty;

        $subtotal = $newQty * $request->cost_price;

        DB::transaction(function () use ($item, $request, $diff, $subtotal) {

            // 1. update item
            $item->update([
                'purchase_id' => $request->purchase_id,
                'product_id'  => $request->product_id,
                'qty'         => $request->qty,
                'cost_price'  => $request->cost_price,
                'subtotal'    => $subtotal,
            ]);

            // 2. update stock
            $product = Product::find($request->product_id);

            if ($product) {
                $product->increment('stock_qty', $diff);
            }
        });

        return redirect()->back()->with('success', 'កែប្រែ + ស្ដុកជោគជ័យ');
    }



    public function destroy($id)
    {
        $item = PurchaseItem::findOrFail($id);

        $product = Product::find($item->product_id);

        if ($product) {
            $product->decrement('stock_qty', $item->qty);
        }

        $item->delete();

        return redirect()->back()->with('success', 'លុប + Stock កែប្រែជោគជ័យ');
    }
}
