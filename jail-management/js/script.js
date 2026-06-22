// js/script.js

// Function to confirm deletion before navigating to delete scripts
function confirmDeletion(event) {
    if(!confirm("Are you sure you want to delete this record? This action cannot be undone.")) {
        event.preventDefault();
    }
}

// Function to print the current page
function printReport() {
    window.print();
}

// Update date and time on dashboard
function updateDateTime() {
    const datetimeElement = document.getElementById('current-datetime');
    if (datetimeElement) {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
        datetimeElement.textContent = now.toLocaleDateString('en-US', options);
    }
}

// Initialize date time and set interval
document.addEventListener('DOMContentLoaded', () => {
    updateDateTime();
    setInterval(updateDateTime, 1000);

    // Attach confirm event to delete links
    const deleteLinks = document.querySelectorAll('.delete-link');
    deleteLinks.forEach(link => {
        link.addEventListener('click', confirmDeletion);
    });
});
