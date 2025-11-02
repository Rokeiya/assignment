<?php
include_once __DIR__ . "/../models/contact.php";

class AssignmentController {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }


public function saveContact($name, $email, $phone, $subject, $message) {
        $contactModel = new Contact($this->conn);
        return $contactModel->saveContact($name, $email, $phone, $subject, $message);
    }



}

include('../config/database.php');

if (isset($_POST['submit'])) {
    $controller = new AssignmentController($conn);

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if ($controller->saveContact($name, $email, $phone, $subject, $message)) {
        echo "<script>alert('Message sent successfully!'); window.location.href='../index.php';</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again!'); window.history.back();</script>";
    }
}
?>
