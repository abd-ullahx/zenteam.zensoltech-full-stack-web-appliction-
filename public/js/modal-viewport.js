/**
 * Modal Viewport Adjustment for Mobile Devices
 * Ensures modals work properly on mobile browsers
 */

document.addEventListener('DOMContentLoaded', function() {
    // Fix viewport height issues on mobile
    function setViewportHeight() {
        const vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', `${vh}px`);
    }

    // Set initial viewport height
    setViewportHeight();

    // Update on resize and orientation change
    window.addEventListener('resize', setViewportHeight);
    window.addEventListener('orientationchange', setViewportHeight);

    // Fix modal backdrop issues on mobile
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.addEventListener('show.bs.modal', function() {
            // Prevent body scroll on mobile
            document.body.style.position = 'fixed';
            document.body.style.top = `-${window.scrollY}px`;
            document.body.style.width = '100%';
        });

        modal.addEventListener('hidden.bs.modal', function() {
            // Restore body scroll
            const scrollY = document.body.style.top;
            document.body.style.position = '';
            document.body.style.top = '';
            document.body.style.width = '';
            window.scrollTo(0, parseInt(scrollY || '0') * -1);
        });
    });

    // Fix iOS input focus issues in modals
    const inputs = document.querySelectorAll('.modal input, .modal textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            // Scroll modal into view when input is focused
            setTimeout(() => {
                input.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 300);
        });
    });
});
