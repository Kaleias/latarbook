<div class="account-card">
    <h2 class="account-card-title">NOTIFICATION SETTINGS</h2>
    
    <form method="POST" action="{{ route('account.settings') }}">
        @csrf
        <input type="hidden" name="settings_type" value="notifications">
        
        @php $profile = auth()->user()->profile; @endphp

        <div class="toggle-row">
            <label>Email notification</label>
            <input type="checkbox" name="email_notification" {{ $profile && $profile->email_notification ? 'checked' : '' }}>
        </div>
        <div class="toggle-row">
            <label>Meeting alert</label>
            <input type="checkbox" name="meeting_alert" {{ $profile && $profile->meeting_alert ? 'checked' : '' }}>
        </div>
        <div class="toggle-row">
            <label>Report alert</label>
            <input type="checkbox" name="report_alert" {{ $profile && $profile->report_alert ? 'checked' : '' }}>
        </div>

        <button type="submit" class="btn-confirm" style="padding: 10px 24px; margin-top: 20px;">CONFIRM</button>
    </form>
</div>