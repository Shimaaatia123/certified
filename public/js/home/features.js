/* CERTIFIED HOME · FEATURES: scroll reveal + pointer light. Content is visible without JS. */
document.addEventListener("DOMContentLoaded", () => {
    const section = document.querySelector(".ft");
    if (!section) return;

    if ("IntersectionObserver" in window) {
        section.classList.add("is-ready");
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add("is-in");
                io.unobserve(entry.target);
            });
        }, { threshold: 0.15 });
        section.querySelectorAll("[data-ft-reveal]").forEach((el) => io.observe(el));
    }

    // pointer light only where there is a real mouse
    if (!window.matchMedia("(hover: hover) and (pointer: fine)").matches) return;

    section.querySelectorAll(".ft-card").forEach((card) => {
        card.addEventListener("pointermove", (e) => {
            const r = card.getBoundingClientRect();
            card.style.setProperty("--mx", `${e.clientX - r.left}px`);
            card.style.setProperty("--my", `${e.clientY - r.top}px`);
        });
    });
});