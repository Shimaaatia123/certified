document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("[data-conversation-form]");
    if (!form) return;

        const T = document.documentElement.lang.startsWith("ar")
        ? { topics: ["فرصة عمل", "سؤال عن المشروع", "ملاحظة"], bad: "راجع البيانات دي", limit: "محاولات كتير، استنى دقيقة.", fail: "الرسالة ما اتبعتتش، حاول تاني.", done: "رسالتك وصلت!", ref: "رقم المتابعة", close: "إغلاق" }
        : { topics: ["Job opportunity", "Project question", "Feedback"], bad: "Please check this field", limit: "Too many attempts, wait a minute.", fail: "Message not sent, please try again.", done: "Message received!", ref: "Reference", close: "Close" };

    const fields = ["name", "email", "subject", "message"].map((n) => form.elements.namedItem(n));
    const [name, email, subject, message] = fields;
    const button = form.querySelector("[data-submit-button]");
    const label = form.querySelector("[data-submit-text]");
    const status = form.querySelector("[data-form-status]");
    const original = label.textContent;
    const add = (tag, className, text = "") => Object.assign(document.createElement(tag), { className, textContent: text });
    const bar = add("div", "ct-progress");
    const chips = add("div", "ct-chips");
    const counter = add("span", "ct-counter");
    form.prepend(bar);
    subject.parentElement.before(chips);
    message.parentElement.append(counter);
    message.maxLength = 5000;

    const isValid = (f) => f === email ? f.value !== "" && f.validity.valid
        : f.value.trim().length >= (f === name ? 3 : f === message ? 10 : 1);
    const showError = (f, text) => {
        f.setAttribute("aria-invalid", String(Boolean(text)));
        document.getElementById(`conversation-${f.name}-error`).textContent = text;
    };
    const refresh = () => {
        bar.style.setProperty("--done", fields.filter(isValid).length / fields.length);
        counter.textContent = `${message.value.length} / 5000`;
        fields.forEach((f) => f.parentElement.classList.toggle("is-valid", isValid(f)));
    };

    T.topics.forEach((topic) => {
        const chip = add("button", "", topic);
        chip.type = "button";
        chip.onclick = () => { subject.value = topic; showError(subject, ""); refresh(); };
        chips.append(chip);
    });

    form.addEventListener("input", (e) => {
        if (fields.includes(e.target)) showError(e.target, "");
        refresh();
    });

        const success = (reference) => {
        form.parentElement.querySelector(".ct-done")?.remove();
        const card = add("div", "ct-done");
        card.setAttribute("role", "status");
        const text = add("p", "", T.done);
        text.append(add("small", "", `${T.ref}: ${reference}`));
        const close = add("button", "", "×");
        close.type = "button";
        close.setAttribute("aria-label", T.close);
        card.append(add("span", "ct-done__icon", "✓"), text, close);
        form.before(card);

        const open = [{ height: "0px", opacity: 0, paddingBlock: "0px", marginBottom: "0px", borderBlockWidth: "0px" },
            { height: `${card.offsetHeight}px`, opacity: 1 }];
        const time = window.matchMedia("(prefers-reduced-motion: reduce)").matches ? 0 : 400;
        card.animate(open, time);
        card.scrollIntoView({ block: "nearest", behavior: time ? "smooth" : "auto" });

        const hide = () => {
            clearTimeout(timer);
            card.animate([...open].reverse(), { duration: time, fill: "forwards" }).onfinish = () => card.remove();
        };
        const timer = setTimeout(hide, 8000);
        close.onclick = hide;
    };

    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        status.textContent = "";
        const bad = fields.filter((f) => !isValid(f));
        bad.forEach((f) => showError(f, T.bad));
        if (bad.length) return bad[0].focus();

        button.disabled = true;
        label.textContent = label.dataset.sending;
        try {
            const res = await fetch(form.action, { method: "POST", headers: { Accept: "application/json" }, body: new FormData(form) });
            const data = await res.json().catch(() => ({}));
            if (res.status === 422) {
                fields.forEach((f) => showError(f, data.errors?.[f.name]?.[0] ?? ""));
            } else if (res.ok && data.reference) {
                form.reset();
                fields.forEach((f) => { f.value = ""; });
                refresh();
                success(data.reference);
            } else {
                status.textContent = res.status === 429 ? T.limit : T.fail;
            }
        } catch {
            status.textContent = T.fail;
        } finally {
            button.disabled = false;
            label.textContent = original;
        }
    });

    refresh();
});
document.querySelector("[data-copy]")?.addEventListener("click", async ({ currentTarget: button }) => {
    const original = button.textContent;
    try {
        await navigator.clipboard.writeText(button.dataset.copy);
        button.textContent = button.dataset.done;
        setTimeout(() => { button.textContent = original; }, 2000);
    } catch {
        button.textContent = button.dataset.copy;
    }
});