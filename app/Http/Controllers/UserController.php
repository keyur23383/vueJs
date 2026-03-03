<?php

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|email|unique:users',
            'mobile'     => 'required',
            'age'        => 'required|integer',
            'bdate'      => 'required|date',
            'about'      => 'nullable',
        ]);

        User::create($data);

        return response()->json(['status' => 'success']);
    }
}