(function () {
    const root = document.querySelector(".cs2");
    if (!root) return;
    const calm = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    // reveal cards on scroll (content stays visible without JS)
    if (!calm && "IntersectionObserver" in window) {
        const items = root.querySelectorAll(".cs2-card, .cs2-h, .cs2-live");
        const seen = new IntersectionObserver((entries) => entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("is-in");
            seen.unobserve(entry.target);
        }), { threshold: 0.08 });
        root.classList.add("cs2-js");
        items.forEach((item) => { item.classList.add("cs2-reveal"); seen.observe(item); });
    }

    // live API request
    const box = root.querySelector(".cs2-live");
    const form = box.querySelector("form");
    const input = form.querySelector("input");
    const request = box.querySelector(".cs2-req");
    const output = box.querySelector(".cs2-res");

    async function send(code) {
        const url = box.dataset.url + (code ? "?certificate_id=" + encodeURIComponent(code) : "");
        request.textContent = "GET " + url;
        output.textContent = output.dataset.wait;
        try {
            const response = await fetch(url, { headers: { Accept: "application/json" } });
            const body = await response.json();
            output.textContent = response.status + "\n" + JSON.stringify(body, null, 2);
        } catch (error) {
            output.textContent = output.dataset.fail;
        }
    }

    form.addEventListener("submit", (event) => { event.preventDefault(); send(input.value.trim()); });
    box.querySelectorAll("[data-code]").forEach((button) => button.addEventListener("click", () => {
        input.value = button.dataset.code;
        send(button.dataset.code);
    }));
})();
