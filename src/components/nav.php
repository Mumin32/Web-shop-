<div class="navbar">
    <div class="nav-logo">
        <h3>LAP Shop</h3>
    </div>
    <div class="nav-links">
        <?php if (is_loggedin()) { ?>
            <a href="shop.php">Shop</a>
            <a href="cart.php">Cart</a>
            <?php if (is_admin()) { ?>
                <a href="adminpanel.php">Adminpanel</a>
            <?php } ?>
            <form method="POST">
                <button type="submit" name="logoutbtn">Logout</button>
            </form>
            <?php if (isset($_POST['logoutbtn'])) {
                session_unset();
                session_destroy();
                header("Location: index.php");
                exit();
            } ?>
        <?php } else { ?>
            <a href="signup.php">Sign Up</a>
            <a href="login.php">Login</a>
        <?php } ?>
    </div>
    <div class="nav-menu">
        <?php if (is_loggedin()) { ?>
            <a href=""><?= $_SESSION['uname'] ?></a>
        <?php } ?>
    </div>
</div>