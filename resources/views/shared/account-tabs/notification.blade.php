<div class="account-card">
    <h2 class="account-card-title">NOTIFICATION SETTINGS</h2>
    
    <form method="POST" action="{{ route('account.settings') }}">
        @csrf
        <input type="hidden" name="settings_type" value="notifications">
        
        @php $profile = auth()->user()->profile; @endphp

        <div class="toggle-row">
            <label for="email_notification">Email notification</label>
            <input type="checkbox" id="email_notification" name="email_notification" {{ $profile && $profile->email_notification ? 'checked' : '' }}>
        </div>
        <div class="toggle-row">
            <label for="meeting_alert">Meeting alert</label>
            <input type="checkbox" id="meeting_alert" name="meeting_alert" {{ $profile && $profile->meeting_alert ? 'checked' : '' }}>
        </div>
        <div class="toggle-row">
            <label for="report_alert">Report alert</label>
            <input type="checkbox" id="report_alert" name="report_alert" {{ $profile && $profile->report_alert ? 'checked' : '' }}>
        </div>

        <button type="submit" class="btn btn-confirm" style="padding: 10px 24px; margin-top: 20px;">CONFIRM</button>
    </form>
    {{-- testing --}}
    {{-- <div class="account-card" style="margin-top: 20px;">
        <h2 class="account-card-title">RECENT ALERTS</h2>
        
        @forelse(auth()->user()->notifications as $notification)
            <div class="info-row">
                <span class="info-value">
                    {{ $notification->data['message'] }}
                </span>
                <span style="font-size: 0.7rem; color: var(--muted-color);">
                    {{ $notification->created_at->diffForHumans() }}
                </span>
            </div>
        @empty
            <p style="color: var(--muted-color); padding: 10px 0;">No new alerts.</p>
        @endforelse
    </div> --}}
</div>