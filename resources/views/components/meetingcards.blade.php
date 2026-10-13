<div class="card">
    <div class="card-body">
        <h2><b>Meeting Room 1</b></h2>
        <div class="card-image">
            <img src="{{ asset('images/room1.jpeg') }}" alt="Avatar" style="width:100%">
            <span class="badge badge--partial">Partial</span>
        </div>
        {{-- In the Future Change into <img src="{{ asset($room->image) }}">     --}}

        <div>
            <span class="meta-item">
                {{-- User --}}
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users preview-icon">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/>
                </svg>
                <p>Up to 20 Person</p>
            </span>

            <span class="meta-item">
                {{-- Location --}}
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin preview-icon">
                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>
                </svg>
                <p>Floor 1</p>
            </span >
            <span class="meta-item"><p>3 bookings today</p></span>
        </div>
    </div>    
</div>

<style>
    /* Outer card box */
.card {
    background: var(--sec-bg-color);
    border: 1px solid var(--lined-color);
    border-radius: 8px;
    overflow: hidden;         /* clips the image corners to the rounded border */
    display: flex;            /* makes the inner body stack vertically */
    flex-direction: column;
    max-width: 400px;
}

/* Inner padding area */
.card-body {
    display: flex;
    flex-direction: column;
    /* no padding here — we want the image flush to the edges */
}

/* Image */
.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;        /* crops instead of squishing */
    display: block;           /* kills the inline-image baseline gap */
}

/* Title */
.card h2 {
    font-size: 1rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin: 12px 16px 8px 16px;
}

/* The meta row (icons + text) */
.card-body > div {
    display: flex;
    flex-wrap: wrap;          /* allows wrapping on narrow cards */
    gap: 12px;
    padding: 0 16px 12px 16px;
}

/* Each meta item — icon + text side by side */
.meta-item {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 0.85rem;
    color: var(--muted-color);
}

.meta-item p {
    margin: 0;                /* kill default <p> margin */
    font-size: inherit;
}

/* SVG icons inside meta items */
.meta-item svg {
    flex-shrink: 0;           /* icon never squishes */
}
</style>