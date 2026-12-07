<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        // $users = Cache::tags(['users'])->remember('users_all', 3600, function () {
        //     return User::get();
        // });
        
        $users = User::get();
        
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'mobile' => 'required',
            'password' => 'required',
            'role' => 'required'
        ]);

        $user = new User;

        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->phone    = $request->mobile;
        $user->password = $request->password;
        $user->role_id  = $request->role;

        if($user->save())
        {
            // Invalidate the 'all' cache so the next request gets fresh data
            Cache::tags(['users'])->forget('users_all');

            return response()->json([
                'status' => 200,
                'message' => 'User create successfully!',
                'redirect_url' => route('user.index')
            ]);
        }
    }

    public function edit($id)
    {

        // $user = Cache::tags(['users'])->remember("user_{$id}", 3600, function () use ($id) {
        //     return User::findOrFail($id);
        // });
        
        $user = User::findOrFail($id);
    
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'mobile' => 'nullable',
            'role' => 'required',
            'status' => 'required'
        ]);

        $user = User::findOrFail($id);

        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->phone    = $request->mobile;
        $user->role_id  = $request->role;
        $user->status   = $request->status;

        if($user->update())
        {
            Cache::tags(['users'])->forget("user_{$id}");
            Cache::tags(['users'])->forget('users_all');

            return response()->json([
                'status' => 200,
                'message' => 'User update successfully!',
                'redirect_url' => route('user.index')
            ]);
        }
    }

    public function delete(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        
        Cache::tags(['users'])->forget("user_{$id}");
        Cache::tags(['users'])->forget('users_all');

        return response()->json([
            'status' => 200,
            'message' => 'User deleted successfully!',
            'redirect_url' => route('user.index')
        ]);
        
    }
}
