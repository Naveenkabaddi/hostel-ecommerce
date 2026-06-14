// ===== Dark Mode Toggle =====
const themeToggle = document.getElementById('themeToggle');
const currentTheme = localStorage.getItem('theme');

if (currentTheme === 'dark') {
    document.documentElement.setAttribute('data-theme', 'dark');
    themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
}

themeToggle.addEventListener('click', () => {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    if (isDark) {
        document.documentElement.removeAttribute('data-theme');
        localStorage.setItem('theme', 'light');
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
    } else {
        document.documentElement.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
        themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    }
});

// ===== Mobile Menu =====
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');

hamburger.addEventListener('click', () => {
    mobileMenu.classList.toggle('active');
    const icon = hamburger.querySelector('i');
    if (mobileMenu.classList.contains('active')) {
        icon.className = 'fas fa-times';
    } else {
        icon.className = 'fas fa-bars';
    }
});

document.addEventListener('click', (e) => {
    if (!hamburger.contains(e.target) && !mobileMenu.contains(e.target)) {
        mobileMenu.classList.remove('active');
        const icon = hamburger.querySelector('i');
        icon.className = 'fas fa-bars';
    }
});

// ===== Quantity Controls =====
document.addEventListener('click', (e) => {
    if (e.target.closest('.qty-minus') || e.target.closest('.qty-plus')) {
        const btn = e.target.closest('button');
        const input = btn.parentElement.querySelector('input');
        const action = btn.classList.contains('qty-minus') ? 'minus' : 'plus';
        let val = parseInt(input.value);

        if (action === 'minus' && val > 1) {
            input.value = val - 1;
        } else if (action === 'plus') {
            input.value = val + 1;
        }

        const form = btn.closest('form');
        if (form) {
            form.submit();
        }
    }
});

// ===== Form Validation =====
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;

    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let valid = true;

    inputs.forEach(input => {
        const error = input.parentElement.querySelector('.error-message');
        if (error) error.remove();

        if (!input.value.trim()) {
            showError(input, 'This field is required');
            valid = false;
        } else if (input.type === 'email' && !isValidEmail(input.value)) {
            showError(input, 'Please enter a valid email address');
            valid = false;
        } else if (input.name === 'password' && input.value.length < 6) {
            showError(input, 'Password must be at least 6 characters');
            valid = false;
        } else if (input.name === 'confirm_password' && input.value !== form.querySelector('[name="password"]').value) {
            showError(input, 'Passwords do not match');
            valid = false;
        } else if (input.name === 'price' && (isNaN(input.value) || parseFloat(input.value) <= 0)) {
            showError(input, 'Please enter a valid price');
            valid = false;
        }
    });

    return valid;
}

function showError(input, message) {
    const error = document.createElement('small');
    error.className = 'error-message';
    error.style.cssText = 'color: var(--danger); font-size: 0.8rem; margin-top: 4px; display: block;';
    error.textContent = message;
    input.parentElement.appendChild(error);
    input.style.borderColor = 'var(--danger)';

    input.addEventListener('input', () => {
        input.style.borderColor = '';
        const err = input.parentElement.querySelector('.error-message');
        if (err) err.remove();
    }, { once: true });
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

// ===== Confirm Dialogs =====
function confirmDelete(message = 'Are you sure you want to delete this?') {
    return confirm(message);
}

// ===== Add to Cart Animation =====
document.addEventListener('click', (e) => {
    const addBtn = e.target.closest('.add-to-cart-btn');
    if (addBtn && !addBtn.disabled) {
        addBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
    }
});

// ===== Smooth Scroll =====
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// ===== Product Image Fallback =====
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.product-image img').forEach(img => {
        img.addEventListener('error', function() {
            this.style.display = 'none';
            const icon = document.createElement('i');
            icon.className = 'fas fa-box placeholder-icon';
            this.parentElement.appendChild(icon);
        });
    });
});

// ===== Toast Notification System =====
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    toast.style.cssText = `
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-left: 4px solid ${type === 'success' ? 'var(--success)' : 'var(--danger)'};
        padding: 16px 24px;
        border-radius: var(--radius-sm);
        box-shadow: var(--shadow-hover);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 9999;
        font-weight: 500;
        animation: slideIn 0.3s ease;
        color: var(--text);
    `;

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ===== Wishlist Toggle AJAX =====
function toggleWishlist(productId, btn) {
    const icon = btn.querySelector('i');
    fetch('includes/ajax-handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=toggle_wishlist&product_id=' + productId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (data.in_wishlist) {
                icon.className = 'fas fa-heart';
                btn.classList.add('active');
                showToast('Added to wishlist!', 'success');
            } else {
                icon.className = 'far fa-heart';
                btn.classList.remove('active');
                showToast('Removed from wishlist!', 'success');
            }
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(() => showToast('Something went wrong', 'error'));
}

const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);
