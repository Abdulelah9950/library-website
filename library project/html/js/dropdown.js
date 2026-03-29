// Universal dropdown and session check functionality
$(document).ready(function() {
    // Check for logged-in user from server session. Use no-store to avoid cached responses.
    fetch('check_session.php', { cache: 'no-store' })
        .then(response => response.json())
        .then(data => {
            // DEBUG: inspect session response in console
            console.debug('check_session response:', data);
            const welcomeMessage = document.getElementById('welcome-message');
            const loginLink = document.getElementById('login-link');
            const logoutLink = document.getElementById('logout-link');

            if (data.logged_in) {
                // If user is logged in - show username with dropdown
                welcomeMessage.textContent = `Hello ${data.username}`;
                welcomeMessage.style.display = 'inline-block';
                welcomeMessage.style.position = 'relative';
                
                // Create dropdown menu if it doesn't exist
                // Remove existing dropdown if present (rebuild with latest data)
                const existing = welcomeMessage.querySelector('.dropdown-menu');
                if (existing) existing.remove();

                const dropdownMenu = document.createElement('div');
                dropdownMenu.className = 'dropdown-menu';

                // Normalize possible is_admin representations
                const isAdmin = !!(data.is_admin === true || data.is_admin === '1' || data.is_admin === 1 || data.is_admin === 'true');

                // Build menu items - include Admin Page link when user is admin
                let menuHtml = `<a href="account-info.php">Account Info</a>`;
                if (isAdmin) {
                    menuHtml += `<a href="admin.php">Admin Page</a>`;
                }
                menuHtml += `<a href="javascript:void(0);" onclick="logout()">Logout</a>`;

                dropdownMenu.innerHTML = menuHtml;
                welcomeMessage.appendChild(dropdownMenu);
                
                loginLink.style.display = 'none'; // Hide login link
                logoutLink.style.display = 'none'; // Hide logout link
                
                // Add click handler for dropdown toggle
                welcomeMessage.onclick = function(e) {
                    e.stopPropagation();
                    welcomeMessage.classList.toggle('show-dropdown');
                };
            } else {
                welcomeMessage.innerText = ''; // Clear the welcome message
                welcomeMessage.style.display = 'none';
                loginLink.style.display = 'inline'; // Show login link
                logoutLink.style.display = 'none'; // Hide logout link
            }
        })
        .catch(error => console.error('Error checking session:', error));

    // Close dropdown when clicking outside
    $(document).click(function() {
        const welcomeMessage = document.getElementById('welcome-message');
        welcomeMessage.classList.remove('show-dropdown');
    });
});

// Logout function
function logout() {
    window.location.href = 'logout.php'; // Redirect to logout.php
}
