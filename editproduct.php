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
    <form class="editform" action="" method="POST" enctype="multipart/form-data">
        <input type="text" name="prod_name" value="<?= $prod->name ?>" required>
        <div>
            <img src="assets/images/<?= $prod->image ?>">
            <input type="file" name="prod_image" value="">
            <input type="hidden" name="default_image" value="<?= $prod->image ?>"> 
        </div>
        <input type="text" name="prod_desc" value="<?= $prod->description ?>" required>
        <input type="number" name="prod_price" min="0" max="1000000" step="0.01" value="<?= $prod->price ?>" required>
        <div>
            <label for="active">is active?</label>
            <input type="checkbox" id="active" name="is_active" <?= ($prod->active) ? 'checked' : '' ?>>
        </div>
        <button type="submit" name="updateProdBtn">Update</button>
    </form>

    <?php
        if(isset($_POST['updateProdBtn'])){
            $product->updateProduct($_POST, $_FILES, $pid);
        }
    ?>
</div>


<?php
component('footer');
?>