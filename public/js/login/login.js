 // Simple animation on input focus
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.style.transform = 'scale(1.03)';
                input.parentElement.style.transition = 'transform 0.3s ease';
            });
            
            input.addEventListener('blur', () => {
                input.parentElement.style.transform = 'scale(1)';
            });
        });
        
        // Form submission
        const form = document.querySelector('#form');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            if(username && password) {
                const btn = document.querySelector('.login-btn');
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Authenticating...';
                btn.style.opacity = '0.9';
                
                // Simulate authentication process
                setTimeout(() => {
                    btn.innerHTML = '<i class="fas fa-check"></i> Login Successful';
                    btn.style.background = 'linear-gradient(135deg, #00b09b, #96c93d)';
                    
                    // Simulate page redirect
                    setTimeout(() => {
                        alert('Login successful! Redirecting to dashboard...');
                        btn.innerHTML = 'Sign In';
                        btn.style.background = 'linear-gradient(135deg, #1a2a6c, #fdbb2d)';
                    }, 1500);
                }, 2000);
            }
        });