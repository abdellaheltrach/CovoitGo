<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function html($string) {
    return htmlspecialchars($string, ENT_QUOTES,"UTF-8");
}
// set message
function set_flash($type, $text) {
    $_SESSION["flash"] = ["type" => $type, "text" => $text];
}
// show message
function flash_html() {
    if (!isset($_SESSION["flash"])) {
        return "";
    }
    $f = $_SESSION["flash"];
    unset($_SESSION["flash"]);
    $color = $f["type"] == "success"
        ? "border-green-500 bg-green-50 text-green-800"
        : "border-red-500 bg-red-50 text-red-800";
    return '<div class="mb-6 rounded-lg border-l-4 p-4 text-sm font-medium ' . $color . '">' . html($f["text"]) . '</div>';
}


//redirect and stop the execution of code php
function redirect($page) {
    header("Location: " . $page);
    exit;
    }

//check is user loged in 
function require_login($back = "login.php") {
    if (!isset($_SESSION["user_id"])) {
        set_flash("error", "Please log in first.");
        redirect($back);
    }
}

function badgeClassesByStatus($status) {
    $colors = [
        "pending"   => "bg-amber-100 text-amber-800",
        "confirmed" => "bg-green-100 text-green-800",
        "cancelled" => "bg-red-100 text-red-800"
    ];
    return $colors[$status] ?? "";
}