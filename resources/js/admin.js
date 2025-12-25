// Admin Panel JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.admin-alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });

    // Form validation enhancement
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        const inputs = form.querySelectorAll('.admin-input, .admin-textarea, .admin-select');
        
        inputs.forEach(input => {
            // Real-time validation feedback
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            // Remove error state on input
            input.addEventListener('input', function() {
                if (this.classList.contains('error')) {
                    this.classList.remove('error');
                    const errorMsg = this.parentNode.querySelector('.admin-error-message');
                    if (errorMsg) {
                        errorMsg.style.display = 'none';
                    }
                }
            });
        });
        
        // Form submission with loading state
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<div class="admin-loading mr-2"></div>Processing...';
                
                // Re-enable after 10 seconds as fallback
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = submitBtn.getAttribute('data-original-text') || 'Submit';
                }, 10000);
            }
        });
    });

    // File input preview
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file && file.type.startsWith('image/')) {
                showImagePreview(this, file);
            }
        });
    });

    // Table row actions
    const tableRows = document.querySelectorAll('.admin-table tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('click', function(e) {
            // Don't trigger if clicking on action buttons
            if (!e.target.closest('button, a, form')) {
                const checkbox = this.querySelector('input[type="checkbox"]');
                if (checkbox) {
                    checkbox.checked = !checkbox.checked;
                    this.classList.toggle('selected', checkbox.checked);
                }
            }
        });
    });

    // Bulk actions
    const selectAllCheckbox = document.querySelector('#select-all');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.admin-table tbody input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
                checkbox.closest('tr').classList.toggle('selected', this.checked);
            });
            updateBulkActions();
        });
    }

    // Update bulk actions visibility
    function updateBulkActions() {
        const checkedBoxes = document.querySelectorAll('.admin-table tbody input[type="checkbox"]:checked');
        const bulkActions = document.querySelector('.bulk-actions');
        if (bulkActions) {
            bulkActions.style.display = checkedBoxes.length > 0 ? 'block' : 'none';
        }
    }

    // Sidebar toggle for mobile
    const sidebarToggle = document.querySelector('#sidebar-toggle');
    const sidebar = document.querySelector('.admin-sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
        });
    }

    // Search functionality
    const searchInputs = document.querySelectorAll('input[name="search"]');
    searchInputs.forEach(input => {
        let searchTimeout;
        input.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                // Auto-submit search form after 500ms of no typing
                const form = this.closest('form');
                if (form) {
                    form.submit();
                }
            }, 500);
        });
    });

    // Confirm delete actions
    const deleteButtons = document.querySelectorAll('button[onclick*="delete"], form[onsubmit*="confirm"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
                return false;
            }
        });
    });

    // Status toggle buttons
    const statusToggles = document.querySelectorAll('.status-toggle');
    statusToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.href;
            const currentStatus = this.textContent.trim();
            
            fetch(url, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update button text and style
                    this.textContent = data.new_status;
                    this.className = `admin-badge admin-badge-${data.new_status === 'published' ? 'success' : 'warning'}`;
                    showNotification('Status updated successfully', 'success');
                }
            })
            .catch(error => {
                showNotification('Error updating status', 'error');
            });
        });
    });

    // Notification system
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `admin-alert admin-alert-${type} fixed top-4 right-4 z-50 max-w-sm`;
        notification.innerHTML = message;
        
        document.body.appendChild(notification);
        
        // Auto-remove after 3 seconds
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }

    // Field validation function
    function validateField(field) {
        const value = field.value.trim();
        const isRequired = field.hasAttribute('required') || field.classList.contains('required');
        
        if (isRequired && !value) {
            showFieldError(field, 'This field is required');
            return false;
        }
        
        // Email validation
        if (field.type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                showFieldError(field, 'Please enter a valid email address');
                return false;
            }
        }
        
        // URL validation
        if (field.type === 'url' && value) {
            try {
                new URL(value);
            } catch {
                showFieldError(field, 'Please enter a valid URL');
                return false;
            }
        }
        
        // Clear any existing errors
        clearFieldError(field);
        return true;
    }

    function showFieldError(field, message) {
        field.classList.add('error');
        let errorElement = field.parentNode.querySelector('.admin-error-message');
        if (!errorElement) {
            errorElement = document.createElement('span');
            errorElement.className = 'admin-error-message';
            field.parentNode.appendChild(errorElement);
        }
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }

    function clearFieldError(field) {
        field.classList.remove('error');
        const errorElement = field.parentNode.querySelector('.admin-error-message');
        if (errorElement) {
            errorElement.style.display = 'none';
        }
    }

    // Image preview function
    function showImagePreview(input, file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            let preview = input.parentNode.querySelector('.image-preview');
            if (!preview) {
                preview = document.createElement('div');
                preview.className = 'image-preview mt-2';
                input.parentNode.appendChild(preview);
            }
            
            preview.innerHTML = `
                <img src="${e.target.result}" alt="Preview" class="max-w-xs h-32 object-cover rounded border">
                <p class="text-sm admin-text-secondary mt-1">${file.name} (${(file.size / 1024).toFixed(1)} KB)</p>
            `;
        };
        reader.readAsDataURL(file);
    }

    // Auto-save draft functionality (for article forms)
    const articleForm = document.querySelector('form[action*="articles"]');
    if (articleForm) {
        const titleInput = articleForm.querySelector('input[name="title"]');
        const contentTextarea = articleForm.querySelector('textarea[name="content"]');
        
        if (titleInput && contentTextarea) {
            let autoSaveTimeout;
            
            function autoSave() {
                clearTimeout(autoSaveTimeout);
                autoSaveTimeout = setTimeout(() => {
                    const formData = new FormData(articleForm);
                    formData.set('status', 'draft');
                    
                    // Save to localStorage as backup
                    localStorage.setItem('article_draft', JSON.stringify({
                        title: titleInput.value,
                        content: contentTextarea.value,
                        timestamp: Date.now()
                    }));
                    
                    showNotification('Draft saved automatically', 'info');
                }, 30000); // Auto-save every 30 seconds
            }
            
            titleInput.addEventListener('input', autoSave);
            contentTextarea.addEventListener('input', autoSave);
            
            // Restore from localStorage on page load
            const savedDraft = localStorage.getItem('article_draft');
            if (savedDraft) {
                const draft = JSON.parse(savedDraft);
                const isRecent = (Date.now() - draft.timestamp) < 3600000; // 1 hour
                
                if (isRecent && !titleInput.value && !contentTextarea.value) {
                    if (confirm('A recent draft was found. Would you like to restore it?')) {
                        titleInput.value = draft.title;
                        contentTextarea.value = draft.content;
                    }
                }
            }
        }
    }

    // Initialize tooltips (if any)
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'admin-tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + 'px';
            tooltip.style.top = (rect.top - tooltip.offsetHeight - 5) + 'px';
        });
        
        element.addEventListener('mouseleave', function() {
            const tooltip = document.querySelector('.admin-tooltip');
            if (tooltip) {
                tooltip.remove();
            }
        });
    });

    console.log('Admin panel initialized successfully');
});