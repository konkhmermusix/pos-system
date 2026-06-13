<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller implements HasMiddleware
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
        $query = Purchase::with('supplier');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('reference_no', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $purchases = $query->latest()->paginate(5);
        $suppliers = Supplier::orderBy('name', 'asc')->get();

        return view('pages.purchases.index', compact('purchases', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'   => 'required|exists:suppliers,id',
            'reference_no'  => 'required|unique:purchases,reference_no',
            'total_amount'  => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
        ]);

        Purchase::create([
            'supplier_id'   => $request->supplier_id,
            'reference_no'  => $request->reference_no,
            'total_amount'  => $request->total_amount,
            'purchase_date' => $request->purchase_date,
        ]);

        return redirect()->back()->with('success', 'បានបន្ថែមទិន្នន័យទិញដោយជោគជ័យ');
    }

    public function update(Request $request, $id)
    {
        $purchase = Purchase::findOrFail($id);

        $request->validate([
            'supplier_id'   => 'required|exists:suppliers,id',
            'reference_no'  => 'required|unique:purchases,reference_no,' . $id,
            'total_amount'  => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
        ]);

        $purchase->update([
            'supplier_id'   => $request->supplier_id,
            'reference_no'  => $request->reference_no,
            'total_amount'  => $request->total_amount,
            'purchase_date' => $request->purchase_date,
        ]);

        return redirect()->back()->with('success', 'បានកែប្រែទិន្នន័យទិញដោយជោគជ័យ');
    }

    public function destroy($id)
    {
        $purchase = Purchase::findOrFail($id);

        // 🔥 ការពារកំហុសទិន្នន័យ៖ បើមានកូន (Purchase Items) មិនអនុញ្ញាតឱ្យលុបមេឡើយ
        // សន្មតថាម៉ូដែល Purchase មាន relationship ឈ្មោះ items() ទៅកាន់ PurchaseItem
        if ($purchase->items()->exists()) {
            return redirect()->back()->with('error', 'មិនអាចលុបបានទេ! ព្រោះមានទំនិញទិញចូលកំពុងប្រើប្រាស់វិក្កយបត្រយោងនេះ។');
        }

        $purchase->delete();

        return redirect()->back()->with('success', 'បានលុបទិន្នន័យទិញដោយជោគជ័យ');
    }
}
