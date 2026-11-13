<x-header />

<div class="layout">
    <main class="cards-grid-content">
        
        @if (session('success'))
            <div class="form-success">{{ session('success') }}</div>
        @endif

        <div class="page-title-block" style="margin-bottom: 20px; text-align: left;">
            <h1>ROOM REQUESTS</h1>
            <p>Click on a room to request a booking.</p>
        </div>

        <div class="view-panel view-panel-grid">
            @foreach ($rooms as $room)
                <x-meetingcards :room="$room" :status="$statuses[$room->id] ?? 'available'" />
            @endforeach
        </div>

    </main>
</div>

<x-request-modal />