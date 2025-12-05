<?php 
include 'src/helpers.php'; 
component('head'); 
component('nav'); 
    
?>

<div class="content">
    <form action="" method="POST" class="form">
        <h2>Login</h2>
        <input type="text" name="lname" placeholder="Username | Email" required>
        <input type="password" name="password" placeholder="Passwort" required>
        <button type="submit" name="loginbtn">Login</button>
    </form>
    <?php
        if(isset($_POST['loginbtn'])){
            include 'src/classes/User.php';
            $user = new User;
            if($user->login(htmlspecialchars($_POST['lname']), $_POST['password'])){
                header("Location:shop.php");
                exit();
            }
            else{
                echo "Die eingegebenen Userdaten stimmen nicht überein!";
            }
        }
    ?>
</div>



<?php
component('footer');
?>