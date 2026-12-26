<?php
require_once __DIR__ . "/../func/functions.php";
require_once __DIR__ . "/../config/db.php";
if ($_SERVER["REQUEST_METHOD"]!=="POST"){
    redirect("../register.php");
    }



$name     = trim($_POST["name"] ?? "");
$email    = trim($_POST["email"] ?? "");
$phone    = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";


if ($name == "" || $email == "" || $phone == "" || $password == "") {
    set_flash("error", "Please fill in all the fields.");
} elseif (strlen($name) > 50 || strlen($email) > 50) {
    set_flash("error", "Name and email must have at most 50 characters.");
} elseif (!filter_var($email ,FILTER_VALIDATE_EMAIL)) {
    set_flash("error", "Invalid email address.");
} elseif (!preg_match("/^[0-9+ ]{8,15}$/", $phone)) {
    set_flash("error", "Invalid phone number.");
} elseif (strlen($password) < 6) {
    set_flash("error", "The password must have at least 6 characters.");
} else {
//look for user with the same id 
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
//if there is retern there is a user with the same email

    if ($stmt->get_result()->num_rows > 0) {
        set_flash("error", "This email is already used.");
    } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $hash);
        $stmt->execute();

        set_flash("success", "Account created. You can log in now.");
        redirect("../login.php");
    }


}
redirect("../register.php");