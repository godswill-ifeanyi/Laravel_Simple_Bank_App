 // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('passwordStrengthBar');
        
        passwordInput.addEventListener('input', function() {
            const password = passwordInput.value;
            let strength = 0;
            
            if (password.length >= 8) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;
            if (/[^A-Za-z0-9]/.test(password)) strength += 25;
            
            strengthBar.style.width = strength + '%';
            
            if (strength < 50) {
                strengthBar.style.background = '#e74c3c';
            } else if (strength < 75) {
                strengthBar.style.background = '#f39c12';
            } else {
                strengthBar.style.background = '#2ecc71';
            }
        });
        
        // Form validation and submission
        const form = document.getElementById('registrationForm');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                return;
            }
            
            const btn = document.querySelector('.register-btn');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
            btn.style.opacity = '0.9';
            
            // Simulate registration process
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-check"></i> Account Created!';
                btn.style.background = 'linear-gradient(135deg, #00b09b, #96c93d)';
                
                // Simulate page redirect
                setTimeout(() => {
                    alert('Registration successful! Redirecting to login...');
                    btn.innerHTML = 'Create Account';
                    btn.style.background = 'linear-gradient(135deg, #1a2a6c, #fdbb2d)';
                    form.reset();
                    strengthBar.style.width = '0%';
                }, 1500);
            }, 2000);
        });
        
        // Simple animation on input focus
        const inputs = document.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.style.transform = 'scale(1.03)';
                input.parentElement.style.transition = 'transform 0.3s ease';
            });
            
            input.addEventListener('blur', () => {
                input.parentElement.style.transform = 'scale(1)';
            });
        });