<div class="account-card" style="display: flex; flex-direction: column; flex: 1; min-height: 0;">
    <div class="account-card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">
        <div>
            <h2 class="account-card-title" style="margin: 0;">DEPARTMENTS</h2>
            <span style="font-size: 0.8rem; color: var(--muted-color);">{{ $departments->count() }} Department{{ $departments->count() === 1 ? '' : 's' }}</span>
        </div>

        <form method="POST" action="{{ route('departments.store') }}" style="display: flex; gap: 10px; flex-wrap: wrap;">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" placeholder="New department name" class="filter-search" style="width: 220px;" maxlength="100" required>
            <button type="submit" class="btn btn-confirm" style="padding: 8px 16px;">+ ADD</button>
        </form>
    </div>

    <div style="overflow-x: auto; overflow-y: auto; flex: 1; min-height: 0;">
        <table class="account-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Users</th>
                    <th>Bookings &amp; Requests</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($departments as $department)
                <tr>
                    <td>{{ $department->name }}</td>
                    <td><code style="font-size: 0.75rem; color: var(--muted-color);">{{ $department->code }}</code></td>
                    <td>{{ $department->usage['users'] }}</td>
                    <td>{{ $department->usage['bookings'] }}</td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <button type="button" class="btn btn-edit" style="padding: 6px 12px; font-size: 0.7rem;"
                                    onclick="openRenameDepartmentModal(this)"
                                    data-action="{{ route('departments.update', $department) }}"
                                    data-name="{{ $department->name }}">
                                Rename
                            </button>

                            @if (array_sum($department->usage) === 0)
                                <form method="POST" action="{{ route('departments.destroy', $department) }}" data-confirm="Delete the {{ $department->name }} department?" data-confirm-title="Delete department" data-confirm-button="Delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-cancel-booking" style="padding: 6px 12px; font-size: 0.7rem;">Del</button>
                                </form>
                            @else
                                <button type="button" class="btn btn-cancel-booking" style="padding: 6px 12px; font-size: 0.7rem; opacity: 0.4; cursor: not-allowed;" disabled
                                        title="Still in use. Move its users and bookings to another department first.">Del</button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p style="margin-top: 12px; font-size: 0.75rem; color: var(--muted-color);">
        Renaming only changes the display name, so existing users and bookings stay linked. A department can only be deleted once nothing uses it.
    </p>
</div>

<!-- Rename Department Modal -->
<div id="rename-department-modal" class="modal-overlay" style="display:none;">
    <div class="modal-card" style="max-width: 420px;">
        <span class="modal-close" onclick="closeRenameDepartmentModal()">&times;</span>
        <h2 style="text-align: center; margin-bottom: 20px;">RENAME DEPARTMENT</h2>

        <form id="rename-department-form" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Department Name</label>
                <input type="text" id="rename_department_name" name="name" maxlength="100" required>
            </div>

            <div class="booking-actions" style="margin-top: 24px;">
                <button type="button" class="btn btn-cancel" onclick="closeRenameDepartmentModal()">CANCEL</button>
                <button type="submit" class="btn btn-confirm">SAVE</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRenameDepartmentModal(el) {
        document.getElementById('rename-department-form').action = el.dataset.action;
        document.getElementById('rename_department_name').value = el.dataset.name;
        document.getElementById('rename-department-modal').style.display = 'flex';
        document.getElementById('rename_department_name').focus();
    }

    function closeRenameDepartmentModal() {
        document.getElementById('rename-department-modal').style.display = 'none';
    }

    document.getElementById('rename-department-modal').addEventListener('click', function (e) {
        if (e.target === this) closeRenameDepartmentModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeRenameDepartmentModal();
    });
</script>
