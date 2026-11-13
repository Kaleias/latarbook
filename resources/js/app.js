import flatpickr from "flatpickr";

// Initialize it globally
document.addEventListener('DOMContentLoaded', function() {
    flatpickr(".flatpickr-datetime", {
        enableTime: true,
        dateFormat: "Y-m-d H:i",
        time_24hr: true,
        minDate: "today",
    });
});