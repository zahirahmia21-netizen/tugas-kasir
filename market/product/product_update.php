<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php?page=login');
    exit;
}

require_once __DIR__ . '/../product/product.php';

$product = new Product();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product->id = $_POST['id'];
    $product->name = $_POST['name'];
    $product->price = $_POST['price'];
    $product->category_id = $_POST['category_id'];

    if ($_FILES['image_file']['name']) {
    $targetDir = __DIR__ . "/uploads/";
    $fileName = basename($_FILES["image_file"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    move_uploaded_file($_FILES["image_file"]["tmp_name"], $targetFilePath);

    $product->image_file = $fileName;
}


    if ($product->update()) {
        header('Location: ../index.php?page=product-list&message=update-success');
    } else {
        echo "Update gagal. Silakan coba lagi.";
    }
}
?>
