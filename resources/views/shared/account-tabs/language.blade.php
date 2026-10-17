<div class="account-card">
    <h2 class="account-card-title">LANGUAGE</h2>
    
    <form method="POST" action="{{ route('account.settings') }}">
        @csrf
        <input type="hidden" name="settings_type" value="language">
        
        @php $currentLang = auth()->user()->profile->language ?? 'en'; @endphp

        <div class="toggle-row">
            <label>English</label>
            <input type="radio" name="language" value="en" {{ $currentLang === 'en' ? 'checked' : '' }}>
        </div>
        <div class="toggle-row">
            <label>Malaysia</label>
            <input type="radio" name="language" value="my" {{ $currentLang === 'my' ? 'checked' : '' }}>
        </div>

        <button type="submit" class="btn-confirm" style="padding: 10px 24px; margin-top: 20px;">CONFIRM</button>
    </form>
</div>