/**
 * main.js
 * Handles client-side interactivity:
 * 1. Dark Mode Toggle with persistence via localStorage.
 * 2. Mobile Menu Toggle (Hamburger Icon).
 * 3. Simple Client-Side Form Validation for Contact and Join Forms.
 */

document.addEventListener('DOMContentLoaded', () => {
    // ===============================================
    // 1. DARK MODE TOGGLE LOGIC
    // ===============================================

    const body = document.body;
    const darkModeToggle = document.getElementById('dark-mode-toggle');
    
    // Function to set the theme based on preference
    const setPreferredTheme = (theme) => {
        if (theme === 'dark') {
            body.classList.add('dark-theme');
            if (darkModeToggle) {
                // Change icon to sun (indicating click switches to light)
                darkModeToggle.querySelector('i').className = 'fas fa-sun';
            }
        } else {
            body.classList.remove('dark-theme');
            if (darkModeToggle) {
                // Change icon to moon (indicating click switches to dark)
                darkModeToggle.querySelector('i').className = 'fas fa-moon';
            }
        }
        // Save the current state to local storage
        localStorage.setItem('theme', theme);
    };

    // Load theme preference on initial load
    const savedTheme = localStorage.getItem('theme');
    
    if (savedTheme) {
        // If a theme is saved, use it
        setPreferredTheme(savedTheme);
    } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        // If no theme is saved, check system preference
        setPreferredTheme('dark');
    } else {
        // Default to light
        setPreferredTheme('light');
    }


    // Add event listener for the toggle button
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', () => {
            // Determine the new theme
            const currentTheme = body.classList.contains('dark-theme') ? 'dark' : 'light';
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            setPreferredTheme(newTheme);
        });
    }

    // ===============================================
    // 2. MOBILE MENU TOGGLE LOGIC
    // ===============================================

    const menuToggle = document.getElementById('menu-toggle');
    const mainHeader = document.querySelector('.main-header');
    
    if (menuToggle && mainHeader) {
        menuToggle.addEventListener('click', () => {
            // Toggle the 'menu-open' class on the header
            mainHeader.classList.toggle('menu-open');

            // Change the icon from bars to times (X) and vice versa
            const icon = menuToggle.querySelector('i');
            if (mainHeader.classList.contains('menu-open')) {
                icon.className = 'fas fa-times'; // X icon
                menuToggle.setAttribute('aria-expanded', 'true');
            } else {
                icon.className = 'fas fa-bars'; // Hamburger icon
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });
        
        // Close the menu when a link is clicked (useful for single-page jumps or navigation)
        const navLinks = mainHeader.querySelectorAll('.main-nav a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                // Only close if the menu is open (on mobile)
                if (mainHeader.classList.contains('menu-open')) {
                    mainHeader.classList.remove('menu-open');
                    menuToggle.querySelector('i').className = 'fas fa-bars';
                    menuToggle.setAttribute('aria-expanded', 'false');
                }
            });
        });
    }

    // ===============================================
    // 3. FORM VALIDATION LOGIC
    // ===============================================

    /**
     * Helper function to display form messages (will be replaced by PHP in Phase 2)
     */
    const displayMessage = (containerId, message, isError = false) => {
        const container = document.getElementById(containerId);
        if (!container) return;

        container.textContent = message;
        container.style.display = 'block';
        container.style.backgroundColor = isError ? '#f8d7da' : '#d4edda';
        container.style.color = isError ? '#721c24' : '#155724';
        container.style.borderColor = isError ? '#f5c6cb' : '#c3e6cb';

        // Dark mode adjustments
        if (body.classList.contains('dark-theme')) {
            container.style.backgroundColor = isError ? '#58151c' : '#1e3820';
            container.style.color = isError ? '#f5c6cb' : '#c3e6cb';
        }

        // Clear after 5 seconds
        setTimeout(() => {
            container.style.display = 'none';
            container.textContent = '';
        }, 5000);
    };
    
    /**
     * Validates required fields and email format for a given form.
     */
    const handleFormSubmission = (event, messageContainerId) => {
        const form = event.target;
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        // Clear previous validation styles
        requiredFields.forEach(field => {
            field.classList.remove('is-invalid');
        });

        // 1. Check required fields
        for (const field of requiredFields) {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            }
        }
        
        if (!isValid) {
            event.preventDefault(); // Stop native submission
            displayMessage(messageContainerId, 'Please fill out all required fields marked with *.', true);
            return;
        }

        // 2. Check email format (if available)
        const emailField = form.querySelector('input[type="email"]');
        if (emailField && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value)) {
            emailField.classList.add('is-invalid');
            event.preventDefault();
            displayMessage(messageContainerId, 'Please enter a valid email address.', true);
            return;
        }

        // 3. Check privacy checkbox for join form
        if (form.id === 'joinForm') {
            const privacyCheckbox = form.querySelector('#privacy');
            if (privacyCheckbox && !privacyCheckbox.checked) {
                event.preventDefault();
                displayMessage(messageContainerId, 'You must agree to the club rules and privacy policy.', true);
                return;
            }
        }
        
        // If client-side validation passes, the form is allowed to submit to admin/process.php
        
        // Simulate success message for Phase 1 testing
        if (form.getAttribute('action') === 'admin/process.php') {
            event.preventDefault();
            displayMessage(messageContainerId, 'Success! Your request has been temporarily saved. (Server validation pending in Phase 2)', false);
            form.reset();
        }
    };


    // Attach validation to Contact Form
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (event) => handleFormSubmission(event, 'form-message'));
    }

    // Attach validation to Join Form
    const joinForm = document.getElementById('joinForm');
    if (joinForm) {
        joinForm.addEventListener('submit', (event) => handleFormSubmission(event, 'registration-message'));
    }

    // Add CSS for invalid fields (since it's not defined in style.css yet)
    // NOTE: This style is temporary for client-side feedback
    const style = document.createElement('style');
    style.textContent = `
        .is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
        }
        .is-invalid:focus {
             box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
        }
    `;
    document.head.appendChild(style);

});