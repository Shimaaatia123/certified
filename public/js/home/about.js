/* CERTIFIED HOME · ABOUT: scroll reveal only. Content is visible without JS. */
document.addEventListener("DOMContentLoaded", () => {
    const section = document.querySelector(".ab");
    if (!section) return;

    const items = section.querySelectorAll("[data-ab-reveal]");
    if (!("IntersectionObserver" in window)) return; // no observer: everything stays visible

    section.classList.add("is-ready");

    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("is-in");
            io.unobserve(entry.target);
        });
    }, { threshold: 0.15 });

    items.forEach((el) => io.observe(el));
});