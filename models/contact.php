<?php
class Contact {
    private $conn;
    private $table = "contact_messages";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function saveContact($name, $email, $phone, $subject, $message) {
        $query = "INSERT INTO {$this->table} (name, email, phone, subject, message)
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$name, $email, $phone, $subject, $message]);
    }
}
?>
