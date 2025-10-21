<?php

require_once __DIR__ . '/product.php';

$action = $_GET['action'];

$product = new Product();

switch($action){
    case 'delete':
        $product->id = $_GET['id'];
        $product->delete();
        header('location: ../index.php?page=product-list');
        break;
    case 'add':
        $product->image_file = $_FILES['image_file']['name'];
        $product->picture = $_FILES['image_file']['tmp_name'];
        // var_dump($product->image_file);die;
        $product->category_id = $_POST['category_id'];
        $product->name = $_POST['name'];
        $product->price = $_POST['price'];
        $product->create();
        header('location: ../index.php?page=product-list');
        break;
    case 'update':
        $product->id = $_POST['id'];
        $product->name = $_POST['name'];
        $product->price = $_POST['price'];
        $product->update();
        header('location: product_list.php');
        break;
}