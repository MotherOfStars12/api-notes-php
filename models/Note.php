<?php
class Note {
    private $conn;
    private $table_name = "notes";

    public $id;
    public $title;
    public $author;
    public $created_at;
    public $body;
    public $category;

    public function __construct($db) {
        $this->conn = $db;
    }

    function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    function create() {
        $query = "INSERT INTO " . $this->table_name . " SET title=:title, author=:author, body=:body, category=:category";
        $stmt = $this->conn->prepare($query);
        $this->title=htmlspecialchars(strip_tags($this->title));
        $this->author=htmlspecialchars(strip_tags($this->author));
        $this->body=htmlspecialchars(strip_tags($this->body));
        $this->category=htmlspecialchars(strip_tags($this->category));
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":author", $this->author);
        $stmt->bindParam(":body", $this->body);
        $stmt->bindParam(":category", $this->category);
        if($stmt->execute()) { return true; }
        return false;
    }

    // --- ASEGÚRATE DE QUE ESTO ESTÉ AQUÍ ABAJO ---
    function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET title = :title, author = :author, body = :body, category = :category
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $this->title=htmlspecialchars(strip_tags($this->title));
        $this->author=htmlspecialchars(strip_tags($this->author));
        $this->body=htmlspecialchars(strip_tags($this->body));
        $this->category=htmlspecialchars(strip_tags($this->category));
        $this->id=htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':author', $this->author);
        $stmt->bindParam(':body', $this->body);
        $stmt->bindParam(':category', $this->category);
        $stmt->bindParam(':id', $this->id);
        if($stmt->execute()) { return true; }
        return false;
    }

    function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id=htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);
        if($stmt->execute()) { return true; }
        return false;
    }
} // <--- Esta es la última llave que cierra la clase
?>