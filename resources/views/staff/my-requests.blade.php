<x-header />

<main class="reports-page">
    <div class="reports-header">
        <h1>MY REQUESTS</h1>
        <p>Track the status of your booking requests</p>
    </div>

    <div class="reports-list">
        @forelse($requests as $req)
            <div class="report-row">
                <div class="report-row-header">
                    <div>
                        <h3>
                            {{ strtoupper($req->title) }} 
                            <span class="booking-status-badge {{ $req->status === 'pending' ? 'badge--partial' : ($req->status === 'approved' ? 'badge--available' : 'badge--cancelled') }}">
                                {{ ucfirst($req->status) }}
                            </span>
                        </h3>
                        <span class="report-date">
                            {{ $req->room->name ?? 'Unknown Room' }} | 
                            {{ $req->start_time ? $req->start_time->format('d M, g:i A') : 'N/A' }} - 
                            {{ $req->end_time ? $req->end_time->format('g:i A') : 'N/A' }}
                        </span>
                        <p style="margin-top: 10px; font-size: 0.9rem; color: var(--text-color);"><strong>Your Reason:</strong> {{ $req->reason }}</p>

                        <!-- Admin note for rejected requests -->
                        @if($req->status === 'rejected' && $req->admin_note)
                            <div style="margin-top: 12px; padding: 12px; background: rgba(248, 81, 73, 0.1); border-left: 4px solid var(--error-color); border-radius: 4px;">
                                <strong style="color: var(--error-color); font-size: 0.85rem; display: block; margin-bottom: 4px;">Rejection Reason:</strong>
                                <span style="color: var(--text-color); font-size: 0.85rem;">{{ $req->admin_note }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="no-reports">You haven't made any requests yet.</p>
        @endforelse
    </div>
</main>