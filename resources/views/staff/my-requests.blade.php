<x-header />

<main class="reports-page">
    <div class="reports-header">
        <h1>MY REQUESTS</h1>
        <p>Track the status of your booking requests</p>
    </div>

    {{-- Pending requests: waiting for an admin, soonest meeting first --}}
    <div class="request-section-header">
        <h2>Pending <span class="request-group-count">{{ $pending->count() }}</span></h2>
        <span class="request-section-hint">Waiting for admin approval &middot; soonest meeting first</span>
    </div>

    <div class="reports-list" id="pending-list">
        @forelse ($pending as $req)
            <x-request-card :req="$req" :for-staff="true" />
        @empty
            <p class="no-reports">No pending requests.</p>
        @endforelse
    </div>

    <x-request-group key="approved" title="Approved" :requests="$approved" :for-staff="true" />
    <x-request-group key="rejected" title="Rejected" :requests="$rejected" :for-staff="true" />
</main>

<x-request-group-scripts />
