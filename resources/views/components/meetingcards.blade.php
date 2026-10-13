@props(['room'])

<a href="{{ route('rooms.show', $room->id) }}" class="card">
    <div class="card-body">
        <div class="card-info">
            <h2>{{ $room->name }}</h2>
            <span class="badge badge--{{ strtolower(str_replace(' ', '-', $room->status)) }}">{{ ucfirst($room->status) }}</span>
        </div>
        <div class="card-image">
            <img src="{{ asset('images/'.$room->image) }}" alt="Avatar" style="width:100%">
        </div>
        {{-- In the Future Change into <img src="{{ asset($room->image) }}">     --}}

        <div>
            <span class="meta-item">
                {{-- User --}}
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users preview-icon">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/>
                </svg>
                <p>Up to {{ $room->capacity }} Person</p>
            </span>

            <span class="meta-item">
                {{-- Location --}}
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin preview-icon">
                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>
                </svg>
                <p>{{ $room->floor }} Floor</p>
            </span >
            <span class="meta-item"><p>{{ $room->bookings_today }} Bookings Today</p></span>
        </div>
    </div>    
</a>