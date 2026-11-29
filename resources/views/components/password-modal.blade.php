<div id="custom-password-modal" class="modal-overlay" style="display:none; z-index: 9999;">
    <div class="modal-card" style="max-width: 400px;">
        <span class="modal-close" onclick="closeCustomPasswordModal()">&times;</span>
        <h2 style="text-align: center; margin-bottom: 20px;">PASSWORD REQUIRED</h2>
        <p style="text-align: center; color: var(--muted-color); font-size: 0.85rem; margin-bottom: 15px;">
            This file is locked. Please enter the password to proceed.
        </p>
        
        <div class="form-group">
            <input type="password" id="custom-password-input" placeholder="Enter password" style="width: 100%;">
        </div>

        <div class="booking-actions" style="margin-top: 20px;">
            <button type="button" class="btn btn-cancel" onclick="closeCustomPasswordModal()">CANCEL</button>
            <button type="button" class="btn btn-confirm" onclick="submitCustomPassword()">CONFIRM</button>
        </div>
    </div>
</div>

<script>
    let passwordActionCallback = null;

    function openCustomPasswordModal(callback) {
        passwordActionCallback = callback;
        document.getElementById('custom-password-input').value = '';
        document.getElementById('custom-password-modal').style.display = 'flex';
        document.getElementById('custom-password-input').focus();
    }

    function closeCustomPasswordModal() {
        document.getElementById('custom-password-modal').style.display = 'none';
        passwordActionCallback = null;
    }

    document.getElementById('custom-password-input').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            submitCustomPassword();
        } else if (e.key === 'Escape') {
            closeCustomPasswordModal();
        }
    });

    function submitCustomPassword() {
        let pass = document.getElementById('custom-password-input').value;
        if (pass && passwordActionCallback) {
            passwordActionCallback(pass);
            closeCustomPasswordModal();
        }
    }
</script>