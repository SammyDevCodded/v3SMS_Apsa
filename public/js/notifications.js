document.addEventListener('DOMContentLoaded', function() {
    const toastContainer = document.getElementById('toastContainer');
    const flashData = document.getElementById('flash-messages-data');

    // Function to show a toast
    window.showToast = function(message, type = 'info') {
        const toastId = 'toast-' + Date.now();
        const iconMap = {
            'success': 'fa-check-circle',
            'danger': 'fa-exclamation-circle',
            'warning': 'fa-exclamation-triangle',
            'info': 'fa-info-circle'
        };
        const icon = iconMap[type] || 'fa-info-circle';
        const titleMap = {
            'success': 'Success',
            'danger': 'Error',
            'warning': 'Warning',
            'info': 'Info'
        };
        const title = titleMap[type] || 'Notification';

        const toastHtml = `
            <div id="${toastId}" class="toast fade show mb-3" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header text-${type}">
                    <i class="fas ${icon} me-2"></i>
                    <strong class="me-auto">${title}</strong>
                    <small class="text-muted">Just now</small>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close" onclick="this.closest('.toast').remove()"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        `;

        toastContainer.insertAdjacentHTML('beforeend', toastHtml);

        // Auto remove after 5 seconds
        setTimeout(() => {
            const toastEl = document.getElementById(toastId);
            if (toastEl) {
                toastEl.classList.remove('show');
                setTimeout(() => toastEl.remove(), 500);
            }
        }, 5000);
    };

    // Check for flash messages from PHP
    if (flashData) {
        try {
            const messages = JSON.parse(flashData.dataset.messages);
            if (Array.isArray(messages)) {
                messages.forEach(msg => {
                    showToast(msg.message, msg.type);
                });
            }
        } catch (e) {
            console.error('Error parsing flash messages:', e);
        }
    }
});
