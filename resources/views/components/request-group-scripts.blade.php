{{-- Sorting and open/closed memory for <x-request-group> sections. Include once per page. --}}
<script>
    /**
     * Per-section sort for Approved and Rejected. Options are "<field>-<asc|desc>", where field is
     * processed (approved/rejected date), meeting (meeting start) or requested (request date),
     * matching the data-* timestamps on each card.
     */
    function sortRequestList(select) {
        const list = document.getElementById(select.dataset.target);
        const [field, direction] = select.value.split('-');
        const cards = [...list.querySelectorAll('.request-card')];

        cards.sort((a, b) => {
            const difference = Number(a.dataset[field]) - Number(b.dataset[field]);
            return direction === 'asc' ? difference : -difference;
        });

        cards.forEach(card => list.appendChild(card));

        try {
            localStorage.setItem('latarbook.requestSort.' + select.dataset.target, select.value);
        } catch (error) {
            // Storage unavailable: sorting still works on this page.
        }
    }

    // Remember each section's sort and open/closed state in this browser
    document.querySelectorAll('.request-sort').forEach(select => {
        try {
            const saved = localStorage.getItem('latarbook.requestSort.' + select.dataset.target);
            if (saved) select.value = saved;
        } catch (error) {}
        select.addEventListener('change', () => sortRequestList(select));
        sortRequestList(select);
    });

    document.querySelectorAll('.request-group').forEach(group => {
        const key = 'latarbook.requestGroupOpen.' + group.dataset.group;
        try {
            group.open = localStorage.getItem(key) === '1';
        } catch (error) {}
        group.addEventListener('toggle', () => {
            try {
                localStorage.setItem(key, group.open ? '1' : '0');
            } catch (error) {}
        });
    });
</script>
