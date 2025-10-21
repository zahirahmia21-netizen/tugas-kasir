<?php

// /remove array of product from session
session_start();
unset($_SESSION['cart']);
header('location: index.php');


?>
