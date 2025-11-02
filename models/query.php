<?php
class Assignment {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getPackage($search = '') {
    $search = $this->conn->real_escape_string($search);

    $sql = "SELECT tp.package_name AS name,
                   tp.price, 
                   tp.destination, 
                   tp.country, 
                   tp.days, 
                   tp.image, 
                   GROUP_CONCAT(pd.detail_name ORDER BY pd.id SEPARATOR ', ') AS package_contains
            FROM travel_packages AS tp
            LEFT JOIN package_details AS pd ON tp.id = pd.package_id";

    if (!empty($search)) {
        $sql .= " WHERE tp.package_name LIKE '%$search%' 
                  OR tp.destination LIKE '%$search%' 
                  OR tp.country LIKE '%$search%'";
    }

    $sql .= " GROUP BY tp.id";

    $result = $this->conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}


    public function getReview() {
        $result = $this->conn->query("SELECT traveler_name, location, review_text, rating, image FROM travel_reviews;
                                    ");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
   
}
?>
