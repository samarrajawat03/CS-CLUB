/**
 * admin.js
 * Client-side script for the CS Club Admin Panel.
 * Used for general UX enhancements, dynamic content updates, and future interactivity.
 */

document.addEventListener('DOMContentLoaded', () => {
    console.log('Admin Panel JavaScript connected and ready.');

    // ==================================================
    // 1. GENERAL UX FUNCTIONS
    // ==================================================

    // Example: Function to highlight the row when an action button is clicked (optional visual feedback)
    // You can add more complex functionality here, like dynamically updating data without a full page refresh.

    // Add event listeners for all table delete forms to ensure confirmation.
    // NOTE: This is redundant as PHP uses inline `confirm()`, but useful if switching to a custom modal later.
    document.querySelectorAll('.data-table form').forEach(form => {
        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton && form.action.includes('process.php') && form.querySelector('input[name="action"]').value.startsWith('delete_')) {
            submitButton.addEventListener('click', (e) => {
                // If the PHP uses inline 'return confirm()', this redundant click handler is harmless, 
                // but if we replace the inline confirm, this is where we'd trigger a custom modal.
                // For now, rely on the PHP's inline validation.
                console.log("Delete action attempted.");
            });
        }
    });

    // ==================================================
    // 2. FILE INPUT VISUAL FEEDBACK
    // ==================================================
    
    // Gives visual feedback when a file is selected in the file upload forms.
    document.querySelectorAll('input[type="file"]').forEach(fileInput => {
        fileInput.addEventListener('change', function() {
            const label = this.closest('.form-group').querySelector('label');
            if (label) {
                if (this.files.length > 0) {
                    label.textContent = `File selected: ${this.files[0].name}`;
                    label.style.color = 'var(--admin-color-success)';
                } else {
                    // Reset the label (you might need to store the original label text in a data attribute)
                    label.textContent = label.getAttribute('data-original-text') || 'Upload File'; 
                    label.style.color = 'var(--admin-text-dark)';
                }
            }
        });
        
        // Store original label text
        const originalLabel = fileInput.closest('.form-group')?.querySelector('label');
        if (originalLabel) {
            originalLabel.setAttribute('data-original-text', originalLabel.textContent);
        }
    });
});