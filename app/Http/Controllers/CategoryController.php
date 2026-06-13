<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller implements HasMiddleware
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
        $search = $request->search;

        $categories = Category::when($search, function ($q) use ($search) {
            $q->where('name', 'like', "%$search%");
        })
            ->latest()
            ->paginate(7);

        return view('pages.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        // 1. Added validation rule for status (must be 0 or 1)
        $validated = $request->validate([
            'name'   => 'required|max:100',
            'status' => 'nullable|in:0,1'
        ]);

        // 2. Set default status to 1 if not provided by form checkbox/radio
        $validated['status'] = $request->input('status', 1);

        // 3. SECURE: Only create using validated data instead of $request->all()
        Category::create($validated);

        return redirect()->back()->with('success', 'បន្ថែមបានជោគជ័យ');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'   => 'required|max:100',
            'status' => 'required|in:0,1'
        ]);

        $category = Category::findOrFail($id);

        // SECURE: Only update using explicit validated fields
        $category->update($validated);

        return redirect()->back()->with('success', 'កែប្រែបានជោគជ័យ');
    }

    public function destroy($id)
    {
        // Optional: Check if products belong to this category before deleting
        Category::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'លុបបានជោគជ័យ');
    }
}
