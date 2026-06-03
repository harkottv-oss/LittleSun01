<?php
include '../config.php';

if($_POST){

$image = $_FILES['image']['name'];

move_uploaded_file(
$_FILES['image']['tmp_name'],
"../uploads/".$image
);

mysqli_query($conn,"
INSERT INTO products(name,description,price,image)
VALUES(
'".$_POST['name']."',
'".$_POST['description']."',
'".$_POST['price']."',
'$image'
)
");

header("Location: dashboard.php");
}
?>

<form method="POST" enctype="multipart/form-data">

<input name="name" placeholder="Назва">
<textarea name="description"></textarea>
<input name="price" type="number">
<input type="file" name="image">

<button>Зберегти</button>

</form>