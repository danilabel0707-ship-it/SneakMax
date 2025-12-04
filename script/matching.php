<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $min_price = $_POST['min_price'];
        $max_price = $_POST['max_price'];
        if (isset($_POST["gender"])) {
            $gender = $_POST['gender'];
        }
        if (isset($_POST['selected_sizes'])){
            $sizes = $_POST['selected_sizes'];
        }
    }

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

    var_dump($sizes);

?>