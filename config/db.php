<?php 
    $host = getenv("DB_HOST");
    $user = getenv("DB_USER");
    $pass = getenv("DB_PASS");
    $name = getenv("DB_NAME");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);


try {
    $db = new mysqli($host,$user, $pass, $name);
    $db->set_charset("utf8mb4");
} catch (mysqli_sql_exception $err) {
    die("database error:". $err->getMessage());
}


?>