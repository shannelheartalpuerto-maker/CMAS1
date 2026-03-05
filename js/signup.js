document.addEventListener('DOMContentLoaded', function() {
    const signupForm = document.getElementById('signup-form');
    const alertBox = document.getElementById('alert-box');
    const submitBtn = document.getElementById('submit-btn');
    
    const baseRoot = '/' + ((window.location.pathname.split('/')[1] || '').trim()) + '/';
    const apiBase = baseRoot + 'api/';
    const loginPath = baseRoot + 'index.php';

    function showAlert(message, type = 'error') {
        alertBox.textContent = message;
        alertBox.className = `mb-4 p-3 rounded text-sm ${type === 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'}`;
        alertBox.classList.remove('hidden');
        
        // Auto hide after 5 seconds
        setTimeout(() => {
            alertBox.classList.add('hidden');
        }, 5000);
    }

    const firstNameInput = document.getElementById('first_name');
    const lastNameInput = document.getElementById('last_name');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm_password');
    const sectionSelect = document.getElementById('section');
    const majorSelect = document.getElementById('major_course');
    const fnErr = document.getElementById('first_name_error');
    const lnErr = document.getElementById('last_name_error');
    const emErr = document.getElementById('email_error');
    const uidErr = document.getElementById('user_id_error');
    const pwErr = document.getElementById('password_error');
    const cfErr = document.getElementById('confirm_error');
    const pwSymbol = document.getElementById('password_symbol_req');
    const pwLen = document.getElementById('password_len_req');

    function setError(input, errEl, msg) {
        if (!errEl) return;
        errEl.textContent = msg || '';
        errEl.classList.toggle('hidden', !msg);
        if (input) input.setAttribute('aria-invalid', msg ? 'true' : 'false');
    }

    function nameValid(v) {
        return /^[A-Za-z][A-Za-z\s]{1,}$/.test(v);
    }
    function emailValid(v) {
        return /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v);
    }
    function studentIdValid(v) {
        return /^\d{4}-\d{5}$/.test(v);
    }
    function passwordChecks(v) {
        const hasSymbol = /[^A-Za-z0-9]/.test(v);
        const longEnough = v.length >= 6;
        return { hasSymbol, longEnough };
    }
    function validateAll() {
        let ok = true;
        let firstInvalid = null;
        if (!nameValid(firstNameInput.value.trim())) {
            setError(firstNameInput, fnErr, 'Enter a valid first name');
            if (!firstInvalid) firstInvalid = firstNameInput;
            ok = false;
        } else setError(firstNameInput, fnErr, '');
        if (!nameValid(lastNameInput.value.trim())) {
            setError(lastNameInput, lnErr, 'Enter a valid last name');
            if (!firstInvalid) firstInvalid = lastNameInput;
            ok = false;
        } else setError(lastNameInput, lnErr, '');
        if (!emailValid(emailInput.value.trim())) {
            setError(emailInput, emErr, 'Enter a valid email address');
            if (!firstInvalid) firstInvalid = emailInput;
            ok = false;
        } else {
            if (roleSelect.value === 'faculty' && !(/\@clmas\.edu$|\@clmas\.com$|\@gmail\.com$/.test(emailInput.value.trim()))) {
                setError(emailInput, emErr, 'Use institutional or Gmail email');
                if (!firstInvalid) firstInvalid = emailInput;
                ok = false;
            } else setError(emailInput, emErr, '');
        }
        if (roleSelect.value === 'student') {
            if (!studentIdValid(idInput.value.trim())) {
                setError(idInput, uidErr, 'ID must match YYYY-XXXXX');
                if (!firstInvalid) firstInvalid = idInput;
                ok = false;
            } else setError(idInput, uidErr, '');
        } else setError(idInput, uidErr, '');
        const checks = passwordChecks(passwordInput.value);
        if (pwSymbol) pwSymbol.checked = !!checks.hasSymbol;
        if (pwLen) pwLen.checked = !!checks.longEnough;
        if (!checks.longEnough) {
            setError(passwordInput, pwErr, 'Password must be at least 6 characters');
            if (!firstInvalid) firstInvalid = passwordInput;
            ok = false;
        } else setError(passwordInput, pwErr, '');
        if (passwordInput.value !== confirmInput.value) {
            setError(confirmInput, cfErr, 'Passwords do not match');
            if (!firstInvalid) firstInvalid = confirmInput;
            ok = false;
        } else setError(confirmInput, cfErr, '');
        if (!sectionSelect.value) ok = false;
        if (!majorSelect.value) ok = false;
        submitBtn.disabled = !ok;
        if (!ok && firstInvalid) {
            firstInvalid.focus({ preventScroll: false });
        }
        return ok;
    }

    firstNameInput.addEventListener('input', validateAll);
    lastNameInput.addEventListener('input', validateAll);
    emailInput.addEventListener('input', validateAll);
    idInput.addEventListener('input', validateAll);
    passwordInput.addEventListener('input', validateAll);
    confirmInput.addEventListener('input', validateAll);
    sectionSelect.addEventListener('change', validateAll);
    majorSelect.addEventListener('change', validateAll);
    validateAll();

    // Ensure click triggers submit across browsers
    if (submitBtn) {
        submitBtn.addEventListener('click', function(ev) {
            ev.preventDefault();
            if (!submitBtn.disabled) {
                if (typeof signupForm.requestSubmit === 'function') {
                    signupForm.requestSubmit();
                } else {
                    signupForm.submit();
                }
            }
        });
    }

    signupForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Clear previous alerts
        alertBox.classList.add('hidden');
        
        // Get form values
        const role = document.getElementById('role').value;
        const firstName = document.getElementById('first_name').value.trim();
        const lastName = document.getElementById('last_name').value.trim();
        const fullName = `${firstName} ${lastName}`.trim();
        const userId = document.getElementById('user_id').value;
        const section = document.getElementById('section')?.value || '';
        const majorCourse = document.getElementById('major_course')?.value || '';
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;

        const preValid = validateAll();
        if (!preValid) return;
        if (password !== confirmPassword) {
            showAlert('Passwords do not match.');
            return;
        }

        if (password.length < 6) {
            showAlert('Password must be at least 6 characters long.');
            return;
        }

        // Disable button to prevent double submit
        const originalBtnText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Creating Account...';

        try {
            const response = await fetch(apiBase + 'signup.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    role: role,
                    full_name: fullName,
                    user_id: userId,
                    email: email,
                    password: password,
                    section: section,
                    major_course: majorCourse
                })
            });
            let data = null;
            try {
                data = await response.json();
            } catch (parseErr) {
                const text = await response.text();
                showAlert(text || 'Unexpected server response.');
                throw parseErr;
            }

            if (data.success) {
                showAlert('Account created successfully! Redirecting to login...', 'success');
                signupForm.reset();
                setTimeout(() => { window.location.href = loginPath; }, 1200);
            } else {
                showAlert(data.message || 'An error occurred during sign up.');
            }

        } catch (error) {
            console.error('Error:', error);
            showAlert('A network error occurred. Please try again.');
        } finally {
            // Re-enable button
            submitBtn.disabled = false;
            submitBtn.textContent = originalBtnText;
        }
    });

    // Helper for ID format hint
    const roleSelect = document.getElementById('role');
    const idHint = document.getElementById('id_hint');
    const idLabel = document.getElementById('user_id_label');
    const idInput = document.getElementById('user_id');

    roleSelect.addEventListener('change', function() {
        if (this.value === 'student') {
            idLabel.textContent = 'Student ID (YYYY-XXXXX)';
            idInput.placeholder = '2023-12345';
            idHint.textContent = 'Format: YYYY-XXXXX';
            idHint.classList.remove('hidden');
        } else if (this.value === 'faculty') {
            idLabel.textContent = 'Faculty ID';
            idInput.placeholder = 'FAC-001 or 2014';
            idHint.classList.add('hidden');
        } else if (this.value === 'admin') {
            idLabel.textContent = 'Admin ID';
            idInput.placeholder = 'admin_username';
            idHint.classList.add('hidden');
        }
    });

    // Auto-format Student ID
    idInput.addEventListener('input', function(e) {
        if (roleSelect.value === 'student') {
            // Remove any non-digit characters
            let value = e.target.value.replace(/\D/g, '');
            
            // Limit to 9 digits (YYYYXXXXX)
            if (value.length > 9) {
                value = value.slice(0, 9);
            }
            
            // Add hyphen after 4th digit
            if (value.length > 4) {
                value = value.slice(0, 4) + '-' + value.slice(4);
            }
            
            e.target.value = value;
        }
    });

    // Auto-format Section (e.g., BSIT-3A)
    const sectionInput = document.getElementById('section');
    const sectionHint = document.getElementById('section_hint');
    function isValidSection(s) {
        return /^[A-Z]+-\d[A-Z]$/.test(s);
    }
    if (sectionInput && sectionInput.tagName === 'INPUT') {
        sectionInput.addEventListener('input', function(e) {
            let v = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
            const lettersMatch = v.match(/^[A-Z]+/);
            const letters = lettersMatch ? lettersMatch[0] : '';
            const rest = v.slice(letters.length);
            const yearMatch = rest.match(/^\d?/);
            const year = yearMatch ? yearMatch[0] : '';
            const secMatch = rest.slice(year.length).match(/^[A-Z]?/);
            const sec = secMatch ? secMatch[0] : '';
            const formatted = letters + (year || sec ? '-' : '') + year + sec;
            e.target.value = formatted;
            const valid = isValidSection(formatted);
            e.target.classList.add('ring-2');
            e.target.classList.toggle('ring-green-500', valid);
            e.target.classList.toggle('ring-red-500', !valid);
            if (sectionHint) {
                sectionHint.textContent = valid ? 'Format looks good' : 'Format: CODE-#LETTER e.g., BSIT-3A';
                sectionHint.classList.toggle('text-green-600', valid);
                sectionHint.classList.toggle('text-gray-500', !valid);
            }
        });
    } else if (sectionInput && sectionInput.tagName === 'SELECT') {
        sectionInput.addEventListener('change', function(e) {
            const val = e.target.value.toUpperCase();
            e.target.value = val;
        });
    }

    // Password Toggle
    function setupPasswordToggle(toggleId, inputId, eyeIconId, eyeSlashIconId) {
        const toggleBtn = document.getElementById(toggleId);
        const input = document.getElementById(inputId);
        const eyeIcon = document.getElementById(eyeIconId);
        const eyeSlashIcon = document.getElementById(eyeSlashIconId);

        if (toggleBtn && input && eyeIcon && eyeSlashIcon) {
            toggleBtn.addEventListener('click', function() {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                
                if (type === 'text') {
                    eyeIcon.classList.add('hidden');
                    eyeSlashIcon.classList.remove('hidden');
                } else {
                    eyeIcon.classList.remove('hidden');
                    eyeSlashIcon.classList.add('hidden');
                }
            });
        }
    }

    setupPasswordToggle('togglePassword', 'password', 'eyeIcon', 'eyeSlashIcon');
    setupPasswordToggle('toggleConfirmPassword', 'confirm_password', 'eyeIconConfirm', 'eyeSlashIconConfirm');

});
