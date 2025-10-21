<?php

require_once __DIR__ . '/customer.php';

$action = $_GET['action'];

$customer = new Customer();

switch($action){
    case 'delete':
        $customer->id = $_GET['id'];
        $customer->delete();
        header('location: ../index.php?page=customer-list');
        break;
    case 'add':
        $customer->name = $_POST['name'];
        $customer->email = $_POST['email'];
        $customer->password = password_hash($_POST['pwd'], PASSWORD_BCRYPT);
        $customer->address = $_POST['addr'];
        $customer->create();
        header('location: ../index.php?page=customer-list');
        break;
    case 'update':
        $customer->id = $_POST['id'];
        $customer->name = $_POST['name'];
        $customer->email = $_POST['email'];
        $customer->password = password_hash($_POST['pwd'], PASSWORD_BCRYPT);
        $customer->address = $_POST['addr'];
        $customer->update();
        header('location: ../index.php?page=customer-list');
        break;
}