<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>LittleSun</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav class="navbar navbar-light bg-light">
<div class="container">
<a class="navbar-brand">☀ LittleSun</a>
<a href="admin/login.php">Admin</a>
</div>
</nav>

<section class="container py-5">

<h2>Наша колекція</h2>

<div id="carousel" class="carousel slide">

<div class="carousel-inner">

<?php
$result = mysqli_query($conn,"SELECT * FROM products");
$first = true;

while($row = mysqli_fetch_assoc($result)){
?>

<div class="carousel-item <?php if($first){echo 'active'; $first=false;} ?>">

<div class="card product-card mx-auto">

<img src="uploads/<?php echo $row['image']; ?>">

<div class="card-body text-center">

<h3><?php echo $row['name']; ?></h3>
<p><?php echo $row['description']; ?></p>
<h4><?php echo $row['price']; ?> грн</h4>

<button class="btn btn-warning">
Замовити
</button>

</div>
</div>
</div>

<?php } ?>

</div>

</div>

</section>

</body>
</html>