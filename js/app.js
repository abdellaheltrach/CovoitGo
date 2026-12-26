// open / close the menu on mobile
const menuBtn = document.getElementById("menu-btn");
const menu = document.getElementById("menu");
if (menuBtn && menu) {
    menuBtn.addEventListener("click", () => menu.classList.toggle("hidden"));
}

// ask for a confirmation before delete / cancel (forms with data-confirm)
document.querySelectorAll("form[data-confirm]").forEach((form) => {
    form.addEventListener("submit", (event) => {
        if (!confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});
