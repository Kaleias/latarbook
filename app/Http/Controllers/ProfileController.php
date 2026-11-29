<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Account page. The "list" and "departments" tabs are admin-only; staff fall back to the info tab.
     */
    public function index()
    {
        $tab = request('tab', 'info');
        $users = collect();
        $departments = collect();

        if (in_array($tab, ['list', 'departments']) && auth()->user()->role !== 'admin') {
            $tab = 'info';
        }

        if ($tab === 'departments') {
            $departments = Department::orderBy('name')->get()->map(function (Department $department) {
                $department->usage = DepartmentController::usageCounts($department->code);

                return $department;
            });
        }

        if ($tab === 'list' && auth()->user()->role === 'admin') {
            $users = User::with('profile')->orderBy('name')->get();
        }

        return view('shared.account', compact('tab', 'users', 'departments'));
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

    /**
     * Update the logged-in user's own profile: name, avatar and phone for everyone,
     * email and department for admins only. Phone numbers are stored as digits only.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'email' => ['sometimes', 'required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone_number' => 'nullable|string|min:10|max:20',
            'department' => ['nullable', Rule::exists('departments', 'code')],
        ]);

        $user->name = $request->name;

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::exists($user->avatar)) {
                Storage::delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars');
            $user->avatar = $path;
        }

        // Only admins can change their own email and department
        if ($request->has('email') && $user->role === 'admin') {
            $user->email = $request->email;
        }

        if ($request->has('department') && $user->role === 'admin') {
            $user->department = $request->input('department');
        }

        $user->save();

        $profile = $user->profile ?? $user->profile()->create();
        $profileChanges = [];
        if ($request->has('phone_number')) {
            $profileChanges['phone_number'] = $request->filled('phone_number')
                ? preg_replace('/[^0-9]/', '', $request->input('phone_number'))
                : null;
        }
        if ($request->has('department') && $user->role === 'admin') {
            $profileChanges['department'] = $request->input('department');
        }
        if ($profileChanges) {
            $profile->update($profileChanges);
        }

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Create an account (admin only).
     *
     * If the email belongs to a deleted account, that account is restored with the new details instead,
     * so the person's old bookings and reports are linked to them again.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->whereNull('deleted_at')],
            'role' => 'required|in:admin,staff',
            'department' => ['nullable', Rule::exists('departments', 'code')],
            'phone_number' => 'nullable|string|min:10|max:20',
            'password' => 'required|min:8',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        // Keep digits only
        $phone = null;
        if (! empty($validated['phone_number'])) {
            $phone = preg_replace('/[^0-9]/', '', $validated['phone_number']);
        }

        // Handle Avatar upload for new accounts
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars');
        }

        $accountDetails = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'department' => $validated['department'] ?? null,
            'password' => Hash::make($validated['password']),
            'avatar' => $avatarPath,
        ];

        $profileDetails = [
            'department' => $validated['department'] ?? null,
            'phone_number' => $phone,
            'email_notification' => true,
            'meeting_alert' => true,
            'report_alert' => true,
            'language' => 'en',
        ];

        $deletedUser = User::onlyTrashed()->where('email', $validated['email'])->first();

        if ($deletedUser) {
            $deletedUser->restore();
            $deletedUser->update($accountDetails);
            $deletedUser->profile()->updateOrCreate([], $profileDetails);

            return redirect()->route('account.index', ['tab' => 'list'])->with('success', 'This email belonged to a deleted account, so that account was restored with the new details.');
        }

        $user = User::create($accountDetails);
        $user->profile()->create($profileDetails);

        return redirect()->route('account.index', ['tab' => 'list'])->with('success', 'Account created successfully.');
    }

    /**
     * Admin edits a user's details. A new password can also be set here
     * (for example when a user can't receive the reset email); leaving it blank keeps the current one.
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $profile = $user->profile ?? $user->profile()->create();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'ends_with:@latar.com', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,staff',
            'department' => ['nullable', Rule::exists('departments', 'code')],
            'phone_number' => 'nullable|string|min:10|max:20',
            'new_password' => 'nullable|string|min:8',
        ]);

        // Keep digits only
        $phone = null;
        if (! empty($validated['phone_number'])) {
            $phone = preg_replace('/[^0-9]/', '', $validated['phone_number']);
        }

        $accountChanges = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'department' => $validated['department'] ?? null,
        ];

        // Optional: the admin sets a new password for the user (left blank = unchanged)
        if (! empty($validated['new_password'])) {
            $accountChanges['password'] = Hash::make($validated['new_password']);
        }

        $user->update($accountChanges);

        $profile->update([
            'department' => $validated['department'] ?? null,
            'phone_number' => $phone,
        ]);

        return back()->with('success', 'User updated successfully.');
    }

    /**
     * Delete a user (soft delete): they can no longer log in, but their bookings stay in history.
     */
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
