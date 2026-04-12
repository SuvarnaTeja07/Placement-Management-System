// Sidebar toggle for responsive layout
document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const wrapper = document.getElementById('wrapper');

    if (sidebarToggle && wrapper) {
        sidebarToggle.addEventListener('click', function () {
            wrapper.classList.toggle('toggled');
        });
    }
});

