/**
 * Biblioteka - Main Application JavaScript
 */

// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');
    if (field.type === 'password') {
        field.type = 'text';
        if (icon) icon.className = 'bi bi-eye-slash';
    } else {
        field.type = 'password';
        if (icon) icon.className = 'bi bi-eye';
    }
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

    // Update notification count periodically
    updateNotificationCount();
    setInterval(updateNotificationCount, 60000); // Every minute
});

// Fetch unread notification count
function updateNotificationCount() {
    const badge = document.querySelector('.notification-badge');
    if (!badge) return;

    const appUrl = document.querySelector('meta[name="app-url"]');
    const baseUrl = appUrl ? appUrl.content : '';

    fetch(baseUrl + '/api/notifications/count')
        .then(r => r.json())
        .then(data => {
            if (data.count > 0) {
                badge.textContent = data.count;
                badge.style.display = '';
            } else {
                badge.style.display = 'none';
            }
        })
        .catch(() => {});
}

// Confirm delete actions
document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
        if (!confirm(this.dataset.confirm)) {
            e.preventDefault();
        }
    });
});

// Form validation helper - add 'was-validated' class on submit
document.querySelectorAll('form[novalidate]').forEach(function (form) {
    form.addEventListener('submit', function () {
        form.classList.add('was-validated');
    });
});
