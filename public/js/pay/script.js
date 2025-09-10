 // Set default date to today
        document.getElementById('paymentDate').valueAsDate = new Date();
        
        // Display restriction message on button hover
        document.querySelector('.pay-btn').addEventListener('mouseover', function() {
            this.setAttribute('title', 'Bill payment temporarily disabled due to account restrictions');
        });
        
        // Simulate form submission
        document.getElementById('billPayForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Bill payment functionality is currently unavailable due to account restrictions. Please visit your nearest branch for assistance.');
        });