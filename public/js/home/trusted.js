/*
 * Certified home · "Under the hood"
 * Works with: trusted.blade.php + trusted.css
 * 1) reveals the blocks when they scroll into view (staggered by --i in the CSS)
 * 2) moves the soft light on a card to follow the pointer (mouse devices only)
 * 3) pauses the technology slider while it is off screen
 * Without JavaScript everything is simply visible.
 */
(function () {
    "use strict";

    var root = document.querySelector("[data-tr]");
    if (!root) return;

    var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    /* ---------------------------------------------- reveal */

    var items = Array.prototype.slice.call(root.querySelectorAll("[data-tr-reveal]"));

    if (!reduce && "IntersectionObserver" in window) {
        root.classList.add("is-ready");

        var revealer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add("is-in");
                revealer.unobserve(entry.target);
            });
        }, { threshold: 0.15, rootMargin: "0px 0px -6% 0px" });

        items.forEach(function (el) { revealer.observe(el); });
    }

    /* ---------------------------------------------- card light (mouse only) */

    var fine = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

    if (fine && !reduce) {
        root.querySelectorAll("[data-tr-card]").forEach(function (card) {
            var raf = 0;
            var x = 0;
            var y = 0;

            card.addEventListener("pointermove", function (e) {
                var r = card.getBoundingClientRect();
                x = e.clientX - r.left;
                y = e.clientY - r.top;
                if (!raf) {
                    raf = window.requestAnimationFrame(function () {
                        card.style.setProperty("--mx", x + "px");
                        card.style.setProperty("--my", y + "px");
                        raf = 0;
                    });
                }
            });
        });
    }

    /* ---------------------------------------------- slider: run only when visible */

    var marquee = root.querySelector("[data-tr-marquee]");

    if (marquee && "IntersectionObserver" in window) {
        new IntersectionObserver(function (entries) {
            marquee.classList.toggle("is-paused", !entries[0].isIntersecting);
        }, { threshold: 0 }).observe(marquee);
    }
})();