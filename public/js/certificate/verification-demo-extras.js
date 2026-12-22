(() => {
    "use strict";
    const root = document.querySelector("[data-cvd-root]");
    const box = root?.querySelector("[data-cvd-extras]");
    if (!box) return;

    const $ = (s) => root.querySelector(s);
    const form = $("[data-cvd-form]");
    const input = $("[data-cvd-input]");
    const share = $("[data-cvd-share]");
    const dev = $("[data-cvd-dev]");
    const title = $("[data-cvd-result-heading]");
    const kicker = title.previousElementSibling;
    const icon = $(".cvd__verified-icon i");
    const original = { title: title.textContent, kicker: kicker.textContent, share: share.textContent };
    let started = 0;
    let link = "";

    const run = (id) => {
        input.value = id;
        form.requestSubmit();
    };

    form.addEventListener("submit", () => {
        started = performance.now();
        share.hidden = true;
        dev.open = false;
    });

    root.addEventListener("cvd:response", ({ detail }) => {
        const ms = Math.round(performance.now() - started);
        dev.hidden = false;
        dev.open = matchMedia("(min-width: 992px)").matches;
        dev.querySelector("pre").textContent =
            `GET ${detail.path}\n${detail.status} · ${ms} ms\n\n${JSON.stringify(detail.body, null, 2)}`;

        const certificate = detail.body?.certificate;
        if (!certificate) return;

        const revoked = String(certificate.status).toUpperCase() !== "VALID";
        root.classList.toggle("is-revoked", revoked);
        title.textContent = revoked ? box.dataset.revokedTitle : original.title;
        kicker.textContent = revoked ? box.dataset.revokedKicker : original.kicker;
        icon.className = revoked ? "fa-solid fa-ban" : "fa-solid fa-check";

        const url = new URL(location.pathname, location.origin);
        url.searchParams.set("certificate_id", input.value);
        url.hash = "verification-demo";
        link = url.href;
        share.textContent = original.share;
        share.hidden = false;
        dev.open = matchMedia("(min-width: 992px)").matches;

if (!revoked && !matchMedia("(prefers-reduced-motion: reduce)").matches) {
    const colors = ["#fbbf24", "#22d3ee", "#8b5cf6", "#f472b6", "#34d399"];
    for (let i = 0; i < 90; i++) {
        const piece = document.createElement("span");
        piece.style.cssText = `position:fixed;top:-12px;left:${Math.random() * 100}vw;width:8px;height:14px;background:${colors[i % 5]};z-index:99999;pointer-events:none`;
        document.body.appendChild(piece);
        piece.animate(
            [{ transform: "none" }, { transform: `translate(${Math.random() * 120 - 60}px, 105vh) rotate(${Math.random() * 720}deg)` }],
            { duration: 2200 + Math.random() * 1400, delay: Math.random() * 500, easing: "ease-in", fill: "backwards" }
        ).onfinish = () => piece.remove();
    }
}
    });

    $("[data-cvd-sample]")?.addEventListener("click", (e) => run(e.currentTarget.dataset.cvdSample));

    share.addEventListener("click", async () => {
        try {
            await navigator.clipboard.writeText(link);
            share.textContent = box.dataset.copied;
        } catch {
            share.textContent = link;
        }
    });

      

    window.addEventListener("load", () => {
        const id = new URLSearchParams(location.search).get("certificate_id");
        if (id) run(id);
    });
})();