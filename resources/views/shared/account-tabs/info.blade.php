<div class="account-card">
    <h2 class="account-card-title">ACCOUNT INFORMATION</h2>
    
    <div class="info-row">
        <span class="info-label">Full Name</span>
        <span class="info-value">{{ auth()->user()->name }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Username</span>
        <span class="info-value">{{ Str::slug(auth()->user()->name) }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Email Address</span>
        <span class="info-value">{{ auth()->user()->email }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Department</span>
        <span class="info-value">{{ \App\Models\Department::nameFor(auth()->user()->profile?->department ?? auth()->user()->department) }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Role</span>
        <span class="info-value">{{ ucfirst(auth()->user()->role) }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Phone Number</span>
        <span class="info-value">{{ auth()->user()->profile?->phone_number ?? 'N/A' }}</span>
    </div>
</div>