 // Tab functionality
        const tabs = document.querySelectorAll('.tab');
        
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                // In a real application, this would load different content
                // based on the selected tab
            });
        });
        
        // Back button functionality
        document.getElementById('back-btn').addEventListener('click', function() {
            alert('Returning to main dashboard...');
            // In a real application, this would navigate back to the dashboard
        });
        
        // Investment action buttons
        const investmentButtons = document.querySelectorAll('.investment-btn');
        
        investmentButtons.forEach(button => {
            button.addEventListener('click', function() {
                const action = this.querySelector('span').textContent;
                alert(`Investment action: ${action}. This feature would open a transaction panel in a real application.`);
            });
        });
        
        // Simulate loading of data
        document.addEventListener('DOMContentLoaded', function() {
            // Animate the investment cards on load
            const investmentCards = document.querySelectorAll('.investment-summary, .investment-details');
            investmentCards.forEach(card => {
                card.style.transform = 'translateY(20px)';
                card.style.opacity = '0';
                
                setTimeout(() => {
                    card.style.transition = 'transform 0.8s ease, opacity 0.8s ease';
                    card.style.transform = 'translateY(0)';
                    card.style.opacity = '1';
                }, 300);
            });
        });