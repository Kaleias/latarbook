<x-header />

<div class="layout">

    <!-- Account Sidebar -->
    <aside class="sidebar" style="padding-top: 20px; display: flex; flex-direction: column;">
        <div class="account-nav">
            <a href="{{ route('account.index', ['tab' => 'info']) }}" class="account-nav-link {{ request('tab', 'info') === 'info' ? 'active' : '' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Account Information
            </a>
            
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('account.index', ['tab' => 'list']) }}" class="account-nav-link {{ request('tab') === 'list' ? 'active' : '' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                List Account
            </a>
            @endif

            <a href="{{ route('account.index', ['tab' => 'password']) }}" class="account-nav-link {{ request('tab') === 'password' ? 'active' : '' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12h20"/><path d="M12 2v20"/></svg>
                Change Password
            </a>

            <a href="{{ route('account.index', ['tab' => 'notification']) }}" class="account-nav-link {{ request('tab') === 'notification' ? 'active' : '' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                Notification Settings
            </a>

            <a href="{{ route('account.index', ['tab' => 'language']) }}" class="account-nav-link {{ request('tab') === 'language' ? 'active' : '' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/></svg>
                Language
            </a>
        </div>

        <div style="margin-top: auto; padding: 20px;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-cancel-booking" style="width: 100%; padding: 12px;">LOGOUT</button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="content" style="padding: 24px; flex: 1;">
        
        @if (session('success'))
            <div class="form-success" style="margin-bottom: 20px;">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="form-errors" style="margin-bottom: 20px;">
                <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        <!-- Banner -->
        <div class="profile-banner">
            <div class="profile-avatar-large">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="profile-banner-info">
                <h1>{{ strtoupper(auth()->user()->name) }} <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span></h1>
                <p>✉ {{ auth()->user()->email }}</p>
                <p>🕒 Last login: {{ now()->format('d M Y, H:i') }}</p>
            </div>
            <button class="btn-edit" style="margin-left: auto;" onclick="openEditProfileModal()">✏ Edit Profile</button>
            
        </div>

        <!-- Tab Content -->
        @if($tab === 'info')
            @include('admin.account-tabs.info')
        @elseif($tab === 'list')
            @include('admin.account-tabs.list')
        @elseif($tab === 'password')
            @include('admin.account-tabs.password')
        @elseif($tab === 'notification')
            @include('admin.account-tabs.notification')
        @elseif($tab === 'language')
            @include('admin.account-tabs.language')
        @endif

    </main>
</div>
<!-- Edit Profile Modal -->
<div id="edit-profile-modal" class="modal-overlay" style="display:none;">
    <div class="modal-card" style="max-width: 500px;">
        <span class="modal-close" onclick="closeEditProfileModal()">&times;</span>
        
        <h2 style="text-align: center; margin-bottom: 20px;">EDIT PROFILE</h2>
        
        <div style="text-align: center; margin-bottom: 20px;">
            <div class="avatar-small" style="width: 60px; height: 60px; margin: 0 auto; font-size: 1.5rem;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>

        <form method="POST" action="{{ route('account.profile') }}">
            @csrf
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ auth()->user()->name }}" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="text" name="email" value="{{ auth()->user()->email }}" required>
            </div>

            <div class="form-group">
                <label>Department</label>
                <input type="text" name="department" value="{{ auth()->user()->profile->department ?? '' }}">
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone_number" value="{{ auth()->user()->profile->phone_number ?? '' }}">
            </div>

            <div class="booking-actions" style="margin-top: 24px;">
                <button type="button" class="btn btn-cancel" onclick="closeEditProfileModal()">CANCEL</button>
                <button type="submit" class="btn btn-confirm">SAVE CHANGE</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditProfileModal() {
        document.getElementById('edit-profile-modal').style.display = 'flex';
    }
    function closeEditProfileModal() {
        document.getElementById('edit-profile-modal').style.display = 'none';
    }
    
    // Close on overlay click or Escape
    document.getElementById('edit-profile-modal').addEventListener('click', function(e) {
        if (e.target === this) closeEditProfileModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeEditProfileModal();
    });
    
    // Auto-open modal if there are validation errors on the profile route
    @if (session('error_modal') === 'edit_profile')
        openEditProfileModal();
    @endif
</script>
