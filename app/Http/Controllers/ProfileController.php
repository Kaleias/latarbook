<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        // Default to 'info' tab
        $tab = request('tab', 'info');
        $users = [];

        // Security check: Only fetch all users if admin AND on the list tab
        if ($tab === 'list' && auth()->user()->role === 'admin') {
            $users = User::with('profile')->orderBy('name')->get();
        }

        // UPDATED: Points to the new shared folder location
        return view('shared.account', compact('tab', 'users'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:8|confirmed', // 'confirmed' requires a password_confirmation field
        ]);

        if (!Hash::check($request->old_password, auth()->user()->password)) {
            return back()->withErrors(['old_password' => 'Current password is incorrect.']);
        }

        auth()->user()->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();
        $profile = $user->profile ?? $user->profile()->create(); // Ensure profile exists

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
                'language' => $request->input('language', 'en')
            ]);
            return back()->with('success', 'Language preference saved.');
        }

        return back();
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $profile = $user->profile ?? $user->profile()->create();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone_number' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:255',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $profile->update([
            'phone_number' => $validated['phone_number'],
            'department' => $validated['department'],
        ]);

        return redirect()->route('account.index')->with('success', 'Profile updated successfully.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:admin,staff',
            'department' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'password' => 'required|min:8',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'department' => $validated['department'], // Keep for backward compatibility
            'password' => Hash::make($validated['password']),
        ]);

        $user->profile()->create([
            'department' => $validated['department'],
            'phone_number' => $validated['phone_number'],
            'email_notification' => true,
            'meeting_alert' => true,
            'report_alert' => true,
            'language' => 'en',
        ]);

        return redirect()->route('account.index', ['tab' => 'list'])->with('success', 'Account created successfully.');
    }
}