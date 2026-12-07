<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller implements HasMiddleware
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

    public function index()
    {
        $roles = DB::table('roles')->latest()->paginate(5);
        return view('pages.roles.index', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'status' => 'required|boolean'
        ]);

        $inserted = DB::table('roles')->insert([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        if ($inserted) {
            return response()->json(['success' => true, 'message' => 'បានបង្កើតសិទ្ធិថ្មីជោគជ័យ!']);
        }
        return response()->json(['success' => false, 'message' => 'មានបញ្ហាមិនអាចបង្កើតបានឡើយ!'], 500);
    }

    public function update(Request $request, $role)
    {
        $request->validate([
            'name' => 'required|max:255',
            'status' => 'required|boolean'
        ]);

        DB::table('roles')->where('id', $role)->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return response()->json(['success' => true, 'message' => 'បានកែសម្រួលសិទ្ធិជោគជ័យ!']);
    }

    public function destroy($role)
    {
        if (in_array($role, [1, 2, 3])) {
            return response()->json(['success' => false, 'message' => 'អ្នកមិនអាចលុបសិទ្ធិគ្រឹះរបស់ប្រព័ន្ធបានឡើយ!'], 403);
        }

        DB::table('roles')->where('id', $role)->delete();
        return response()->json(['success' => true, 'message' => 'បានលុបសិទ្ធិចេញពីប្រព័ន្ធជោគជ័យ!']);
    }
}
