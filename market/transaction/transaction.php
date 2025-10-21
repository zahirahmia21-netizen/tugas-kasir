<?php

require_once __DIR__ . '/../db.php';

class Transaction {
    public $id;
    public $user_id;
    public $product_id;
    public $price;
    public $date;
    public $grandtotal;
    public $payment_status;

    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    // Membuat transaksi baru, mengembalikan ID transaksi yang baru dibuat
    public function create(){
        $this->date = date('Y-m-d');

        $sql = "INSERT INTO transactions (user_id, date, grandtotal, payment_status) 
                VALUES ('$this->user_id', '$this->date', '$this->grandtotal', 'unpaid')";
        $this->db->query($sql);
        return $this->db->insertId();
    }

    // Mengambil transaksi berdasarkan ID
    public function getTransactionbyId(){
        $sql = "SELECT * FROM transactions WHERE id = '$this->id'";
        return $this->db->query($sql);
    }

    // Mengambil data transaksi beserta data user berdasarkan ID transaksi
    public function getTransactionUser(){
        $sql = "SELECT 
                    users.id AS user_id, users.name, users.email, users.address,  
                    transactions.id, transactions.date, transactions.payment_status, transactions.grandtotal
                FROM users 
                INNER JOIN transactions ON users.id = transactions.user_id 
                WHERE transactions.id = '$this->id'"; 
        return $this->db->query($sql);
    }

    // Mengambil detail produk transaksi berdasarkan ID transaksi
    public function getTransactionProductbyId(){
        $sql = "SELECT 
                    users.id AS user_id,
                    products.id AS product_id, products.name AS product_name, products.image_file AS product_image, 
                    transactionproduct.id AS transactionproduct_id, transactionproduct.transaction_id, transactionproduct.price AS product_price, transactionproduct.qty, transactionproduct.subtotal,
                    transactions.id AS transactions_id
                FROM users 
                INNER JOIN transactions ON users.id = transactions.user_id
                INNER JOIN transactionproduct ON transactions.id = transactionproduct.transaction_id
                INNER JOIN products ON transactionproduct.product_id = products.id
                WHERE transactions.id = '$this->id'";
        return $this->db->query($sql);
    }

    // Mengambil semua transaksi beserta data user dan produk terkait
    public function getTransactions() {
        $sql = "SELECT 
                    users.id AS user_id, users.name, users.email, users.address, 
                    transactions.id AS transaction_id, transactions.date, transactions.payment_status, transactions.grandtotal,
                    products.id AS product_id, products.name AS product_name, products.image_file AS product_image,
                    transactionproduct.qty, transactionproduct.price AS product_price, transactionproduct.subtotal
                FROM users
                INNER JOIN transactions ON users.id = transactions.user_id
                INNER JOIN transactionproduct ON transactions.id = transactionproduct.transaction_id
                INNER JOIN products ON transactionproduct.product_id = products.id
                ORDER BY transactions.date DESC";
        return $this->db->query($sql);
    }

    // Update status pembayaran transaksi menjadi 'paid'
    public function paymentStatus(){
        $sql = "UPDATE transactions SET payment_status = 'paid' WHERE id = '$this->id'";
        return $this->db->query($sql);        
    }

    // Mengambil semua transaksi dengan data user saja (untuk list transaksi)
    public function getTransactionProduct() {
        $sql = "
            SELECT 
                t.id AS transaction_id,
                t.date,
                t.payment_status,
                u.name,
                u.email,
                u.address
            FROM transactions t
            JOIN users u ON t.user_id = u.id
            ORDER BY t.date DESC
        ";

        $result = $this->db->query($sql);
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }
}
