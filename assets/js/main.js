document.addEventListener("input", function (event) {
    if (event.target.matches('input[type="range"]')) {
        event.target.title = event.target.value;
    }
});

document.addEventListener("click", function (event) {
    const toggleButton = event.target.closest("[data-admin-sidebar-toggle]");
    const closeButton = event.target.closest("[data-admin-sidebar-close]");

    if (toggleButton) {
        const isOpen = document.body.classList.toggle("admin-sidebar-open");
        toggleButton.setAttribute("aria-expanded", String(isOpen));
        return;
    }

    if (closeButton) {
        document.body.classList.remove("admin-sidebar-open");
        const activeToggle = document.querySelector("[data-admin-sidebar-toggle]");
        if (activeToggle) {
            activeToggle.setAttribute("aria-expanded", "false");
        }
    }
});

document.addEventListener("keydown", function (event) {
    if (event.key === "Escape" && document.body.classList.contains("admin-sidebar-open")) {
        document.body.classList.remove("admin-sidebar-open");
        const activeToggle = document.querySelector("[data-admin-sidebar-toggle]");
        if (activeToggle) {
            activeToggle.setAttribute("aria-expanded", "false");
        }
    }
});
