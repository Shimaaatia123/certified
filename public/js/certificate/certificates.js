"use strict";

/* Certificates page: hero section only. Journey code lives in journey.js */

/* Random position and timing for stars, sparkles, orbs and particles */
function initStars() {
    document.querySelectorAll(".cert-hero__star").forEach((star) => {
        star.style.left = Math.random() * 100 + "%";
        star.style.top = Math.random() * 100 + "%";
        star.style.animationDuration = 2 + Math.random() * 5 + "s";
        star.style.animationDelay = Math.random() * 5 + "s";
    });

    document.querySelectorAll(".cert-hero__sparkle").forEach((sparkle) => {
        sparkle.style.left = Math.random() * 100 + "%";
        sparkle.style.animationDelay = Math.random() * 4 + "s";
        sparkle.style.animationDuration = 2 + Math.random() * 3 + "s";
    });

    document.querySelectorAll(".cert-hero__orb").forEach((orb) => {
        const size = 10 + Math.random() * 35;

        orb.style.width = size + "px";
        orb.style.height = size + "px";
        orb.style.left = Math.random() * 100 + "%";
        orb.style.top = Math.random() * 100 + "%";
        orb.style.animationDuration = 8 + Math.random() * 10 + "s";
        orb.style.animationDelay = Math.random() * 5 + "s";
    });

    document.querySelectorAll(".cert-hero__particle").forEach((particle) => {
        particle.style.left = Math.random() * 100 + "%";
        particle.style.top = Math.random() * 100 + "%";
        particle.style.animationDuration = 8 + Math.random() * 12 + "s";
        particle.style.animationDelay = Math.random() * 10 + "s";
    });
}

/* Soft light that follows the mouse */
function initMouseGlow() {
    const hero = document.querySelector(".cert-hero");
    const glow = document.querySelector(".cert-hero__mouse-glow");

    if (!hero || !glow) return;

    hero.addEventListener("mousemove", (event) => {
        const rect = hero.getBoundingClientRect();

        glow.style.left = `${event.clientX - rect.left}px`;
        glow.style.top = `${event.clientY - rect.top}px`;
        glow.style.opacity = "1";
        glow.style.transform = "translate(-50%, -50%)";
    });

    hero.addEventListener("mouseleave", () => {
        glow.style.opacity = "0";
    });
}

/* Background moves slightly with the mouse */
function initAuroraParallax() {
    const hero = document.querySelector(".cert-hero");
    const aurora = document.querySelector(".cert-hero__aurora");
    const beam = document.querySelector(".cert-hero__light-beam");

    if (!hero || !aurora || !beam) return;

    hero.addEventListener("mousemove", (event) => {
        const rect = hero.getBoundingClientRect();
        const x = (event.clientX - rect.left) / rect.width - 0.5;
        const y = (event.clientY - rect.top) / rect.height - 0.5;

        aurora.style.transform = `translate(${x * 60}px, ${y * 60}px) scale(1.05)`;
        beam.style.transform = `translateX(calc(-50% + ${x * 40}px)) translateY(${y * 30}px)`;
    });

    hero.addEventListener("mouseleave", () => {
        aurora.style.transform = "";
        beam.style.transform = "";
    });
}

/* Shows .cert-reveal elements when they enter the screen */
function initReveal() {
    const elements = document.querySelectorAll(".cert-reveal");

    if (!elements.length) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                entry.target.classList.add("is-visible");
                observer.unobserve(entry.target);
            });
        },
            { threshold: 0, rootMargin: "0px 0px 300px 0px" }    );

    elements.forEach((element) => observer.observe(element));
}

/* Counts the hero numbers up */
function initCounters() {
    const counters = document.querySelectorAll(".cert-counter");

    if (!counters.length) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                const counter = entry.target;
                const target = parseInt(counter.dataset.target, 10);
                const suffix = counter.dataset.suffix || "";
                const duration = 1800;
                let start = null;

                function update(timestamp) {
                    if (!start) start = timestamp;

                    const progress = Math.min((timestamp - start) / duration, 1);

                    counter.textContent =
                        Math.floor(progress * target).toLocaleString() + suffix;

                    if (progress < 1) requestAnimationFrame(update);
                }

                requestAnimationFrame(update);
                observer.unobserve(counter);
            });
        },
        { threshold: 0.5 }
    );

    counters.forEach((counter) => observer.observe(counter));
}

/* Certificate card tilts with the mouse */
function initHeroParallax() {
    const hero = document.querySelector(".cert-hero");
    const card = document.querySelector(".cert-hero__certificate");

    if (!hero || !card) return;

    let mouseX = 0;
    let mouseY = 0;
    let currentX = 0;
    let currentY = 0;
    let frame = null;

    function update() {
        currentX += (mouseX - currentX) * 0.08;
        currentY += (mouseY - currentY) * 0.08;

        card.style.transform = `
            perspective(1800px)
            rotateY(${currentX * 8}deg)
            rotateX(${-currentY * 8}deg)
            translateZ(10px)
        `;

        /* Stop the loop once the card reaches its target */
        const moving =
            Math.abs(mouseX - currentX) > 0.001 ||
            Math.abs(mouseY - currentY) > 0.001;

        frame = moving ? requestAnimationFrame(update) : null;
    }

    function requestUpdate() {
        if (frame === null) frame = requestAnimationFrame(update);
    }

    hero.addEventListener(
        "pointermove",
        (event) => {
            const rect = hero.getBoundingClientRect();

            mouseX = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
            mouseY = ((event.clientY - rect.top) / rect.height - 0.5) * 2;
            requestUpdate();
        },
        { passive: true }
    );

    hero.addEventListener(
        "pointerleave",
        () => {
            mouseX = 0;
            mouseY = 0;
            requestUpdate();
        },
        { passive: true }
    );
}

document.addEventListener("DOMContentLoaded", () => {
    initStars();
    initMouseGlow();
    initAuroraParallax();
    initReveal();
    initCounters();
    initHeroParallax();
});