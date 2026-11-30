<style>
    .upload-dropzone.is-dragover {
        border-color: var(--main-color);
        background: rgba(59, 130, 246, 0.08);
    }

    .upload-file-error {
        color: var(--error-color);
        font-size: 0.8rem;
        margin-top: 8px;
    }
</style>

<div id="upload-modal" class="modal-overlay" style="display:none;">
    <div class="modal-card upload-modal-card">

        <span class="modal-close" onclick="closeUploadModal()">&times;</span>

        <h2>UPLOAD FILE</h2>

        <form id="upload-form" method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="booking_id" id="upload-booking-id">

            <label for="upload-file" class="upload-dropzone" id="upload-dropzone">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.7-.9L9.2 3.9A2 2 0 0 0 7.5 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"/>
                </svg>
                <p>Drag and Drop File here or <span class="browse-link">Choose File</span></p>
                <p class="file-name-preview" id="file-preview"></p>
                <input type="file" name="file" id="upload-file" accept=".pdf,.doc,.docx,.txt,.png,.jpg,.jpeg" hidden required>
            </label>
            <p class="upload-file-error" id="upload-file-error" role="alert" style="display: none;"></p>

            <p class="upload-info">Supported format: Pdf, Doc, Docx, Txt, Png, Jpg</p>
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
        document.getElementById('upload-form').reset();
        document.getElementById('file-preview').textContent = '';
        showUploadFileError('');
    }

    const uploadAllowedExtensions = ['pdf', 'doc', 'docx', 'txt', 'png', 'jpg', 'jpeg'];
    const uploadMaxBytes = 200 * 1024 * 1024;
    const uploadInput = document.getElementById('upload-file');
    const uploadDropzone = document.getElementById('upload-dropzone');

    function showUploadFileError(message) {
        const error = document.getElementById('upload-file-error');
        error.textContent = message;
        error.style.display = message ? 'block' : 'none';
    }

    /**
     * Check a chosen or dropped file against the same rules the server uses (type and 200MB size).
     * Returns an error message, or an empty string when the file is fine.
     */
    function uploadFileProblem(file) {
        const extension = file.name.includes('.') ? file.name.split('.').pop().toLowerCase() : '';
        if (!uploadAllowedExtensions.includes(extension)) {
            return 'This file type is not supported. Use Pdf, Doc, Docx, Txt, Png or Jpg.';
        }
        if (file.size > uploadMaxBytes) {
            return 'This file is larger than 200MB.';
        }
        return '';
    }

    uploadInput.addEventListener('change', function () {
        const file = this.files[0];
        const problem = file ? uploadFileProblem(file) : '';
        if (problem) {
            this.value = '';
        }
        showUploadFileError(problem);
        document.getElementById('file-preview').textContent = file && !problem ? file.name : '';
    });

    /*
     * Drag and drop: a dropped file is placed into the hidden file input (through a DataTransfer),
     * then the input's change handler runs as if the file had been picked with Choose File.
     */
    ['dragenter', 'dragover'].forEach(function (type) {
        uploadDropzone.addEventListener(type, function (e) {
            e.preventDefault();
            uploadDropzone.classList.add('is-dragover');
        });
    });

    ['dragleave', 'dragend'].forEach(function (type) {
        uploadDropzone.addEventListener(type, function (e) {
            if (!uploadDropzone.contains(e.relatedTarget)) {
                uploadDropzone.classList.remove('is-dragover');
            }
        });
    });

    uploadDropzone.addEventListener('drop', function (e) {
        e.preventDefault();
        uploadDropzone.classList.remove('is-dragover');
        const files = e.dataTransfer.files;
        if (!files.length) {
            return;
        }
        if (files.length > 1) {
            showUploadFileError('Please drop one file at a time.');
            return;
        }
        const transfer = new DataTransfer();
        transfer.items.add(files[0]);
        uploadInput.files = transfer.files;
        uploadInput.dispatchEvent(new Event('change'));
    });

    /*
     * A file dropped anywhere else on the page would make the browser open it and leave the app,
     * so stray drops are ignored.
     */
    ['dragover', 'drop'].forEach(function (type) {
        window.addEventListener(type, function (e) {
            if (e.dataTransfer && Array.from(e.dataTransfer.types).includes('Files') && !uploadDropzone.contains(e.target)) {
                e.preventDefault();
            }
        });
    });

    // Overlay + Escape close
    document.getElementById('upload-modal').addEventListener('click', function (e) {
        if (e.target === this) closeUploadModal();
    });
    
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeUploadModal();
    });
</script>