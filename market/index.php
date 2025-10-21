<?php

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
switch($page){
    case 'home':
        require_once __DIR__ . '/home.php';
        break;
    case 'product-list':
        require_once __DIR__ . '/product/product_list.php';
        break;
    case 'customer-list':
        require_once __DIR__ . '/customer/customer_list.php';
        break;
    case 'transaction-list': 
        require_once __DIR__ . '/transaction/transaction_list.php';
        break;
    
    case 'product-add':
        require_once __DIR__ . '/product/product_add.php';
        break;
    case 'product-report':
        require_once __DIR__ . '/product/product_report.php';
        break;
    case 'product-update':
        require_once __DIR__ . '/product/product_update.php';
        break;
    
    case 'customer-add':
        require_once __DIR__ . '/customer/customer_add.php';
        break;
    case 'customer-report':
        require_once __DIR__ . '/customer/customer_report.php';
        break;
    case 'customer-update':
        require_once __DIR__ . '/customer/customer_update.php';
        break;
    case 'customer-action':
        require_once __DIR__ . '/customer/customer_action.php';
        break;
    
    case 'transaction-detail':
        require_once __DIR__ . '/transaction/transaction_detail.php';
        break;
    case 'transaction-report':
        require_once __DIR__ . '/transaction/transaction_report.php';
        break;
    case 'transaction-action':
        require_once __DIR__ . '/transaction/transaction_action.php';
        break;
    case 'producttransaction-action':
        require_once __DIR__ . '/productTransaction/productTransaction_action.php';
        break;
    case 'transaction-clear':
        require_once __DIR__ . '/transaction/clear.php';
        break;
    
    case 'cart':
        require_once __DIR__ . '/transaction/cart.php';
        break;
    case 'login':
        require_once __DIR__ . '/user/login.php';
        break;
    case 'user-add':
        require_once __DIR__ . '/user/user_add.php';
        break;
    case 'user-action':
        require_once __DIR__ . '/user/user_action.php';
        break;
    case 'about':
        require_once __DIR__ . '/about.php';
        break;
    case 'css':
        require_once __DIR__ . '/css/styles.css';
        break;
    case 'forgot_password':
        require_once __DIR__ . '/user/forgot-password.php';
        break;

    case 'reset_password':
        require_once __DIR__ . '/user/reset-password.php';
        break;

}