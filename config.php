<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "littlesun"
);

if(!$conn){
    die("Помилка підключення до БД");
}
?>