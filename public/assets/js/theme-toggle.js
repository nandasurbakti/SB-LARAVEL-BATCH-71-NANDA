(function () {
    const savedTheme = localStorage.getItem("theme") || "light";
    document.documentElement.setAttribute("data-bs-theme", savedTheme);
})();

function toggleTheme() {
    const current = localStorage.getItem("theme") || "light";
    const newTheme = current === "light" ? "dark" : "light";

    localStorage.setItem("theme", newTheme);
    document.documentElement.setAttribute("data-bs-theme", newTheme);

    const icon = document.getElementById("theme-icon");
    if (icon) {
        icon.className =
            newTheme === "dark" ? "bi bi-sun-fill" : "bi bi-moon-fill";
    }
}
window.addEventListener("storage", (e) => {
    if (e.key === "theme") {
        document.documentElement.setAttribute("data-bs-theme", e.newValue);

        const icon = document.getElementById("theme-icon");
        if (icon) {
            icon.className =
                e.newValue === "dark" ? "bi bi-sun-fill" : "bi bi-moon-fill";
        }
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const theme = localStorage.getItem("theme") || "light";
    const icon = document.getElementById("theme-icon");
    if (icon) {
        icon.className =
            theme === "dark" ? "bi bi-sun-fill" : "bi bi-moon-fill";
    }

    const toggle = document.getElementById("theme-toggle");
    if (toggle) {
        toggle.addEventListener("click", function () {
            const currentTheme =
                document.documentElement.getAttribute("data-bs-theme");
            const newTheme = currentTheme === "light" ? "dark" : "light";
            document.documentElement.setAttribute("data-bs-theme", newTheme);
            localStorage.setItem("theme", newTheme);
            if (icon)
                icon.className =
                    newTheme === "dark" ? "bi bi-sun-fill" : "bi bi-moon-fill";
        });
    }
});
