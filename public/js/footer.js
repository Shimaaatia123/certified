/* Footer: copy-email button (progressive enhancement; the footer works without JS). */
(() => {
    const button = document.querySelector("[data-copy-email]");
    if (!button || !navigator.clipboard) return;

    const status = document.querySelector("[data-copy-status]");
    let timer;

    button.hidden = false;

    button.addEventListener("click", async () => {
        try {
            await navigator.clipboard.writeText(button.dataset.copyEmail);
        } catch {
            return;
        }

        button.classList.add("is-copied");
        if (status) status.textContent = button.dataset.copied;

        clearTimeout(timer);
        timer = setTimeout(() => {
            button.classList.remove("is-copied");
            if (status) status.textContent = "";
        }, 2200);
    });
})();
