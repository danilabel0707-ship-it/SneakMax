<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $name = clean_data($_POST['name']);
        $tel = $_POST['tel'];
    }
    $adress = 'belskiy-1990@bk.ru';
    $title = "Заявка на вопрос";

    function clean_data($value){
        $value = trim($value);
        $value = stripslashes($value);
        $value = htmlspecialchars($value);
        return $value;
    }
    $message = 'Имя: '. $name . "\n" . 'Номер телефона: ' . $tel . "\n";

    if(isset($_POST['submit'])){
        mail($adress, $title, $message);
    }
?>