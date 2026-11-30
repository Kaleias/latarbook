{{--
    App-styled confirmation popup used instead of the browser's confirm().
    Any form with a data-confirm="Message" attribute asks here before it submits.
    Optional attributes: data-confirm-title (heading) and data-confirm-button (label of the confirm button).
    Scripts can also call showConfirm(message, onConfirm, { title, button }).
--}}
<div id="confirm-modal" class="modal-overlay" style="display:none; z-index: 10000;" role="alertdialog" aria-modal="true" aria-labelledby="confirm-modal-title" aria-describedby="confirm-modal-message">
    <div class="modal-card" style="max-width: 400px;">
        <span class="modal-close" onclick="closeConfirmModal()">&times;</span>
        <h2 id="confirm-modal-title" style="text-align: center; margin-bottom: 15px;">ARE YOU SURE?</h2>
        <p id="confirm-modal-message" style="text-align: center; color: var(--muted-color); font-size: 0.9rem; line-height: 1.5; margin-bottom: 10px;"></p>

        <div class="booking-actions" style="margin-top: 20px;">
            <button type="button" class="btn btn-cancel" onclick="closeConfirmModal()">GO BACK</button>
            <button type="button" id="confirm-modal-button" class="btn btn-cancel-booking" style="border: 1px solid var(--error-color);">CONFIRM</button>
        </div>
    </div>
</div>

<script>
    let confirmModalCallback = null;

    /**
     * Show the confirmation popup and run onConfirm only if the user presses the confirm button.
     */
    function showConfirm(message, onConfirm, options = {}) {
        confirmModalCallback = onConfirm;
        document.getElementById('confirm-modal-title').textContent = (options.title || 'Are you sure?').toUpperCase();
        document.getElementById('confirm-modal-message').textContent = message;
        document.getElementById('confirm-modal-button').textContent = (options.button || 'Confirm').toUpperCase();
        document.getElementById('confirm-modal').style.display = 'flex';
        document.getElementById('confirm-modal-button').focus();
    }

    function closeConfirmModal() {
        document.getElementById('confirm-modal').style.display = 'none';
        confirmModalCallback = null;
    }

    document.getElementById('confirm-modal-button').addEventListener('click', function () {
        const callback = confirmModalCallback;
        closeConfirmModal();
        if (callback) {
            callback();
        }
    });

    document.getElementById('confirm-modal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeConfirmModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && document.getElementById('confirm-modal').style.display === 'flex') {
            closeConfirmModal();
        }
    });

    /*
     * Forms marked with data-confirm are held back and submitted only after the user confirms.
     * form.submit() skips the submit event, so the confirmed submission is not intercepted again.
     */
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form.dataset || !form.dataset.confirm) {
            return;
        }
        e.preventDefault();
        showConfirm(form.dataset.confirm, function () {
            form.submit();
        }, { title: form.dataset.confirmTitle, button: form.dataset.confirmButton });
    });
</script>
