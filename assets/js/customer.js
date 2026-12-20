
const menuToggle = document.getElementById("menuToggle");
const navbarMenu = document.getElementById("navbarMenu");

if (menuToggle && navbarMenu) {
    menuToggle.addEventListener("click", () => {
        const isOpen = navbarMenu.classList.toggle("show");

        menuToggle.setAttribute(
            "aria-expanded",
            String(isOpen)
        );
    });
}
