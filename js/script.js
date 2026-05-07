// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function() {
    
    // ==================== FORM VALIDATION ====================
    
    // Registration Form Validation
    const registerForm = document.querySelector('form[action*="register.php"]');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]');
            const confirmPassword = document.querySelector('input[name="confirm_password"]');
            const username = document.querySelector('input[name="username"]');
            const email = document.querySelector('input[name="email"]');
            
            // Username validation (min 3 characters)
            if (username.value.length < 3) {
                e.preventDefault();
                showNotification('Username must be at least 3 characters long', 'error');
                username.focus();
                return false;
            }
            
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email.value)) {
                e.preventDefault();
                showNotification('Please enter a valid email address', 'error');
                email.focus();
                return false;
            }
            
            // Password validation (min 6 characters)
            if (password.value.length < 6) {
                e.preventDefault();
                showNotification('Password must be at least 6 characters long', 'error');
                password.focus();
                return false;
            }
            
            // Confirm password
            if (password.value !== confirmPassword.value) {
                e.preventDefault();
                showNotification('Passwords do not match!', 'error');
                confirmPassword.focus();
                return false;
            }
        });
    }
    
    // Login Form Validation
    const loginForm = document.querySelector('form[action*="login.php"]');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const username = document.querySelector('input[name="username"]');
            const password = document.querySelector('input[name="password"]');
            
            if (username.value.trim() === '') {
                e.preventDefault();
                showNotification('Please enter username or email', 'error');
                username.focus();
                return false;
            }
            
            if (password.value === '') {
                e.preventDefault();
                showNotification('Please enter password', 'error');
                password.focus();
                return false;
            }
        });
    }
    
    // Harassment Report Form Validation with Enhanced Upload Handling
    const reportForm = document.querySelector('form[action*="harassment.php"]');
    if (reportForm) {
        reportForm.addEventListener('submit', function(e) {
            const harassmentType = document.querySelector('select[name="harassment_type"]');
            const description = document.querySelector('textarea[name="description"]');
            const incidentDate = document.querySelector('input[name="incident_date"]');
            const evidence = document.querySelector('input[name="evidence"]');
            
            if (!harassmentType.value) {
                e.preventDefault();
                showNotification('Please select a type of harassment', 'error');
                harassmentType.focus();
                return false;
            }
            
            if (description.value.trim().length < 20) {
                e.preventDefault();
                showNotification('Please provide a detailed description (minimum 20 characters)', 'error');
                description.focus();
                return false;
            }
            
            if (!incidentDate.value) {
                e.preventDefault();
                showNotification('Please select the incident date', 'error');
                incidentDate.focus();
                return false;
            }
            
            // Enhanced file validation for uploads
            if (evidence.files.length > 0) {
                const file = evidence.files[0];
                const maxSize = 5 * 1024 * 1024; // 5MB
                
                if (file.size > maxSize) {
                    e.preventDefault();
                    showNotification('File size must be less than 5MB', 'error');
                    evidence.value = '';
                    return false;
                }
                
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
                if (!allowedTypes.includes(file.type)) {
                    e.preventDefault();
                    showNotification('Please upload only images (JPEG, PNG, GIF) or PDF files', 'error');
                    evidence.value = '';
                    return false;
                }
                
                // Show upload progress
                showUploadProgress(file);
            }
        });
    }
    
    // ==================== UPLOAD PROGRESS INDICATOR ====================
    
    function showUploadProgress(file) {
        const progressContainer = document.createElement('div');
        progressContainer.className = 'upload-progress';
        progressContainer.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 10000;
            min-width: 250px;
            border: 1px solid #ddd;
        `;
        
        progressContainer.innerHTML = `
            <div style="margin-bottom: 10px;">
                <strong>Uploading: ${file.name}</strong>
            </div>
            <div style="background: #f0f0f0; border-radius: 5px; overflow: hidden;">
                <div class="progress-bar" style="width: 0%; height: 5px; background: #3498db; transition: width 0.3s;"></div>
            </div>
            <div class="progress-text" style="margin-top: 5px; font-size: 12px; color: #666;">0%</div>
        `;
        
        document.body.appendChild(progressContainer);
        
        // Simulate progress (actual progress would require AJAX upload)
        let progress = 0;
        const interval = setInterval(() => {
            progress += 10;
            const progressBar = progressContainer.querySelector('.progress-bar');
            const progressText = progressContainer.querySelector('.progress-text');
            
            if (progressBar) {
                progressBar.style.width = `${progress}%`;
            }
            if (progressText) {
                progressText.textContent = `${progress}%`;
            }
            
            if (progress >= 100) {
                clearInterval(interval);
                setTimeout(() => {
                    progressContainer.remove();
                }, 1000);
            }
        }, 200);
    }
    
    // ==================== NOTIFICATION SYSTEM ====================
    
    window.showNotification = function(message, type = 'info') {
        // Remove existing notification
        const existingNotification = document.querySelector('.custom-notification');
        if (existingNotification) {
            existingNotification.remove();
        }
        
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `custom-notification notification-${type}`;
        notification.innerHTML = `
            <span class="notification-icon">${getNotificationIcon(type)}</span>
            <span class="notification-message">${message}</span>
            <span class="notification-close">&times;</span>
        `;
        
        // Add styles
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: ${getBackgroundColor(type)};
            color: white;
            border-radius: 5px;
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            animation: slideIn 0.3s ease-out;
            min-width: 300px;
            max-width: 500px;
        `;
        
        document.body.appendChild(notification);
        
        // Add close functionality
        const closeBtn = notification.querySelector('.notification-close');
        closeBtn.style.cssText = `
            cursor: pointer;
            font-size: 20px;
            margin-left: auto;
            font-weight: bold;
        `;
        closeBtn.onclick = () => notification.remove();
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification) {
                notification.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    };
    
    function getNotificationIcon(type) {
        switch(type) {
            case 'success': return '✓';
            case 'error': return '✗';
            case 'warning': return '⚠';
            default: return 'ℹ';
        }
    }
    
    function getBackgroundColor(type) {
        switch(type) {
            case 'success': return '#27ae60';
            case 'error': return '#e74c3c';
            case 'warning': return '#f39c12';
            default: return '#3498db';
        }
    }
    
    // Add animation styles
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
    
    // ==================== CHARACTER COUNTER ====================
    
    const descriptionTextarea = document.querySelector('textarea[name="description"]');
    if (descriptionTextarea) {
        // Create character counter
        const counterDiv = document.createElement('div');
        counterDiv.className = 'character-counter';
        counterDiv.style.cssText = `
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            text-align: right;
        `;
        descriptionTextarea.parentNode.insertBefore(counterDiv, descriptionTextarea.nextSibling);
        
        function updateCounter() {
            const length = descriptionTextarea.value.length;
            const max = 1000;
            counterDiv.innerHTML = `${length} / ${max} characters`;
            
            if (length > max) {
                counterDiv.style.color = '#e74c3c';
                descriptionTextarea.style.borderColor = '#e74c3c';
            } else if (length > max * 0.9) {
                counterDiv.style.color = '#f39c12';
                descriptionTextarea.style.borderColor = '#f39c12';
            } else {
                counterDiv.style.color = '#666';
                descriptionTextarea.style.borderColor = '#ddd';
            }
        }
        
        descriptionTextarea.addEventListener('input', updateCounter);
        updateCounter();
    }
    
    // ==================== ENHANCED FILE UPLOAD PREVIEW ====================
    
    const fileInput = document.querySelector('input[name="evidence"]');
    if (fileInput) {
        const previewContainer = document.createElement('div');
        previewContainer.className = 'file-preview';
        previewContainer.style.cssText = `
            margin-top: 10px;
            padding: 10px;
            border: 1px dashed #ddd;
            border-radius: 5px;
            display: none;
            background: #f9f9f9;
        `;
        fileInput.parentNode.insertBefore(previewContainer, fileInput.nextSibling);
        
        // Add file info display
        const fileInfo = document.createElement('div');
        fileInfo.className = 'file-info';
        fileInfo.style.cssText = `
            margin-top: 5px;
            font-size: 12px;
            color: #666;
        `;
        previewContainer.appendChild(fileInfo);
        
        fileInput.addEventListener('change', function(e) {
            const file = this.files[0];
            if (file) {
                previewContainer.style.display = 'block';
                
                // Validate file before preview
                const maxSize = 5 * 1024 * 1024;
                if (file.size > maxSize) {
                    showNotification('File size exceeds 5MB limit', 'error');
                    this.value = '';
                    previewContainer.style.display = 'none';
                    return;
                }
                
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
                if (!allowedTypes.includes(file.type)) {
                    showNotification('Invalid file type. Please upload JPG, PNG, GIF, or PDF', 'error');
                    this.value = '';
                    previewContainer.style.display = 'none';
                    return;
                }
                
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewContainer.innerHTML = `
                            <div style="position: relative;">
                                <img src="${e.target.result}" style="max-width: 100%; max-height: 200px; border-radius: 5px; display: block; margin: 0 auto;">
                                <button type="button" class="remove-file" style="position: absolute; top: 5px; right: 5px; background: #e74c3c; color: white; border: none; border-radius: 50%; width: 30px; height: 30px; cursor: pointer; font-size: 18px;">&times;</button>
                            </div>
                            <div style="margin-top: 10px;">
                                <p><strong>File:</strong> ${file.name}</p>
                                <p><strong>Size:</strong> ${formatFileSize(file.size)}</p>
                                <p><strong>Type:</strong> ${file.type}</p>
                            </div>
                        `;
                        
                        const removeBtn = previewContainer.querySelector('.remove-file');
                        removeBtn.addEventListener('click', function() {
                            fileInput.value = '';
                            previewContainer.style.display = 'none';
                            previewContainer.innerHTML = '';
                            previewContainer.appendChild(fileInfo);
                        });
                    };
                    reader.readAsDataURL(file);
                } else if (file.type === 'application/pdf') {
                    previewContainer.innerHTML = `
                        <div style="text-align: center; padding: 20px; background: #f4f4f4; border-radius: 5px;">
                            <div style="font-size: 48px;">📄</div>
                            <p><strong>${file.name}</strong></p>
                            <p>Size: ${formatFileSize(file.size)}</p>
                            <button type="button" class="remove-file" style="margin-top: 10px; padding: 5px 15px; background: #e74c3c; color: white; border: none; border-radius: 3px; cursor: pointer;">Remove File</button>
                        </div>
                    `;
                    
                    const removeBtn = previewContainer.querySelector('.remove-file');
                    removeBtn.addEventListener('click', function() {
                        fileInput.value = '';
                        previewContainer.style.display = 'none';
                        previewContainer.innerHTML = '';
                        previewContainer.appendChild(fileInfo);
                    });
                }
            } else {
                previewContainer.style.display = 'none';
                previewContainer.innerHTML = '';
                previewContainer.appendChild(fileInfo);
            }
        });
    }
    
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // ==================== SEARCH AND FILTER ====================
    
    // Add search to harassment types page
    const typesContainer = document.querySelector('.types-grid');
    if (typesContainer) {
        // Create search input
        const searchContainer = document.createElement('div');
        searchContainer.style.cssText = `
            margin-bottom: 20px;
            text-align: center;
        `;
        searchContainer.innerHTML = `
            <input type="text" id="typeSearch" placeholder="🔍 Search harassment types..." style="
                width: 100%;
                max-width: 400px;
                padding: 12px;
                border: 2px solid #ddd;
                border-radius: 25px;
                font-size: 16px;
                transition: all 0.3s;
            ">
        `;
        typesContainer.parentNode.insertBefore(searchContainer, typesContainer);
        
        const searchInput = document.getElementById('typeSearch');
        const typeCards = document.querySelectorAll('.type-card');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            let visibleCount = 0;
            
            typeCards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const description = card.querySelector('p').textContent.toLowerCase();
                if (title.includes(searchTerm) || description.includes(searchTerm)) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeIn 0.5s';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show no results message
            const existingMsg = document.querySelector('.no-results');
            if (existingMsg) existingMsg.remove();
            
            if (visibleCount === 0) {
                const noResults = document.createElement('div');
                noResults.className = 'no-results';
                noResults.style.cssText = `
                    text-align: center;
                    padding: 40px;
                    color: #999;
                    font-size: 18px;
                `;
                noResults.innerHTML = 'No harassment types found matching your search.';
                typesContainer.parentNode.insertBefore(noResults, typesContainer.nextSibling);
            }
        });
        
        // Add animation
        const fadeInAnimation = document.createElement('style');
        fadeInAnimation.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        `;
        document.head.appendChild(fadeInAnimation);
    }
    
    // ==================== DARK MODE TOGGLE ====================
    
    // Add dark mode toggle button
    const darkModeToggle = document.createElement('button');
    darkModeToggle.innerHTML = '🌙';
    darkModeToggle.setAttribute('aria-label', 'Toggle dark mode');
    darkModeToggle.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #2c3e50;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 24px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        z-index: 1000;
        transition: transform 0.3s, background 0.3s;
    `;
    
    darkModeToggle.addEventListener('mouseenter', () => {
        darkModeToggle.style.transform = 'scale(1.1)';
    });
    
    darkModeToggle.addEventListener('mouseleave', () => {
        darkModeToggle.style.transform = 'scale(1)';
    });
    
    document.body.appendChild(darkModeToggle);
    
    // Check for saved dark mode preference
    const darkMode = localStorage.getItem('darkMode') === 'enabled';
    if (darkMode) {
        enableDarkMode();
        darkModeToggle.innerHTML = '☀️';
    }
    
    darkModeToggle.addEventListener('click', () => {
        if (localStorage.getItem('darkMode') === 'enabled') {
            disableDarkMode();
            darkModeToggle.innerHTML = '🌙';
            showNotification('Light mode activated', 'success');
        } else {
            enableDarkMode();
            darkModeToggle.innerHTML = '☀️';
            showNotification('Dark mode activated', 'success');
        }
    });
    
    function enableDarkMode() {
        const darkModeStyles = document.createElement('style');
        darkModeStyles.id = 'dark-mode-styles';
        darkModeStyles.textContent = `
            body.dark-mode {
                background: #1a1a1a;
                color: #f4f4f4;
            }
            body.dark-mode .feature-card,
            body.dark-mode .type-card,
            body.dark-mode .precaution-section,
            body.dark-mode .general-tips,
            body.dark-mode .auth-container,
            body.dark-mode .report-container,
            body.dark-mode .reports-table,
            body.dark-mode .upload-card {
                background: #2d2d2d;
                color: #f4f4f4;
                border-color: #444;
            }
            body.dark-mode input,
            body.dark-mode select,
            body.dark-mode textarea {
                background: #3d3d3d;
                color: #f4f4f4;
                border-color: #555;
            }
            body.dark-mode .reports-table td,
            body.dark-mode .reports-table th {
                border-color: #444;
            }
            body.dark-mode .upload-progress {
                background: #2d2d2d;
                color: #f4f4f4;
            }
        `;
        document.head.appendChild(darkModeStyles);
        document.body.classList.add('dark-mode');
        localStorage.setItem('darkMode', 'enabled');
    }
    
    function disableDarkMode() {
        const darkModeStyles = document.getElementById('dark-mode-styles');
        if (darkModeStyles) {
            darkModeStyles.remove();
        }
        document.body.classList.remove('dark-mode');
        localStorage.setItem('darkMode', 'disabled');
    }
    
    // ==================== BACK TO TOP BUTTON ====================
    
    const backToTop = document.createElement('button');
    backToTop.innerHTML = '↑';
    backToTop.setAttribute('aria-label', 'Back to top');
    backToTop.style.cssText = `
        position: fixed;
        bottom: 20px;
        left: 20px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #3498db;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 24px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        z-index: 1000;
        display: none;
        transition: transform 0.3s, background 0.3s;
    `;
    
    backToTop.addEventListener('mouseenter', () => {
        backToTop.style.transform = 'scale(1.1)';
        backToTop.style.background = '#2980b9';
    });
    
    backToTop.addEventListener('mouseleave', () => {
        backToTop.style.transform = 'scale(1)';
        backToTop.style.background = '#3498db';
    });
    
    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    
    document.body.appendChild(backToTop);
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTop.style.display = 'block';
            backToTop.style.animation = 'fadeInUp 0.3s';
        } else {
            backToTop.style.display = 'none';
        }
    });
    
    // Add fadeInUp animation
    const fadeInUpAnimation = document.createElement('style');
    fadeInUpAnimation.textContent = `
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(fadeInUpAnimation);
    
    // ==================== CONFIRM DELETE MODAL ====================
    
    // Add confirm dialog for delete actions
    const deleteButtons = document.querySelectorAll('.delete-btn, .btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('⚠️ Are you sure you want to delete this? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
    
    // ==================== LIVE CLOCK ====================
    
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        const dateString = now.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        
        let clockElement = document.getElementById('live-clock');
        if (!clockElement) {
            clockElement = document.createElement('div');
            clockElement.id = 'live-clock';
            clockElement.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: rgba(0,0,0,0.7);
                color: white;
                padding: 8px 15px;
                border-radius: 5px;
                font-family: monospace;
                font-size: 12px;
                z-index: 999;
                backdrop-filter: blur(5px);
                text-align: center;
                line-height: 1.4;
            `;
            document.body.appendChild(clockElement);
        }
        
        clockElement.innerHTML = `${dateString}<br>${timeString}`;
    }
    
    updateClock();
    setInterval(updateClock, 1000);
    
    // ==================== PRINT REPORT ====================
    
    const printBtn = document.querySelector('.print-report');
    if (printBtn) {
        printBtn.addEventListener('click', () => {
            window.print();
            showNotification('Preparing report for printing...', 'info');
        });
    }
    
    // ==================== AUTO-HIDE ALERTS ====================
    
    const alerts = document.querySelectorAll('.error, .success, .info');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.style.display = 'none';
                }
            }, 500);
        }, 5000);
    });
    
    // ==================== TOOLTIPS ====================
    
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function(e) {
            const tooltip = document.createElement('div');
            tooltip.className = 'custom-tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            tooltip.style.cssText = `
                position: absolute;
                background: #333;
                color: white;
                padding: 5px 10px;
                border-radius: 5px;
                font-size: 12px;
                z-index: 10000;
                white-space: nowrap;
                pointer-events: none;
                animation: fadeIn 0.2s;
            `;
            
            const rect = this.getBoundingClientRect();
            tooltip.style.top = `${rect.top - 30 + window.scrollY}px`;
            tooltip.style.left = `${rect.left + (rect.width / 2) - 50 + window.scrollX}px`;
            
            document.body.appendChild(tooltip);
            
            this.addEventListener('mouseleave', () => {
                tooltip.remove();
            }, { once: true });
        });
    });
    
    // ==================== FORM RESET CONFIRMATION ====================
    
    const resetButtons = document.querySelectorAll('input[type="reset"]');
    resetButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to reset the form? All entered data will be lost.')) {
                e.preventDefault();
            }
        });
    });
    
    // ==================== PASSWORD STRENGTH METER ====================
    
    const passwordFields = document.querySelectorAll('input[type="password"]');
    passwordFields.forEach(field => {
        if (field.name === 'password' && !field.closest('#edit-profile')) {
            const meter = document.createElement('div');
            meter.className = 'password-strength-meter';
            meter.style.cssText = `
                height: 5px;
                background: #ddd;
                margin-top: 5px;
                border-radius: 3px;
                overflow: hidden;
            `;
            
            const strengthBar = document.createElement('div');
            strengthBar.style.cssText = `
                height: 100%;
                width: 0%;
                transition: width 0.3s;
            `;
            meter.appendChild(strengthBar);
            field.parentNode.insertBefore(meter, field.nextSibling);
            
            const strengthText = document.createElement('div');
            strengthText.style.cssText = `
                font-size: 11px;
                margin-top: 3px;
                text-align: right;
            `;
            meter.parentNode.insertBefore(strengthText, meter.nextSibling);
            
            field.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                let message = '';
                
                if (password.length >= 6) strength += 20;
                if (password.length >= 10) strength += 20;
                if (/[A-Z]/.test(password)) strength += 20;
                if (/[0-9]/.test(password)) strength += 20;
                if (/[^A-Za-z0-9]/.test(password)) strength += 20;
                
                strengthBar.style.width = `${strength}%`;
                
                if (strength < 40) {
                    strengthBar.style.background = '#e74c3c';
                    message = 'Weak password';
                } else if (strength < 70) {
                    strengthBar.style.background = '#f39c12';
                    message = 'Medium password';
                } else {
                    strengthBar.style.background = '#27ae60';
                    message = 'Strong password';
                }
                
                if (password.length > 0) {
                    strengthText.textContent = message;
                } else {
                    strengthText.textContent = '';
                }
            });
        }
    });
    
    // ==================== SMOOTH SCROLLING ====================
    
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });
    
    // ==================== RESPONSIVE MOBILE MENU ====================
    
    function handleMobileMenu() {
        const nav = document.querySelector('nav ul');
        if (window.innerWidth <= 768) {
            if (nav && !document.querySelector('.mobile-menu-toggle')) {
                const menuToggle = document.createElement('button');
                menuToggle.className = 'mobile-menu-toggle';
                menuToggle.innerHTML = '☰';
                menuToggle.setAttribute('aria-label', 'Toggle menu');
                menuToggle.style.cssText = `
                    background: none;
                    border: none;
                    color: white;
                    font-size: 28px;
                    cursor: pointer;
                    display: block;
                    padding: 5px 10px;
                `;
                
                const logo = document.querySelector('.logo');
                if (logo && logo.parentNode) {
                    logo.parentNode.insertBefore(menuToggle, logo.nextSibling);
                }
                
                nav.style.display = 'none';
                nav.style.flexDirection = 'column';
                nav.style.width = '100%';
                nav.style.position = 'absolute';
                nav.style.top = '60px';
                nav.style.left = '0';
                nav.style.background = '#2c3e50';
                nav.style.padding = '10px 0';
                nav.style.zIndex = '999';
                
                menuToggle.addEventListener('click', () => {
                    if (nav.style.display === 'none') {
                        nav.style.display = 'flex';
                        menuToggle.innerHTML = '✕';
                    } else {
                        nav.style.display = 'none';
                        menuToggle.innerHTML = '☰';
                    }
                });
            }
        } else {
            const menuToggle = document.querySelector('.mobile-menu-toggle');
            if (menuToggle) menuToggle.remove();
            if (nav) {
                nav.style.display = 'flex';
                nav.style.position = 'relative';
                nav.style.top = 'auto';
                nav.style.flexDirection = 'row';
            }
        }
    }
    
    handleMobileMenu();
    window.addEventListener('resize', handleMobileMenu);
    
    // ==================== ANALYTICS TRACKING ====================
    
    // Track page views
    function trackPageView() {
        const pageName = window.location.pathname.split('/').pop();
        console.log(`Page viewed: ${pageName}`);
        // You can send this data to your server for analytics
    }
    trackPageView();
    
    // ==================== LOADING SPINNER ====================
    
    function showLoadingSpinner() {
        const spinner = document.createElement('div');
        spinner.id = 'loading-spinner';
        spinner.style.cssText = `
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            z-index: 10001;
        `;
        document.body.appendChild(spinner);
        
        const overlay = document.createElement('div');
        overlay.id = 'spinner-overlay';
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 10000;
        `;
        document.body.appendChild(overlay);
        
        const spinAnimation = document.createElement('style');
        spinAnimation.textContent = `
            @keyframes spin {
                0% { transform: translate(-50%, -50%) rotate(0deg); }
                100% { transform: translate(-50%, -50%) rotate(360deg); }
            }
        `;
        document.head.appendChild(spinAnimation);
    }
    
    function hideLoadingSpinner() {
        const spinner = document.getElementById('loading-spinner');
        const overlay = document.getElementById('spinner-overlay');
        if (spinner) spinner.remove();
        if (overlay) overlay.remove();
    }
    
    // Show spinner on form submit
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', () => {
            showLoadingSpinner();
        });
    });
    
    // Hide spinner after page loads
    window.addEventListener('load', () => {
        hideLoadingSpinner();
    });
    
    // ==================== DATA REFRESH ====================
    
    // Auto-refresh dashboard data every 30 seconds
    if (window.location.pathname.includes('dashboard.php')) {
        setInterval(() => {
            fetch(window.location.href)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newReportsTable = doc.querySelector('.reports-table tbody');
                    const currentReportsTable = document.querySelector('.reports-table tbody');
                    if (newReportsTable && currentReportsTable) {
                        currentReportsTable.innerHTML = newReportsTable.innerHTML;
                        showNotification('Dashboard updated', 'info');
                    }
                })
                .catch(error => console.error('Error refreshing data:', error));
        }, 30000);
    }
    
    console.log('JavaScript loaded successfully! Version 2.0');
});