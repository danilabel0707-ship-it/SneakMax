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

    $id = intval($_GET['id']);
    $query = "DELETE FROM sneakers WHERE id = $id LIMIT 1";

    if (mysqli_query($connection, $query)) {
        echo "Карточка удалена!";
    } else {
        echo "Ошибка: " . mysqli_error($connection);
    }
?>