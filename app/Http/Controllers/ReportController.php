<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        return view('admin.reports', ['bookings' => $bookings]);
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
            'uploaded_by'   => Auth::id(),
            'filename'      => $storedName,
            'original_name' => $file->getClientOriginalName(),
        ]);

        return redirect()->route('reports.index')
            ->with('success', 'File uploaded.');
    }
}