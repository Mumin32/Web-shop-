<?php
include 'src/helpers.php';
component('head');
if (!is_loggedin()) {
    header("Location:index.php");
    exit();
}
component('nav');
include 'src/classes/Product.php';
include 'src/classes/User.php';
$product = new Product;
$user = new User;
$cart = $product->loadCart();
?>

<div class="content">
    <div class="checkoutcontainer">
        <div class="productinfos">
            <table>
                <tr>
                    <th>Name</th>
                    <th>Preis/Stk</th>
                    <th>Menge</th>
                    <th>Gesamt</th>
                </tr>
                <?php
                $sum = 0;
                foreach ($cart as $prod) { ?>
                    <tr>
                        <td><?= $prod->name ?></td>
                        <td>€ <?= $prod->price ?></td>
                        <td><?= $prod->quantity ?></td>
                        <td>€ <?= $prod->price * $prod->quantity ?></td>
                    </tr>
                <?php $sum += $prod->price * $prod->quantity;
                } ?>
                <tr>
                    <th colspan="4">Summe: € <?= $sum ?></th>
                </tr>
            </table>
        </div>
        <div class="addresses">
            <?php $addresses = $user->getAddresses(); ?>
            <div class="delivery">
                <h4>Lieferadresse:</h4>
                <p><?= $addresses->delivery_address ?></p>
            </div>
            <div class="billing">
                <h4>Rechnungsadresse:</h4>
                <p><?= $addresses->billing_address ?></p>
            </div>
        </div>
        <div class="payments">
            <form action="" method="POST">
                <select name="payment" id="">
                    <option value="PAYMENT" disabled selected>---PAYMENT---</option>
                    <option value="bankwire">Überweisung</option>
                    <option value="creditcard">Kreditkarte</option>
                </select>

        </div>
        <div class="order">

            <button type="submit" name="orderNowBtn">Order Now</button>
            </form>
        </div>
    </div>
<?php
    if(isset($_POST['orderNowBtn'])){
        if($product->order($_POST)){
            echo "Vielen Dank für ihre Bestellung!";
            header("Refresh: 1; shop.php");
            exit();
        } 
    }
?>
</div>


<?php
component('footer');
?>