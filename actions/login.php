<?php
require_once __DIR__ . "/../func/functions.php";
require_once __DIR__ . "/../config/db.php";

if ($_SERVER["REQUEST_METHOD"]!=="POST"){
    redirect("../login.php");
    }
$email    = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";


$stmt = $db->prepare("SELECT id, name, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$row = $stmt->get_result()->fetch_assoc();

if($row && password_verify($password, $row["password"])){
    session_regenerate_id(true);
    $_SESSION["user_id"]   = $row["id"];
    $_SESSION["user_name"] = $row["name"];
    redirect("../index.php");
}

set_flash("error", "Wrong email or password.");
redirect("../login.php");