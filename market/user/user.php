<?php

require_once  __DIR__ . '/../db.php';

class User{
    public $user_id;
    public $email;
    public $user_pwd;
    public $name;
    public $password;
    public $address;
    public $role;
    private $db;


    public function __construct(){
        $this->db = new Database();
    }

    public function register(){
        $sql = "INSERT INTO users (email, password, name, address, role) VALUES ('$this->email', '$this->password', '$this->name', '$this->address', 'customer')";
        // var_dump($sql);die;
        return $this->db->query($sql);
    }

    public function getUserbyEmail(){
        $sql = "SELECT * FROM users WHERE email = '$this->email'";
        // var_dump($sql);die;
        return $this->db->query($sql);
    }

    public function getRole(){
        $sql = "SELECT role FROM users WHERE email = '$this->email'";
        return $this->db->query($sql);
    }

}