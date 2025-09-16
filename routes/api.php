<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Validation\ValidationException;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Authentication routes
Route::post('/register', function (Request $request) {
    $request->validate([
        'firstname' => 'required|string|max:255',
        'lastname' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6',
    ]);

    $user = User::create([
        'name' => $request->firstname . ' ' . $request->lastname,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'access_token' => $token,
        'token_type' => 'Bearer',
        'user' => $user
    ]);
});

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (!Auth::attempt($request->only('email', 'password'))) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }

    $user = Auth::user();
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'access_token' => $token,
        'token_type' => 'Bearer',
        'user' => $user
    ]);
});

Route::middleware('auth:sanctum')->post('/logout', function (Request $request) {
    $request->user()->currentAccessToken()->delete();
    
    return response()->json(['message' => 'Successfully logged out']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Web Authentication Routes - All handled by dashboard view
Route::get('/login', [App\Http\Controllers\profilesController::class, 'dashboard'])->name('login');
Route::post('/login', [App\Http\Controllers\profilesController::class, 'login']);
Route::get('/register', [App\Http\Controllers\profilesController::class, 'dashboard'])->name('register');
Route::post('/register', [App\Http\Controllers\profilesController::class, 'register']);
Route::get('/dashboard', [App\Http\Controllers\profilesController::class, 'dashboard'])->name('dashboard');
Route::get('/logout', [App\Http\Controllers\profilesController::class, 'logout'])->name('logout');
Route::post('/update-user/{id}', [App\Http\Controllers\profilesController::class, 'updateUser'])->name('update.user');
Route::get('/submit', [App\Http\Controllers\profilesController::class, 'dashboard'])->name('submit');
Route::post('/update-user/{id}', [App\Http\Controllers\profilesController::class, 'updateUser'])->name('update.user');
Route::get('/delete-user/{id}', [App\Http\Controllers\profilesController::class, 'deleteUser'])->name('delete.user');

// Additional API routes for AJAX functionality
Route::get('/users', function() {
    return response()->json(App\Models\Profile::all());
});

Route::delete('/delete-user/{id}', function($id) {
    $user = App\Models\Profile::findOrFail($id);
    $user->delete();
    return response()->json(['success' => true, 'message' => 'User deleted successfully']);
});