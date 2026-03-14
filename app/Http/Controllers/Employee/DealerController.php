<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\DealerDetails;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DealerController extends Controller
{
    public function index()
    {
        return view('employee.dealers');
    }

    public function dealersList(Request $request)
    {
        $dealers = User::with('dealer')->where('type', 'dealer')->paginate(10);
        return response()->json($dealers);
    }

    public function editDealer($id)
    {
        $dealer = User::with('dealer')->where('type', 'dealer')->where('id', $id)->firstOrfail();
        if (request()->ajax()) {
            return response()->json(['success' => 1, 'dealer' => $dealer]);
        }
        return view('employee/edit-dealer');
    }

    public function doEditDealer(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => ['required', 'exists:users,id'],
                'city' => ['required', 'max:50'],
                'state' => ['required', 'max:50'],
                'zipcode' => ['required', 'max:15'],
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => 0, 'errors' => $validator->errors()]);
            }
            $user = User::where('type', 'dealer')->where('id', $request->id)->firstOrfail();
            if (!$user) {
                return response()->json(['success' => 0, 'msg' => 'Dealer not found.']);
            }
            DealerDetails::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'city' => trim($request->city),
                    'state' => trim($request->state),
                    'zipcode' => trim($request->zipcode)
                ]
            );
            return response()->json(['success' => 1, 'msg' => 'Dealer Address Updated Successfully.', 'redirect' => route('dealers')]);
        } catch (Exception $err) {
            return response()->json(['success' => 0, 'msg' => 'Something went wrong']);
        }
    }
}
