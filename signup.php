<?php 
include 'src/helpers.php'; 
component('head'); 
component('nav'); 
    
?>

<div class="content">
    <form action="" method="POST" class="form">
        <h2>Sign Up</h2>
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Passwort" required>
        <input type="password" name="password_confirm" placeholder="Passwort bestätigen" required>
        <button type="submit" name="signupbtn">Sign Up</button>
    </form>
<?php
    if(isset($_POST['signupbtn'])){
        if($_POST['password'] == $_POST['password_confirm']){
            include 'src/classes/User.php';
            $user = new User;
            $user->signup(htmlspecialchars($_POST['username']), htmlspecialchars($_POST['email']), $_POST['password']);
        }
        else{
            echo "Passwörter stimmen nicht überein!";
        }
    }
?>
</div>



<?php
component('footer');
?>