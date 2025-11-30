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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['bd_type'];
    $brand = $_POST['bd_brand'];
    $name = $_POST['bd_name'];
    $price = $_POST['bd_price'];
    $size = $_POST['bd_size'];
    $description = $_POST['bd_description'];
    $article = $_POST['bd_article'];
    $img = $_POST['bd_img'];
    $gender = $_POST['bd_gender'];
    $colors = $_POST['bd_colors'];
    $country = $_POST['bd_country'];
    $compound = $_POST['bd_compound'];
    $card_id = $_POST['bd_id'];
}

$query = "UPDATE sneakers SET type = '$type', brand = '$brand', name = '$name', price = $price, size = '$size', description = '$description', 
          article = '$article', img = '$img', gender = '$gender', country = '$country', compound = '$compound', colors = '$colors' 
          WHERE id = $card_id";

if (mysqli_query($connection, $query)) {
    echo "Карточка изменена!";
} else {
    echo "Ошибка: " . mysqli_error($connection);
}
?>