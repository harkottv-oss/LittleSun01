<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}
?>

<h1>Admin Panel</h1>

<a href="add-product.php">➕ Додати товар</a>
<a href="logout.php">Вийти</a>