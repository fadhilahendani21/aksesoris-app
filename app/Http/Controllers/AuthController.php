<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request) {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()
            ], 422);
        }

        $user = User::create([
    'name'     => $request->name,
    'email'    => $request->email,
    'password' => Hash::make($request->password),
    'role'     => $request->role ?? 'user',
]);

        $token = Auth::guard('api')->attempt([
            'email'    => $request->email,
            'password' => $request->password
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Registrasi berhasil!',
            'user'    => $user,
            'token'   => $token
        ], 201);
    }

    public function login(Request $request) {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()
            ], 422);
        }

        $token = Auth::guard('api')->attempt([
            'email'    => $request->email,
            'password' => $request->password
        ]);

        if (!$token) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Email atau password salah.'
            ], 401);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil!',
            'user'   => Auth::guard('api')->user(),
            'token'  => $token
        ]);
    }

    public function logout() {
        Auth::guard('api')->logout();
        return response()->json([
            'status'  => 'success',
            'message' => 'Logout berhasil!'
        ]);
    }

    public function refresh() {
        return response()->json([
            'status' => 'success',
            'token'  => Auth::guard('api')->refresh()
        ]);
    }

    public function me() {
        return response()->json([
            'status' => 'success',
            'user'   => Auth::guard('api')->user()
        ]);
    }
}