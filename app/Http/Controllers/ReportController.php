<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /**
     * Reports page: meetings (not cancelled) with their uploaded files, filtered by tab (upcoming / past)
     * and sorted newest or oldest first. Staff only see their own department.
     */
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

    /**
     * Upload a report file for a meeting. An optional password is stored hashed.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'file' => 'required|file|max:204800|mimes:pdf,doc,docx,txt,png,jpg,jpeg',
            'password' => 'nullable|string|min:4',
        ]);

        $file = $request->file('file');
        $storedName = $file->hashName();
        $file->storeAs('reports', $storedName);

        Report::create([
            'booking_id' => $validated['booking_id'],
            'uploaded_by' => auth()->id(),
            'filename' => $storedName,
            'original_name' => $file->getClientOriginalName(),
            'password' => $validated['password'] ? Hash::make($validated['password']) : null,
        ]);

        return back()->with('success', 'File uploaded.');
    }

    /**
     * Download a report. Staff may only download files from their own department.
     * Password-protected files need the password, sent by POST so it never appears in the URL.
     */
    public function download(Request $request, $id)
    {
        $report = Report::with('booking')->findOrFail($id);

        $user = auth()->user();
        if ($user->role !== 'admin' && $report->booking?->department !== $user->department) {
            abort(403, 'You do not have access to this file.');
        }

        if ($report->password) {
            if (! $request->has('pass') || ! Hash::check($request->pass, $report->password)) {
                return back()->withErrors(['file_password' => 'Incorrect or missing password for this file.']);
            }
        }

        if (! Storage::exists('reports/'.$report->filename)) {
            abort(404, 'File not found on the server.');
        }

        return Storage::download('reports/'.$report->filename, $report->original_name);
    }

    /**
     * Delete a report file from storage and the database (password required if the file has one).
     */
    public function destroy(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        // If the file has a password, check it
        if ($report->password) {
            if (! $request->has('delete_pass') || ! Hash::check($request->delete_pass, $report->password)) {
                return back()->withErrors(['file_password' => 'Incorrect password. Cannot delete.']);
            }
        }

        Storage::delete('reports/'.$report->filename);
        $report->delete();

        return back()->with('success', 'Report deleted.');
    }
}
