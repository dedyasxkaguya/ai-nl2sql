<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);
        if (Auth::attempt($credentials)) {
            $data = Auth::user();
            $token = $data->createToken('authToken')->plainTextToken;
            $data->token = $token;

            return $this->response('success', 'Login successfull', $data, 200);
        } else {
            return $this->response('error', 'Login unsuccessfull', "Incorrect password or email" , 200);
        }
    }

    public function register(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'name' => 'required|min:6',
            'password' => 'required|min:6',
        ]);
        $data = new User;
        $data->name = $credentials['name'];
        $data->email = $credentials['email'];
        $data->password = Hash::make($credentials['password']);
        $data->save();
        $token = $data->createToken('authToken')->plainTextToken;
        $data->token = $token;

        return $this->response('success', 'Register successfull', $data, 200);
    }

    public function check(Request $request)
    {
        if (Auth::user()) {
            return $this->response('success', 'Account remembered successfully', Auth::user()->load('group_chats'), 200);
        }

    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            $user->currentAccessToken()->delete();

            return $this->response('success', 'Logout successfull', [], 200);
        }
    }
}
