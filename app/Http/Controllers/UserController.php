<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller implements HasMiddleware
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

    public function index(Request $request)
    {
        $query = User::with('role');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(7);
        $roles = Role::all();

        return view('pages.users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role_id'  => 'required|exists:roles,id',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6'
        ]);

        User::create([
            'role_id'  => $request->role_id,
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'បានបន្ថែមអ្នកប្រើប្រាស់ថ្មីដោយជោគជ័យ');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'role_id'  => 'required|exists:roles,id',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6'
        ]);

        $data = [
            'role_id' => $request->role_id,
            'name'    => $request->name,
            'email'   => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('success', 'បានកែប្រែទិន្នន័យអ្នកប្រើប្រាស់ដោយជោគជ័យ');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() == $user->id) {
            return redirect()->back()->with('error', 'អ្នកមិនអាចលុបគណនីដែលកំពុងប្រើប្រាស់ផ្ទាល់ខ្លួនបានទេ!');
        }

        $user->delete();
        return redirect()->back()->with('success', 'បានលុបអ្នកប្រើប្រាស់ដោយជោគជ័យ');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv,txt|max:10240' // លីមីតត្រឹម 10MB
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();

        $insertedCount = 0;
        $skippedCount = 0;

        DB::beginTransaction();

        try {
            if ($extension == 'txt') {
                $rows = file($file->getRealPath());

                foreach ($rows as $row) {
                    $data = str_getcsv(trim($row));

                    if (count($data) >= 4) {
                        $rowData = [
                            'role_id'  => (int) trim($data[0]),
                            'name'     => trim($data[1]),
                            'email'    => trim($data[2]),
                            'password' => trim($data[3]),
                        ];

                        $validator = Validator::make($rowData, [
                            'role_id' => 'required|exists:roles,id',
                            'email'   => 'required|email|unique:users,email',
                        ]);

                        if ($validator->fails()) {
                            $skippedCount++;
                            continue;
                        }

                        User::create([
                            'role_id'  => $rowData['role_id'],
                            'name'     => $rowData['name'],
                            'email'    => $rowData['email'],
                            'password' => Hash::make($rowData['password']),
                        ]);
                        $insertedCount++;
                    }
                }
            } else {
                $rows = Excel::toArray([], $file);

                if (!empty($rows) && isset($rows[0])) {
                    foreach ($rows[0] as $index => $row) {
                        if ($index == 0) continue;

                        if (!isset($row[0]) || !isset($row[2])) continue;

                        $rowData = [
                            'role_id'  => (int) $row[0],
                            'name'     => trim($row[1]),
                            'email'    => trim($row[2]),
                            'password' => trim($row[3]),
                        ];

                        $validator = Validator::make($rowData, [
                            'role_id' => 'required|exists:roles,id',
                            'email'   => 'required|email|unique:users,email',
                        ]);

                        if ($validator->fails()) {
                            $skippedCount++;
                            continue;
                        }

                        User::create([
                            'role_id'  => $rowData['role_id'],
                            'name'     => $rowData['name'],
                            'email'    => $rowData['email'],
                            'password' => Hash::make($rowData['password']),
                        ]);
                        $insertedCount++;
                    }
                }
            }

            DB::commit();

            return redirect()->back()->with('success', "នាំចូលទិន្នន័យជោគជ័យ ចំនួន៖ {$insertedCount} នាក់ និងបានរំលង (អ៊ីមែលជាន់គ្នា) ចំនួន៖ {$skippedCount} នាក់។");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'មានបញ្ហាក្នុងការនាំចូលទិន្នន័យ៖ ' . $e->getMessage());
        }
    }
}
