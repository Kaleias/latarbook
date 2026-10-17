<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $query = Booking::with(['room', 'reports.uploader'])
            ->where('status', '!=', 'cancelled')
            ->orderBy('start_time', 'desc');

        if (auth()->user()->role !== 'admin') {
            $query->where('department', auth()->user()->department);
        }

        $bookings = $query->get();

        // UPDATED: Points to the shared folder
        return view('shared.reports', ['bookings' => $bookings]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'file'       => 'required|file|max:204800|mimes:pdf,doc,docx,txt,png,jpg,jpeg',
        ]);

        $file = $request->file('file');

        $storedName = $file->hashName();  // random unique name
        $file->storeAs('reports', $storedName, 'public');

        Report::create([
            'booking_id'    => $validated['booking_id'],
            'uploaded_by'   => auth()->id(),
            'filename'      => $storedName,
            'original_name' => $file->getClientOriginalName(),
        ]);

        // Redirect based on role so staff don't hit a 403 on the admin route
        $route = auth()->user()->role === 'admin' ? 'reports.index' : 'staff.reports.index';

        return redirect()->route($route)->with('success', 'File uploaded.');
    }
}