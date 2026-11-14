/**
 * Muele LMS - Frontend JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
    // Dark mode toggle
    const darkModeToggle = document.getElementById('dark-mode-toggle');
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', function () {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('darkMode', isDark ? 'true' : 'false');
        });
    }

    // Sidebar toggle (mobile)
    const sidebarOpen = document.getElementById('sidebar-open');
    const sidebarClose = document.getElementById('sidebar-close');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    if (sidebarOpen) {
        sidebarOpen.addEventListener('click', function () {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });
    }

    if (sidebarClose) {
        sidebarClose.addEventListener('click', function () {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function () {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    }

    // Auto-dismiss flash messages after 5 seconds
    const flashMessages = document.querySelectorAll('[class*="bg-green-100"], [class*="bg-red-100"], [class*="bg-blue-100"], [class*="bg-yellow-100"]');
    flashMessages.forEach(function (msg) {
        if (msg.querySelector('button')) {
            setTimeout(function () {
                msg.style.transition = 'opacity 0.5s';
                msg.style.opacity = '0';
                setTimeout(function () { msg.remove(); }, 500);
            }, 5000);
        }
    });

    // Confirm delete actions
    const deleteForms = document.querySelectorAll('form[data-confirm]');
    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            const message = form.getAttribute('data-confirm') || 'Are you sure you want to delete this item?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // AJAX form submission helper
    window.submitAjax = function (form, callback) {
        const formData = new FormData(form);
        const csrfToken = form.querySelector('input[name="_token"]')?.value;

        fetch(form.action, {
            method: form.method || 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
            .then(response => response.json())
            .then(data => callback(null, data))
            .catch(error => callback(error, null));
    };

    // Toast notification helper
    window.showToast = function (message, type) {
        type = type || 'success';
        const colors = {
            success: 'bg-green-500',
            error: 'bg-red-500',
            info: 'bg-blue-500',
            warning: 'bg-yellow-500',
        };

        const toast = document.createElement('div');
        toast.className = 'toast fixed top-4 right-4 z-50 px-4 py-3 rounded-lg text-white shadow-lg ' + (colors[type] || colors.success);
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(function () {
            toast.style.transition = 'opacity 0.5s';
            toast.style.opacity = '0';
            setTimeout(function () { toast.remove(); }, 500);
        }, 3000);
    };

    // Loading indicator helper
    window.showLoading = function () {
        const loader = document.createElement('div');
        loader.id = 'global-loader';
        loader.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black/30';
        loader.innerHTML = '<div class="spinner"></div>';
        document.body.appendChild(loader);
    };

    window.hideLoading = function () {
        const loader = document.getElementById('global-loader');
        if (loader) loader.remove();
    };
});