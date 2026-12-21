/* =========================================================
   HOME / STATS  ("sn-" prefix)
   ---------------------------------------------------------
   1. Reveal on scroll   (adds .sn-in)
   2. Count-up numbers   (reads data-count, runs once)
   3. Beam switch        (adds .sn-live while visible)
   4. Pointer light      (sets --x / --y on each row)

   Without JavaScript the final numbers are already in the HTML
   and nothing is hidden. Reduced motion skips all animation.
========================================================= */
(() => {
    const section = document.querySelector(".sn");
    if (!section) return;

    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const revealItems = section.querySelectorAll(".sn-reveal");
    const counters = section.querySelectorAll("[data-count]");

    const showAll = () => revealItems.forEach((el) => el.classList.add("sn-in"));

    /* ---------- Count-up ---------- */
    function countUp(el) {
        const target = Number(el.dataset.count);

        if (reduceMotion || !Number.isFinite(target)) {
            el.textContent = String(target);
            return;
        }

        const duration = 1200;
        let startTime = null;

        const tick = (now) => {
            if (startTime === null) startTime = now;
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);

            el.textContent = String(progress < 1 ? Math.round(target * eased) : target);

            if (progress < 1) requestAnimationFrame(tick);
        };

        requestAnimationFrame(tick);
    }

    /* ---------- Reveal + count (one observer) ---------- */
    if (!("IntersectionObserver" in window)) {
        showAll(); // numbers are already final in the HTML
    } else {
        section.classList.add("sn-js");

        if (!reduceMotion) counters.forEach((el) => (el.textContent = "0"));

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    const el = entry.target;
                    el.classList.add("sn-in");

                    if (el.classList.contains("sn-ledger")) counters.forEach(countUp);

                    observer.unobserve(el);
                });
            },
            { threshold: 0.15, rootMargin: "0px 0px -8% 0px" }
        );

        revealItems.forEach((el) => observer.observe(el));
    }

    /* ---------- Beam only runs while the section is visible ---------- */
    if (!reduceMotion && "IntersectionObserver" in window) {
        new IntersectionObserver(
            ([entry]) => section.classList.toggle("sn-live", entry.isIntersecting),
            { threshold: 0.1 }
        ).observe(section);
    }

    /* ---------- Pointer light (mouse only) ---------- */
    const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

    if (finePointer && !reduceMotion) {
        section.querySelectorAll(".sn-row").forEach((row) => {
            row.addEventListener(
                "pointermove",
                (e) => {
                    const rect = row.getBoundingClientRect();
                    row.style.setProperty("--x", `${e.clientX - rect.left}px`);
                    row.style.setProperty("--y", `${e.clientY - rect.top}px`);
                },
                { passive: true }
            );
        });
    }
})();