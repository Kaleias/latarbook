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

    <!-- ADDED: Search Bar -->
    <div class="reports-search" style="display: flex; justify-content: center; margin-bottom: 20px;">
        <input type="search" id="request-search" placeholder="Search by name, room, or reason..." autocomplete="off" style="width: 100%; max-width: 500px; padding: 10px 16px; background: var(--bg-color); border: 1px solid var(--lined-color); border-radius: 8px; color: var(--text-color); font-size: 0.85rem;">
    </div>

    <div class="reports-list" id="requests-list">
        @forelse($requests as $req)
            <!-- ADDED: data-searchable attribute for JS filtering -->
            <div class="report-row" data-searchable="{{ strtolower($req->title . ' ' . ($req->user->name ?? '') . ' ' . ($req->room->name ?? '') . ' ' . $req->reason) }}">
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
        @empty
            <p class="no-reports">No requests found.</p>
        @endforelse
    </div>
</main>

<!-- Reject Modal -->
<div id="reject-modal" class="modal-overlay" style="display:none; z-index: 2000;">
    <div class="modal-card" style="max-width: 400px;">
        <span class="modal-close" onclick="closeRejectModal()">&times;</span>
        <h2 style="text-align: center; margin-bottom: 20px;">Reject Request</h2>
        
        <div class="form-group">
            <label>Reason for Rejection</label>
            <textarea id="reject-reason-input" rows="4" style="width: 100%; background: var(--bg-color); border: 1px solid var(--lined-color); border-radius: 8px; padding: 12px; color: var(--text-color);" placeholder="Please explain why this request is being rejected..."></textarea>
        </div>

        <div class="booking-actions" style="margin-top: 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <button type="button" class="btn btn-cancel" onclick="closeRejectModal()">Cancel</button>
            <button type="button" class="btn btn-cancel-booking" onclick="submitReject()" style="background: var(--error-color); border-color: var(--error-color);">Confirm Reject</button>
        </div>
    </div>
</div>

<script>
    // Search Filter Logic
    const requestSearch = document.getElementById('request-search');
    if (requestSearch) {
        requestSearch.addEventListener('input', function(e) {
            let searchTerm = e.target.value.toLowerCase().trim();
            let requestRows = document.querySelectorAll('.report-row');
            
            requestRows.forEach(row => {
                let searchableText = row.dataset.searchable.toLowerCase();
                if (searchableText.includes(searchTerm)) {
                    row.style.display = ''; 
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Custom Reject Modal Logic
    let currentRejectFormId = null;

    function openRejectModal(event, reqId) {
        event.preventDefault();
        currentRejectFormId = reqId;
        document.getElementById('reject-reason-input').value = '';
        document.getElementById('reject-modal').style.display = 'flex';
        return false;
    }

    function closeRejectModal() {
        document.getElementById('reject-modal').style.display = 'none';
        currentRejectFormId = null;
    }

    function submitReject() {
        const reason = document.getElementById('reject-reason-input').value.trim();
        
        if (reason === "") {
            alert("Please provide a reason for the rejection.");
            return;
        }

        const hiddenInput = document.getElementById('admin_note_' + currentRejectFormId);
        if (hiddenInput) {
            hiddenInput.value = reason;
        }

        const form = document.getElementById('reject-form-' + currentRejectFormId);
        if (form) {
            form.onsubmit = null;
            form.submit();
        }
    }

    document.getElementById('reject-modal').addEventListener('click', function(e) {
        if (e.target === this) closeRejectModal();
    });
</script>