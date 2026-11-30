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

    <!-- Search Bar -->
    <div class="reports-search" style="display: flex; justify-content: center; margin-bottom: 20px;">
        <input type="search" id="request-search" placeholder="Search by name, room, or reason..." autocomplete="off" style="width: 100%; max-width: 500px; padding: 10px 16px; background: var(--bg-color); border: 1px solid var(--lined-color); border-radius: 8px; color: var(--text-color); font-size: 0.85rem;">
    </div>

    {{-- Pending requests: need a decision, soonest meeting first --}}
    <div class="request-section-header">
        <h2>Requests <span class="request-group-count">{{ $pending->count() }}</span></h2>
        <span class="request-section-hint">Waiting for approval &middot; soonest meeting first</span>
    </div>

    <div class="reports-list" id="pending-list">
        @forelse ($pending as $req)
            <x-request-card :req="$req" />
        @empty
            <p class="no-reports">No pending requests. You're all caught up.</p>
        @endforelse
    </div>

    <x-request-group key="approved" title="Approved" :requests="$approved" />

    <x-request-group key="rejected" title="Rejected" :requests="$rejected" />
</main>

<x-request-group-scripts />

<!-- Reject Modal -->
<div id="reject-modal" class="modal-overlay" style="display:none; z-index: 2000;">
    <div class="modal-card" style="max-width: 400px;">
        <span class="modal-close" onclick="closeRejectModal()">&times;</span>
        <h2 style="text-align: center; margin-bottom: 20px;">Reject Request</h2>
        
        <div class="form-group">
            <label>Reason for Rejection</label>
            <textarea id="reject-reason-input" rows="4" style="width: 100%; background: var(--bg-color); border: 1px solid var(--lined-color); border-radius: 8px; padding: 12px; color: var(--text-color);" placeholder="Please explain why this request is being rejected..."></textarea>
            <p id="reject-reason-error" role="alert" style="display: none; color: var(--error-color); font-size: 0.8rem; margin-top: 6px;">Please give a reason for the rejection.</p>
        </div>

        <div class="booking-actions" style="margin-top: 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <button type="button" class="btn btn-cancel" onclick="closeRejectModal()">Cancel</button>
            <button type="button" class="btn btn-cancel-booking" onclick="submitReject()" style="background: var(--error-color); border-color: var(--error-color);">Confirm Reject</button>
        </div>
    </div>
</div>

<script>
    // Search: filters every section and opens Approved / Rejected when they contain a match
    const requestSearch = document.getElementById('request-search');
    if (requestSearch) {
        requestSearch.addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase().trim();

            document.querySelectorAll('.request-card').forEach(card => {
                card.style.display = card.dataset.searchable.includes(searchTerm) ? '' : 'none';
            });

            if (searchTerm !== '') {
                document.querySelectorAll('.request-group').forEach(group => {
                    const hasMatch = [...group.querySelectorAll('.request-card')].some(card => card.style.display !== 'none');
                    if (hasMatch) group.open = true;
                });
            }
        });
    }

    // Custom Reject Modal Logic
    let currentRejectFormId = null;

    function openRejectModal(event, reqId) {
        event.preventDefault();
        currentRejectFormId = reqId;
        document.getElementById('reject-reason-input').value = '';
        document.getElementById('reject-reason-error').style.display = 'none';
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
            document.getElementById('reject-reason-error').style.display = 'block';
            document.getElementById('reject-reason-input').focus();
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