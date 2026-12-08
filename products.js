document.addEventListener("DOMContentLoaded", function () {

    const categoryFilter = document.getElementById("categoryFilter");
    const productsGrid = document.getElementById("productsGrid");

    // Product filtering will be added
    // after connecting the real products.

    if (categoryFilter && productsGrid) {
        categoryFilter.addEventListener("change", function () {
            const selectedCategory = categoryFilter.value;
            const productCards = productsGrid.querySelectorAll(".product-card");

            productCards.forEach(function (card) {
                if (
                    selectedCategory === "all" ||
                    card.dataset.category === selectedCategory
                ) {
                    card.style.display = "";
                } else {
                    card.style.display = "none";
                }
            });
        });
    }

});