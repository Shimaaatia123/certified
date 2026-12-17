"use strict";

/*=====================================================================
  CERTIFICATE VERIFICATION JOURNEY

  What this file does
  1. Reveals the cards once, when they scroll into view.
  2. Marks the section active only while it is on screen, so the CSS
     animations (twinkling stars) pause when nobody can see them.
  3. Moves a soft glow behind the cursor (mouse users only).
  4. "Play the journey": lights the six steps one after another.

  Everything here is optional polish. With JavaScript off, the section
  is still complete and readable.
=====================================================================*/

(() => {
    const root = document.querySelector("[data-journey]");

    if (!root) return;

    const cards = Array.from(root.querySelectorAll("[data-journey-step]"));
    const motionQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
    const pointerQuery = window.matchMedia("(hover: hover) and (pointer: fine)");

    /* ------------------------------------------------------------
       1. Reveal cards once
       ------------------------------------------------------------ */

    function initReveal() {
        if (!("IntersectionObserver" in window)) {
            cards.forEach((card) => card.classList.add("is-in"));
            return;
        }

        root.classList.add("is-ready");

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    entry.target.classList.add("is-in");
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.15 },
        );

        cards.forEach((card) => observer.observe(card));
    }

    /* ------------------------------------------------------------
       2. Run animations only while the section is visible
       ------------------------------------------------------------ */

    function initActivity() {
        if (!("IntersectionObserver" in window)) {
            root.classList.add("is-active");
            return;
        }

        new IntersectionObserver(
            ([entry]) => {
                root.classList.toggle("is-active", entry.isIntersecting);
            },
            { rootMargin: "150px 0px" },
        ).observe(root);
    }

    /* ------------------------------------------------------------
       3. Cursor glow (fine pointers only, never on touch)
       ------------------------------------------------------------ */

    function initGlow() {
        const glow = root.querySelector("[data-journey-glow]");

        if (!glow || !pointerQuery.matches || motionQuery.matches) return;

        let frame = null;
        let x = 0;
        let y = 0;

        const paint = () => {
            glow.style.transform = `translate3d(${x}px, ${y}px, 0)`;
            frame = null;
        };

        root.addEventListener(
            "pointermove",
            (event) => {
                const rect = root.getBoundingClientRect();

                x = event.clientX - rect.left;
                y = event.clientY - rect.top;

                root.classList.add("has-pointer");

                if (frame === null) {
                    frame = requestAnimationFrame(paint);
                }
            },
            { passive: true },
        );

        root.addEventListener(
            "pointerleave",
            () => root.classList.remove("has-pointer"),
            { passive: true },
        );
    }

    /* ------------------------------------------------------------
       4. Play the journey
       ------------------------------------------------------------ */

    function initWalkthrough() {
        const button = root.querySelector("[data-journey-play]");
        const label = root.querySelector("[data-journey-play-label]");
        const icon = root.querySelector("[data-journey-play-icon]");
        const status = root.querySelector("[data-journey-status]");

        if (!button || !label || !cards.length) return;

        const STEP_MS = 1000;
        let running = false;
        let timers = [];

        const light = (card) => {
            card.classList.add("is-lit");

            if (status) status.textContent = card.dataset.announce || "";
        };

        const finish = () => {
            running = false;
            button.removeAttribute("aria-disabled");
            label.textContent = label.dataset.replay;
            icon.classList.replace("fa-play", "fa-rotate-right");
        };

        button.addEventListener("click", () => {
            if (running) return;

            timers.forEach(clearTimeout);
            timers = [];
            cards.forEach((card) => card.classList.remove("is-lit"));

            /* Reduced motion: show the finished journey at once. */
            if (motionQuery.matches) {
                cards.forEach(light);
                finish();
                return;
            }

            running = true;
            button.setAttribute("aria-disabled", "true");

            cards.forEach((card, index) => {
                timers.push(
                    setTimeout(() => {
                        light(card);

                        if (index === cards.length - 1) finish();
                    }, index * STEP_MS),
                );
            });
        });

        /* The button only makes sense when JavaScript is running. */
        button.hidden = false;
    }

    initReveal();
    initActivity();
    initGlow();
    initWalkthrough();
})();