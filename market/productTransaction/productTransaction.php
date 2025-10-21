<?php 

require_once __DIR__ . '/../db.php';

class ProductTransaction {
    public $id;
    public $transaction_id;
    public $product_id;
    public $price;
    public $qty;
    public $subtotal;

    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    public function create(){
        $sql = "INSERT INTO transactionproduct (transaction_id, product_id, price, qty, subtotal) VALUES ('$this->transaction_id', '$this->product_id', '$this->price', '$this->qty', '$this->subtotal')";
        // var_dump($sql);die;
        return $this->db->query($sql);
    }

    // public function updateQty(){
    //     $sql = "UPDATE transactionproduct SET qty = '$this->qty' WHERE id = '$this->id'";
    //     return $this->db->query($sql);
    // }

}