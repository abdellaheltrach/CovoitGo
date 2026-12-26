<?php
require_once __DIR__ . "/../func/functions.php";

$_SESSION = [];
session_destroy();
redirect("../login.php");