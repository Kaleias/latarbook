<div class="account-card">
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

    <div style="overflow-x: auto;">
        <table class="account-table">
            <thead>
                <tr>
                    <th>Profile</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Email Address</th>
                    <th>Department</th>
                    <th>Phone Number</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>
                        <div class="avatar-small">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                    </td>
                    <td>{{ $u->name }}</td>
                    <td>{{ Str::slug($u->name) }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->profile?->department ?? 'N/A' }}</td>
                    <td>{{ $u->profile?->phone_number ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('account-search').addEventListener('input', function(e) {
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
</script>

@include('shared.account-tabs.new-account-modal')