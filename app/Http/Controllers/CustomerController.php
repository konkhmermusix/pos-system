<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                // បើមិនមែនជា Admin (1) ទេ (ពោលគឺលេខ 2 ឬ 3) គឺដេញចេញទាំងអស់!
                if (Auth::check() && (string)Auth::user()->role_id !== '1') {
                    return redirect()->route('dashboard.index')->with('error', 'ទំព័រនេះសម្រាប់តែអ្នកគ្រប់គ្រងជាន់ខ្ពស់ប៉ុណ្ណោះ!');
                }
                return $next($request);
            }),
        ];
    }

    public function index(Request $request)
    {
        $query = Customer::query();

        // ១. ស្វែងរកតាមឈ្មោះ លេខទូរស័ព្ទ ឬអ៊ីមែល
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // ២. Filter តាមស្ថានភាព Status (active / inactive) ដូច Product
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $customers = $query->latest()->paginate(7);

        return view('pages.customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'nullable|string|max:255',
            'email'  => 'nullable|email|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        Customer::create([
            'name'        => $request->name,
            'phone'       => $request->phone,
            'email'       => $request->email,
            'points'      => 0,
            'total_spent' => 0.00,
            'status'      => $request->status,
        ]);

        return redirect()->back()->with('success', 'បន្ថែមអតិថិជនថ្មីជោគជ័យ');
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'nullable|string|max:255',
            'email'  => 'nullable|email|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $customer->update([
            'name'   => $request->name,
            'phone'  => $request->phone,
            'email'  => $request->email,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'កែប្រែព័ត៌មានអតិថិជនជោគជ័យ');
    }

    public function destroy($id)
    {
        Customer::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'លុបអតិថិជនជោគជ័យ');
    }
}
