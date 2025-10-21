<?php
require_once __DIR__ . '/../db.php';

class Product {
    public $id;
    public $name;
    public $price;
    public $image_file;
    public $picture;
    public $category_id;

    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    public function getProductbyId(){
        $sql = "SELECT * FROM products where id = $this->id";
        return $this->db->query($sql);
    }

    public function getProducts(){
        $sql = "SELECT products.*, categories.name as cat_name FROM categories INNER JOIN products ON categories.id = products.category_id";
        return $this->db->query($sql);
    }
    public function getProductbyCategory(){
        $sql = "SELECT products.*, categories.name as cat_name FROM categories INNER JOIN products ON categories.id = products.category_id WHERE category_id = $this->category_id";
        return $this->db->query($sql);
    }

    public function delete(){
        $sql = "DELETE FROM products WHERE id = $this->id";
        return $this->db->query($sql);
    }

    public function create(){
        move_uploaded_file($this->picture, 'uploads/' . $this->image_file);
        
        $sql = "INSERT INTO products (category_id, name, price, image_file) VALUES ('$this->category_id','$this->name', '$this->price', '$this->image_file')";
        return $this->db->query($sql);

        var_dump($sql);die;
    }
    public function update() {
    $conn = $this->db;
    $image = $this->image_file ? ", image_file = '{$this->image_file}'" : "";

    $sql = "UPDATE products 
            SET name = '{$this->name}', price = '{$this->price}', category_id = '{$this->category_id}' $image 
            WHERE id = '{$this->id}'";

    return $conn->query($sql);
}
}