<?php

require_once __DIR__ . '/../db.php';

class Customer {
    public $id;
    public $name;
    public $email;
    public $password;
    public $address;

    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    public function getCustomer(){
        $sql = "SELECT * FROM users WHERE role = 'customer'";
        return $this->db->query($sql);
    }

    public function getCustomerbyId(){
        $sql = "SELECT * FROM users WHERE id = $this->id";
        return $this->db->query($sql);
    }

    public function delete(){
        $sql = "DELETE FROM users WHERE id = $this->id";
        return $this->db->query($sql);
    }

    public function create(){
        $sql = "INSERT INTO users (email, password, name, address, role) VALUES ('$this->email', '$this->password','$this->name', '$this->address', 'customer')";
        return $this->db->query($sql);
    }

    public function update(){
        $sql = "UPDATE users SET name = '$this->name', email = '$this->email', password = '$this->password', address = '$this->address' WHERE id = $this->id";
        return $this->db->query($sql);
    }

    public function emailExists(){
        $sql = "SELECT * FROM users WHERE email = '$this->email' AND role = 'customer' LIMIT 1";
        $result = $this->db->query($sql);
        return $result->num_rows > 0;
    }
}
