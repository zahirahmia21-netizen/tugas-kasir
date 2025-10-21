public function getTransactionItems($transaction_id) {
    $stmt = $this->conn->prepare("
        SELECT p.name as product_name, td.quantity, td.price 
        FROM transaction_detail td 
        JOIN product p ON td.product_id = p.id 
        WHERE td.transaction_id = ?
    ");
    $stmt->execute([$transaction_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
