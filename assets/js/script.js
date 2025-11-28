/**
 * Birthday Reminder CMS - JavaScript
 * Enhanced functionality and user interactions
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all functionality
    initializeAlerts();
    initializeFormValidation();
    initializePasswordToggle();
    initializeConfirmDialogs();
    initializeSearchEnhancements();
    initializeDateHelpers();
    initializeAnimations();
});

/**
 * Auto-hide alerts after a delay
 */
function initializeAlerts() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(alert => {
        // Add close button to alerts
        const closeBtn = document.createElement('button');
        closeBtn.innerHTML = '×';
        closeBtn.className = 'alert-close';
        closeBtn.style.cssText = `
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.2s ease;
        `;
        
        // Make alert relative positioned
        alert.style.position = 'relative';
        alert.appendChild(closeBtn);
        
        // Close alert on click
        closeBtn.addEventListener('click', () => {
            alert.style.animation = 'slideOut 0.3s ease forwards';
            setTimeout(() => alert.remove(), 300);
        });
        
        // Auto-hide success alerts after 5 seconds
        if (alert.classList.contains('alert-success')) {
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.style.animation = 'slideOut 0.3s ease forwards';
                    setTimeout(() => alert.remove(), 300);
                }
            }, 5000);
        }
    });
}

/**
 * Enhanced form validation
 */
function initializeFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        // Real-time validation
        const inputs = form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            input.addEventListener('blur', validateField);
            input.addEventListener('input', clearFieldError);
        });
        
        // Form submission validation
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            inputs.forEach(input => {
                if (!validateField.call(input)) {
                    isValid = false;
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showFormError('Please correct the errors above.');
            }
        });
    });
}

/**
 * Validate individual form field
 */
function validateField() {
    const field = this;
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = '';
    
    // Clear previous errors
    clearFieldError.call(field);
    
    // Required field validation
    if (field.hasAttribute('required') && !value) {
        errorMessage = 'This field is required.';
        isValid = false;
    }
    
    // Email validation
    if (field.type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            errorMessage = 'Please enter a valid email address.';
            isValid = false;
        }
    }
    
    // Password validation
    if (field.type === 'password' && field.hasAttribute('minlength') && value) {
        const minLength = parseInt(field.getAttribute('minlength'));
        if (value.length < minLength) {
            errorMessage = `Password must be at least ${minLength} characters long.`;
            isValid = false;
        }
    }
    
    // Password confirmation validation
    if (field.name === 'confirm_password' && value) {
        const passwordField = document.querySelector('input[name="password"], input[name="new_password"]');
        if (passwordField && value !== passwordField.value) {
            errorMessage = 'Passwords do not match.';
            isValid = false;
        }
    }
    
    // Date validation
    if (field.type === 'date' && value) {
        const selectedDate = new Date(value);
        const today = new Date();
        
        if (selectedDate > today) {
            errorMessage = 'Birth date cannot be in the future.';
            isValid = false;
        }
        
        const hundredYearsAgo = new Date();
        hundredYearsAgo.setFullYear(today.getFullYear() - 120);
        
        if (selectedDate < hundredYearsAgo) {
            errorMessage = 'Please enter a valid birth date.';
            isValid = false;
        }
    }
    
    if (!isValid) {
        showFieldError(field, errorMessage);
    }
    
    return isValid;
}

/**
 * Show field error
 */
function showFieldError(field, message) {
    field.style.borderColor = '#ef4444';
    
    // Remove existing error
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
    
    // Add error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.textContent = message;
    errorDiv.style.cssText = `
        color: #ef4444;
        font-size: 0.875rem;
        margin-top: 0.25rem;
        animation: fadeIn 0.2s ease;
    `;
    
    field.parentNode.appendChild(errorDiv);
}

/**
 * Clear field error
 */
function clearFieldError() {
    const field = this;
    field.style.borderColor = '#e5e7eb';
    
    const errorDiv = field.parentNode.querySelector('.field-error');
    if (errorDiv) {
        errorDiv.remove();
    }
}

/**
 * Show form error
 */
function showFormError(message) {
    // Remove existing form error
    const existingError = document.querySelector('.form-error');
    if (existingError) {
        existingError.remove();
    }
    
    // Create error alert
    const errorDiv = document.createElement('div');
    errorDiv.className = 'alert alert-error form-error';
    errorDiv.textContent = message;
    
    // Insert at top of form
    const form = document.querySelector('form');
    if (form) {
        form.insertBefore(errorDiv, form.firstChild);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (errorDiv.parentNode) {
                errorDiv.remove();
            }
        }, 5000);
    }
}

/**
 * Password visibility toggle
 */
