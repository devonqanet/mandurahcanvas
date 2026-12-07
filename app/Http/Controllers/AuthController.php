<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('frontend.auth.login');
    }

    public function handleLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if(!$user)
        {
            return response()->json([
                'status' => 401,
                'message' => 'The provided email do not match our records.'
            ], 401);
        }

        if(!Hash::check($request->password, $user->password))
        {
            return response()->json([
                'status' => 401,
                'message' => 'The provided password do not match our records.'
            ], 401);
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Flexible redirect based on Role
            $url = match($user->role->name) {
                'admin'    => route('dashboard'),
                'driver'   => route('dashboard'),
                'customer' => route('dashboard'),
            };

            return response()->json([
                'status' => 200,
                'message' => 'You loggedIn successfully!',
                'redirect_url' => $url
            ]);
        }
    }

    public function showRegister()
    {
        return view('frontend.auth.register');
    }

    public function storeRegister(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'password' => 'required',
        ]);

        $useremail = User::where('email', $request->email)->first();

        if($useremail)
        {
            return response()->json([
                'status' => 401,
                'message' => 'The provided email already exists.'
            ], 401);
        }

        $userphone = User::where('email', $request->phone)->first();

        if($userphone)
        {
            return response()->json([
                'status' => 401,
                'message' => 'The provided mobile no. already exists.'
            ], 401);
        }

        $user = new User;

        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->phone    = $request->phone;
        $user->password = $request->password;

        if ($user->save()) {

            session()->flash('success', 'Thank You. Please Login.');

            return response()->json([
                'status' => 200,
                'message' => 'You register successfully!',
                'redirect_url' => route('show.login')
            ]);
        }
    }
}
