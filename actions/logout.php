<?php
require_once "../func/funtions.php";

$_SESSION = [];
session_destroy();
redirect("../login.php");