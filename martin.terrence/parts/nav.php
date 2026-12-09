
<style>
    .site-header .site-nav {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .site-header .site-nav a {
        padding: 10px 15px;
        border-radius: 4px;
    }

    .site-header .site-nav a:hover {
        background-color: #B98555;
        color: #0B0B0B;
    }

    @media (max-width: 600px) {
        .site-header .site-nav {
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }

        .site-header .site-nav a {
            display: block;
            padding: 12px;
            text-align: center;
            border: 1px solid #B98555;
        }
    }
</style>

<nav class="site-nav" aria-label="Main navigation">
    <a href="index.php">Home</a>
    <a href="products.php">Shop</a>
    <a href="cart.php">Cart</a>
    <a href="checkout.php">Checkout</a>
</nav>