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

    {{-- Approved requests: collapsible, with their own sort --}}
    <details class="request-group request-group--approved" data-group="approved">
        <summary>
            <span class="request-group-title">Approved <span class="request-group-count">{{ $approved->count() }}</span></span>
            <svg class="request-group-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
        </summary>

        <div class="request-group-body">
            <div class="request-group-toolbar">
                <label>
                    Sort by
                    <select class="request-sort" data-target="approved-list">
                        <option value="processed-desc">Recently approved</option>
                        <option value="processed-asc">Oldest approved first</option>
                        <option value="meeting-asc">Meeting date (soonest)</option>
                        <option value="meeting-desc">Meeting date (latest)</option>
                        <option value="requested-desc">Request date (newest)</option>
                    </select>
                </label>
            </div>

            <div class="reports-list" id="approved-list">
                @forelse ($approved as $req)
                    <x-request-card :req="$req" />
                @empty
                    <p class="no-reports">No approved requests.</p>
                @endforelse
            </div>
        </div>
    </details>

    {{-- Rejected requests: collapsible, with their own sort --}}
    <details class="request-group request-group--rejected" data-group="rejected">
        <summary>
            <span class="request-group-title">Rejected <span class="request-group-count">{{ $rejected->count() }}</span></span>
            <svg class="request-group-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
        </summary>

        <div class="request-group-body">
            <div class="request-group-toolbar">
                <label>
                    Sort by
                    <select class="request-sort" data-target="rejected-list">
                        <option value="processed-desc">Recently rejected</option>
                        <option value="processed-asc">Oldest rejected first</option>
                        <option value="meeting-asc">Meeting date (soonest)</option>
                        <option value="meeting-desc">Meeting date (latest)</option>
                        <option value="requested-desc">Request date (newest)</option>
                    </select>
                </label>
            </div>

            <div class="reports-list" id="rejected-list">
                @forelse ($rejected as $req)
                    <x-request-card :req="$req" />
                @empty
                    <p class="no-reports">No rejected requests.</p>
                @endforelse
            </div>
        </div>
    </details>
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

    /**
     * Per-section sort for Approved and Rejected. Options are "<field>-<asc|desc>", where field is
     * processed (approved/rejected date), meeting (meeting start) or requested (request date),
     * matching the data-* timestamps on each card.
     */
    function sortRequestList(select) {
        const list = document.getElementById(select.dataset.target);
        const [field, direction] = select.value.split('-');
        const cards = [...list.querySelectorAll('.request-card')];

        cards.sort((a, b) => {
            const difference = Number(a.dataset[field]) - Number(b.dataset[field]);
            return direction === 'asc' ? difference : -difference;
        });

        cards.forEach(card => list.appendChild(card));

        try {
            localStorage.setItem('latarbook.requestSort.' + select.dataset.target, select.value);
        } catch (error) {
            // Storage unavailable: sorting still works on this page.
        }
    }

    // Remember each section's sort and open/closed state in this browser
    document.querySelectorAll('.request-sort').forEach(select => {
        try {
            const saved = localStorage.getItem('latarbook.requestSort.' + select.dataset.target);
            if (saved) select.value = saved;
        } catch (error) {}
        select.addEventListener('change', () => sortRequestList(select));
        sortRequestList(select);
    });

    document.querySelectorAll('.request-group').forEach(group => {
        const key = 'latarbook.requestGroupOpen.' + group.dataset.group;
        try {
            group.open = localStorage.getItem(key) === '1';
        } catch (error) {}
        group.addEventListener('toggle', () => {
            try {
                localStorage.setItem(key, group.open ? '1' : '0');
            } catch (error) {}
        });
    });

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