// Forms JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
    initContactForm();
    initForumForm();
    initGenericForms();
});

// Contact form functionality
function initContactForm() {
    const contactForm = document.getElementById('contactForm');
    if (!contactForm) return;
    
    contactForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const formData = new FormData(this);
        
        // Show loading state
        showLoading(submitBtn);
        hideAlert();
        
        try {
            const response = await fetch('mail/send_contact.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                showAlert('¡Mensaje enviado correctamente! Nos pondremos en contacto contigo pronto.', 'success');
                contactForm.reset();
            } else {
                showAlert(result.message || 'Error al enviar el mensaje. Por favor, inténtalo de nuevo.', 'error');
            }
        } catch (error) {
            showAlert('Error de conexión. Por favor, verifica tu conexión a internet.', 'error');
            console.error('Contact form error:', error);
        } finally {
            hideLoading(submitBtn);
        }
    });
}

// Forum form functionality
function initForumForm() {
    const forumForm = document.getElementById('forumForm');
    if (!forumForm) return;
    
    forumForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const formData = new FormData(this);
        
        showLoading(submitBtn);
        hideAlert();
        
        try {
            const response = await fetch('pages/process_forum.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                showAlert('¡Tu mensaje ha sido enviado! Será revisado antes de publicarse.', 'success');
                forumForm.reset();
            } else {
                showAlert(result.message || 'Error al enviar el mensaje al foro.', 'error');
            }
        } catch (error) {
            showAlert('Error de conexión. Por favor, inténtalo de nuevo.', 'error');
            console.error('Forum form error:', error);
        } finally {
            hideLoading(submitBtn);
        }
    });
}

// Generic form initialization
function initGenericForms() {
    const forms = document.querySelectorAll('form:not(#contactForm):not(#forumForm)');
    
    forms.forEach(form => {
        // Add real-time validation
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', validateInput);
            input.addEventListener('input', clearInputError);
        });
        
        // Form submission
        form.addEventListener('submit', function(e) {
            if (!validateFormInputs(this)) {
                e.preventDefault();
            }
        });
    });
}

// Input validation
function validateInput(e) {
    const input = e.target;
    const value = input.value.trim();
    const type = input.type;
    const name = input.name;
    
    let isValid = true;
    let message = '';
    
    // Required validation
    if (input.hasAttribute('required') && !value) {
        isValid = false;
        message = 'Este campo es obligatorio';
    }
    // Email validation
    else if (type === 'email' && value) {
        if (!isValidEmail(value)) {
            isValid = false;
            message = 'Ingrese un email válido';
        }
    }
    // Phone validation
    else if (name === 'telefono' && value) {
        if (!isValidPhone(value)) {
            isValid = false;
            message = 'Ingrese un número de teléfono válido';
        }
    }
    // Text minimum length
    else if ((type === 'text' || input.tagName === 'TEXTAREA') && value && value.length < 2) {
        isValid = false;
        message = 'Debe tener al menos 2 caracteres';
    }
    
    if (!isValid) {
        showInputError(input, message);
    } else {
        clearInputError({ target: input });
    }
    
    return isValid;
}

// Clear input error
function clearInputError(e) {
    const input = e.target;
    input.classList.remove('error');
    
    const errorMsg = input.parentNode.querySelector('.field-error');
    if (errorMsg) {
        errorMsg.remove();
    }
}

// Show input error
function showInputError(input, message) {
    clearInputError({ target: input });
    
    input.classList.add('error');
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.textContent = message;
    errorDiv.style.color = '#dc3545';
    errorDiv.style.fontSize = '0.875rem';
    errorDiv.style.marginTop = '5px';
    
    input.parentNode.appendChild(errorDiv);
}

// Validate all form inputs
function validateFormInputs(form) {
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isFormValid = true;
    
    inputs.forEach(input => {
        const event = { target: input };
        if (!validateInput(event)) {
            isFormValid = false;
        }
    });
    
    return isFormValid;
}

// Email validation regex
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Phone validation
function isValidPhone(phone) {
    const phoneRegex = /^[\d\s\-\+\(\)]{10,}$/;
    return phoneRegex.test(phone.replace(/\s/g, ''));
}

// Character counter for textareas
function addCharacterCounter() {
    const textareas = document.querySelectorAll('textarea[maxlength]');
    
    textareas.forEach(textarea => {
        const maxLength = textarea.getAttribute('maxlength');
        if (!maxLength) return;
        
        const counter = document.createElement('div');
        counter.className = 'character-counter';
        counter.style.textAlign = 'right';
        counter.style.fontSize = '0.875rem';
        counter.style.color = '#666';
        counter.style.marginTop = '5px';
        
        function updateCounter() {
            const currentLength = textarea.value.length;
            counter.textContent = `${currentLength}/${maxLength}`;
            
            if (currentLength > maxLength * 0.9) {
                counter.style.color = '#dc3545';
            } else {
                counter.style.color = '#666';
            }
        }
        
        textarea.addEventListener('input', updateCounter);
        textarea.parentNode.appendChild(counter);
        
        updateCounter();
    });
}

// Auto-resize textareas
function initAutoResizeTextareas() {
    const textareas = document.querySelectorAll('textarea.auto-resize');
    
    textareas.forEach(textarea => {
        function resize() {
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        }
        
        textarea.addEventListener('input', resize);
        textarea.addEventListener('focus', resize);
        
        // Initial resize
        resize();
    });
}

// Form data persistence (using sessionStorage temporarily)
function saveFormData(form) {
    const formData = new FormData(form);
    const data = {};
    
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    
    try {
        sessionStorage.setItem(`form_${form.id}`, JSON.stringify(data));
    } catch (error) {
        console.log('Cannot save form data:', error);
    }
}

function loadFormData(form) {
    try {
        const savedData = sessionStorage.getItem(`form_${form.id}`);
        if (savedData) {
            const data = JSON.parse(savedData);
            
            Object.keys(data).forEach(key => {
                const input = form.querySelector(`[name="${key}"]`);
                if (input && input.type !== 'password') {
                    input.value = data[key];
                }
            });
        }
    } catch (error) {
        console.log('Cannot load form data:', error);
    }
}

function clearFormData(form) {
    try {
        sessionStorage.removeItem(`form_${form.id}`);
    } catch (error) {
        console.log('Cannot clear form data:', error);
    }
}

// Initialize additional form features
document.addEventListener('DOMContentLoaded', function() {
    addCharacterCounter();
    initAutoResizeTextareas();
    
    // Load saved form data
    const formsWithPersistence = document.querySelectorAll('form[data-persist]');
    formsWithPersistence.forEach(form => {
        loadFormData(form);
        
        // Save on input
        form.addEventListener('input', function() {
            saveFormData(this);
        });
        
        // Clear on successful submit
        form.addEventListener('submit', function() {
            setTimeout(() => {
                if (this.querySelector('.alert-success')) {
                    clearFormData(this);
                }
            }, 1000);
        });
    });
});

// Utility function for AJAX requests
async function submitFormAjax(form, url) {
    const formData = new FormData(form);
    
    try {
        const response = await fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const contentType = response.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
            return await response.json();
        } else {
            return { success: false, message: 'Invalid response format' };
        }
    } catch (error) {
        console.error('AJAX Error:', error);
        return { success: false, message: 'Error de conexión' };
    }
}