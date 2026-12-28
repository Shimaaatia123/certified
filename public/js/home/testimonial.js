/* CERTIFIED HOME · FOUND AND FIXED slider. Without JS the fixes are shown as a normal list. */
document.addEventListener("DOMContentLoaded", () => {
    const section = document.querySelector(".ff");
    if (!section) return;

    const slider = section.querySelector(".ff-slider");
    const track = section.querySelector(".ff-track");
    const slides = [...section.querySelectorAll(".ff-slide")];
    const dots = [...section.querySelectorAll(".ff-dot")];
    const bar = section.querySelector(".ff-bar");
    const counter = section.querySelector("[data-ff-count]");
    const prevBtn = section.querySelector("[data-ff-prev]");
    const nextBtn = section.querySelector("[data-ff-next]");
    const toggle = section.querySelector("[data-ff-toggle]");
    const total = slides.length;
    if (total < 2) return;

    const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const rtl = document.documentElement.dir === "rtl";
    const pad = (n) => String(n).padStart(2, "0");

    // reasons the autoplay is paused
    const state = { user: reduce, hover: false, focus: false, hidden: document.hidden, offscreen: "IntersectionObserver" in window };
    let index = 0;

    section.classList.add("is-ready");

    // fit: the track height follows the active slide, so a short slide leaves no empty space below its link
    const fit = () => {
        if (!section.classList.contains("is-fit")) return;
        track.style.setProperty("--ff-h", `${slides[index].offsetHeight}px`);
    };
    if ("ResizeObserver" in window) {
        section.classList.add("is-fit");
        const ro = new ResizeObserver(fit);
        slides.forEach((s) => ro.observe(s));
    }

    function sync() {
        const paused = state.user || state.hover || state.focus || state.hidden || state.offscreen;
        section.classList.toggle("is-paused", paused);
        track.setAttribute("aria-live", state.user ? "polite" : "off");
        if (toggle) toggle.setAttribute("aria-pressed", String(state.user));
    }

    function restartBar() {
        if (!bar || reduce) return;
        bar.classList.remove("is-running");
        void bar.offsetWidth; // force reflow so the animation restarts
        bar.classList.add("is-running");
    }

    function go(i) {
        index = (i + total) % total;
        slides.forEach((s, n) => s.classList.toggle("is-active", n === index));
        dots.forEach((d, n) => (n === index ? d.setAttribute("aria-current", "true") : d.removeAttribute("aria-current")));
        if (counter) counter.textContent = `${pad(index + 1)} / ${pad(total)}`;
        fit();
        restartBar();
    }

    // the end of the progress animation = the end of the slide time
    if (bar) bar.addEventListener("animationend", (e) => { if (e.animationName === "ff-fill") go(index + 1); });

    if (prevBtn) prevBtn.addEventListener("click", () => go(index - 1));
    if (nextBtn) nextBtn.addEventListener("click", () => go(index + 1));
    dots.forEach((dot, n) => dot.addEventListener("click", () => go(n)));
    if (toggle) toggle.addEventListener("click", () => { state.user = !state.user; sync(); });

    // pause while the mouse is over the slider or the keyboard focus is inside it
    // pause only over the card and the controls, not the empty space around them
   slider.querySelectorAll(".ff-track, .ff-controls").forEach((area) => {
    area.addEventListener("pointerenter", (e) => { if (e.pointerType === "mouse") { state.hover = true; sync(); } });
    area.addEventListener("pointerleave", () => { state.hover = false; sync(); });
   });
    slider.addEventListener("focusin", (e) => { if (e.target.matches(":focus-visible")) { state.focus = true; sync(); } });
    slider.addEventListener("focusout", (e) => { if (!slider.contains(e.relatedTarget)) { state.focus = false; sync(); } });

    // arrow keys (reversed in RTL)
    slider.addEventListener("keydown", (e) => {
        if (e.key !== "ArrowRight" && e.key !== "ArrowLeft") return;
        e.preventDefault();
        const step = (e.key === "ArrowRight" ? 1 : -1) * (rtl ? -1 : 1);
        go(index + step);
    });

    // swipe on touch screens
    let startX = null;
    track.addEventListener("pointerdown", (e) => { startX = e.clientX; });
    track.addEventListener("pointercancel", () => { startX = null; });
    track.addEventListener("pointerup", (e) => {
        if (startX === null) return;
        const dx = e.clientX - startX;
        startX = null;
        if (Math.abs(dx) < 50) return;
        go(index + (dx < 0 ? 1 : -1) * (rtl ? -1 : 1));
    });

    // pause when the tab is hidden or the section is out of view
    document.addEventListener("visibilitychange", () => { state.hidden = document.hidden; sync(); });
    if ("IntersectionObserver" in window) {
        new IntersectionObserver((entries) => {
            state.offscreen = !entries[0].isIntersecting;
            sync();
        }, { threshold: 0.25 }).observe(section);
    }

    sync();
    go(0);
});