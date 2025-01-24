<?php

namespace App\Http\Controllers;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;


class AdminRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.admin-register'); // Your admin registration form view
    }

    public function register(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admins'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ])->validate();

        $admin = Admin::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        // After registration, you can log in the admin or redirect
        auth()->guard('admin')->login($admin);

        return redirect()->route('admin.dashboard'); // Redirect to the Filament admin dashboard
    }
}
