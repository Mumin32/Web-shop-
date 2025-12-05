<?php
include 'src/helpers.php';
component('head');
if (!is_loggedin()) {
    header("Location:index.php");
    exit();
}
component('nav');

$pid = $_GET['pid'];
include 'src/classes/Product.php';
$product = new Product;
$prod = $product->loadProductByID($pid);
?>

<div class="content">
    <h2>Shop</h2>
        <div class="prod">
            <h3><?= $prod->name ?></h3>
            <img src="assets/images/<?= $prod->image ?>">
            <p><?= $prod->description ?></p>
            <div>
                <h4>€ <?= number_format($prod->price, 2, ',', '.') ?></h4>
                <form action="" method="post">
                    <input type="number" step="1" min="1" max="99" value="1" name="quantity">
                    <button type="submit" name="addToCartBtn">Add</button>
                </form>

                <?php
                    if(isset($_POST['addToCartBtn'])){
                        $product->addToCart($_SESSION['uid'], $pid, $_POST['quantity']);
                    }
                ?>
            </div>
        </div>
</div>


<?php
component('footer');
?>