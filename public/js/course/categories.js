"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const section = document.querySelector(".cg");
    if (!section) return;

    const items = [...section.querySelectorAll(".cg-item")];
    const reset = section.querySelector(".cg-reset");
    const dialog = section.querySelector(".cg-dialog");
    const courseCard = (id) => document.querySelector(`.cs-card[data-course-id="${id}"]`);

    // Show each linked course's duration and price on its category card
    section.querySelectorAll("[data-chips]").forEach((box) => {
        const data = courseCard(box.dataset.chips)?.dataset;
        if (!data) return;
        [["fa-clock", data.duration], ["fa-tag", data.price]].forEach(([icon, text]) => {
            const chip = document.createElement("span");
            const image = document.createElement("i");
            image.className = `fa-solid ${icon}`;
            chip.append(image, ` ${text}`);
            box.append(chip);
        });
    });

    // Fill the last row: one card goes full width, two cards share it
    function layout() {
        const visible = items.filter((item) => item.style.display !== "none");
        const cols = Number(getComputedStyle(section).getPropertyValue("--cols")) || 1;
        items.forEach((item) => item.classList.remove("is-wide", "is-half"));
        const rest = visible.length % cols;
        if (rest === 1) visible.at(-1).classList.add("is-wide");
        if (rest === 2) visible.slice(-2).forEach((item) => item.classList.add("is-half"));
        reset.hidden = visible.length === items.length;
    }

    // Open the question form, already filled with the category name
    function ask(button) {
        const name = button.dataset.ask;
        const message = dialog.querySelector("textarea");
        dialog.querySelector("h3").textContent = name;
        dialog.querySelector("[data-ask-desc]").textContent = button.dataset.desc;
        dialog.querySelector('[name="subject"]').value = `Course request: ${name}`;
        message.value = message.dataset.prefill.replace(":name", name);
        dialog.showModal();
    }

    section.addEventListener("click", (event) => {
        const open = event.target.closest("[data-open-course]");
        if (open) courseCard(open.dataset.openCourse)?.querySelector(".cs-open").click();

        const question = event.target.closest("[data-ask]");
        if (question) ask(question);

        if (event.target === dialog || event.target.closest(".cg-close")) dialog.close();
    });

    reset.addEventListener("click", () => {
        const search = document.querySelector("#courseSearchInput");
        if (search) search.value = "";
        items.forEach((item) => item.style.removeProperty("display"));
    });

    // The hero search hides cards by itself, so re-run the layout when it does
    const observer = new MutationObserver(layout);
    items.forEach((item) => observer.observe(item, { attributes: true, attributeFilter: ["style"] }));
    window.addEventListener("resize", layout);
    layout();
});

// Send the question without leaving the page
document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector(".cg-form");
    if (!form) return;

    const status = form.querySelector(".cg-status");
    const button = form.querySelector('[type="submit"]');

    function show(text, sent = false) {
        status.textContent = text;
        status.hidden = false;
        form.classList.toggle("is-sent", sent);
    }

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        status.hidden = true;
        button.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: "POST",
                headers: { Accept: "application/json" },
                body: new FormData(form),
            });
            const data = await response.json().catch(() => ({}));

            if (response.ok && data.reference) show(`${status.dataset.sent} ${data.reference}`, true);
            else if (response.status === 422) show(Object.values(data.errors ?? {})[0]?.[0] ?? status.dataset.failed);
            else if (response.status === 429) show(status.dataset.wait);
            else show(status.dataset.failed);
        } catch {
            show(status.dataset.failed);
        } finally {
            button.disabled = false;
        }
    });

    // A closed dialog starts clean next time
    form.closest("dialog").addEventListener("close", () => {
        form.reset();
        form.classList.remove("is-sent");
        status.hidden = true;
    });
});
