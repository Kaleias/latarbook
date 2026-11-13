<x-header />

<main class="reports-page">

    <div class="reports-header">
        <h1>REPORTS</h1>
        <p>{{ $bookings->count() }} Report{{ $bookings->count() === 1 ? '' : 's' }}</p>
    </div>
    
    <div class="reports-search">
        <input type="text" id="report-search" placeholder="Search report...">
    </div>

    {{-- NEW: Filter Tabs --}}
    <div class="bookings-filters" style="justify-content: center; margin-bottom: 20px;">
        <a href="{{ route('reports.index', ['filter' => 'upcoming']) }}"
           class="filter-btn {{ request('filter', 'upcoming') === 'upcoming' ? 'active' : '' }}">Upcoming</a>

        <a href="{{ route('reports.index', ['filter' => 'past']) }}"
           class="filter-btn {{ request('filter') === 'past' ? 'active' : '' }}">Past</a>
    </div>


    <div class="reports-list">
        @forelse ($bookings as $booking)
            <<div class="report-row" data-searchable="{{ $booking->title }} {{ $booking->start_time->format('D, d F Y') }} {{ $booking->user->name ?? '' }} {{ $booking->department ?? '' }}">
                <div class="report-row-header">
                    <div>
                        <h3>{{ strtoupper($booking->title) }}</h3>
                        <span class="report-date">{{ $booking->start_time->format('D, j M') }}</span>
                    </div>

                    @if (auth()->user()->role === 'admin')
                        <button class="btn-add-report"
                                onclick="openUploadModal({{ $booking->id }})">
                            + Add File
                        </button>
                    @endif
                </div>

                <div class="report-files">
                    @forelse ($booking->reports as $report)
                        <div class="report-file">
                            
                            {{-- LEFT SIDE: File Name & Lock Icon --}}
                            <div style="display: flex; align-items: center; gap: 10px;">
                                @if($report->password)
                                    <!-- Locked Icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--error-color)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" title="Password Protected">
                                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                    </svg>
                                @else
                                    <!-- Unlocked Icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--muted-color)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" title="Public File">
                                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/>
                                    </svg>
                                @endif
                                <span>{{ $report->original_name }}</span>
                            </div>
                            
                            {{-- RIGHT SIDE: Actions --}}
                            <div style="display: flex; gap: 10px; align-items: center;">
                                
                                {{-- Download Button --}}
                                <a href="{{ route('reports.download', $report->id) }}" 
                                onclick="return handleSecureAction(this, {{ $report->password ? 'true' : 'false' }}, 'download');"
                                class="report-download" 
                                title="Download">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 15V3"/><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/>
                                    </svg>
                                </a>

                                {{-- Delete Button (Admin Only) --}}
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
    // document.getElementById('report-search').addEventListener('input', function(e) {
    //     let searchTerm = e.target.value.toLowerCase();
    //     let rows = document.querySelectorAll('.report-row');

    //     rows.forEach(row => {
    //         let text = row.textContent.toLowerCase();
    //         if (text.includes(searchTerm)) {
    //             row.style.display = '';
    //         } else {
    //             row.style.display = 'none';
    //         }
    //     });
    // });

    const reportSearch = document.getElementById('report-search');
    if (reportSearch) {
        reportSearch.addEventListener('input', function(e) {
            let searchTerm = e.target.value.toLowerCase().trim();
            let reportRows = document.querySelectorAll('.report-row');
            
            reportRows.forEach(row => {
                let searchableText = row.dataset.searchable.toLowerCase();
                if (searchableText.includes(searchTerm)) {
                    row.style.display = ''; // Reset to default display
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    function handleSecureAction(element, hasPassword, actionType) {
        if (hasPassword) {
            // Open our custom modal instead of the browser prompt
            openCustomPasswordModal(function(pass) {
                if (actionType === 'download') {
                    window.location.href = element.href.split('?')[0] + "?pass=" + encodeURIComponent(pass);
                } else if (actionType === 'delete') {
                    let form = element.closest('form');
                    form.querySelector('.hidden-pass').value = pass;
                    form.submit(); 
                }
            });
            return false; // Stop default action
        }
        
        if (actionType === 'delete') {
            return confirm("Are you sure you want to delete this file?");
        }

        return true;
    }
</script>