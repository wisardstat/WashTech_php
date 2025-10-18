<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $users = CustomUser::when($search, function ($query, $search) {
            return $query->search($search);
        })->orderBy('user_create_datetime', 'desc')->paginate(10);

        return view('users.index', compact('users', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_fname' => 'required|string|max:100',
            'user_lname' => 'required|string|max:100',
            'user_login' => 'required|string|max:50|unique:users,user_login',
            'user_password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = CustomUser::create([
            'user_fname' => $request->user_fname,
            'user_lname' => $request->user_lname,
            'user_login' => $request->user_login,
            'user_password' => $request->user_password,
            'user_create_datetime' => now(),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomUser $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomUser $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CustomUser $user)
    {
        $validator = Validator::make($request->all(), [
            'user_fname' => 'required|string|max:100',
            'user_lname' => 'required|string|max:100',
            'user_login' => 'required|string|max:50|unique:users,user_login,' . $user->user_id . ',user_id',
            'user_password' => 'nullable|string|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $updateData = [
            'user_fname' => $request->user_fname,
            'user_lname' => $request->user_lname,
            'user_login' => $request->user_login,
        ];

        if ($request->filled('user_password')) {
            $updateData['user_password'] = $request->user_password;
        }

        $user->update($updateData);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomUser $user)
    {
        $user->delete();
        
        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully!');
    }
}
