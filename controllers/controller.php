<?php
include_once __DIR__ . "/../models/query.php";
include_once __DIR__ . "/../models/contact.php";

class AssignmentController {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }


public function packages() {
    $packageModel = new Assignment($this->conn);
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $packages = $packageModel->getPackage($search);

    foreach ($packages as &$package) {
        if (!empty($package['package_contains'])) {
            $package['package_contains'] = array_map('trim', explode(',', $package['package_contains']));
        } else {
            $package['package_contains'] = [];
        }
    }

    return $packages;
}



public function reviews() {
    $reviewModel = new Assignment($this->conn);
    $review = $reviewModel->getReview();
    return $review;
}


}

?>
