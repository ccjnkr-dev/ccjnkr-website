const header = document.querySelector(".nav-inner");

if (header) {
    const menu = header.querySelector(".menu-button");
    const nav = header.querySelector(".navigation");
    const toggle = header.querySelector(".about-toggle");
    const about = header.querySelector(".about-menu");
    const desktop = matchMedia("(min-width: 955px)");

    function showAbout(open, animate = false) {
        about.toggleAttribute("data-animate", animate);
        toggle.setAttribute("aria-expanded", String(open));
        about.inert = !open;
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
    toggle.addEventListener("click", (event) => showAbout(about.hidden, event.detail > 0));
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
        if (!about.hidden && !event.target.closest(".nav-about")) {
            showAbout(false, event.type === "pointerdown");
        }
    }
    document.addEventListener("pointerdown", closeAboutOutside);
    document.addEventListener("focusin", closeAboutOutside);
}

const homeIndex = document.querySelector(".home-index");
if (homeIndex) {
    const indexInner = homeIndex.querySelector(".home-index-inner");
    const indicator = homeIndex.querySelector(".home-index-indicator");
    const sections = Array.from(homeIndex.querySelectorAll("a"), link => ({
        link,
        section: document.getElementById(link.hash.slice(1)),
    })).filter(item => item.section);
    let activeLink = null;
    let scheduled = false;

    function alignIndicator() {
        if (!activeLink) return;
        const origin = indexInner.getBoundingClientRect();
        const link = activeLink.getBoundingClientRect();
        const left = link.left - origin.left + indexInner.scrollLeft;
        indicator.style.transform = `translate(${left}px, ${link.top - origin.top}px) scaleX(${link.width / indicator.offsetWidth})`;
    }

    function markSection() {
        scheduled = false;
        const readingLine = homeIndex.offsetHeight + Math.min(120, innerHeight * .16);
        let nextLink = null;
        for (const { link, section } of sections) {
            if (section.getBoundingClientRect().top > readingLine) break;
            nextLink = link;
        }
        if (sections.length && scrollY + innerHeight >= document.documentElement.scrollHeight - 2) {
            nextLink = sections.at(-1).link;
        }

        if (nextLink !== activeLink) {
            activeLink?.removeAttribute("aria-current");
            activeLink = nextLink;
            indicator.hidden = !activeLink;
            if (activeLink) {
                activeLink.setAttribute("aria-current", "location");
                const origin = indexInner.getBoundingClientRect();
                const bounds = activeLink.getBoundingClientRect();
                if (bounds.left < origin.left || bounds.right > origin.right) {
                    indexInner.scrollLeft += bounds.left - origin.left - (origin.width - bounds.width) / 2;
                }
            }
        }
        alignIndicator();
    }

    function scheduleMarkSection() {
        if (scheduled) return;
        scheduled = true;
        requestAnimationFrame(markSection);
    }

    scheduleMarkSection();
    window.addEventListener("scroll", scheduleMarkSection, { passive: true });
    window.addEventListener("hashchange", scheduleMarkSection);
    window.addEventListener("resize", scheduleMarkSection);
    document.fonts?.ready.then(scheduleMarkSection);
    if ("ResizeObserver" in window) {
        const observer = new ResizeObserver(scheduleMarkSection);
        observer.observe(indexInner);
        sections.forEach(({ link, section }) => {
            observer.observe(link);
            observer.observe(section);
        });
    }
}

const pointerMotion = matchMedia("(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)");
const magneticButton = document.querySelector("[data-magnetic-button]");
if (magneticButton) {
    const label = magneticButton.firstElementChild;
    magneticButton.addEventListener("pointermove", (event) => {
        if (!pointerMotion.matches || event.pointerType !== "mouse") return;
        const bounds = magneticButton.getBoundingClientRect();
        const x = ((event.clientX - bounds.left) / bounds.width - .5) * 20;
        const y = ((event.clientY - bounds.top) / bounds.height - .5) * 12;
        label.style.transform = `translate(${x}px, ${y}px)`;
    });
    function resetMagneticButton() {
        label.style.removeProperty("transform");
    }
    magneticButton.addEventListener("pointerleave", resetMagneticButton);
    magneticButton.addEventListener("focus", resetMagneticButton);
    pointerMotion.addEventListener("change", resetMagneticButton);
}