function initializePasswordToggle() {
    const passwordFields = document.querySelectorAll('input[type="password"]');
    
    passwordFields.forEach(field => {
        const wrapper = document.createElement('div');
        wrapper.style.position = 'relative';
        
        field.parentNode.insertBefore(wrapper, field);
        wrapper.appendChild(field);
        
        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.innerHTML = '👁️';
        toggleBtn.style.cssText = `
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            opacity: 0.6;
            transition: opacity 0.2s ease;
        `;
        
        wrapper.appendChild(toggleBtn);
        
        toggleBtn.addEventListener('click', () => {
            if (field.type === 'password') {
                field.type = 'text';
                toggleBtn.innerHTML = '🙈';
            } else {
                field.type = 'password';
                toggleBtn.innerHTML = '👁️';
            }
        });
        
        toggleBtn.addEventListener('mouseenter', () => {
            toggleBtn.style.opacity = '1';
        });
        
        toggleBtn.addEventListener('mouseleave', () => {
            toggleBtn.style.opacity = '0.6';
        });
    });
}

/**
 * Confirmation dialogs for dangerous actions
 */
function initializeConfirmDialogs() {
    const deleteLinks = document.querySelectorAll('a[href*="delete"], .btn-danger');
    
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const confirmMessage = this.getAttribute('onclick') || 'Are you sure you want to delete this item?';
            
            if (!confirm(confirmMessage.replace('return confirm(\'', '').replace('\')', ''))) {
                e.preventDefault();
            }
        });
    });
}

/**
 * Search enhancements
 */
function initializeSearchEnhancements() {
    const searchForm = document.querySelector('.search-form');
    if (!searchForm) return;
    
    const searchInput = searchForm.querySelector('input[name="search"]');
    const monthSelect = searchForm.querySelector('select[name="month"]');
    
    // Auto-submit on month change
    if (monthSelect) {
        monthSelect.addEventListener('change', () => {
            searchForm.submit();
        });
    }
    
    // Search suggestions (if we had an API endpoint)
    if (searchInput) {
        let searchTimeout;
        
        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                // Could implement search suggestions here
                console.log('Search term:', searchInput.value);
            }, 300);
        });
    }
    
    // Clear search functionality
    const clearBtn = document.querySelector('a[href="search.php"]');
    if (clearBtn && clearBtn.textContent.includes('Clear')) {
        clearBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (searchInput) searchInput.value = '';
            if (monthSelect) monthSelect.value = '';
            window.location.href = 'search.php';
        });
    }
}

/**
 * Date helpers and enhancements
 */
function initializeDateHelpers() {
    // Set max date for birth date inputs to today
    const birthDateInputs = document.querySelectorAll('input[name="birth_date"]');
    const today = new Date().toISOString().split('T')[0];
    
    birthDateInputs.forEach(input => {
        input.setAttribute('max', today);
    });
    
    // Age calculator for birth date inputs
    birthDateInputs.forEach(input => {
        input.addEventListener('change', function() {
            const birthDate = new Date(this.value);
            const today = new Date();
            
            if (birthDate && birthDate <= today) {
                const age = today.getFullYear() - birthDate.getFullYear();
                const monthDiff = today.getMonth() - birthDate.getMonth();
                
                const actualAge = monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate()) 
                    ? age - 1 
                    : age;
                
                // Show age preview
                let agePreview = this.parentNode.querySelector('.age-preview');
                if (!agePreview) {
                    agePreview = document.createElement('small');
                    agePreview.className = 'age-preview';
                    agePreview.style.cssText = `
                        display: block;
                        margin-top: 0.25rem;
                        color: #3b82f6;
                        font-weight: 500;
                    `;
                    this.parentNode.appendChild(agePreview);
                }
                
                agePreview.textContent = `Age: ${actualAge} years old`;
            }
        });
    });
}

/**
 * Smooth animations and transitions
 */
function initializeAnimations() {
    // Fade in cards on page load
    const cards = document.querySelectorAll('.dashboard-card, .birthday-card, .profile-card, .result-card');
    
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Smooth scroll for anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

/**
 * Utility functions
 */

// Format date for display
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

// Calculate days until birthday
function daysUntilBirthday(birthDate) {
    const today = new Date();
    const birth = new Date(birthDate);
    const thisYear = today.getFullYear();
    
    let nextBirthday = new Date(thisYear, birth.getMonth(), birth.getDate());
    
    if (nextBirthday < today) {
        nextBirthday.setFullYear(thisYear + 1);
    }
    
    const timeDiff = nextBirthday.getTime() - today.getTime();
    return Math.ceil(timeDiff / (1000 * 3600 * 24));
}

// Show loading state
function showLoading(element) {
    const originalText = element.textContent;
    element.textContent = 'Loading...';
    element.disabled = true;
    
    return () => {
        element.textContent = originalText;
        element.disabled = false;
    };
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-10px);
        }
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    .loading {
        animation: pulse 1.5s ease-in-out infinite;
    }
`;
document.head.appendChild(style);

