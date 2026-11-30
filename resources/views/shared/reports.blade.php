<x-header />

<main class="reports-page">

    @php
        $reportRoute = auth()->user()->role === 'admin' ? 'reports.index' : 'staff.reports.index';
        $uploadedFiles = $bookings->sum(fn ($booking) => $booking->reports->count());
    @endphp

    <div class="reports-header">
        <h1>REPORTS</h1>
        <p>{{ $bookings->count() }} {{ Str::plural('meeting', $bookings->count()) }} · {{ $uploadedFiles }} {{ Str::plural('file', $uploadedFiles) }} uploaded</p>
    </div>
    
    <!-- Search & Sort Area -->
    <div class="reports-search" style="display: flex; gap: 10px; align-items: center; justify-content: center; margin-bottom: 20px;">
        <form role="search" autocomplete="off" style="width: 100%; display: contents;">
            <input type="search" id="report-search" placeholder="Search by meeting, date, or file name..." autocomplete="nope" autocorrect="off" autocapitalize="none" spellcheck="false" style="width: 100%; max-width: 500px; padding: 10px 16px; background: var(--bg-color); border: 1px solid var(--lined-color); border-radius: 8px; color: var(--text-color); font-size: 0.85rem;">
        </form>
        
        <!-- Custom Dropdown -->
        <div id="sort-dropdown" style="position: relative;">
            <button type="button" onclick="toggleDropdown()" style="
                background: var(--bg-color); 
                color: var(--text-color); 
                border: 1px solid var(--lined-color); 
                padding: 10px 16px; 
                border-radius: 8px; 
                font-size: 0.85rem; 
                cursor: pointer; 
                display: flex; 
                align-items: center; 
                gap: 20px; 
                height: 100%;
                font-family: inherit;
            ">
                <span>{{ request('sort') === 'oldest' ? 'Oldest First' : 'Newest First' }}</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            
            <div id="dropdown-menu" style="
                display: none; 
                position: absolute; 
                top: 110%; 
                right: 0; 
                background: var(--sec-bg-color); 
                border: 1px solid var(--lined-color); 
                border-radius: 8px; 
                overflow: hidden; 
                z-index: 100;
                min-width: 100%;
                box-shadow: 0 4px 12px rgba(0,0,0,0.5);
                ">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('reports.index', array_merge(request()->query(), ['sort' => 'newest'])) }}" style="display: block; padding: 10px 16px; color: var(--text-color); text-decoration: none; font-size: 0.85rem;">Newest First</a>
                    <a href="{{ route('reports.index', array_merge(request()->query(), ['sort' => 'oldest'])) }}" style="display: block; padding: 10px 16px; color: var(--text-color); text-decoration: none; font-size: 0.85rem; border-top: 1px solid var(--lined-color);">Oldest First</a>
                @else
                    <a href="{{ route('staff.reports.index', array_merge(request()->query(), ['sort' => 'newest'])) }}" style="display: block; padding: 10px 16px; color: var(--text-color); text-decoration: none; font-size: 0.85rem;">Newest First</a>
                    <a href="{{ route('staff.reports.index', array_merge(request()->query(), ['sort' => 'oldest'])) }}" style="display: block; padding: 10px 16px; color: var(--text-color); text-decoration: none; font-size: 0.85rem; border-top: 1px solid var(--lined-color);">Oldest First</a>
                @endif
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="form-success" style="margin-bottom: 20px;">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="form-errors" style="margin-bottom: 20px;">
            <ul>@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
        </div>
    @endif

    <!-- Filter Tabs -->
    <div class="bookings-filters" style="justify-content: center; margin-bottom: 20px;">
        

        <a href="{{ route($reportRoute, array_merge(request()->query(), ['filter' => 'upcoming'])) }}"
           class="filter-btn {{ request('filter', 'upcoming') === 'upcoming' ? 'active' : '' }}">Upcoming</a>

        <a href="{{ route($reportRoute, array_merge(request()->query(), ['filter' => 'past'])) }}"
           class="filter-btn {{ request('filter') === 'past' ? 'active' : '' }}">Past</a>
    </div>

    <div class="reports-list">
        @forelse ($bookings as $booking)
            @php
                $fileNames = $booking->reports->pluck('original_name')->implode(' ');
                $searchableText = $booking->title . ' ' . $booking->start_time->format('D, d F Y') . ' ' . ($booking->user->name ?? '') . ' ' . ($booking->department ?? '') . ' ' . $fileNames;
            @endphp
            <div class="report-row" data-searchable="{{ strtolower($searchableText) }}">
                <div class="report-row-header">
                    <div>
                        <h3>{{ strtoupper($booking->title) }}</h3>
                        <span class="report-date">{{ $booking->start_time->format('D, j M') }}</span>
                    </div>

                    @if (auth()->user()->role === 'admin')
                        <button class="btn-add-report" onclick="openUploadModal({{ $booking->id }})">
                            + Add File
                        </button>
                    @endif
                </div>

                <div class="report-files">
                    @forelse ($booking->reports as $report)
                        <div class="report-file">
                            
                            <div style="display: flex; align-items: center; gap: 10px;">
                                @if($report->password)
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--error-color)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" title="Password Protected">
                                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                    </svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--muted-color)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" title="Public File">
                                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/>
                                    </svg>
                                @endif
                                <span>{{ $report->original_name }}</span>
                            </div>
                            
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <a href="{{ route('reports.download', $report->id) }}" 
                                onclick="return handleSecureAction(this, {{ $report->password ? 'true' : 'false' }}, 'download');"
                                class="report-download" 
                                title="Download">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 15V3"/><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/>
                                    </svg>
                                </a>

                                @if (auth()->user()->role === 'admin')
                                    <form method="POST" action="{{ route('reports.destroy', $report->id) }}" 
                                        onsubmit="return handleSecureAction(this, {{ $report->password ? 'true' : 'false' }}, 'delete');">
                                        @csrf
                                        @method('DELETE')
                                        
                                        <input type="hidden" name="delete_pass" class="hidden-pass">
                                        
                                        <button type="submit" class="btn-cancel-booking" style="padding: 4px 8px; font-size: 0.7rem; background: transparent; border: none;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--error-color)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M10 11v6"/><path d="M14 11v6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                            
                        </div>
                    @empty
                        <p class="no-files">Not uploaded yet</p>
                    @endforelse
                </div>
            </div>
        @empty
            <p class="no-reports">No bookings found for this tab.</p>
        @endforelse
    </div>

