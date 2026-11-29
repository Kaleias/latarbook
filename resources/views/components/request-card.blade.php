@props(['req', 'forStaff' => false])

{{-- One booking request. Admins get Approve / Reject buttons on pending requests; staff (forStaff) see their own requests read-only. --}}
<div class="report-row request-card"
    data-searchable="{{ strtolower($req->title.' '.($req->user->name ?? '').' '.($req->room->name ?? '').' '.$req->reason.' '.$req->admin_note) }}"
    data-meeting="{{ $req->start_time?->timestamp }}"
    data-processed="{{ $req->updated_at?->timestamp }}"
    data-requested="{{ $req->created_at?->timestamp }}">
    <div class="report-row-header">
        <div>
            <h3>
                {{ strtoupper($req->title) }}
                <span class="booking-status-badge {{ $req->status === 'pending' ? 'badge--partial' : ($req->status === 'approved' ? 'badge--available' : 'badge--cancelled') }}">
                    {{ ucfirst($req->status) }}
                </span>
            </h3>
            <span class="report-date">
                @unless ($forStaff)
                    Requested by: <strong>{{ $req->user->name ?? 'Unknown' }}</strong> |
                @endunless
                {{ $req->room->name ?? 'Unknown' }} | {{ $req->start_time ? $req->start_time->format('d M, g:i A') : 'N/A' }} - {{ $req->end_time ? $req->end_time->format('g:i A') : 'N/A' }}
            </span>
            <p style="margin-top: 10px; font-size: 0.9rem; color: var(--text-color);"><strong>{{ $forStaff ? 'Your Reason' : 'Reason' }}:</strong> {{ $req->reason }}</p>

            @if ($req->status === 'rejected' && $req->admin_note)
                <p class="request-note"><strong>Rejection reason:</strong> {{ $req->admin_note }}</p>
            @endif

            @if ($req->status === 'pending' && $forStaff)
                <p class="request-processed">Waiting for admin approval &middot; requested {{ $req->created_at->diffForHumans() }}</p>
            @elseif ($req->status !== 'pending')
                <p class="request-processed">{{ ucfirst($req->status) }} {{ $req->updated_at->diffForHumans() }} &middot; {{ $req->updated_at->format('d M Y, g:i A') }}</p>
            @endif
        </div>

        @if ($req->status === 'pending' && ! $forStaff)
            <div style="display: grid; grid-template-columns: 100px 100px; gap: 10px; flex-shrink: 0;">
                <form method="POST" action="{{ route('admin.requests.action', $req->id) }}" style="width: 100%; margin: 0;">
                    @csrf
                    <input type="hidden" name="action" value="approve">
                    <button type="submit" class="btn btn-confirm" style="width: 100%; height: 38px; padding: 0; display: flex; justify-content: center; align-items: center; box-sizing: border-box; font-size: 0.8rem;">Approve</button>
                </form>

                <form id="reject-form-{{ $req->id }}" method="POST" action="{{ route('admin.requests.action', $req->id) }}" onsubmit="return openRejectModal(event, {{ $req->id }});" style="width: 100%; margin: 0;">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <input type="hidden" name="admin_note" id="admin_note_{{ $req->id }}" value="">
                    <button type="submit" class="btn btn-cancel-booking" style="width: 100%; height: 38px; padding: 0; display: flex; justify-content: center; align-items: center; box-sizing: border-box; font-size: 0.8rem; border: 1px solid var(--error-color);">Reject</button>
                </form>
            </div>
        @endif
    </div>
</div>
