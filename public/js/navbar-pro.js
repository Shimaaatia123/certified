/*
 * Certified navbar behaviour
 * Works with: components/ui/navbar.blade.php + public/css/navbar-pro.css
 * Hooks used (data attributes only, no ids):
 *   data-nb, data-nb-progress, data-nb-nav, data-nb-indicator,
 *   data-nb-user-btn, data-nb-user-menu,
 *   data-nb-burger, data-nb-overlay, data-nb-drawer, data-nb-close
 */
(function () {
    "use strict";

    var header = document.querySelector("[data-nb]");
    if (!header) return;

    var $ = function (sel, root) { return (root || document).querySelector(sel); };

    var progress  = $("[data-nb-progress]", header);
    var nav       = $("[data-nb-nav]", header);
    var indicator = $("[data-nb-indicator]", header);
    var userBtn   = $("[data-nb-user-btn]", header);
    var userMenu  = $("[data-nb-user-menu]", header);
    var burger    = $("[data-nb-burger]", header);
    var overlay   = $("[data-nb-overlay]");
    var drawer    = $("[data-nb-drawer]");
    var closeBtn  = $("[data-nb-close]");

    /* ---------------------------------------------- scroll state + progress */

    var ticking = false;

    function onScroll() {
        var y = window.scrollY || window.pageYOffset;
        header.classList.toggle("is-scrolled", y > 40);

        if (progress) {
            var max = document.documentElement.scrollHeight - window.innerHeight;
            var ratio = max > 0 ? Math.min(y / max, 1) : 0;
            progress.style.transform = "scaleX(" + ratio + ")";
        }
        ticking = false;
    }

    window.addEventListener("scroll", function () {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(onScroll);
        }
    }, { passive: true });
    onScroll();

    /* ---------------------------------------------- sliding indicator */

    function placeIndicator(link, instant) {
        if (!indicator || !link || !link.offsetWidth) {
            if (indicator) indicator.classList.remove("is-on");
            return;
        }

        if (instant) indicator.classList.add("no-anim");

        indicator.style.setProperty("--x", link.offsetLeft + "px");
        indicator.style.setProperty("--w", link.offsetWidth + "px");
        indicator.style.setProperty("--ia", link.style.getPropertyValue("--a"));
        indicator.style.setProperty("--ib", link.style.getPropertyValue("--b"));
        indicator.classList.add("is-on");

        if (instant) {
            void indicator.offsetWidth; // flush so the jump is not animated
            indicator.classList.remove("no-anim");
        }
    }

    if (nav && indicator) {
        var links = Array.prototype.slice.call(nav.querySelectorAll(".nb-link"));
        var active = nav.querySelector(".nb-link.is-active");

        var reset = function (instant) { placeIndicator(active, instant); };

        links.forEach(function (link) {
            link.addEventListener("mouseenter", function () { placeIndicator(link, false); });
            link.addEventListener("focus", function () { placeIndicator(link, false); });
        });
        nav.addEventListener("mouseleave", function () { reset(false); });
        nav.addEventListener("focusout", function (e) {
            if (!nav.contains(e.relatedTarget)) reset(false);
        });

        reset(true);
        window.addEventListener("resize", function () { reset(true); });
        window.addEventListener("load", function () { reset(true); });
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(function () { reset(true); });
        }
    }

    /* ---------------------------------------------- user dropdown */

    function setUserMenu(open) {
        if (!userBtn || !userMenu) return;
        userMenu.classList.toggle("is-open", open);
        userBtn.setAttribute("aria-expanded", open ? "true" : "false");
    }

    if (userBtn && userMenu) {
        userBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            setUserMenu(!userMenu.classList.contains("is-open"));
        });
        userMenu.addEventListener("click", function (e) { e.stopPropagation(); });
        document.addEventListener("click", function () { setUserMenu(false); });
    }

    /* ---------------------------------------------- mobile drawer */

    var lastFocus = null;

    // while the drawer is open, the page behind it can't be reached by Tab or a screen reader
    function lockPage(locked) {
        document.querySelectorAll(".nb, .app-main, footer, .demo-note").forEach(function (el) { el.inert = locked; });
    }

    function setDrawer(open) {
        if (!drawer || !burger) return;

        if (open) {
            lastFocus = document.activeElement;
            lockPage(true);
            drawer.removeAttribute("inert");
        } else {
            lockPage(false);
            // move focus out first, otherwise the browser warns about hidden focus
            if (drawer.contains(document.activeElement)) {
                (lastFocus && lastFocus.focus ? lastFocus : burger).focus();
            }
            drawer.setAttribute("inert", "");
        }

        drawer.classList.toggle("is-open", open);
        if (overlay) overlay.classList.toggle("is-open", open);
        drawer.setAttribute("aria-hidden", open ? "false" : "true");
        burger.setAttribute("aria-expanded", open ? "true" : "false");
        document.documentElement.style.overflow = open ? "hidden" : "";

        if (open && closeBtn) closeBtn.focus();
    }

    if (burger && drawer) {
        burger.addEventListener("click", function () {
            setDrawer(!drawer.classList.contains("is-open"));
        });
        if (closeBtn) closeBtn.addEventListener("click", function () { setDrawer(false); });
        if (overlay) overlay.addEventListener("click", function () { setDrawer(false); });

        // close after choosing a link
        drawer.addEventListener("click", function (e) {
            if (e.target.closest("a")) setDrawer(false);
        });

        // leaving tablet size: close the drawer
        var mq = window.matchMedia("(min-width: 992px)");
        var onChange = function (e) { if (e.matches) setDrawer(false); };
        if (mq.addEventListener) mq.addEventListener("change", onChange);
        else if (mq.addListener) mq.addListener(onChange);
    }

    /* ---------------------------------------------- Escape key */

    document.addEventListener("keydown", function (e) {
        if (e.key !== "Escape") return;

        if (userMenu && userMenu.classList.contains("is-open")) {
            setUserMenu(false);
            if (userBtn) userBtn.focus();
        }
        if (drawer && drawer.classList.contains("is-open")) setDrawer(false);
    });
})();