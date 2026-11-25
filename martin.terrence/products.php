<?php
// GEMWHIZ - Product Collection
require_once dirname(__DIR__, 3) . '/private_config/database.php';

$sql = "SELECT * FROM products ORDER BY id ASC";
$result = $conn->query($sql);

include __DIR__ . '/parts/header.php';
?>

<section class="shop-intro">
    <h2>Shop GEMWHIZ</h2>
    <p>
        Explore handcrafted gemstone jewelry inspired by
        nature, creativity, and magic.
    </p>
</section>

<section class="product-collection">

    <h2>Fall Alchemy Collection</h2>

    <div class="product-controls">

        <div class="search-control">
            <label for="product-search">Search Products</label>
            <input
                type="search"
                id="product-search"
                placeholder="Search gemstones..."
            >
        </div>

        <div class="filter-control">
            <label for="product-filter">Category</label>
            <select id="product-filter">
                <option value="all">All Products</option>
                <option value="bracelet">Bracelets</option>
                <option value="pendant">Pendants</option>
            </select>
        </div>

        <div class="sort-control">
            <label for="product-sort">Sort By</label>
            <select id="product-sort">
                <option value="default">Default</option>
                <option value="price-asc">Price: Low to High</option>
                <option value="price-desc">Price: High to Low</option>
                <option value="name-asc">Name: A to Z</option>
                <option value="name-desc">Name: Z to A</option>
            </select>
        </div>

    </div>

    <div class="product-grid" id="product-grid">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($product = $result->fetch_assoc()): ?>

                <article class="product-card">

                    <div class="product-image">

                        <?php if (!empty($product['image'])): ?>

                            <img
                                src="img/<?= rawurlencode(basename($product['image'])) ?>"
                                alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                                loading="lazy"
                                style="width:100%; height:240px; object-fit:contain;"
                            >

                        <?php else: ?>

                            <p>Photo Coming Soon</p>

                        <?php endif; ?>

                    </div>

                    <h3>
                        <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p class="product-price">
                        $<?= number_format((float)$product['price'], 2) ?>
                    </p>

                    <a
                        href="product.php?id=<?= (int)$product['id'] ?>"
                        class="button"
                    >
                        View Product
                    </a>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No products available at this time.</p>

        <?php endif; ?>

    </div>

</section>

<script src="js/products.js"></script>

<?php
include __DIR__ . '/parts/footer.php';
$conn->close();
?>
