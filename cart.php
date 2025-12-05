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
$cart = $product->loadCart();
?>




<div class="content">
    <h2>Cart</h2>
    <div class="cartcontainer">
        <?php foreach ($cart as $prod) { ?>
            <div class="cartitem">
                <img src="assets/images/<?= $prod->image ?>">
                <h3 class="cartitemname"><?= $prod->name ?></h3>
                <h4>€ <?= number_format($prod->price, 2, ',', '.') ?> pro Stück</h4>
                <form action="" method="POST">
                    <input type="number" step="1" min="1" max="99" value="<?= $prod->quantity ?>" name="quantity">
                    <input type="hidden" name="ciid" value="<?= $prod->ciid ?>">
                    <button type="submit" name="UpdateQuantityBtn">Update</button>
                    <button type="submit" name="deleteFromCart">Delete</button>
                </form>
                <?php
                    if(isset($_POST['UpdateQuantityBtn'])){
                        $product->updateQuantity($_POST['quantity'], $_POST['ciid']);
                    }
                    if(isset($_POST['deleteFromCart'])){
                        $product->deleteFromCart($_POST['ciid']);
                    }

                ?>
                <h3>€ <?= $prod->quantity * $prod->price ?></h3>


            </div>
        <?php } ?>

        <a href="checkout.php" class="linkbutton">Bestellen</a>
    </div>
</div>


<?php
component('footer');
?>