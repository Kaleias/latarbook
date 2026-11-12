<div id="upload-modal" class="modal-overlay" style="display:none;">
    <div class="modal-card upload-modal-card">

        <span class="modal-close" onclick="closeUploadModal()">&times;</span>

        <h2>UPLOAD FILE</h2>

        <form id="upload-form" method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="booking_id" id="upload-booking-id">

            <label for="upload-file" class="upload-dropzone">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.7-.9L9.2 3.9A2 2 0 0 0 7.5 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"/>
                </svg>
                <p>Drag and Drop File here or <span class="browse-link">Choose File</span></p>
                <p class="file-name-preview" id="file-preview"></p>
                <input type="file" name="file" id="upload-file" hidden required>
            </label>

            <p class="upload-info">Supported format: Pdf, Doc, Txt, Docx, Png</p>
            <p class="upload-info">Maximum Size: 200MB</p>


            <div class="form-group" style="margin-top: 15px; text-align: left;">
                <label style="font-size: 0.8rem; font-weight: bold; color: var(--text-color);">Download Password (Optional)</label>
                <input type="password" name="password" placeholder="Set a password to lock this file" style="width: 100%; padding: 10px; background: var(--bg-color); border: 1px solid var(--lined-color); color: var(--text-color); border-radius: 6px;">
            </div>


            <div class="upload-actions">
                <button type="button" class="btn btn-cancel" onclick="closeUploadModal()">CANCEL</button>
                <button type="submit" class="btn btn-confirm">SUBMIT</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openUploadModal(bookingId) {
        document.getElementById('upload-booking-id').value = bookingId;
        document.getElementById('upload-modal').style.display = 'flex';
    }

    function closeUploadModal() {
        document.getElementById('upload-modal').style.display = 'none';
        document.getElementById('file-preview').textContent = '';
    }

    // Safe event binding
    const uploadInput = document.getElementById('upload-file');
    if (uploadInput) {
        uploadInput.addEventListener('change', function () {
            const name = this.files[0] ? this.files[0].name : '';
            document.getElementById('file-preview').textContent = name;
        });
    }

    // Overlay + Escape close
    document.getElementById('upload-modal').addEventListener('click', function (e) {
        if (e.target === this) closeUploadModal();
    });
    
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeUploadModal();
    });
</script>