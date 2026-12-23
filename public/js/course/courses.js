"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const section = document.querySelector(".cs");
    if (!section) return;

    const find = (selector) => section.querySelector(selector);
    const items = [...section.querySelectorAll(".cs-item")];
    const buttons = [...section.querySelectorAll(".cs-filter")];

    // Widen a card that would sit alone on the last row
    function layout() {
        const visible = items.filter((item) => item.style.display !== "none");
        const cols = Number(getComputedStyle(section).getPropertyValue("--cols")) || 1;
        items.forEach((item) => item.classList.remove("is-wide", "is-half"));
        const rest = visible.length % cols;
        if (rest === 1) visible.at(-1).classList.add("is-wide");
        if (rest === 2) visible.slice(-2).forEach((item) => item.classList.add("is-half"));
        find("#csShown").textContent = visible.length;
        find("#csEmpty").hidden = visible.length > 0;
        find("#csReset").hidden = visible.length === items.length;
    }

    function show(ids) {
        items.forEach((item) => {
            const id = item.querySelector(".cs-card").dataset.courseId;
            item.style.display = !ids || ids.includes(id) ? "" : "none";
        });
        layout();
    }

    function setActive(filter) {
        buttons.forEach((b) => b.classList.toggle("active", b.dataset.filter === filter));
    }

    buttons.forEach((button) => {
        button.addEventListener("click", async () => {
            const filter = button.dataset.filter;
            setActive(filter);
            if (filter === "all") return show(null);
            try {
                const response = await fetch(`/api/courses/all?filter=${encodeURIComponent(filter)}`);
                if (!response.ok) throw new Error(`Filter failed: ${response.status}`);
                const result = await response.json();
                // Ignore a slow reply if another filter was clicked meanwhile
                if (!button.classList.contains("active")) return;
                show((result["data🌍"] || []).map((course) => String(course["Identity💎"])));
            } catch (error) {
                console.error(error);
            }
        });
    });

    find("#csReset").addEventListener("click", () => {
        const search = document.querySelector("#courseSearchInput");
        if (search) search.value = "";
        setActive("all");
        show(null);
    });

    // Course details dialog
    const dialog = find("#csDialog");
    section.querySelectorAll(".cs-open").forEach((button) => {
        button.addEventListener("click", () => {
            const data = button.closest(".cs-card").dataset;
            find("#csdTitle").textContent = data.title;
            find("#csdDesc").textContent = data.desc;
            find("#csdDuration").textContent = data.duration;
            find("#csdPrice").textContent = data.price;
            const image = find("#csdImage");
            image.hidden = !data.image;
            image.src = data.image || "data:,";
            image.alt = data.title;
            const admin = find("#csdAdmin");
            admin.hidden = !data.admin;
            if (data.admin) admin.href = data.admin;
            dialog.showModal();
        });
    });
    find(".cs-close").addEventListener("click", () => dialog.close());
    dialog.addEventListener("click", (event) => {
        if (event.target === dialog) dialog.close();
    });

    // The hero search hides cards by itself, so re-run the layout when it does
    const observer = new MutationObserver(layout);
    items.forEach((item) => observer.observe(item, { attributes: true, attributeFilter: ["style"] }));
    window.addEventListener("resize", layout);
    layout();
});