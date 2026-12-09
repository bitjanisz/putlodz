(() => {
  const nav = document.querySelector("[data-primary-nav]");
  const toggle = document.querySelector("[data-nav-toggle]");
  const dropdown = document.querySelector("[data-dropdown]");
  const dropdownTrigger = document.querySelector("[data-dropdown-trigger]");
  const chrome = document.querySelector("[data-site-chrome]");
  const isHome = document.body.classList.contains("home");

  const setChromeGlass = (glass) => {
    if (!chrome) {
      return;
    }
    chrome.classList.toggle("is-glass", glass);
  };

  if (chrome && isHome) {
    const syncChromeGlass = () => {
      setChromeGlass(window.scrollY > 0);
    };
    syncChromeGlass();
    window.addEventListener("scroll", syncChromeGlass, { passive: true });
  }

  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      const open = nav.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  if (dropdown && dropdownTrigger) {
    dropdownTrigger.addEventListener("click", (event) => {
      event.preventDefault();
      const open = dropdown.classList.toggle("is-open");
      dropdownTrigger.setAttribute("aria-expanded", open ? "true" : "false");
    });

    document.addEventListener("click", (event) => {
      if (!dropdown.contains(event.target)) {
        dropdown.classList.remove("is-open");
        dropdownTrigger.setAttribute("aria-expanded", "false");
      }
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        dropdown.classList.remove("is-open");
        dropdownTrigger.setAttribute("aria-expanded", "false");
        if (nav) {
          nav.classList.remove("is-open");
        }
        if (toggle) {
          toggle.setAttribute("aria-expanded", "false");
        }
      }
    });
  }

  // Close mobile nav after in-page jump.
  if (nav) {
    nav.querySelectorAll('a[href^="#"]').forEach((link) => {
      link.addEventListener("click", () => {
        nav.classList.remove("is-open");
        if (toggle) {
          toggle.setAttribute("aria-expanded", "false");
        }
        if (dropdown && dropdownTrigger) {
          dropdown.classList.remove("is-open");
          dropdownTrigger.setAttribute("aria-expanded", "false");
        }
      });
    });
  }

  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  const formatCount = (value) =>
    new Intl.NumberFormat("pl-PL").format(Math.round(value));

  const animateCount = (el) => {
    const target = Number(el.dataset.countTo || "0");
    const suffix = el.dataset.countSuffix || "";

    if (prefersReducedMotion || !Number.isFinite(target)) {
      el.textContent = `${formatCount(target)}${suffix}`;
      return;
    }

    const duration = 1200;
    const start = performance.now();

    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = `${formatCount(target * eased)}${suffix}`;
      if (progress < 1) {
        requestAnimationFrame(tick);
      }
    };

    requestAnimationFrame(tick);
  };

  const statsRoot = document.querySelector("[data-trust-stats]");
  if (statsRoot) {
    const numbers = statsRoot.querySelectorAll("[data-count-to]");
    if ("IntersectionObserver" in window) {
      const observer = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) {
              return;
            }
            numbers.forEach((el) => animateCount(el));
            obs.disconnect();
          });
        },
        { threshold: 0.35 }
      );
      observer.observe(statsRoot);
    } else {
      numbers.forEach((el) => animateCount(el));
    }
  }
})();
