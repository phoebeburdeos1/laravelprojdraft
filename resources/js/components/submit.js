// AJAX-based authentication for API routes
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    
    // Login form with AJAX
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                alert('Please fill in all fields');
                return false;
            }
            
            if (!isValidEmail(email)) {
                alert('Please enter a valid email address');
                return false;
            }
            
            // AJAX login to API
            fetch('/api/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Store user data in localStorage
                    localStorage.setItem('user', JSON.stringify(data.user));
                    // Reload page to show logged in state
                    window.location.reload();
                } else {
                    alert(data.message || 'Login failed');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Login failed');
            });
        });
    }
    
    // Register form with AJAX
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const firstname = document.getElementById('firstname').value;
            const lastname = document.getElementById('lastname').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if (!firstname || !lastname || !email || !password) {
                alert('Please fill in all fields');
                return false;
            }
            
            if (!isValidEmail(email)) {
                alert('Please enter a valid email address');
                return false;
            }
            
            if (password.length < 6) {
                alert('Password must be at least 6 characters long');
                return false;
            }
            
            // AJAX register to API
            fetch('/api/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    firstname: firstname,
                    lastname: lastname,
                    email: email,
                    password: password
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Registration successful! Please login.');
                    // Clear form and switch to login
                    registerForm.reset();
                    document.getElementById('loginTab').click();
                } else {
                    alert(data.message || 'Registration failed');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Registration failed');
            });
        });
    }
    
    // Email validation function
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    // Check if user is logged in on page load
    const user = JSON.parse(localStorage.getItem('user') || 'null');
    if (user) {
        // Hide login/register forms and show welcome message
        const authForms = document.querySelector('.auth-forms');
        const welcomeSection = document.querySelector('.welcome-section');
        
        if (authForms) authForms.style.display = 'none';
        if (welcomeSection) {
            welcomeSection.style.display = 'block';
            welcomeSection.innerHTML = `
                <h3>Welcome, ${user.name}!</h3>
                <a href="#" onclick="logout()">Logout</a>
                <hr>
                <h4>All Users</h4>
                <div id="usersList">Loading users...</div>
            `;
        }
        
        // Load users list
        loadUsers();
    }
    
    // Logout function
    window.logout = function() {
        localStorage.removeItem('user');
        window.location.reload();
    };
    
    // Load users function
    function loadUsers() {
        fetch('/api/users')
        .then(response => response.json())
        .then(users => {
            const usersList = document.getElementById('usersList');
            if (usersList && users.length > 0) {
                usersList.innerHTML = users.map(user => `
                    <div style="border: 1px solid #ccc; padding: 10px; margin: 5px;">
                        <strong>${user.firstname} ${user.lastname}</strong> - ${user.email}
                        <button onclick="deleteUser(${user.id})" style="margin-left: 10px; color: red;">Delete</button>
                    </div>
                `).join('');
            }
        })
        .catch(error => {
            console.error('Error loading users:', error);
        });
    }
    
    // Delete user function
    window.deleteUser = function(id) {
        if (confirm('Are you sure you want to delete this user?')) {
            fetch(`/api/delete-user/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadUsers(); // Reload users list
                } else {
                    alert('Failed to delete user');
                }
            });
        }
    };
});