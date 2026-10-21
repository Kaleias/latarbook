<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index()
    {
        $filter = request('filter', 'upcoming');
        $now = now();

        $query = Booking::with(['room', 'reports.uploader'])
            ->where('status', '!=', 'cancelled');

        // Filter by tab (Upcoming vs Past)
        if ($filter === 'past') {
            $query->where('end_time', '<', $now)->orderBy('start_time', 'desc');
        } else {
            $query->where('end_time', '>=', $now)->orderBy('start_time', 'asc');
        }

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
        ]);

        $file = $request->file('file');
        $storedName = $file->hashName(); 
        $file->storeAs('reports', $storedName, 'public');

        Report::create([
            'booking_id'    => $validated['booking_id'],
            'uploaded_by'   => auth()->id(),
            'filename'      => $storedName,
            'original_name' => $file->getClientOriginalName(),
        ]);

        $route = auth()->user()->role === 'admin' ? 'reports.index' : 'staff.reports.index';
        return redirect()->route($route)->with('success', 'File uploaded.');
    }

    // NEW: Delete the file from storage and database
    public function destroy($id)
    {
        $report = Report::findOrFail($id);
        
        // Delete the physical file from storage
        Storage::disk('public')->delete('reports/' . $report->filename);
        
        // Delete the database record
        $report->delete();

        return back()->with('success', 'Report deleted.');
    }
}