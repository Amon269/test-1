<?php
namespace App;
use Config\Database;

class Record {
    private $conn;
    private $table = 'records';

    public function __construct($db){
        $this->conn = $db;
    }

    // Create (prepared statement)
    public function create($name, $description, $category){
        $sql = "INSERT INTO {$this->table} (name, description, category) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if(!$stmt) {
            throw new \Exception('Prepare failed: ' . $this->conn->error);
        }
        $stmt->bind_param('sss', $name, $description, $category);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Read all
    public function readAll(){
        $sql = "SELECT id, name, description, category, created_at FROM {$this->table} ORDER BY created_at DESC";
        $result = $this->conn->query($sql);
        $rows = [];
        if($result){
            while($r = $result->fetch_assoc()){
                $rows[] = $r;
            }
            $result->free();
        }
        return $rows;
    }

    // Read single
    public function read($id){
        $id = (int)$id;
        $sql = "SELECT id, name, description, category, created_at FROM {$this->table} WHERE id = $id LIMIT 1";
        $result = $this->conn->query($sql);
        if($result && $result->num_rows>0){
            return $result->fetch_assoc();
        }
        return null;
    }

    // Update (prepared statement)
    public function update($id, $name, $description, $category){
        $sql = "UPDATE {$this->table} SET name = ?, description = ?, category = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        if(!$stmt) {
            throw new \Exception('Prepare failed: ' . $this->conn->error);
        }
        $stmt->bind_param('sssi', $name, $description, $category, $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Delete
    public function delete($id){
        $id = (int)$id;
        $sql = "DELETE FROM {$this->table} WHERE id = $id";
        return $this->conn->query($sql);
    }
}
