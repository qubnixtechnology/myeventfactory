<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use Hash;

class SetupController extends Controller
{
    /**
     * Set or update admin credentials via URL parameters.
     * Usage: /setup-admin?email=admin@example.com&password=secret
     */
    public function setAdmin(Request $request)
    {
        $email = $request->query('email');
        $password = $request->query('password');

        if (!$email || !$password) {
            return response()->json([
                'status' => 'error',
                'message' => 'Missing parameters. Usage: /setup-admin?email=YOUR_EMAIL&password=YOUR_PASSWORD'
            ], 400);
        }

        // Find existing admin or create a new one
        $user = User::where('role', 'admin')->first();

        if (!$user) {
            $user = new User();
            $user->name = 'System Admin';
            $user->role = 'admin';
        }

        $user->email = $email;
        $user->password = Hash::make($password);
        $user->status = 'active';
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Admin credentials updated successfully.',
            'email' => $email
        ]);
    }
}
