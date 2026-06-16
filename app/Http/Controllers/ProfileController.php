<?php
// app/Http/Controllers/ProfileController.php — REPLACE ENTIRELY
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\RedirectResponse;  // ← correct import
use Illuminate\Support\Facades\Storage;
class ProfileController extends Controller
{
    /**
     * Show profile — different view per role
     */
    public function edit()
    {
        $user = auth()->user();

        // Customers get their own clean standalone profile
        if ($user->role === 'customer') {
            return view('profile.customer');
        }

        // Shop owners + admins get the sidebar layout version
        return view('profile.edit');
    }

    /**
     * Update name, email, phone
     */
    public function updatePhoto(Request $request): RedirectResponse  // ← use this type
    {
            $request->validate([
                'profile_photo' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            ]);

            $user = auth()->user();

            // Delete old photo if exists
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            // Store new photo
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->update(['profile_photo_path' => $path]);

            return back()->with('profile_success', 'Profile photo updated successfully.');
    }
    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $emailChanged = $user->email !== $data['email'];
        if ($emailChanged) {
            $data['email_verified_at'] = null;
        }

        $user->update($data);

        $message = $emailChanged
            ? 'Profile updated. Please verify your new email address.'
            : 'Profile updated successfully.';

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        return back()->with('profile_success', $message);
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', function ($attr, $val, $fail) {
                if (!Hash::check($val, auth()->user()->password)) {
                    $fail('The current password is incorrect.');
                }
            }],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('password_success', 'Password changed successfully.');
    }

    /**
     * Update vehicle info (customer only)
     */
    public function updateVehicle(Request $request)
    {
        $data = $request->validate([
            'vehicle_make'  => 'nullable|string|max:100',
            'vehicle_model' => 'nullable|string|max:100',
            'vehicle_year'  => 'nullable|string|max:4',
            'vehicle_plate' => 'nullable|string|max:20',
            'vehicle_type'  => 'nullable|in:sedan,suv,motorcycle,truck,van,other',
        ]);

        auth()->user()->update($data);

        return back()->with('profile_success', 'Vehicle information saved.');
    }

    /**
     * Delete account
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', function ($attr, $val, $fail) {
                if (!Hash::check($val, auth()->user()->password)) {
                    $fail('The password is incorrect.');
                }
            }],
        ]);

        $user = auth()->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('status', 'Your account has been deleted.');
    }
}