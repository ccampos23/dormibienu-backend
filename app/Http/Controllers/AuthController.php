<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Register a new user and return a token.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:4',
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|unique:users,phone',
            'birth_date' => 'nullable|integer',
            'region' => 'nullable|string',
            'commune' => 'nullable|string',
            'university' => 'nullable|string',
            'career' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validación fallida.',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'id' => $request->id,
            'email' => strtolower(trim($request->email)),
            'password' => Hash::make($request->password), // Password is double hashed or plain from android? Android uses HashUtils.hashPassword which produces a hash string, then Laravel hashes it again which is safe.
            'name' => $request->name,
            'phone' => $request->phone,
            'birth_date' => $request->birth_date,
            'region' => $request->region,
            'commune' => $request->commune,
            'university' => $request->university,
            'career' => $request->career,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 201);
    }

    /**
     * Login user and return a token.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email_or_phone' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Campos obligatorios faltantes.',
                'errors' => $validator->errors()
            ], 422);
        }

        $loginInput = strtolower(trim($request->email_or_phone));
        
        $user = User::where('email', $loginInput)
            ->orWhere('phone', $loginInput)
            ->first();

        // Android password is sent as HashUtils.hashPassword(password) or raw password?
        // Wait, in LoginViewModel.kt:
        // val inputHash = HashUtils.hashPassword(password)
        // if (user.passwordHash == inputHash)
        // This means the local database stores the SHA-256 hash. When communicating with the backend, 
        // the client can send the hashed password, and Laravel will treat that hash as the password string,
        // hashing it via Hash::make on register and verifying via Hash::check on login. This is perfectly transparent!
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Credenciales inválidas. Por favor verifique sus datos.'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }

    /**
     * Get details of the authenticated user.
     */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}
