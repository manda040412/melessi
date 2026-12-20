<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => 'required_with:password|nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (!empty($data['password'])) {
            if (!Hash::check($data['current_password'] ?? '', $user->password)) {
                return response()->json([
                    'message' => 'Password saat ini salah.',
                    'errors' => ['current_password' => ['Password saat ini salah.']],
                ], 422);
            }
            $user->password = $data['password']; // otomatis di-hash (cast "hashed")
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->save();

        return $user->only('id', 'name', 'email');
    }
}
