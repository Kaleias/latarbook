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

            <a href="{{ route('account.index', ['tab' => 'departments']) }}" class="account-nav-link {{ request('tab') === 'departments' ? 'active' : '' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Departments
            </a>
            @endif

            <a href="{{ route('account.index', ['tab' => 'password']) }}" class="account-nav-link {{ request('tab') === 'password' ? 'active' : '' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                Change Password
            </a>

            <a href="{{ route('account.index', ['tab' => 'notification']) }}" class="account-nav-link {{ request('tab') === 'notification' ? 'active' : '' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                Notification Settings
            </a>

            {{-- <a href="{{ route('account.index', ['tab' => 'language']) }}" class="account-nav-link {{ request('tab') === 'language' ? 'active' : '' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/></svg>
                Language
            </a> --}}
        </div>

        <div style="margin-top: auto; padding: 20px;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-cancel-booking" style="width: 100%; padding: 12px;">LOGOUT</button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="content" style="padding: 24px; flex: 1; display: flex; flex-direction: column; overflow: hidden;">
        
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
            <!-- Avatar -->
            @if(auth()->user()->avatar)
                <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="Profile" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid rgba(255,255,255,0.2);">
            @else
                <div class="profile-avatar-large">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif
            
            <div class="profile-banner-info">
                <h1>{{ strtoupper(auth()->user()->name) }} <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span></h1>
                
                <p style="display: flex; align-items: center; gap: 6px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    {{ auth()->user()->email }}
                </p>
                
                <p style="display: flex; align-items: center; gap: 6px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Last login: {{ now()->format('d M Y, H:i') }}
                </p>
            </div>
            
            <button class="btn-edit" style="margin-left: auto; display: flex; align-items: center; gap: 6px;" onclick="openEditProfileModal()">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                Edit Profile
            </button>
        </div>

        <!-- Tab Content -->
        @if($tab === 'info')
            @include('shared.account-tabs.info')
        @elseif($tab === 'list')
            @include('shared.account-tabs.list')
        @elseif($tab === 'departments')
            @include('shared.account-tabs.departments')
        @elseif($tab === 'password')
            @include('shared.account-tabs.password')
        @elseif($tab === 'notification')
            @include('shared.account-tabs.notification')
        {{-- @elseif($tab === 'language')
            @include('shared.account-tabs.language') --}}
        @endif

    </main>
</div>

<!-- Edit Profile Modal -->
<div id="edit-profile-modal" class="modal-overlay" style="display:none;">
    <div class="modal-card" style="max-width: 500px;">
        <span class="modal-close" onclick="closeEditProfileModal()">&times;</span>
        
        <h2 style="text-align: center; margin-bottom: 20px;">EDIT PROFILE</h2>
        
        <div style="text-align: center; margin-bottom: 20px;">
            <!-- Avatar -->
            @if(auth()->user()->avatar)
                <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="Profile" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; margin: 0 auto;">
            @else
                <div class="avatar-small" style="width: 60px; height: 60px; margin: 0 auto; font-size: 1.5rem;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif
        </div>

        <form method="POST" action="{{ route('account.profile') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label>Profile Picture</label>
                <input type="file" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" style="padding: 8px; background: var(--bg-color); border: 1px solid var(--lined-color); border-radius: 6px; color: var(--text-color); width: 100%;">
                <small style="color: var(--muted-color); font-size: 0.75rem;">Leave blank to keep your current picture.</small>
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ auth()->user()->name }}" required>
            </div>

            {{-- Only Admins can edit their email --}}
            @if(auth()->user()->role === 'admin')
            <div class="form-group">
                <label>Email Address</label>
                <input type="text" name="email" value="{{ auth()->user()->email }}" required>
            </div>
            @endif

            {{-- Only Admins can edit their department --}}
            @if(auth()->user()->role === 'admin')
            <div class="form-group">
                <label>Department</label>
                <select name="department">
                    <option value="">-- Select --</option>
                    @foreach ($departmentOptions as $deptCode => $deptName)
                        <option value="{{ $deptCode }}" {{ auth()->user()->profile?->department === $deptCode ? 'selected' : '' }}>{{ $deptName }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" id="profile_phone" name="phone_number" value="{{ old('phone_number', auth()->user()->profile?->phone_number) }}" placeholder="e.g. 0123456789">
                @error('phone_number') <span style="color: var(--error-color); font-size: 0.8rem;">{{ $message }}</span> @enderror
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
    
    document.getElementById('edit-profile-modal').addEventListener('click', function(e) {
        if (e.target === this) closeEditProfileModal();
    });
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeEditProfileModal();
    });
    
    @if (session('error_modal') === 'edit_profile')
        openEditProfileModal();
    @endif

    @if ($errors->any() && old('edit_user_id'))
        openEditUserModal({
            dataset: {
                id: "{{ old('edit_user_id') }}",
                name: "{{ old('name') }}",
                email: "{{ old('email') }}",
                role: "{{ old('role') }}",
                department: "{{ old('department') }}",
                phone: "{{ old('phone_number') }}"
            }
        });
    @endif
</script>