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

    document.addEventListener("pointerdown", (event) => {
        if (!event.target.closest(".nav-about")) showAbout(false);
    });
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
const backgroundToggle = publicPage?.querySelector(".background-toggle");
if (backgroundToggle && "IntersectionObserver" in window) {
    const motionPreference = matchMedia("(prefers-reduced-motion: reduce)");
    const key = "ccjnkr-backgrounds-paused";
    let paused = false;
    try {
        paused = localStorage.getItem(key) === "true";
    } catch {
        // The current page still honors the user's choice when storage is unavailable.
    }

    function updateBackgrounds() {
        publicPage.toggleAttribute("data-backgrounds-paused", paused);
        backgroundToggle.hidden = motionPreference.matches;
        backgroundToggle.textContent = paused ? "Resume backgrounds" : "Pause backgrounds";
    }

    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            entry.target.toggleAttribute("data-in-view", entry.isIntersecting);
        }
    });
    publicPage.querySelectorAll(".motion-section").forEach(section => observer.observe(section));
    updateBackgrounds();
    motionPreference.addEventListener("change", updateBackgrounds);
    backgroundToggle.addEventListener("click", () => {
        paused = !paused;
        updateBackgrounds();
        try {
            localStorage.setItem(key, String(paused));
        } catch {
            // A storage restriction does not prevent pausing for this visit.
        }
    });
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
