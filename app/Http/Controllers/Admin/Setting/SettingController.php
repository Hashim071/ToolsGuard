<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SettingController extends Controller
{
    public function index()
    {
        // Only admin apni setting access karega
        $setting = Setting::where('role', 'admin')->firstOrFail();
        return view('admin.setting.all_setting', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::where('role', 'admin')->firstOrFail();
        $user = User::where('role', 'admin')->firstOrFail(); // 👈 users table se bhi admin record lo

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:settings,email,' . $setting->id,
            'phone'    => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        // ✅ Settings table update
        $setting->fill($request->only(['name', 'email', 'phone']));
        if ($request->filled('password')) {
            $setting->password = $request->password; // mutator se hash hoga
        }
        $setting->save();

        // ✅ Users table update (login ke liye)
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password); // direct hash karna hoga
        }
        $user->save();

        return back()->with('success', 'Settings updated successfully!');
    }
}
