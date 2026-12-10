/**
 * Flash message
 * Auto-hides the success message after 5 seconds,
 * or immediately when the user clicks it.
 */
document.addEventListener('DOMContentLoaded', () => {
    const flash = document.querySelector('.certified-contact-success');

    if (!flash) return;

    let isHiding = false;

    const hide = () => {
        if (isHiding) return;
        isHiding = true;

        const fade = flash.animate(
            [{ opacity: 1 }, { opacity: 0 }],
            { duration: 400, easing: 'ease', fill: 'forwards' }
        );

        fade.onfinish = () => flash.remove();
    };

    const timer = setTimeout(hide, 5000);

    flash.style.cursor = 'pointer';

    flash.addEventListener('click', () => {
        clearTimeout(timer);
        hide();
    });
});