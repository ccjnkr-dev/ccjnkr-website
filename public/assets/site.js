const header = document.querySelector(".nav-inner");

if (header) {
    const menu = header.querySelector(".menu-button");
    const nav = header.querySelector(".navigation");
    const toggle = header.querySelector(".about-toggle");
    const about = header.querySelector(".about-menu");
    const desktop = matchMedia("(min-width: 955px)");

    function showAbout(open) {
        toggle.setAttribute("aria-expanded", String(open));
        about.hidden = !open;
    }

    function showMenu(open) {
        menu.setAttribute("aria-expanded", String(open));
        nav.classList.toggle("open", open);
        if (!open) showAbout(false);
    }

    header.classList.add("enhanced");
    menu.hidden = false;
    toggle.hidden = false;
    showMenu(false);
    menu.addEventListener("click", () => showMenu(!nav.classList.contains("open")));
    toggle.addEventListener("click", () => showAbout(about.hidden));
    desktop.addEventListener("change", () => showMenu(false));

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;
        if (!about.hidden) {
            showAbout(false);
            toggle.focus();
        } else if (nav.classList.contains("open")) {
            showMenu(false);
            menu.focus();
        }
    });

    function closeAboutOutside(event) {
        if (!event.target.closest(".nav-about")) showAbout(false);
    }
    document.addEventListener("pointerdown", closeAboutOutside);
    document.addEventListener("focusin", closeAboutOutside);
}

const homeIndex = document.querySelector(".home-index");
if (homeIndex) {
    const sectionLinks = homeIndex.querySelectorAll("a");

    function markSection() {
        for (const link of sectionLinks) {
            if (link.hash === location.hash) {
                link.setAttribute("aria-current", "location");
            } else {
                link.removeAttribute("aria-current");
            }
        }
    }

    markSection();
    window.addEventListener("hashchange", markSection);
}

const publicPage = document.querySelector(".public-page");
if (publicPage && "IntersectionObserver" in window) {
    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            entry.target.toggleAttribute("data-motion-visible", entry.isIntersecting);
        }
    });
    publicPage.querySelectorAll(".motion-section").forEach(section => observer.observe(section));
}

const inquiry = document.querySelector(".inquiry-form");
if (inquiry) {
    const status = document.querySelector("#inquiry .notice");
    status?.focus({ preventScroll: true });
    const button = inquiry.querySelector('button[type="submit"]');
    inquiry.addEventListener("submit", () => {
        button.disabled = true;
        button.textContent = "Submitting Inquiry…";
    });
    window.addEventListener("pageshow", (event) => {
        if (event.persisted) {
            button.disabled = false;
            button.textContent = "Submit Inquiry";
        }
    });
}
