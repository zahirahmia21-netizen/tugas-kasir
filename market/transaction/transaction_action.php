<?php 

require_once __DIR__ . '/../transaction/transaction.php';
require_once __DIR__ . '/../productTransaction/productTransaction.php';
require_once __DIR__ . '/../product/product.php';

session_start();

$action = $_GET['action'] ?? '';

$transaction = new Transaction();
$productTransaction = new ProductTransaction();
$product = new Product();

switch($action) {
    case 'checkout':
        if (!isset($_SESSION['id']) || !isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            // Kalau user belum login atau cart kosong, redirect ke halaman lain misal
            header('Location: index.php?page=cart');
            exit;
        }

        $transaction->user_id = $_SESSION['id'];

        // Hitung grandtotal dari cart
        $grandtotal = 0;
        foreach($_SESSION['cart'] as $id => $qty) {
            $product->id = $id;
            $prodData = $product->getProductById();
            $row = $prodData->fetch_assoc();
            $grandtotal += $row['price'] * $qty;
        }
        $transaction->grandtotal = $grandtotal;

        // Buat transaksi baru, simpan ID transaksi
        $transaction_id = $transaction->create();

        // Simpan tiap produk di cart ke transaksi produk
        foreach($_SESSION['cart'] as $id => $qty) {
            $product->id = $id;
            $prodData = $product->getProductById();
            $row = $prodData->fetch_assoc();

            $productTransaction->product_id = $id;
            $productTransaction->transaction_id = $transaction_id;
            $productTransaction->price = $row['price'];
            $productTransaction->qty = $qty;
            $productTransaction->subtotal = $qty * $row['price'];
            $productTransaction->create();
        }

        // Setelah checkout, kosongkan cart
        unset($_SESSION['cart']);
        unset($_SESSION['grandtotal']);

        header('Location: index.php?page=transaction-detail&id=' . $transaction_id);
        exit;

    case 'confirm':
        if (!isset($_SESSION['id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $transaction->user_id = $_SESSION['id'];
        $transaction->id = $_GET['id'] ?? 0;
        $trans = $transaction->getTransactionbyId();
        if ($trans && $trans->num_rows > 0) {
            $result = $trans->fetch_assoc();
            if ($result['payment_status'] == 'paid') {
                echo "<script>
                        alert('Payment Already Confirmed');
                        location.href = 'index.php?page=transaction-detail&id=" . $transaction->id . "';
                      </script>";
            } else {
                $paid = $transaction->paymentStatus();
                if ($paid) {
                    echo "<script>
                            alert('Payment Confirmed');
                            location.href = 'index.php?page=transaction-detail&id=" . $transaction->id . "';
                          </script>";
                }
            }
        } else {
            echo "<script>
                    alert('Transaction not found!');
                    location.href = 'index.php?page=transaction-list';
                  </script>";
        }
        break;

    default:
        header('Location: index.php?page=home');
        exit;
}
