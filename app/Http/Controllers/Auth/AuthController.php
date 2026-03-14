<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register()
    {
        return view('auth.register');
    }

    public function doRegister(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'first_name' => ['required', 'max:50'],
                'last_name' => ['required', 'max:50'],
                'email' => ['required', 'email', 'unique:users,email'],
                'type' => ['required', 'in:employee,dealer'],
                'password' => ['required', 'min:6', 'max:50']
            ], [
                'type.in' => 'The type field can only be employee or dealer.'
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => 0, 'errors' => $validator->errors()]);
            }
            $user = new User();
            $user->first_name = trim($request->first_name);
            $user->last_name = trim($request->last_name);
            $user->email = trim($request->email);
            $user->type = $request->type;
            $user->password = $request->password;
            $user->save();
            return response()->json(['success' => 1, 'msg' => 'User created successfully.', 'redirect' => route('login')]);
        } catch (Exception $err) {
            return response()->json(['success' => 0, 'msg' => 'Something went wrong.']);
        }
    }

    public function login()
    {
        return view('auth.login');
    }


    public function doLogin(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => ['required', 'email', 'exists:users,email'],
                'password' => ['required']
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => 0, 'errors' => $validator->errors()]);
            }
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                return response()->json(['success' => 1, 'redirect' => route('index')]);
            } else {
                return response()->json(['success' => 0, 'errors' => ['password' => 'Creadentials does not match our system.']]);
            }
        } catch (Exception $err) {
            return response()->json(['success' => 0, 'msg' => 'Something went wrong.']);
        }
    }
}
