<?php 

require_once __DIR__ . '/productTransaction.php';
$action = $_GET['action'];
$transaction_product = new ProductTransaction();

switch($action){
    case 'add-to-cart':
        session_start();
        $id = $_POST['id'];
        $qty = $_SESSION['cart'][$id] ?? 0;
        $_SESSION['cart'][$id] = $qty+1;
        header('location: index.php?page=cart');
        break;
    case 'update-qty':
        session_start();
        $id = $_POST['id'];
        $_SESSION['cart'][$id] = $_POST['qty'];
        header('location: index.php?page=cart');
        break;
}
