(() => {
  const nav = document.querySelector("[data-primary-nav]");
  const toggle = document.querySelector("[data-nav-toggle]");
  const dropdown = document.querySelector("[data-dropdown]");
  const dropdownTrigger = document.querySelector("[data-dropdown-trigger]");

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
})();
