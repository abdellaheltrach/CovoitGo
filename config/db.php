<?php 
    $host = getenv("DB_HOST")?: "127.0.0.1";
    $user = getenv("DB_USER")?: "iken";;
    $pass = getenv("DB_PASS")?: "sa1234";;
    $name = getenv("DB_NAME")?: "covoitgo";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);


try {
    $db = new mysqli($host,$user, $pass, $name);
    $db->set_charset("utf8mb4");
} catch (mysqli_sql_exception $err) {
    die("database error:". $err->getMessage());
}


?>