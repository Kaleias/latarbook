<x-header/>

<div class="layout">
    <x-sidebar>
        {{-- sidebar links here --}}
    </x-sidebar>

    <main class="cards-grid-content">
        @foreach ($rooms as $room)
            <x-meetingcards :room="$room" />
        @endforeach
    </main>
</div>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>

{{-- Start Basing Stuff Here --}}
