<div class="account-card">
    <h2 class="account-card-title">CHANGE PASSWORD</h2>
    
    <form method="POST" action="{{ route('account.password') }}" style="max-width: 600px;">
        @csrf
        
        <div class="form-group" style="margin-bottom: 16px;">
            <label>Enter old password</label>
            <input type="password" name="old_password" required>
        </div>

        <div class="form-group" style="margin-bottom: 16px;">
            <label>New Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group" style="margin-bottom: 24px;">
            <label>Confirm New Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <button type="submit" class="btn-confirm" style="padding: 10px 24px;">CONFIRM</button>
    </form>
</div>