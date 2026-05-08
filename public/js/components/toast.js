/**
 * Toast Notification Component
 * إشعارات منبثقة للنجاح والخطأ والتحذير
 * Toast notifications for success, error, warning, and info messages
 */

class Toast {
    static container = null;
    static toasts = [];

    static init() {
        if (!Toast.container) {
            const container = document.createElement('div');
            container.className = 'toast-container';
            container.id = 'toast-container';
            document.body.appendChild(container);
            Toast.container = container;
        }
    }

    static show(message, type = 'info', duration = 3000) {
        Toast.init();

        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const toastId = 'toast-' + Date.now();

        const icons = {
            success: 'OK',
            error: 'X',
            warning: '!',
            info: 'i'
        };

        const toastHTML = `
            <div class="toast toast-${type}" id="${toastId}">
                <div class="toast-icon">${icons[type] || icons.info}</div>
                <div class="toast-message">${message}</div>
                <button class="toast-close">&times;</button>
            </div>
        `;

        Toast.container.insertAdjacentHTML('beforeend', toastHTML);

        const toastElement = document.getElementById(toastId);

        // Show animation
        setTimeout(() => {
            toastElement.classList.add('show');
        }, 10);

        // Close button
        const closeBtn = toastElement.querySelector('.toast-close');
        closeBtn.addEventListener('click', () => {
            Toast.hide(toastId);
        });

        // Auto hide
        if (duration > 0) {
            setTimeout(() => {
                Toast.hide(toastId);
            }, duration);
        }

        Toast.toasts.push(toastId);

        return toastId;
    }

    static hide(toastId) {
        const toast = document.getElementById(toastId);
        if (toast) {
            toast.classList.remove('show');
            setTimeout(() => {
                toast.remove();
                Toast.toasts = Toast.toasts.filter(id => id !== toastId);
            }, 300);
        }
    }

    static success(message, duration = 3000) {
        return Toast.show(message, 'success', duration);
    }

    static error(message, duration = 4000) {
        return Toast.show(message, 'error', duration);
    }

    static warning(message, duration = 3500) {
        return Toast.show(message, 'warning', duration);
    }

    static info(message, duration = 3000) {
        return Toast.show(message, 'info', duration);
    }

    static clearAll() {
        Toast.toasts.forEach(toastId => {
            Toast.hide(toastId);
        });
    }
}

// Global helper function for backward compatibility
window.showToast = function (message, type = 'info', duration = 3000) {
    return Toast.show(message, type, duration);
};

// Export
if (typeof module !== 'undefined' && module.exports) {
    module.exports = Toast;
}
