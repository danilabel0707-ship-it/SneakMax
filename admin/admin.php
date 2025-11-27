<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "SneakMax";
$connection = mysqli_connect($host, $user, $pass, $db_name);

if (mysqli_connect_errno()) {
    die("Data Base connection failed: " . mysqli_connect_error() . " (" . mysqli_connect_errno() . ")");
} else {
    # echo "Connection = success!\n" . mysqli_get_host_info($connection) . "<br />";
}

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $title = $_POST['bd_title'];
    $price = $_POST['bd_price'];
    $size = $_POST['bd_size'];
    $description = $_POST['bd_description'];
    $characteristics = $_POST['bd_characteristics'];
    $article = $_POST['bd_article'];
    $img = $_POST['bd_img'];
    $gender = $_POST['bd_gender'];
}

$query = "INSERT INTO sneakers (title, price, size, description, characteristics, article, img, gender) 
          VALUES ('$title', $price, '$size', '$description', '$characteristics', '$article', '$img', '$gender')";

if (mysqli_query($connection, $query)) {
    echo "Карточка добавлена!";
} else {
    echo "Ошибка: " . mysqli_error($connection);
}
?>