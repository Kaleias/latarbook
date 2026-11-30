<div class="account-card" style="display: flex; flex-direction: column; flex: 1; min-height: 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2 class="account-card-title" style="margin: 0;">LIST ACCOUNT</h2>
            <span style="font-size: 0.8rem; color: var(--muted-color);">{{ $users->count() }} Account</span>
        </div>
        <div style="display: flex; gap: 10px;">
            <input type="text" id="account-search" placeholder="Search for an account" class="filter-search" style="width: 250px;">
            <button class="btn btn-confirm" style="padding: 8px 16px;" onclick="openNewAccountModal()">+ NEW ACCOUNT</button>
        </div>
    </div>

    <div style="overflow-x: auto; overflow-y: auto; flex: 1; min-height: 0;">
        <table class="account-table">
            <thead>
                <tr>
                    <th>Profile</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Email Address</th>
                    <th>Department</th>
                    <th>Phone Number</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>
                        @if($u->avatar)
                            <img src="{{ Storage::url($u->avatar) }}" alt="Profile" style="width: 28px; height: 28px; border-radius: 50%; object-fit: cover;">
                        @else
                            <div class="avatar-small">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                        @endif
                    </td>
                    <td>{{ $u->name }}</td>
                    <td>{{ Str::slug($u->name) }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ \App\Models\Department::nameFor($u->profile?->department) }}</td>
                    <td>{{ $u->profile?->phone_number ?? 'N/A' }}</td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <button class="btn btn-edit" style="padding: 6px 12px; font-size: 0.7rem;"
                                    onclick="openEditUserModal(this)"
                                    data-id="{{ $u->id }}"
                                    data-name="{{ $u->name }}"
                                    data-email="{{ $u->email }}"
                                    data-role="{{ $u->role }}"
                                    data-department="{{ $u->profile?->department }}"
                                    data-phone="{{ $u->profile?->phone_number }}">
                                Edit
                            </button>

                            @if(auth()->id() !== $u->id)
                            <form method="POST" action="{{ route('account.destroy', $u->id) }}" data-confirm="Delete {{ $u->name }}'s account? They will no longer be able to log in. Their past bookings stay in history." data-confirm-title="Delete account" data-confirm-button="Delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-cancel-booking" style="padding: 6px 12px; font-size: 0.7rem;">
                                    Del
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Edit User Modal -->
<div id="edit-user-modal" class="modal-overlay" style="display:none;">
    <div class="modal-card" style="max-width: 500px;">
        <span class="modal-close" onclick="closeEditUserModal()">&times;</span>
        <h2 style="text-align: center; margin-bottom: 20px;">EDIT USER</h2>
        
        <form id="edit-user-form" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" id="edit_user_name" name="name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="edit_user_email" name="email" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select id="edit_user_role" name="role" required>
                    <option value="staff">Staff</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label>Department</label>
                <select id="edit_user_department" name="department">
                    <option value="">-- None --</option>
                    @foreach ($departmentOptions as $deptCode => $deptName)
                        <option value="{{ $deptCode }}">{{ $deptName }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" id="edit_user_phone" name="phone_number" placeholder="e.g. 0123456789">
            </div>

            <div class="form-group">
                <label>New Password <span style="font-weight: normal; text-transform: none; color: var(--muted-color);">(optional)</span></label>
                <input type="password" id="edit_user_new_password" name="new_password" minlength="8" autocomplete="new-password" placeholder="Leave blank to keep the current password">
                @error('new_password') <span style="color: var(--error-color); font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="booking-actions" style="margin-top: 24px;">
                <button type="button" class="btn btn-cancel" onclick="closeEditUserModal()">CANCEL</button>
                <button type="submit" class="btn btn-confirm">SAVE CHANGES</button>
            </div>
        </form>
    </div>
</div>

<script>
    const accountSearch = document.getElementById('account-search');
    if (accountSearch) {
        accountSearch.addEventListener('input', function(e) {
            let searchTerm = e.target.value.toLowerCase();
            let rows = document.querySelectorAll('.account-table tbody tr');

            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    function openEditUserModal(el) {
        document.getElementById('edit_user_name').value = el.dataset.name;
        document.getElementById('edit_user_email').value = el.dataset.email;
        document.getElementById('edit_user_role').value = el.dataset.role;
        document.getElementById('edit_user_department').value = el.dataset.department || '';
        document.getElementById('edit_user_phone').value = el.dataset.phone || '';
        document.getElementById('edit_user_new_password').value = '';

        let actionUrl = "{{ route('account.update', '__ID__') }}";
        document.getElementById('edit-user-form').action = actionUrl.replace('__ID__', el.dataset.id);

        document.getElementById('edit-user-modal').style.display = 'flex';
    }

    function closeEditUserModal() {
        document.getElementById('edit-user-modal').style.display = 'none';
    }
</script>

@include('shared.account-tabs.new-account-modal')