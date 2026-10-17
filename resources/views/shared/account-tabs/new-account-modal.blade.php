<div id="new-account-modal" class="modal-overlay" style="display:none;">
    <div class="modal-card" style="max-width: 500px;">
        <span class="modal-close" onclick="closeNewAccountModal()">&times;</span>
        
        <h2 style="text-align: center; margin-bottom: 20px;">NEW ACCOUNT</h2>
        
        <div style="text-align: center; margin-bottom: 20px;">
            <div class="avatar-small" style="width: 60px; height: 60px; margin: 0 auto; font-size: 1.5rem;">
                ?
            </div>
        </div>

        <form method="POST" action="{{ route('account.store') }}">
            @csrf
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="staff">Staff</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label>Department</label>
                <input type="text" name="department">
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone_number">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required minlength="8">
            </div>

            <div class="booking-actions" style="margin-top: 24px;">
                <button type="button" class="btn btn-cancel" onclick="closeNewAccountModal()">CANCEL</button>
                <button type="submit" class="btn btn-confirm">SAVE CHANGE</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openNewAccountModal() {
        document.getElementById('new-account-modal').style.display = 'flex';
    }
    function closeNewAccountModal() {
        document.getElementById('new-account-modal').style.display = 'none';
    }
    document.getElementById('new-account-modal').addEventListener('click', function(e) {
        if (e.target === this) closeNewAccountModal();
    });
</script>