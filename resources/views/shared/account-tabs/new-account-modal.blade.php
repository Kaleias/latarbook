<div id="new-account-modal" class="modal-overlay" style="display:none;">
    <div class="modal-card" style="max-width: 500px;">
        <span class="modal-close" onclick="closeNewAccountModal()">&times;</span>
        
        <h2 style="text-align: center; margin-bottom: 20px;">NEW ACCOUNT</h2>
        
        <div style="text-align: center; margin-bottom: 20px;">
            <div class="avatar-small" style="width: 60px; height: 60px; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
        </div>

        <!-- ADDED enctype="multipart/form-data" -->
        <form method="POST" action="{{ route('account.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Profile Picture</label>
                <input type="file" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" style="padding: 8px; background: var(--bg-color); border: 1px solid var(--lined-color); border-radius: 6px; color: var(--text-color); width: 100%;">
                <small style="color: var(--muted-color); font-size: 0.75rem;">Leave blank to use the default avatar.</small>
            </div>
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label>Department</label>
                <select name="department">
                    <option value="">-- None --</option>
                    <option value="hr" {{ old('department') === 'hr' ? 'selected' : '' }}>HR</option>
                    <option value="finance" {{ old('department') === 'finance' ? 'selected' : '' }}>Finance</option>
                    <option value="it" {{ old('department') === 'it' ? 'selected' : '' }}>IT</option>
                    <option value="marketing" {{ old('department') === 'marketing' ? 'selected' : '' }}>Marketing</option>
                </select>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone_number" value="{{ old('phone_number') }}" placeholder="e.g. 0123456789">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required minlength="8">
            </div>

            <div class="booking-actions" style="margin-top: 24px;">
                <button type="button" class="btn btn-cancel" onclick="closeNewAccountModal()">CANCEL</button>
                <button type="submit" class="btn btn-confirm">CREATE ACCOUNT</button>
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
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeNewAccountModal();
    });
</script>