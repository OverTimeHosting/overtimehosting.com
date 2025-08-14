<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserProfileController extends Controller
{
    /**
     * Show the dashboard with user information.
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'User not authenticated'); // Optional: Prevent access if not authenticated
        }

        return view('dashboard', compact('user'));
    }

    /**
     * Save or update address and related information in the user table.
     */
    public function saveAddress(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'address' => 'required|string',
            'phone_number' => 'required|string|max:15',
        ]);

        $user = Auth::user();

        // Update user address details
        $user->update([
            'name' => $request->name,
            'country' => $request->country,
            'city' => $request->city,
            'address' => $request->address,
            'phone_number' => $request->phone_number,
        ]);

        return redirect()->back()->with('success', 'Address and contact information updated successfully!');
    }

    /**
     * Update the user's profile picture.
     */
    public function updateProfilePicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|max:2048',
        ]);

        $user = Auth::user();

        // Store the profile picture and update the user record
        $path = $request->file('profile_picture')->store('profile_pictures', 'public');
        $user->update(['profile_picture' => $path]);

        return redirect()->back()->with('success', 'Profile picture updated successfully!');
    }

    /**
     * Save or update the user's rank.
     */
    public function saveRank(Request $request)
    {
        $request->validate([
            'rank' => 'required|in:Basic,PRO,Expert',
        ]);

        $user = Auth::user();

        // Update the rank
        $user->update(['rank' => $request->rank]);

        return redirect()->back()->with('success', 'Rank updated successfully!');
    }
}
