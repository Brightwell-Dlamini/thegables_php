// Theme toggle functionality
const themeToggle = document.createElement('div');
themeToggle.className = 'theme-toggle';
themeToggle.innerHTML = `
    <button id="theme-toggle" class="theme-toggle-button">
        <svg class="theme-toggle-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="5"></circle>
            <line x1="12" y1="1" x2="12" y2="3"></line>
            <line x1="12" y1="21" x2="12" y2="23"></line>
            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
            <line x1="1" y1="12" x2="3" y2="12"></line>
            <line x1="21" y1="12" x2="23" y2="12"></line>
            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
        </svg>
    </button>
`;

document.body.appendChild(themeToggle);

const themeToggleBtn = document.getElementById('theme-toggle');
const themeToggleIcon = document.querySelector('.theme-toggle-icon');

// Check for saved theme preference
const savedTheme = localStorage.getItem('theme');
if (savedTheme) {
    document.documentElement.setAttribute('data-theme', savedTheme);
} else {
    // Set default to light mode
    document.documentElement.setAttribute('data-theme', 'light');
    localStorage.setItem('theme', 'light');
}

// Update theme toggle icon based on current theme
function updateThemeIcon() {
    if (document.documentElement.getAttribute('data-theme') === 'dark') {
        themeToggleIcon.setAttribute('data-theme', 'dark');
    } else {
        themeToggleIcon.setAttribute('data-theme', 'light');
    }
}

// Toggle theme
function toggleTheme() {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    updateThemeIcon();
}

// Add click event listener
themeToggleBtn.addEventListener('click', toggleTheme);

// Update theme icon on page load
updateThemeIcon();

// Add ARIA labels
themeToggleBtn.setAttribute('aria-label', 'Toggle theme');
themeToggleBtn.setAttribute('aria-pressed', savedTheme === 'dark');
