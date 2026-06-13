<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Supplier;
use App\Models\Purchase;
use App\Models\SaleItem;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $exchangeRate = (int) Setting::where('key', 'exchange_rate')->value('value') ?? 4000;

        $data = [
            'todaySales'    => Sale::whereDate('created_at', $today)->sum('total_amount'),
            'todayInvoices' => Sale::whereDate('created_at', $today)->count(),
            'lowStock'      => Product::whereColumn('stock_qty', '<=', 'alert_qty')->count(),
            'totalProducts' => Product::count(),
            'totalCustomers' => Customer::count(),
            'totalSuppliers' => Supplier::count(),
            'totalUsers'    => User::count(),
            'recentSales'   => Sale::latest()->take(5)->get(),
            'exchangeRate'  => $exchangeRate,
            'chartLabels'   => [],
            'chartValues'   => [],

            // បន្ថែម Variables ថ្មីៗចូលក្នុង Array នេះ
            'qtyInHand'     => Product::sum('stock_qty'),
            'qtyToReceive'  => Purchase::count(),
            'topItems'      => \App\Models\SaleItem::select('product_id', \DB::raw('SUM(qty) as total_sold'))
                ->with('product')
                ->groupBy('product_id')
                ->orderBy('total_sold', 'DESC')
                ->take(4)
                ->get(),
            'salesOrders'   => [
                'POS'    => ['pending' => 0, 'confirmed' => 14, 'packed' => 54],
                'Direct' => ['pending' => 0, 'confirmed' => 12, 'packed' => 11]
            ]
        ];

        // គណនា Chart (៧ថ្ងៃចុងក្រោយ)
        $salesData = Sale::selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->where('created_at', '>=', Carbon::now()->subDays(6))
            ->groupBy('date')->orderBy('date', 'ASC')->pluck('total', 'date');

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $data['chartLabels'][] = Carbon::now()->subDays($i)->format('d M');
            $data['chartValues'][] = $salesData->get($date, 0);
        }

        return view('pages.dashboard.index', $data);
    }


    public function viewInvoice($id)
    {
        $sale = Sale::with(['saleItems.product', 'customer'])->findOrFail($id);
        $shopName    = Setting::where('key', 'shop_name')->value('value') ?? 'LS STORE';
        $shopAddress = Setting::where('key', 'shop_address')->value('value') ?? 'ខេត្តត្បូងឃ្មុំ, ប្រទេសកម្ពុជា';
        $shopPhone   = Setting::where('key', 'shop_phone')->value('value') ?? '096 4301 974';
        $exchangeRate = (int) Setting::where('key', 'exchange_rate')->value('value') ?? 4000;


        return view('pages.dashboard.view_invoice', compact(
            'sale',
            'shopName',
            'shopAddress',
            'shopPhone',
            'exchangeRate'

        ));
    }
}
