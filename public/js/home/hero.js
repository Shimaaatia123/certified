/*
 * Certified home hero behaviour
 * Works with: home-hero.blade.php + home-hero.css
 * 1) the verification card types a sample ID, "presses" Verify and shows the result, in a loop
 * 2) a light 3D tilt on mouse devices
 * Without JavaScript (or with reduced motion) the card simply shows the finished result.
 */
(function () {
    "use strict";

    var root = document.querySelector("[data-hh]");
    if (!root) return;

    var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var demo = root.querySelector("[data-hh-demo]");
    var typeEl = root.querySelector("[data-hh-type]");
    var card = root.querySelector("[data-hh-card]");
    var visual = root.querySelector("[data-hh-visual]");

    /* ---------------------------------------------- typing loop */

    if (demo && typeEl && !reduce) {
        var text = typeEl.getAttribute("data-text") || typeEl.textContent;
        var timers = [];
        var running = false;
        var inView = false;

        var later = function (fn, ms) { timers.push(window.setTimeout(fn, ms)); };

        var clearAll = function () {
            timers.forEach(window.clearTimeout);
            timers = [];
        };

        var showFinal = function () {
            clearAll();
            running = false;
            typeEl.textContent = text;
            demo.classList.remove("is-pressing");
            demo.classList.add("is-live", "is-done");
        };

        var cycle = function () {
            if (!running) return;

            var i = 0;
            typeEl.textContent = "";
            demo.classList.add("is-live");
            demo.classList.remove("is-done", "is-pressing");

            var step = function () {
                if (!running) return;
                if (i <= text.length) {
                    typeEl.textContent = text.slice(0, i);
                    i += 1;
                    later(step, 70);
                    return;
                }
                later(function () {
                    demo.classList.add("is-pressing");
                    later(function () {
                        demo.classList.remove("is-pressing");
                        demo.classList.add("is-done");
                        later(cycle, 5200);
                    }, 380);
                }, 350);
            };

            later(step, 500);
        };

        var sync = function () {
            var shouldRun = inView && !document.hidden;
            if (shouldRun && !running) {
                running = true;
                cycle();
            } else if (!shouldRun && running) {
                showFinal();
            }
        };

        if ("IntersectionObserver" in window) {
            new IntersectionObserver(function (entries) {
                inView = entries[0].isIntersecting;
                sync();
            }, { threshold: 0.25 }).observe(demo);
        } else {
            inView = true;
            sync();
        }
        document.addEventListener("visibilitychange", sync);
    }

    /* ---------------------------------------------- tilt (mouse only) */

    var fine = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

    if (card && visual && fine && !reduce) {
        var raf = 0;
        var rx = 0;
        var ry = 0;

        var paint = function () {
            card.style.setProperty("--rx", rx.toFixed(2) + "deg");
            card.style.setProperty("--ry", ry.toFixed(2) + "deg");
            raf = 0;
        };

        var queue = function () {
            if (!raf) raf = window.requestAnimationFrame(paint);
        };

        visual.addEventListener("pointermove", function (e) {
            var r = visual.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5;
            var y = (e.clientY - r.top) / r.height - 0.5;
            ry = x * 8;
            rx = y * -8;
            queue();
        });

        visual.addEventListener("pointerleave", function () {
            rx = 0;
            ry = 0;
            queue();
        });
    }
})();