<?php

namespace App\Http\Controllers;

use App\Models\DealerDetails;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    public function me()
    {
        if (!auth()->check()) {
            return response()->json(['success' => 0]);
        }
        $user = auth()->user()->load('dealer');
        return response()->json(['success' => 1, 'data' => $user->toArray()]);
    }

    public function index()
    {
        if (auth()->user()->type == 'dealer' && !auth()->user()->dealer) {
            return view('update-address');
        }
        return view('index');
    }

    public function editProfile(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();
            $rules = [
                'first_name' => ['required', 'max:50'],
                'last_name' => ['required', 'max:50'],
                'password' => ['nullable', 'min:6', 'max:50']
            ];
            if ($user->type == 'dealer') {
                $rules['city'] = ['required', 'max:50'];
                $rules['state'] = ['required', 'max:50'];
                $rules['zip'] = ['required', 'max:15'];
            }
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json(['success' => 0, 'errors' => $validator->errors()]);
            }
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            if (!empty($request->password)) {
                $user->password = $request->password;
            }
            $user->save();
            if ($user->type == 'dealer' && $user->dealer) {
                $dealer = $user->dealer;
                $dealer->city = trim($request->city);
                $dealer->state = trim($request->state);
                $dealer->zipcode = trim($request->zip);
                $dealer->save();
            }
            DB::commit();
            return response()->json(['success' => 1, 'msg' => 'Profile Updated Successfully.']);
        } catch (Exception $err) {
            dd($err->getMessage());
            DB::rollBack();
            return response()->json(['success' => 0, 'msg' => 'Something Went Wrong.']);
        }
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function saveAddress(Request $request)
    {
        try {
            $user = auth()->user();
            if ($user->type != 'dealer') {
                return response()->json(['success' => 0, 'msg' => 'Unauthorized action.']);
            }
            $validator = Validator::make($request->all(), [
                'city' => ['required', 'string', 'max:50'],
                'state' => ['required', 'string', 'max:50'],
                'zip' => ['required', 'string', 'max:15']
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => 0, 'errors' => $validator->errors()]);
            }
            DealerDetails::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'city' => trim($request->city),
                    'state' => trim($request->state),
                    'zipcode' => trim($request->zip)
                ]
            );
            return response()->json(['success' => 1, 'msg' => 'Address Updated Successfully.']);
        } catch (Exception $err) {
            return response()->json(['success' => 0, 'msg' => 'Something went wrong.']);
        }
    }
}
