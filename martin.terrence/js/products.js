// GEMWHIZ - Product Search, Sort and Filter

let products = [];

const getProducts = async () => {
    try {
        const response = await fetch("data/api.php");

        if (!response.ok) {
            throw new Error("Unable to retrieve products.");
        }

        products = await response.json();

        displayProducts(products);

    } catch (error) {
        console.error("API Error:", error);
    }
};

// Escape text before displaying HTML.
const escapeHTML = (value) => {
    const element = document.createElement("div");
    element.textContent = String(value ?? "");
    return element.innerHTML;
};

// Display product cards.
const displayProducts = (items) => {
    const grid = document.querySelector("#product-grid");

    if (items.length === 0) {
        grid.innerHTML = "<p>No matching products found.</p>";
        return;
    }

    grid.innerHTML = items.map(product => `
        <article class="product-card">

            <div class="product-image">
                ${product.image ? `
                    <img
                        src="img/${encodeURIComponent(product.image.split("/").pop())}"
                        alt="${escapeHTML(product.name).replace(/"/g, "&quot;")}"
                        loading="lazy"
                        style="width:100%; height:240px; object-fit:contain;"
                    >
                ` : "<p>Photo Coming Soon</p>"}
            </div>

            <h3>${escapeHTML(product.name)}</h3>

            <p>${escapeHTML(product.description)}</p>

            <p class="product-price">
                $${Number(product.price).toFixed(2)}
            </p>

            <a href="product.php?id=${Number(product.id)}"
               class="button">
                View Product
            </a>

        </article>
    `).join("");
};

// Search, filter and sort products.
const filterProducts = () => {

    const search = document
        .querySelector("#product-search")
        .value.toLowerCase().trim();

    const category = document
        .querySelector("#product-filter").value;

    const sort = document
        .querySelector("#product-sort").value;

    let results = products.filter(product => {

        const name = product.name.toLowerCase();
        const description = product.description.toLowerCase();
        const productCategory = product.category.toLowerCase().trim();

        const matchesSearch =
            name.includes(search) ||
            description.includes(search);

        const matchesCategory =
            category === "all" ||
            productCategory === category;

        return matchesSearch && matchesCategory;
    });

    switch (sort) {

        case "price-asc":
            results.sort((a, b) => a.price - b.price);
            break;

        case "price-desc":
            results.sort((a, b) => b.price - a.price);
            break;

        case "name-asc":
            results.sort((a, b) =>
                a.name.localeCompare(b.name));
            break;

        case "name-desc":
            results.sort((a, b) =>
                b.name.localeCompare(a.name));
            break;

        default:
            results.sort((a, b) => a.id - b.id);
    }

    displayProducts(results);
};

// Initialize the product page.
document.addEventListener("DOMContentLoaded", async () => {

    await getProducts();

    document.querySelector("#product-search")
        .addEventListener("input", filterProducts);

    document.querySelector("#product-filter")
        .addEventListener("change", filterProducts);

    document.querySelector("#product-sort")
        .addEventListener("change", filterProducts);

    filterProducts();
});