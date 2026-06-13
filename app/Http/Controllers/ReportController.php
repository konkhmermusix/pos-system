<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Setting;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller implements HasMiddleware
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

    /**
     * ទាញយកតម្លៃអត្រាប្តូរប្រាក់ពី Database
     */
    private function getExchangeRate()
    {
        return (int) Setting::where('key', 'exchange_rate')->value('value') ?? 4000;
    }

    public function sales()
    {
        $sales = Sale::latest()->paginate(6);
        $exchangeRate = $this->getExchangeRate();

        $exchangeRate = $this->getExchangeRate();

        $totalSales = Sale::count();
        // គុណអត្រាប្តូរប្រាក់ចេញពី Controller តែម្តង ដើម្បីងាយស្រួលបង្ហាញក្នុង View
        $totalRevenue = Sale::sum('total_amount') * $exchangeRate;
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();

        return view('pages.reports.sales', compact(
            'sales',
            'exchangeRate',
            'totalSales',
            'totalRevenue',
            'totalProducts',
            'totalCustomers'
        ));
    }
}