for (const spotlight of document.querySelectorAll(".card-spotlight")) {
    const card = spotlight.parentElement;
    card.addEventListener("pointermove", (event) => {
        if (!pointerMotion.matches || event.pointerType !== "mouse") return;
        const bounds = card.getBoundingClientRect();
        const x = event.clientX - bounds.left;
        const y = event.clientY - bounds.top;
        spotlight.style.transform = `translate(${x}px, ${y}px) translate(-50%, -50%)`;
        spotlight.classList.add("is-visible");
    });
    card.addEventListener("pointerleave", () => spotlight.classList.remove("is-visible"));
}

const inquiryTotal = document.querySelector("[data-count-up]");
if (inquiryTotal) {
    const total = Number(inquiryTotal.textContent);
    const motion = matchMedia("(prefers-reduced-motion: no-preference)");
    if (total > 1 && motion.matches) {
        let startedAt;
        function countUp(now) {
            startedAt ??= now;
            const progress = Math.min((now - startedAt) / 650, 1);
            if (progress === 1 || !motion.matches) {
                inquiryTotal.textContent = total;
                return;
            }
            inquiryTotal.textContent = Math.round(total * (1 - (1 - progress) ** 3));
            requestAnimationFrame(countUp);
        }
        requestAnimationFrame(countUp);
    }
}

const heroVideo = document.querySelector(".hero-visual video");
if (heroVideo) {
    const control = document.querySelector(".hero-playback");
    const reducedMotion = matchMedia("(prefers-reduced-motion: reduce)");
    let wantsPlayback = !reducedMotion.matches;
    let visible = true;

    function syncHeroPlayback() {
        control.toggleAttribute("data-paused", !wantsPlayback);
        control.textContent = wantsPlayback ? "Pause animation" : "Play animation";
        if (!wantsPlayback || !visible || document.hidden) {
            heroVideo.pause();
            return;
        }
        heroVideo.play().catch(error => {
            if (error.name !== "AbortError" && wantsPlayback && visible && !document.hidden) {
                wantsPlayback = false;
                syncHeroPlayback();
            }
        });
    }

    control.hidden = false;
    control.addEventListener("click", () => {
        wantsPlayback = !wantsPlayback;
        syncHeroPlayback();
    });
    reducedMotion.addEventListener("change", () => {
        if (reducedMotion.matches) wantsPlayback = false;
        syncHeroPlayback();
    });
    document.addEventListener("visibilitychange", syncHeroPlayback);
    if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting;
            syncHeroPlayback();
        });
        observer.observe(heroVideo);
    }
    syncHeroPlayback();
}

const publicPage = document.querySelector(".public-page");
if (publicPage && "IntersectionObserver" in window) {
    const reducedMotion = matchMedia("(prefers-reduced-motion: reduce)");
    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            if (!reducedMotion.matches) entry.target.setAttribute("data-image-revealed", "");
            observer.unobserve(entry.target);
        }
    }, { threshold: .12 });
    publicPage.querySelectorAll(".service-photo img, .project-image img, .detail-image").forEach(image => observer.observe(image));
}

const inquiry = document.querySelector(".inquiry-form");
if (inquiry) {
    const status = document.querySelector("#inquiry .notice");
    status?.focus({ preventScroll: true });
    const button = inquiry.querySelector('button[type="submit"]');
    const sendingStatus = inquiry.querySelector("[data-inquiry-status]");
    inquiry.addEventListener("submit", () => {
        button.disabled = true;
        button.setAttribute("data-submitting", "");
        sendingStatus.textContent = "Sending your inquiry.";
    });
    window.addEventListener("pageshow", (event) => {
        if (event.persisted) {
            button.disabled = false;
            button.removeAttribute("data-submitting");
            sendingStatus.textContent = "";
        }
    });
}
