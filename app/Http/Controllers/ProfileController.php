<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        return view('pages.profiles.index');
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // បន្ថែមការផ្ទៀងផ្ទាត់ទិន្នន័យ (Validation) ឱ្យបានម៉ត់ចត់
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6', // បើបញ្ចូល ត្រូវតែចាប់ពី ៦ ខ្ទង់ឡើងទៅ
        ], [
            'name.required'  => 'សូមបញ្ចូលឈ្មោះគណនីរបស់អ្នក',
            'email.required' => 'សូមបញ្ចូលអាសយដ្ឋានអ៊ីមែល',
            'email.unique'   => 'អ៊ីមែលនេះមានអ្នកផ្សេងប្រើប្រាស់រួចហើយ',
            'password.min'   => 'ពាក្យសម្ងាត់ថ្មីត្រូវតែមានយ៉ាងហោចណាស់ ៦ ខ្ទង់',
        ]);

        // ធ្វើបច្ចុប្បន្នភាពព័ត៌មាន
        $user->name  = $request->name;
        $user->email = $request->email;

        // ពិនិត្យមើលថាតើអ្នកប្រើប្រាស់បានវាយប្តូរ Password ដែរឬទេ
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'បានធ្វើបច្ចុប្បន្នភាពប្រវត្តិរូបរបស់អ្នកជោគជ័យ');
    }
}
