<x-header />

<main class="reports-page">
    <div class="reports-header">
        <h1>BOOKING REQUESTS</h1>
    </div>

    @if (session('success'))
        <div class="form-success" style="margin-bottom: 20px;">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="form-errors" style="margin-bottom: 20px;">
            <ul>@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
        </div>
    @endif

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
                            Requested by: <strong>{{ $req->user->name ?? 'Unknown' }}</strong> | {{ $req->room->name ?? 'Unknown' }} | {{ $req->start_time ? $req->start_time->format('d M, g:i A') : 'N/A' }} - {{ $req->end_time ? $req->end_time->format('g:i A') : 'N/A' }}
                        </span>
                        <p style="margin-top: 10px; font-size: 0.9rem; color: var(--text-color);"><strong>Reason:</strong> {{ $req->reason }}</p>
                    </div>
                    
                    @if($req->status === 'pending')
                        <div style="display: flex; gap: 10px;">
                            <form method="POST" action="{{ route('admin.requests.action', $req->id) }}">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="btn btn-confirm" style="padding: 8px 16px;">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.requests.action', $req->id) }}">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="btn btn-cancel-booking" style="padding: 8px 16px;">Reject</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="no-reports">No requests found.</p>
        @endforelse
    </div>
</main>