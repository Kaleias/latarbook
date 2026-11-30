<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Department;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    /**
     * Add a department. Its code is generated from the name (e.g. "Customer Service" becomes customer_service).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('departments', 'name')],
        ], ['name.unique' => 'A department with this name already exists.']);

        $code = Str::slug($validated['name'], '_');

        if ($code === '' || Department::where('code', $code)->exists()) {
            return back()->withErrors(['name' => 'A department with a similar name already exists.'])->withInput();
        }

        Department::create(['code' => $code, 'name' => $validated['name']]);

        return redirect()->route('account.index', ['tab' => 'departments'])->with('success', 'Department added.');
    }

    /**
     * Rename a department. Only the display name changes; the stored code stays the same.
     */
    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('departments', 'name')->ignore($department->id)],
        ], ['name.unique' => 'A department with this name already exists.']);

        $department->update(['name' => $validated['name']]);

        return redirect()->route('account.index', ['tab' => 'departments'])->with('success', 'Department renamed.');
    }

    /**
     * Delete a department, but only if no user, booking or request still uses it.
     */
    public function destroy(Department $department): RedirectResponse
    {
        $usage = static::usageCounts($department->code);

        if (array_sum($usage) > 0) {
            return redirect()->route('account.index', ['tab' => 'departments'])->withErrors([
                'error' => "Cannot delete {$department->name}: it is still used by {$usage['users']} user(s) and {$usage['bookings']} booking(s)/request(s). Move them to another department first.",
            ]);
        }

        $department->delete();

        return redirect()->route('account.index', ['tab' => 'departments'])->with('success', 'Department deleted.');
    }

    /**
     * How many users and bookings still reference a department code.
     *
     * @return array{users: int, bookings: int}
     */
    public static function usageCounts(string $code): array
    {
        return [
            'users' => User::where('department', $code)->count() + Profile::where('department', $code)->whereDoesntHave('user', fn ($query) => $query->where('department', $code))->count(),
            'bookings' => Booking::where('department', $code)->count() + BookingRequest::where('department', $code)->count(),
        ];
    }
}
