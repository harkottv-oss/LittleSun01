<?php
session_start();

if($_POST){
    if($_POST['username']=="admin" && $_POST['password']=="admin123"){
        $_SESSION['admin']=true;
        header("Location: dashboard.php");
    }
}
?>

<form method="POST">
<input name="username" placeholder="login">
<input name="password" type="password" placeholder="password">
<button>Login</button>
</form>