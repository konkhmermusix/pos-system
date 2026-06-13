<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller implements HasMiddleware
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
        $query = Supplier::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->latest()->paginate(7);

        return view('pages.suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string'
        ]);

        Supplier::create($request->all());

        return redirect()->back()->with('success', 'បានបន្ថែមអ្នកផ្គត់ផ្គង់ដោយជោគជ័យ');
    }

    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);

        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string'
        ]);

        $supplier->update($request->all());

        return redirect()->back()->with('success', 'បានកែប្រែទិន្នន័យអ្នកផ្គត់ផ្គង់ដោយជោគជ័យ');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);

        // 🔥 ការពារ Data Integrity៖ ប្រសិនបើអ្នកផ្គត់ផ្គង់នេះមានប្រវត្តិទិញទំនិញចូល (Purchases) មិនអនុញ្ញាតឱ្យលុបឡើយ
        // សន្មតថាម៉ូដែល Supplier មាន relationship ឈ្មោះ purchases() ទៅកាន់ម៉ូដែល Purchase
        if ($supplier->purchases()->exists()) {
            return redirect()->back()->with('error', 'មិនអាចលុបអ្នកផ្គត់ផ្គង់នេះបានទេ! ព្រោះមានទិន្នន័យទិញទំនិញ (Purchases) ពាក់ព័ន្ធនៅក្នុងប្រព័ន្ធ។');
        }

        $supplier->delete();

        return redirect()->back()->with('success', 'បានលុបអ្នកផ្គត់ផ្គង់ដោយជោគជ័យ');
    }
}
