@props(['room', 'status' => null])

@php
    $currentStatus = $status ?? $room->status;
@endphp

{{-- meetingcards --}}

<div class="card"
     style="cursor: pointer;"
     onclick="{{ auth()->user()->role === 'admin' ? 'openBookingModal(this)' : 'openRequestModal(this)' }}"
     data-id="{{ $room->id }}"
     data-name="{{ $room->name }}"
     data-floor="{{ $room->floor }}"
     data-capacity="{{ $room->capacity }}">

    <div class="card-body">
        <div class="card-info">
            <h2>{{ $room->name }}</h2>
            <span class="badge badge--{{ $currentStatus }}">
                {{ ucwords(str_replace('-', ' ', $currentStatus)) }}
            </span>
        </div>
        
        <div class="card-image">
            <img src="{{ str_contains($room->image, 'rooms/') ? Storage::url($room->image) : asset('images/' . $room->image) }}" alt="Room Image">
        </div>

        <div class="meta-row">
            <span class="meta-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users preview-icon">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/>
                </svg>
                <p>Up to {{ $room->capacity }} {{ Str::plural('person', $room->capacity) }}</p>
            </span>

            <span class="meta-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin preview-icon">
                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>
                </svg>
                <p>Floor {{ $room->floor }}</p>
            </span>
            
            <span class="meta-item">
                @php $bookingsToday = $room->bookings()->whereDate('start_time', today())->where('status', 'active')->count(); @endphp
                <p>{{ $bookingsToday }} {{ Str::plural('booking', $bookingsToday) }} today</p>
            </span>
        </div>

        @if (!empty($room->amenities))
            <div class="amenities-row">
                @foreach ($room->amenities as $amenity)
                    <span class="amenity-tag">
                        @switch($amenity)
                            @case('display')
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-monitor preview-icon">
                                    <rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/>
                                </svg>
                                @break
                            @case('wifi')
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wifi preview-icon">
                                    <path d="M12 20h.01"/><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.859a10 10 0 0 1 14 0"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/>
                                </svg>
                                @break
                            @case('whiteboard')
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-presentation preview-icon">
                                    <path d="M2 3h20"/><path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"/><path d="m7 21 5-5 5 5"/>
                                </svg>
                                @break
                        @endswitch
                        {{ ucfirst($amenity) }}
                    </span>
                @endforeach
            </div>
        @endif
    </div>    
</div>