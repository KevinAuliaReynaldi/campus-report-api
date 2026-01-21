<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Prodi;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    use ApiResponseTrait;

    // REGISTER
    public function register(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|max:255',
            'nim'        => 'required|string|unique:users,nim|max:255',
            'email'      => 'required|email|unique:users,email|max:255',
            'password'   => 'required|string|min:8',
            'role'       => 'required|in:admin_prodi,mahasiswa',
            'prodi_id'   => 'required|exists:prodis,id',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors(), 422);
        }

        // Ambil data prodi beserta fakultas dan lokasi kampus
        $prodi = Prodi::with('fakultas.lokasiKampus')->find($request->prodi_id);

        if (!$prodi) {
            return $this->sendError('Prodi tidak ditemukan', [], 422);
        }

        $fakultas_id      = $prodi->fakultas_id;
        $lokasi_kampus_id = $prodi->fakultas->lokasi_kampus_id ?? null;

        // Validasi Role Mahasiswa & Admin Prodi Unpam
        if ($request->role === 'admin_prodi') {
            $existingAdmin = User::where('role', 'admin_prodi')
                ->where('prodi_id', $request->prodi_id)
                ->first();

            if ($existingAdmin) {
                return $this->sendError(
                    'Admin Prodi sudah ada',
                    ['prodi_id' => ['Prodi ini sudah memiliki admin']],
                    409
                );
            }
        }

        // Create user Unpam
        $user = User::create([
            'name'              => $request->name,
            'nim'               => $request->nim,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'role'              => $request->role,
            'prodi_id'          => $request->prodi_id,
            'fakultas_id'       => $fakultas_id,
            'lokasi_kampus_id'  => $lokasi_kampus_id,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->sendResponse([
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => $user,
        ], 'User registered successfully', 201);
    }

    // LOGIN Unpam
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors(), 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->sendError('Unauthorized', ['error' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->sendResponse([
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => $user,
        ], 'User logged in successfully');
    }

    // LOGOUT Unpam
    public function logout(Request $request)
    {
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
        }

        return $this->sendResponse([], 'User logged out successfully');
    }
}
