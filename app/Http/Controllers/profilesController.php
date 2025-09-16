<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class profilesController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $profile = Profile::where('email', $request->email)->first();

        if ($profile && Hash::check($request->password, $profile->password)) {
            Session::put('user_id', $profile->id);
            Session::put('user_email', $profile->email);
            Session::put('user_name', $profile->firstname . ' ' . $profile->lastname);
            
            return redirect()->route('submit')->with('success', 'Login successful!');
        }

        return redirect()->route('submit')->withErrors(['email' => 'Invalid credentials']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:profiles,email',
            'password' => 'required|min:6',
        ]);

        Profile::create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('submit')->with('success', 'Registration successful! Please login.');
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('submit');
    }

    public function dashboard()
    {
        $users = Profile::all();
        return view('submit', compact('users'));
    }


    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:profiles,email,' . $id,
        ]);

        $user = Profile::findOrFail($id);
        $user->update([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'email' => $request->email,
        ]);

        return redirect()->route('submit')->with('success', 'User updated successfully!');
    }

    public function deleteUser($id)
    {
        $user = Profile::findOrFail($id);
        $user->delete();
        
        return redirect()->route('submit')->with('success', 'User deleted successfully!');
    }

    // API Methods for JSON responses
    public function apiLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $profile = Profile::where('email', $request->email)->first();

        if ($profile && Hash::check($request->password, $profile->password)) {
            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'user' => [
                    'id' => $profile->id,
                    'email' => $profile->email,
                    'name' => $profile->firstname . ' ' . $profile->lastname
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials'
        ], 401);
    }

    public function apiRegister(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:profiles,email',
            'password' => 'required|min:6',
        ]);

        $profile = Profile::create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registration successful',
            'user' => [
                'id' => $profile->id,
                'email' => $profile->email,
                'name' => $profile->firstname . ' ' . $profile->lastname
            ]
        ]);
    }
}
