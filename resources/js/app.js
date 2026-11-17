/**
 * AduWarga Client Scripts
 */

// Image preview helper for file inputs
document.addEventListener('DOMContentLoaded', () => {
    const fileInputs = document.querySelectorAll('input[type="file"][data-preview]');
    fileInputs.forEach((input) => {
        const previewTargetId = input.getAttribute('data-preview');
        const previewContainer = document.getElementById(previewTargetId);
        const placeholderContainer = document.getElementById(previewTargetId + '-placeholder');

        if (!previewContainer) return;

        input.addEventListener('change', () => {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewContainer.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                    if (placeholderContainer) {
                        placeholderContainer.classList.add('hidden');
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    });

    // Auto-dismissible alerts
    const alerts = document.querySelectorAll('[data-auto-dismiss]');
    alerts.forEach((alert) => {
        const timeout = parseInt(alert.getAttribute('data-auto-dismiss') || '5000', 10);
        setTimeout(() => {
            alert.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 400);
        }, timeout);
    });
});
