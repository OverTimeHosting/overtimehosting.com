<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Show the Account Page
    public function account()
    {
        $user = Auth::user();

        return view('account', compact('user'));
    }

    // Handle Account Update
    public function updateAccount(Request $request)
    {
        $user = Auth::user();

        // Validate the input
        $request->validate([
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'delivery_address' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:15',
            'country' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
        ]);

        // Save the profile picture
        if ($request->hasFile('profile_picture')) {
            $fileName = time() . '.' . $request->profile_picture->extension();
            $request->profile_picture->move(public_path('uploads'), $fileName);
            $user->profile_picture = 'uploads/' . $fileName;
        }

        // Update the user information
        $user->update($request->except('profile_picture'));

        return redirect()->back()->with('success', 'Account updated successfully!');
    }
}
