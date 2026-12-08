// Toggle inquiry form visibility
function toggleInquiryForm() {
    const form = document.getElementById('inquiry-form');
    const icon = document.getElementById('form-toggle-icon');
    form.classList.toggle('hidden');
    icon.textContent = form.classList.contains('hidden') ? '▼' : '▲';
}

// Submit user inquiry - Save to localStorage
function submitInquiry(event) {
    event.preventDefault(); // Prevent form from submitting normally
    
    const name = document.getElementById('user-name').value.trim();
    const email = document.getElementById('user-email').value.trim();
    const phone = document.getElementById('user-phone').value.trim();
    const stream = document.getElementById('user-stream').value.trim();
    const message = document.getElementById('user-message').value.trim();

    // Validation
    if (!name || !email || !phone) {
        showErrorMessage('❌ Please fill in Name, Email, and Phone');
        return;
    }

    if (!isValidEmail(email)) {
        showErrorMessage('❌ Please enter a valid email address');
        return;
    }

    if (!isValidPhone(phone)) {
        showErrorMessage('❌ Please enter a valid 10-digit phone number');
        return;
    }

    // Prepare data
    const userData = {
        name,
        email,
        phone,
        stream: stream || 'Not specified',
        message: message || 'No additional message',
        timestamp: new Date().toLocaleString('en-IN')
    };

    // Save to localStorage
    saveToLocalStorage(userData);
    
    // Show success
    showSuccessMessage('✅ Thank you! We will contact you shortly.');
    
    // Clear and close form
    clearInquiryForm();
    toggleInquiryForm();
    
    // Log for debugging
    console.log('📝 New submission:', userData);
}


// Save to browser's localStorage
function saveToLocalStorage(userData) {
    try {
        let users = JSON.parse(localStorage.getItem('nicUserInquiries') || '[]');
        users.push(userData);
        localStorage.setItem('nicUserInquiries', JSON.stringify(users));
        console.log('✅ Data saved! Total submissions:', users.length);
    } catch (error) {
        console.error('Error saving to localStorage:', error);
    }
}

// Clear form after submission
function clearInquiryForm() {
    document.getElementById('user-name').value = '';
    document.getElementById('user-email').value = '';
    document.getElementById('user-phone').value = '';
    document.getElementById('user-stream').value = '';
    document.getElementById('user-message').value = '';
}

// Validation functions
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^\d{10}$/;
    return phoneRegex.test(phone.replace(/\D/g, ''));
}

// Show success message
function showSuccessMessage(message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'fixed top-4 right-4 bg-emerald-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-up';
    alertDiv.textContent = message;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

// Show error message
function showErrorMessage(message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'fixed top-4 right-4 bg-red-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-up';
    alertDiv.textContent = message;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

// Export user data to CSV (for local viewing)
function exportUsersToCSV() {
    const users = JSON.parse(localStorage.getItem('nicUserInquiries') || '[]');
    
    if (users.length === 0) {
        alert('No user data to export');
        return;
    }

    let csv = 'Timestamp,Name,Email,Phone,Stream,Message\n';
    users.forEach(user => {
        const row = [
            user.timestamp || '',
            `"${user.name}"`,
            user.email,
            user.phone,
            user.stream || '',
            `"${user.message || ''}"`.replace(/"/g, '""')
        ];
        csv += row.join(',') + '\n';
    });

    // Download CSV file
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', `nic_users_${new Date().toISOString().split('T')[0]}.csv`);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Get all users from localStorage
function getAllUsers() {
    return JSON.parse(localStorage.getItem('nicUserInquiries') || '[]');
}

// Initialize - check if there are existing users
window.addEventListener('load', function() {
    const users = getAllUsers();
    console.log(`NIC Portal initialized. Currently tracking ${users.length} user inquiries.`);
});
