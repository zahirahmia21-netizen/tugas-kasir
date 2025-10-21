<?php

class Database{
    private $host = "localhost";
    private $db_name = "db_tefa";
    private $username = "root";
    private $password = ""; 

    public $conn;

    public function __construct(){
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
    }

    public function query($sql){
        return $this->conn->query($sql);
    }

    public function insertId(){
        return $this->conn->insert_id;
    }

}