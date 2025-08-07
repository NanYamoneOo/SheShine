document.addEventListener("DOMContentLoaded", () => {
    const menuItems = document.querySelectorAll("aside ul li");

    menuItems.forEach((item) => {
        const dropdown = item.querySelector(".dropdown");

        if (dropdown) {
            item.addEventListener("click", () => {
                // Toggle dropdown visibility
                item.classList.toggle("open");

                // Close other dropdowns
                menuItems.forEach((otherItem) => {
                    if (otherItem !== item) {
                        otherItem.classList.remove("open");
                    }
                });
            });
        }
    });
});
