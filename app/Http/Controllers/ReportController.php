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
                if (Auth::check() && (string)Auth::user()->role_id !== '1') {
                    return redirect()->route('dashboard.index')->with('error', 'ទំព័រនេះសម្រាប់តែអ្នកគ្រប់គ្រងជាន់ខ្ពស់ប៉ុណ្ណោះ!');
                }
                return $next($request);
            }),
        ];
    }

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
