<x-header />

<main class="reports-page">

    <div class="reports-header">
        <h1>REPORTS</h1>
        <p>{{ $bookings->count() }} Report{{ $bookings->count() === 1 ? '' : 's' }}</p>
    </div>

    <div class="reports-search">
        <input type="text" id="report-search" placeholder="search report">
    </div>

    <div class="reports-list">
        @forelse ($bookings as $booking)
            <div class="report-row">
                <div class="report-row-header">
                    <div>
                        <h3>{{ strtoupper($booking->title) }}</h3>
                        <span class="report-date">{{ $booking->start_time->format('D, j M') }}</span>
                    </div>

                    @if (auth()->user()->role === 'admin')
                        <button class="btn-add-report"
                                onclick="openUploadModal({{ $booking->id }})">
                            + Add
                        </button>
                    @endif
                </div>

                <div class="report-files">
                    @forelse ($booking->reports as $report)
                        <div class="report-file">
                            <span>{{ $report->original_name }}</span>
                            <a href="{{ asset('storage/reports/' . $report->filename) }}"
                               download
                               class="report-download"
                               title="Download">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download preview-icon">
                                    <path d="M12 15V3"/><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/>
                                </svg>
                            </a>
                        </div>
                    @empty
                        <p class="no-files">Not uploaded yet</p>
                    @endforelse
                </div>
            </div>
        @empty
            <p class="no-reports">No bookings yet.</p>
        @endforelse
    </div>

</main>

{{-- Upload Modal --}}
<x-upload-modal />

<script>
    document.getElementById('report-search').addEventListener('input', function(e) {
        let searchTerm = e.target.value.toLowerCase();
        let rows = document.querySelectorAll('.report-row');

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