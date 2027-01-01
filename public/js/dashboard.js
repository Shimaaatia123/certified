// Dashboard presentation: overview tiles, one table at a time, search, pages, messages, delete dialog.
(function () {
    const root = document.querySelector(".dash");
    if (!root) return;
    const ar = document.documentElement.lang.startsWith("ar") || location.pathname.startsWith("/ar");
    const t = ar
        ? { all: "نظرة عامة", search: "بحث…", prev: "السابق", next: "التالي", empty: "مفيش نتايج مطابقة", sure: "تأكيد المسح؟", warn: "لا يمكن التراجع عن المسح.", no: "إلغاء", yes: "مسح" }
        : { all: "Overview", search: "Search…", prev: "Previous", next: "Next", empty: "No matching records", sure: "Delete this record?", warn: "This cannot be undone.", no: "Cancel", yes: "Delete" };
    const el = (tag, props = {}, ...kids) => { const node = Object.assign(document.createElement(tag), props); node.append(...kids); return node; };

    const sections = [...root.querySelectorAll(".row > .col-md-12")];
    const row = sections[0].parentElement;
    const icon2 = (name) => el("i", { className: "bi " + name });
    const pick = el("button", { type: "button", className: "dash-pick" });
    const menu = el("div", { className: "dash-menu", hidden: true });
    const home = el("button", { type: "button", className: "dash-back" }, icon2("bi-arrow-left"), ar ? "رجوع للوحة التحكم" : "Back to dashboard");
    const picker = el("div", { className: "dash-picker dash-glow" }, pick, menu);
    const items = new Map();
    const addItem = (index, name, count, icon) => {
        const item = el("button", { type: "button" }, el("i", { className: icon }), el("span", { textContent: name }));
        if (count !== "") item.append(el("b", { textContent: count }));
        item.addEventListener("click", () => { toggle(false); show(index, true); });
        items.set(index, item);
        menu.append(item);
    };
    const toggle = (open) => { menu.hidden = !open; pick.setAttribute("aria-expanded", String(open)); };
    pick.addEventListener("click", () => toggle(menu.hidden));
    document.addEventListener("click", (e) => { if (!picker.contains(e.target)) toggle(false); });
    document.addEventListener("keydown", (e) => { if (e.key === "Escape" && !menu.hidden) { toggle(false); pick.focus(); } });
    addItem(-1, t.all, "", "bi bi-grid-fill");

    const about = ar
        ? ["حسابات المستخدمين وبياناتهم","الكورسات المعروضة وتفاصيلها","المدربين المسجلين","مين مسجل في أنهي كورس","دروس كل كورس","الشهادات الصادرة وحالتها","امتحانات الكورسات","أسئلة الامتحانات","اختيارات الإجابة لكل سؤال","درجات الطلبة","تصنيفات الكورسات","تقييمات الكورسات","الرسائل الجاية من فورم التواصل"]
        : ["Accounts and their details","Courses on offer and their details","Registered instructors","Who is enrolled in which course","Lessons inside each course","Issued certificates and their status","Course exams","Questions used in exams","Answer choices for each question","Student scores","Groups that courses belong to","Ratings left on courses","Messages sent from the contact form"];
    const head = root.querySelector(".dash-head");
    const title = head.querySelector("h1");
    title.replaceChildren(icon2("bi-sliders2"), el("span", { className: "dash-title", textContent: title.textContent.trim() }));
    const user = head.querySelector("p").textContent.trim();
    const today = new Date().toLocaleDateString(ar ? "ar-EG" : "en-GB", { weekday: "long", day: "numeric", month: "long" });
    const initial = el("em");
    initial.dataset.i = user.charAt(0);
    const userBadge = el("span", { className: "dash-user" }, initial, user);
    head.querySelector("p").replaceWith(
        el("p", { className: "dash-about", textContent: ar ? "من هنا بتديري الكورسات والشهادات والمستخدمين ورسائل التواصل في Certified." : "Manage Certified’s courses, certificates, users and contact messages from one place." }),
        el("div", { className: "dash-meta" }, userBadge, el("span", {}, icon2("bi-calendar3"), today)));
    // clock from the visitor's own device and time zone
    const clock = el("b", { className: "dash-clock" });
    const zone = (Intl.DateTimeFormat().resolvedOptions().timeZone || "").split("/").pop().replace(/_/g, " ");
    const tick = () => { clock.textContent = new Date().toLocaleTimeString(ar ? "ar-EG" : "en-US", { hour: "numeric", minute: "2-digit", second: "2-digit" }); };
    tick();
    setInterval(tick, 1000);
    head.querySelector(".dash-meta").append(el("span", {}, icon2("bi-clock-fill"), clock, el("small", { textContent: zone })));

    const stars = el("div", { className: "dash-stars", ariaHidden: "true" });
    for (let i = 0; i < 26; i++) {
        const star = el("i", { textContent: i % 3 ? "✦" : "★" });
        star.style.cssText = `left:${(i * 37) % 94}%;top:${(i * 53) % 86}%;font-size:${7 + (i % 5) * 3}px;animation-delay:-${(i % 9) * 0.35}s`;
        stars.append(star);
    }
    head.prepend(stars);

    // column header -> [chip style, icon]
    const columns = [
        [/price|السعر/i, "price", "bi-cash-coin"],
        [/duration|المدة/i, "time", "bi-hourglass-split"],
        [/badge|الشارة/i, "badge-chip", "bi-award-fill"],
        [/code|الكود|كود/i, "code", "bi-upc-scan"],
        [/date|التاريخ/i, "date", "bi-calendar-event"],
        [/user|المستخدم|الطالب/i, "user", "bi-person-circle"],
        [/course|الكورس|الدورة/i, "ref", "bi-book-half"],
        [/exam|الامتحان|الاختبار/i, "ref", "bi-journal-text"],
        [/question|السؤال/i, "ref long", "bi-patch-question-fill"],
        [/answer|الإجابة|subject|الموضوع/i, "ref long", "bi-chat-left-text-fill"],
        [/phone|الهاتف|الموبايل/i, "time", "bi-telephone-fill"],
        [/rating|التقييم/i, "badge-chip", "bi-star-fill"],
        [/score|mark|total|order|درجة|الدرجة|المجموع|الترتيب/i, "time", "bi-bar-chart-fill"],
        [/type|النوع/i, "ref", "bi-tags-fill"],
    ];
    const states = [
        [/^(active|valid|passed|published|correct|read|نشط|صالحة|ناجح|صحيحة|مقروءة)$/i, "ok", "bi-check-circle-fill"],
        [/^(inactive|revoked|failed|wrong|incorrect|غير نشط|ملغية|راسب|خاطئة)$/i, "bad", "bi-x-circle-fill"],
        [/^(pending|draft|new|unread|قيد الانتظار|مسودة|جديد|جديدة)$/i, "wait", "bi-clock-history"],
    ];
    const chip = (td, kind, icon, text) => td.replaceChildren(el("span", { className: "dash-chip " + kind }, icon2(icon), el("bdi", { textContent: text })));

    function decorate(td, i) {
        const text = td.textContent.trim();
        if (i === 0 && /^\d+$/.test(text)) return td.replaceChildren(el("span", { className: "dash-chip id", textContent: text }));
        if (td.querySelector("a,button,form,img,input,select,video") || !text || text === "-") return;
        if (/^\S+@\S+\.\S+$/.test(text)) return td.replaceChildren(el("a", { className: "dash-chip mail", href: "mailto:" + text }, icon2("bi-envelope-fill"), text));
        const head_ = td.dataset.label || "";
        if (/status|correct|الحالة|صحيحة/i.test(head_)) {
            const state = states.find(([re]) => re.test(text));
            return chip(td, state ? state[1] : "ref", state ? state[2] : "bi-info-circle-fill", text);
        }
        const column = columns.find(([re]) => re.test(head_));
        if (column) return chip(td, column[1], column[2], text);
    }

    const tiles = el("div", { className: "dash-tiles" });
    row.parentElement.before(el("nav", { className: "dash-nav" }, home, picker), tiles);

    // if a table is wider than its card, show one card per record instead of scrolling
    function fit() {
        sections.forEach((section) => {
            const box = section.querySelector(".dash-scroll");
            if (section.hidden || !box) return;
            box.classList.remove("dash-stack");
            if (window.innerWidth < 768 || box.scrollWidth > box.clientWidth + 1) box.classList.add("dash-stack");
        });
    }
    window.addEventListener("resize", fit);

    function show(index, push) {
        sections.forEach((section, i) => { section.hidden = i !== index; });
        tiles.hidden = index >= 0;
        fit();
        home.hidden = index < 0;
        pick.replaceChildren(...[...items.get(index).children].map((n) => n.cloneNode(true)), icon2("bi-chevron-down"));
        items.forEach((item, i) => item.setAttribute("aria-current", String(i === index)));
        history[push ? "pushState" : "replaceState"](null, "", index < 0 ? location.pathname : "#t" + index);
    }

    sections.forEach((section, index) => {
        const heading = section.querySelector(".card-header h5");
        const count = heading.querySelector(".badge").textContent.trim();
        const name = [...heading.childNodes].filter((n) => n.nodeType === 3).map((n) => n.textContent).join("").trim();
        const icon = heading.querySelector("i").className.replace(/\bme-\d\b/, "");
        addItem(index, name, count, icon);
        const tile = el("button", { type: "button", className: "dash-tile" }, el("i", { className: icon }), el("b", { textContent: count }), el("span", { textContent: name }), el("small", { textContent: about[index] || "" }));
        tile.addEventListener("click", () => { show(index, true); window.scrollTo({ top: 0 }); });
        tiles.append(tile);

        const table = section.querySelector("table");
        const labels = [...table.querySelectorAll("thead th")].map((th) => th.textContent.trim());
        const rows = [...table.querySelectorAll("tbody tr")];
        rows.forEach((tr) => [...tr.cells].forEach((td, i) => { td.dataset.label = labels[i] || ""; }));

        rows.forEach((tr) => [...tr.cells].forEach((td) => {
            const text = td.textContent.trim();
            if (!text || td.children.length || !/name|title|اسم|عنوان/i.test(td.dataset.label)) return;
            const initial = el("em");
            initial.dataset.i = text[0];
            td.replaceChildren(el("span", { className: "dash-name" }, initial, text));
        }));

        rows.forEach((tr) => [...tr.cells].forEach(decorate));
        const actions = [["success", ar ? "عرض" : "View"], ["primary", ar ? "تعديل" : "Edit"], ["danger", ar ? "مسح" : "Delete"]];
        actions.forEach(([kind, label]) => table.querySelectorAll("td .btn-" + kind).forEach((b) => { b.title = label; b.setAttribute("aria-label", label); }));
        const titleText = [...heading.childNodes].find((n) => n.nodeType === 3 && n.textContent.trim());
        titleText.replaceWith(el("span", { className: "dash-title-grad", textContent: name }));

        const colors = ["#2563eb", "#0e7490", "#be185d", "#7c3aed", "#0284c7", "#059669", "#c2410c", "#9333ea", "#0d9488", "#4f46e5", "#db2777", "#b45309", "#1d4ed8"];
        section.style.setProperty("--accent", colors[index % colors.length]);
        const art = (cls) => el("i", { className: icon + " " + cls, ariaHidden: "true" });
        tile.style.setProperty("--accent", colors[index % colors.length]);
        tile.append(art("dash-ghost"), el("em", { className: "dash-open", textContent: (ar ? "فتح الجدول " : "Open table ") + (ar ? "←" : "→") }));
        const body = section.querySelector(".card-body");
        body.append(art("dash-mark"), el("p", { className: "dash-foot", textContent: ar ? `✦ ${rows.length} سجل ✦` : `✦ ${rows.length} records ✦` }));
        section.querySelector(".card-header").append(el("i", { className: icon + " dash-art", ariaHidden: "true" }));

        // give every cell a role so the card layout can place it
        rows.forEach((tr) => [...tr.cells].forEach((td, i) => {
            const text = td.textContent.trim();
            const role = td.querySelector(".btn") ? "actions"
                : i === 0 ? "id"
                : /status|الحالة/i.test(td.dataset.label) ? "status"
                : td.querySelector("img") ? "media"
                : td.querySelector(".dash-name, .mail, .long") || text.length > 28 ? "main"
                : "stat";
            td.classList.add("dc-" + role);
        }));

        const input = el("input", { type: "search", className: "dash-glow", placeholder: t.search, ariaLabel: t.search + " " + name });
        const empty = el("p", { className: "dash-empty", textContent: t.empty, hidden: true });
        const prev = el("button", { type: "button", textContent: t.prev });
        const next = el("button", { type: "button", textContent: t.next });
        const info = el("span");
        const pager = el("div", { className: "dash-pager" }, prev, info, next);
        const scroll = el("div", { className: "dash-scroll" });
        table.before(el("div", { className: "dash-tools" }, input), scroll);
        scroll.append(table);
        scroll.after(empty, pager);

        let page = 0;
        const draw = () => {
            const q = input.value.trim().toLowerCase();
            const hits = rows.filter((tr) => tr.textContent.toLowerCase().includes(q));
            const pages = Math.max(1, Math.ceil(hits.length / 8));
            page = Math.min(page, pages - 1);
            rows.forEach((tr) => { tr.hidden = true; });
            hits.slice(page * 8, page * 8 + 8).forEach((tr) => { tr.hidden = false; });
            empty.hidden = hits.length > 0;
            pager.hidden = pages < 2;
            info.textContent = `${page + 1} / ${pages}`;
            prev.disabled = page === 0;
            next.disabled = page === pages - 1;
        };
        input.addEventListener("input", () => { page = 0; draw(); });
        prev.addEventListener("click", () => { page--; draw(); });
        next.addEventListener("click", () => { page++; draw(); });
        draw();
    });

    home.addEventListener("click", () => { show(-1, true); window.scrollTo({ top: 0 }); });
    window.addEventListener("popstate", () => {
        const match = /^#t(\d+)$/.exec(location.hash);
        show(match && Number(match[1]) < sections.length ? Number(match[1]) : -1);
    });

    // open the table that has a message, else the one in the address
    const alert = root.querySelector(".alert-success");
    const fromHash = /^#t(\d+)$/.exec(location.hash);
    let start = alert ? sections.findIndex((s) => s.contains(alert)) : fromHash ? Number(fromHash[1]) : -1;
    if (location.hash === "#courses-section") start = sections.findIndex((s) => s.id === "courses-section");
    show(start < sections.length ? start : -1);

    if (alert) {
        const text = alert.textContent.trim();
        const type = /delet|remov|حذف|مسح/i.test(text) ? ["delete", "bi-trash-fill"] : /updat|تحديث|تعديل/i.test(text) ? ["update", "bi-pencil-square"] : ["create", "bi-check-lg"];
        const close = el("button", { type: "button", textContent: "×", ariaLabel: "Close" });
        const toast = el("div", { className: "dash-toast " + type[0], role: "status" }, el("i", { className: "bi " + type[1] }), el("p", { textContent: text }), close);
        close.addEventListener("click", () => toast.remove());
        alert.replaceWith(toast);
        toast.scrollIntoView({ block: "center" });
    }

    // one confirm dialog for every delete form; the real form is submitted unchanged
    const dialog = el("dialog", { className: "dash-confirm" });
    dialog.innerHTML = `<form method="dialog"><i class="bi bi-exclamation-triangle-fill"></i><h5></h5><p></p><div><button value="no">${t.no}</button><button value="yes">${t.yes}</button></div></form>`;
    dialog.querySelector("h5").textContent = t.sure;
    document.body.append(dialog);
    let pending = null;
    root.querySelectorAll("form").forEach((form) => {
        if (!form.querySelector('input[name="_method"][value="DELETE"]')) return;
        form.removeAttribute("onsubmit");
        form.onsubmit = null;
        form.addEventListener("submit", (event) => {
            event.preventDefault();
            event.stopImmediatePropagation();
            pending = form;
            const cells = form.closest("tr").cells;
            dialog.querySelector("p").textContent = (cells[2] || cells[1]).textContent.trim() + " — " + t.warn;
            dialog.returnValue = "";
            dialog.showModal();
        }, true);
    });
    dialog.addEventListener("close", () => { if (dialog.returnValue === "yes" && pending) HTMLFormElement.prototype.submit.call(pending); });
})();
