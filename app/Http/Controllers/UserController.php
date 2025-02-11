<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function userList()
    {
        $users = User::all();
        return view('dashboard.user-list', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'status' => 'required|boolean',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->status = $request->status;

        $user->password = Hash::make('1234567890');

        $user->save();

        return redirect()->route('user.list')->with('success', 'User added successfully.');
    }

    public function updateUser(Request $request)
    {
        $user = User::find($request->id);
        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }
        $user->name = $request->name;
        $user->email = $request->email;
        $user->status = $request->status;

        $user->save();

        return redirect()->route('user.list')->with('success', 'User updated successfully.');
    }

    public function deleteUser($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return redirect()->route('user.list')->with('success', 'User deleted successfully.');
        }
        return redirect()->route('user.list')->with('error', 'User not found.');
    }
}
