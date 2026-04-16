<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function registerUser(Request $request)
    {
        $datauser = new User(); // memulai instance model User

        $rules = [ // aturan validasi untuk data yang diterima
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required',
        ];

        //gunakan class validator dari Support Facades Validator
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'proses validasi gagal',
                'data' => $validator->errors(),
            ], 401);
        }

        $datauser->name = $request->name; // mengisi nama user
        $datauser->email = $request->email; // mengisi email user
        $datauser->password = Hash::make($request->password); // mengenkripsi password user
        $datauser->save(); // menyimpan data user ke database

        return response()->json([
            'status' => true,
            'message' => 'proses registrasi berhasil',
        ], 200);
    }

    public function loginUser(Request $request)
    {
        $rules = [ // aturan validasi untuk login
            'email' => 'required|string|email',
            'password' => 'required|string',
        ];

        // pengecekan validasi yang diterima
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'proses login gagal',
                'data' => $validator->errors(),
            ], 401);
        }

        // dd($validator);

        if (!Auth::attempt($request->only(['email', 'password']))) { // mencoba melakukan autentikasi
            return response()->json([
                'status' => false,
                'message' => 'Login gagal, periksa email dan password Anda',
            ], 401);
        }

        $datauser = User::where('email', $request->email)->first(); // mengambil data user berdasarkan email
        $role = Role::join('user_roles', 'user_roles.role_id', '=', 'roles.id')
            ->join('users', 'users.id', '=', 'user_roles.user_id')
            ->where('users.id', $datauser->id) // mengambil role user berdasarkan id user
            ->pluck('roles.role_name')->toArray(); // mengambil role user berdasarkan id user

        if (empty($role)) {
            $role = ['*'];
        }

        return response()->json([
            'status' => true,
            'message' => 'Login berhasil',
            // 'token' => $datauser->createToken('api-product')->plainTextToken, // membuat token untuk user
            'token' => $datauser->createToken('api-product', $role)->plainTextToken, // membuat token untuk user
        ], 200);
    }
}
