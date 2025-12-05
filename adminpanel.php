<?php
include 'src/helpers.php';
component('head');
if (!is_loggedin() && !is_admin()) {
    header("Location:index.php");
    exit();
}
component('nav');
include 'src/classes/Product.php';
$product = new Product;
$products = $product->loadAllProducts();
?>

<div class="content">
    <div class="sitetitle">
        <h2>All Products</h2>
        <button onclick="togglePopup()">Neues Produkt</button>
        <button onclick="toggleStats()">Statistiken</button>
    </div>
    <div class="prodcontainer">
        <?php foreach ($products as $prod) { ?>
            <div class="product">
                <h3><?= $prod->name ?></h3>
                <img src="assets/images/<?= $prod->image ?>">
                <div>
                    <h4>€ <?= number_format($prod->price, 2, ',', '.') ?></h4>
                    <p><?= ($prod->active) ? 'Aktiv' : 'Inaktiv' ?></p>
                    <form action="" method="POST">
                        <input type="hidden" name="pid" value="<?= $prod->id ?>">
                        <button type="submit" name="deleteBtn">Delete</button>
                    </form>
                    <a href="editproduct.php?pid=<?= $prod->id ?>">Bearbeiten</a>
                </div>
            </div>
        <?php }
        if (isset($_POST['deleteBtn'])) {
            $product->deleteProduct($_POST['pid']);
        }
        ?>
    </div>
</div>

<div class="statscontainer hidden" id="statscont">
    <div class="popup">
        <?php
        include_once 'src/classes/Statistic.php';
        $statistic = new Statistic;
        $leastsold = $statistic->loadLeastSold();
        $mostsold = $statistic->loadMostSold();
        $orderhistory = $statistic->loadOrderHistory();
        ?>
        <h3>Statistiken</h3>
        <div class="leastordered">
            <h3>5 least ordered Products</h3>
            <div class="prodlist">
                <?php foreach ($leastsold as $leastprod) { ?>
                    <div class="leastprod">
                        <img src="assets/images/<?= $leastprod->image ?>">
                        <h2><?= $leastprod->name ?></h2>
                        <h4><?= $leastprod->total_sold ?></h4>
                    </div>
                <?php } ?>
            </div>

        </div>
        <div class="mostordered">
            <h3>5 most ordered Products</h3>
            <div class="prodlist">
                <?php foreach ($mostsold as $mostprod) { ?>
                    <div class="mostprod">
                        <img src="assets/images/<?= $mostprod->image ?>">
                        <h2><?= $mostprod->name ?></h2>
                        <h4><?= $mostprod->total_sold ?></h4>
                    </div>
                <?php } ?>
            </div>
        </div>
        <div class="orderhistory">
            <h3>4 weeks of order history:</h3>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Summe</th>
                    <th>Is paid?</th>
                    <th>Ordered At</th>
                </tr>
                <?php
                foreach ($orderhistory as $order) { ?>
                    <tr>
                        <td><?= $order->id ?></td>
                        <td><?= $order->username ?></td>
                        <td><?= number_format($order->total, 2) ?></td>
                        <td><?= $order->is_paid ?></td>
                        <td><?= $order->ordered_at ?></td>
                    </tr>
                <?php }
                ?>
            </table>
        </div>
        <button onclick="toggleStats()">Zurück</button>
    </div>
</div>

<div class="popupcontainer hidden" id="popupcont">
    <div class="popup">
        <h3>Produkt hinzufügen</h3>
        <form action="" method="POST" enctype="multipart/form-data" class="editform">
            <input type="text" name="name" required>
            <input type="file" name="image" required>
            <input type="text" name="description" required>
            <input type="number" step="0.01" name="price">
            <input type="checkbox" name="active" id="is_active">
            <label for="is_active">Active?</label>
            <div class="buttons">
                <button type="button" onclick="togglePopup()">Abbrechen</button>
                <button type="submit" name="addProductBtn">Hinzufügen</button>
            </div>
        </form>
        <?php
        if (isset($_POST['addProductBtn'])) {
            $product->addNewProduct($_POST, $_FILES);
        }


        ?>
    </div>
</div>
<script src="/assets/js/popup.js"></script>

<?php
component('footer');
?>