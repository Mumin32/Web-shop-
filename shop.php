<?php
include 'src/helpers.php';
component('head');
if (!is_loggedin()) {
    header("Location:index.php");
    exit();
}
component('nav');
include 'src/classes/Product.php';
$product = new Product;
$products = $product->loadAllActiveProducts();
?>

<div class="content">
    <h2>Shop</h2>
    <div class="prodcontainer">
        <?php foreach ($products as $prod) { ?>
            <div class="product">
                <h3><?= $prod->name ?></h3>
                <img src="assets/images/<?= $prod->image ?>">
                <div>
                    <h4>€ <?= number_format($prod->price,2,',', '.') ?></h4>
                    <a href="product.php?pid=<?= $prod->id ?>">Zum Produkt</a>
                </div>
            </div>
        <?php } ?>
    </div>
</div>


<?php
component('footer');
?>