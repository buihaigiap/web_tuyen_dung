// Admin Panel Custom JavaScript

// Global functions for company management
function showLoading(button) {
    button.classList.add('loading');
    button.disabled = true;
}

function hideLoading(button) {
    button.classList.remove('loading');
    button.disabled = false;
}

// Confirm dialog with custom styling
function confirmAction(message, callback) {
    if (window.confirm(message)) {
        callback();
    }
}

// AJAX helper function
function ajaxRequest(url, method = 'GET', data = null, successCallback, errorCallback) {
    const xhr = new XMLHttpRequest();
    xhr.open(method, url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        if (xhr.status >= 200 && xhr.status < 300) {
            if (successCallback) successCallback(xhr.responseText);
        } else {
            if (errorCallback) errorCallback(xhr.status, xhr.responseText);
        }
    };

    xhr.onerror = function() {
        if (errorCallback) errorCallback(0, 'Network error');
    };

    if (data) {
        const formData = new FormData();
        for (const key in data) {
            formData.append(key, data[key]);
        }
        xhr.send(formData);
    } else {
        xhr.send();
    }
}

// File upload validation
function validateImageFile(file, maxSizeMB = 5) {
    const maxSize = maxSizeMB * 1024 * 1024; // Convert to bytes
    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    if (!file) return { valid: true };

    if (file.size > maxSize) {
        return {
            valid: false,
            error: `File size must be less than ${maxSizeMB}MB`
        };
    }

    if (!allowedTypes.includes(file.type)) {
        return {
            valid: false,
            error: 'Only JPG, PNG, GIF, and WebP files are allowed'
        };
    }

    return { valid: true };
}

// Image preview
function previewImage(input, previewElement) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const validation = validateImageFile(file);

        if (!validation.valid) {
            alert(validation.error);
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            previewElement.src = e.target.result;
            previewElement.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Add loading states to forms
    const forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                showLoading(submitBtn);
            }
        });
    });
});

// Enhanced DataTables initialization
$(document).ready(function() {
    // Initialize all DataTables with Vietnamese language
    $('.table').each(function() {
        if (!$.fn.DataTable.isDataTable(this)) {
            $(this).DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json"
                },
                "pageLength": 25,
                "order": [[ 0, "desc" ]],
                "responsive": true,
                "initComplete": function() {
                    // Add search input styling
                    $('.dataTables_filter input').addClass('form-control');
                    $('.dataTables_filter input').attr('placeholder', 'Tìm kiếm...');
                }
            });
        }
    });
});

// Modal management
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        const bsModal = bootstrap.Modal.getInstance(modal);
        if (bsModal) {
            bsModal.hide();
        }
    }
}

// Toast notifications (simple implementation)
function showToast(message, type = 'info') {
    const toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        const container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

    document.querySelector('.toast-container').appendChild(toast);
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();

    // Auto remove after shown
    toast.addEventListener('hidden.bs.toast', function() {
        toast.remove();
    });
}