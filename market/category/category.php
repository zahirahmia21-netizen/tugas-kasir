<?php 
require_once __DIR__ . '/../db.php';

class Category {
    public $id;
    public $name;

    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    public function read(){
        $sql = "SELECT * FROM categories";
        return $this->db->query($sql);
    }
}

?>