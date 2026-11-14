<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ReportController extends Controller
{
    public function index()
    {
        $filter = request('filter', 'upcoming');
        $sort = request('sort', 'newest');
        $now = now();

        $query = Booking::with(['room', 'reports.uploader'])
            ->where('status', '!=', 'cancelled');

        // Filter by tab (Upcoming vs Past)
        if ($filter === 'past') {
            $query->where('end_time', '<', $now);
        } else {
            $query->where('end_time', '>=', $now);
        }

        // Apply Sorting
        $direction = ($sort === 'oldest') ? 'asc' : 'desc';
        $query->orderBy('start_time', $direction);

        // Staff only sees their department
        if (auth()->user()->role !== 'admin') {
            $query->where('department', auth()->user()->department);
        }

        $bookings = $query->get();

        return view('shared.reports', ['bookings' => $bookings]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'file'       => 'required|file|max:204800|mimes:pdf,doc,docx,txt,png,jpg,jpeg',
            'password'   => 'nullable|string|min:4', // ADDED PASSWORD VALIDATION
        ]);

        $file = $request->file('file');
        $storedName = $file->hashName(); 
        $file->storeAs('reports', $storedName, 'public');

        Report::create([
            'booking_id'    => $validated['booking_id'],
            'uploaded_by'   => auth()->id(),
            'filename'      => $storedName,
            'original_name' => $file->getClientOriginalName(),
            // ADDED PASSWORD HASHING
            'password'      => $validated['password'] ? Hash::make($validated['password']) : null,
        ]);

        $route = auth()->user()->role === 'admin' ? 'reports.index' : 'staff.reports.index';
        return redirect()->route($route)->with('success', 'File uploaded.');
    }

    // NEW: Secure Download
    public function download(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        // If the file has a password, check it
        if ($report->password) {
            if (!$request->has('pass') || !Hash::check($request->pass, $report->password)) {
                return back()->withErrors(['file_password' => 'Incorrect or missing password for this file.']);
            }
        }

        $path = storage_path('app/public/reports/' . $report->filename);
        if (!file_exists($path)) {
            abort(404, 'File not found.');
        }
        
        return response()->download($path, $report->original_name);
    }

    // Delete the file from storage and database
    public function destroy(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        // If the file has a password, check it
        if ($report->password) {
            if (!$request->has('delete_pass') || !Hash::check($request->delete_pass, $report->password)) {
                return back()->withErrors(['file_password' => 'Incorrect password. Cannot delete.']);
            }
        }

        Storage::disk('public')->delete('reports/' . $report->filename);
        $report->delete();

        return back()->with('success', 'Report deleted.');
    }
}