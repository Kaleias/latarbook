<div class="account-card">
    <h2 class="account-card-title">CHANGE PASSWORD</h2>
    
    <form method="POST" action="{{ route('account.password') }}" style="max-width: 600px;">
        @csrf
        
        <div class="form-group" style="margin-bottom: 16px;">
            <label for="old_password">Enter Old Password</label>
            <input type="password" id="old_password" name="old_password" required>
        </div>

        <div class="form-group" style="margin-bottom: 16px;">
            <label for="password">New Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group" style="margin-bottom: 24px;">
            <label for="password_confirmation">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit" class="btn btn-confirm" style="padding: 10px 24px;">CONFIRM</button>
    </form>
</div>

<script>
function togglePassword(id) {
    let input = document.getElementById(id);
    if (input.type === "password") { input.type = "text"; } 
    else { input.type = "password"; }
}
</script>