<x-header/>

<div class="layout">
    <x-sidebar>
        {{-- sidebar links here --}}
    </x-sidebar>

    <main class="cards-grid-content">
        <x-meetingcards />
        <x-meetingcards />
        <x-meetingcards />
        <x-meetingcards />
    </main>
</div>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>

{{-- Start Basing Stuff Here --}}
