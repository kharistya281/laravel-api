<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Users::all();
        return response()->json([
            'status' => true,
            'messege' => 'Successfully found all data',
            'data' => $user
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = Validator::make($request->all(),[
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required | email'
        ]);

        if($validate->fails()){
            return response()->json([
                'status' => false,
                'messege' => 'Validate error',
                'errors' => $validate->errors()
            ], 422);
        }

        $user = Users::create($request->all());
        return response()->json([
            'status' => true,
            'messege' => 'Successfully inputed data',
            'data' => $user
        ], 201);
        
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = Users::findOrFail($id);
        return response()->json([
            'status' => true,
            'messege' => 'Successfully found data',
            'data' => $user
        ], 200);
    }
    
    /**
     * Update the specified resource in storage.
    */
    public function update(Request $request, string $id)
    {
        $validate = Validator::make($request->all(),[
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required | email'
        ]);
    
        if($validate->fails()){
            return response()->json([
                'status' => false,
                'messege' => 'Validate error',
                'errors' => $validate->errors()
            ], 422);
        }

        $user = Users::findOrFail($id);
        $user->update($request->all());
        return response()->json([
            'status' => true,
            'messege' => 'Successfully updated data',
            'data' => $user
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Users::findOrFail($id);
        $user->delete();
        return response()->json([
            'status' => true,
            'messege' => 'Successfully deleted data',
        ], 204);
    }
}