</main>

<x-upload-modal />
<x-password-modal />

<script>
    // Dropdown Toggle Logic
    function toggleDropdown() {
        const menu = document.getElementById('dropdown-menu');
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    }

    // Close dropdown when clicking outside
    window.addEventListener('click', function(e) {
        const dropdown = document.getElementById('sort-dropdown');
        if (dropdown && !dropdown.contains(e.target)) {
            document.getElementById('dropdown-menu').style.display = 'none';
        }
    });

    // Search Filter Logic
    const reportSearch = document.getElementById('report-search');
    if (reportSearch) {
        reportSearch.addEventListener('input', function(e) {
            let searchTerm = e.target.value.toLowerCase().trim();
            let reportRows = document.querySelectorAll('.report-row');
            
            reportRows.forEach(row => {
                let searchableText = row.dataset.searchable.toLowerCase();
                if (searchableText.includes(searchTerm)) {
                    row.style.display = ''; 
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Secure Action Logic
    function handleSecureAction(element, hasPassword, actionType) {
        if (hasPassword) {
            openCustomPasswordModal(function(pass) {
                if (actionType === 'download') {
                    // Password-protected download: submit the password in a hidden POST form
                    let downloadForm = document.createElement('form');
                    downloadForm.method = 'POST';
                    downloadForm.action = element.href.split('?')[0];
                    downloadForm.style.display = 'none';
                    [['_token', '{{ csrf_token() }}'], ['pass', pass]].forEach(function (field) {
                        let input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = field[0];
                        input.value = field[1];
                        downloadForm.appendChild(input);
                    });
                    document.body.appendChild(downloadForm);
                    downloadForm.submit();
                } else if (actionType === 'delete') {
                    let form = element.closest('form');
                    form.querySelector('.hidden-pass').value = pass;
                    form.submit(); 
                }
            });
            return false; 
        }
        
        if (actionType === 'delete') {
            let form = element.closest('form');
            showConfirm('Delete this file? This cannot be undone.', function () {
                form.submit();
            }, { title: 'Delete file', button: 'Delete' });
            return false;
        }

        return true;
    }
</script>