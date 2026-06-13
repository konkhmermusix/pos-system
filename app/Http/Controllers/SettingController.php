<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller implements HasMiddleware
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
     * បង្ហាញទំព័រការកំណត់ប្រព័ន្ធ
     */
    public function index()
    {
        // ទាញយកទិន្នន័យមកជាទម្រង់ Array [ 'key' => 'value' ] ដើម្បីងាយស្រួលហៅប្រើក្នុង Blade
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('pages.settings.index', compact('settings'));
    }

    /**
     * រក្សាទុក ឬធ្វើបច្ចុប្បន្នភាពការកំណត់ (Bulk UpdateOrCreate)
     */
    public function store(Request $request)
    {
        // 🔒 បន្ថែមការផ្ទៀងផ្ទាត់ទិន្នន័យ (Validation) ការពារប្រព័ន្ធគណនាខុស Logic
        $request->validate([
            'shop_name'     => 'required|string|max:255',
            'phone'         => 'required|string|max:50',
            'email'         => 'nullable|email|max:255',
            'address'       => 'nullable|string|max:500',
            'exchange_rate' => 'required|integer|min:0', // ត្រូវតែជាលេខវិជ្ជមាន
            'invoice_prefix' => 'required|string|max:20',
            'alert_stock'   => 'required|integer|min:0',
        ]);

        // 🛡️ ប្រើប្រាស់ DB Transaction ដើម្បីធានាថាការ Update គ្រប់ Keys ទាំងអស់ត្រូវបានជោគជ័យជាមួយគ្នា
        DB::beginTransaction();

        try {
            foreach ($request->except('_token') as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value !== null ? trim($value) : '']
                );
            }

            DB::commit();
            return redirect()->back()->with('success', 'បានរក្សាទុកការកំណត់ប្រព័ន្ធដោយជោគជ័យ');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'មានបញ្ហាក្នុងការរក្សាទុក៖ ' . $e->getMessage());
        }
    }
}
