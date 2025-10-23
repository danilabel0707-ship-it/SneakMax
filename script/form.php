<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    
    if (empty($username) || empty($email)) {
        echo "<div class='error'>Заполните все поля</div>";
        exit;
    }
}
?>
