@props(['key', 'title', 'requests', 'forStaff' => false])

{{-- A collapsible section of processed requests (approved or rejected) with its own sort menu. --}}
<details class="request-group request-group--{{ $key }}" data-group="{{ $key }}">
    <summary>
        <span class="request-group-title">{{ $title }} <span class="request-group-count">{{ $requests->count() }}</span></span>
        <svg class="request-group-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
    </summary>

    <div class="request-group-body">
        <div class="request-group-toolbar">
            <label>
                Sort by
                <select class="request-sort" data-target="{{ $key }}-list">
                    <option value="processed-desc">Recently {{ $key }}</option>
                    <option value="processed-asc">Oldest {{ $key }} first</option>
                    <option value="meeting-asc">Meeting date (soonest)</option>
                    <option value="meeting-desc">Meeting date (latest)</option>
                    <option value="requested-desc">Request date (newest)</option>
                </select>
            </label>
        </div>

        <div class="reports-list" id="{{ $key }}-list">
            @forelse ($requests as $req)
                <x-request-card :req="$req" :for-staff="$forStaff" />
            @empty
                <p class="no-reports">No {{ $key }} requests.</p>
            @endforelse
        </div>
    </div>
</details>
