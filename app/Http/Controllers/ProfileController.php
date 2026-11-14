<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $tab = request('tab', 'info');
        $users = [];

        if ($tab === 'list' && auth()->user()->role === 'admin') {
            $users = User::with('profile')->orderBy('name')->get();
        }

        return view('shared.account', compact('tab', 'users'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if (! Hash::check($request->old_password, auth()->user()->password)) {
            return back()->withErrors(['old_password' => 'Current password is incorrect.']);
        }

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();
        $profile = $user->profile ?? $user->profile()->create();

        if ($request->has('settings_type') && $request->settings_type === 'notifications') {
            $profile->update([
                'email_notification' => $request->boolean('email_notification'),
                'meeting_alert' => $request->boolean('meeting_alert'),
                'report_alert' => $request->boolean('report_alert'),
            ]);

            return back()->with('success', 'Notification settings saved.');
        }

        if ($request->has('settings_type') && $request->settings_type === 'language') {
            $profile->update([
                'language' => $request->input('language', 'en'),
            ]);

            return back()->with('success', 'Language preference saved.');
        }

        return back();
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $user->name = $request->name;

        if ($request->hasFile('avatar')) {
            // Delete old avatar if it exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Save new avatar
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        if ($request->has('email')) {
            $user->email = $request->email;
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:admin,staff',
            'department' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|min:10|max:20',
            'password' => 'required|min:8',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        // 👇 CLEAN PHONE NUMBER: Remove everything except digits
        $phone = null;
        if (!empty($validated['phone_number'])) {
            $phone = preg_replace('/[^0-9]/', '', $validated['phone_number']);
        }

        // Handle Avatar upload for new accounts
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'department' => $validated['department'],
            'password' => Hash::make($validated['password']),
            'avatar' => $avatarPath,
        ]);

        $user->profile()->create([
            'department' => $validated['department'],
            'phone_number' => $phone, // Save clean digits
            'email_notification' => true,
            'meeting_alert' => true,
            'report_alert' => true,
            'language' => 'en',
        ]);

        return redirect()->route('account.index', ['tab' => 'list'])->with('success', 'Account created successfully.');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $profile = $user->profile ?? $user->profile()->create();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'ends_with:@latar.com', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,staff',
            'department' => ['nullable', Rule::in(['hr', 'finance', 'it', 'marketing'])],
            'phone_number' => 'nullable|string|min:10|max:20',
        ]);

        // 👇 CLEAN PHONE NUMBER: Remove everything except digits
        $phone = null;
        if (!empty($validated['phone_number'])) {
            $phone = preg_replace('/[^0-9]/', '', $validated['phone_number']);
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'department' => $validated['department'],
        ]);

        $profile->update([
            'department' => $validated['department'],
            'phone_number' => $phone, // Save clean digits
        ]);

        return back()->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        if (auth()->id() == $id) {
            return back()->withErrors(['error' => 'You cannot delete your own account.']);
        }

        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }
}