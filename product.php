<?php
require_once "database.php";

class Product {
    public $id = "";
    public $name = "";
    public $category = "";
    public $price = "";

    protected $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function addProduct() {
        $sql = "INSERT INTO product (name, category, price) VALUES (:name, :category, :price)";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":name", $this->name);
        $query->bindParam(":category", $this->category);
        $query->bindParam(":price", $this->price);
        return $query->execute();
    }

    public function getAllProducts() {
        $sql = "SELECT * FROM product";
        $query = $this->db->connect()->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
