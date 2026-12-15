<?php
// Model: food menu (table: foods)
class Food {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // all food items
    public function all() {
        $result = $this->conn->query("SELECT * FROM foods ORDER BY id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // only foods that are available (customer menu)
    public function available() {
        $result = $this->conn->query("SELECT * FROM foods WHERE available = 1 ORDER BY id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // a few available items for the home page
    public function popular($limit) {
        $stmt = $this->conn->prepare("SELECT * FROM foods WHERE available = 1 ORDER BY id LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // one food item, or null
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM foods WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // number of food items (for the dashboard)
    public function count() {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM foods");
        return $result->fetch_assoc()["total"];
    }

    public function create($name, $category, $price, $description, $image, $available) {
        $stmt = $this->conn->prepare(
            "INSERT INTO foods (food_name, category, price, description, image, available) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdssi", $name, $category, $price, $description, $image, $available);
        $stmt->execute();
    }

    public function update($id, $name, $category, $price, $description, $image, $available) {
        $stmt = $this->conn->prepare(
            "UPDATE foods SET food_name = ?, category = ?, price = ?, description = ?, image = ?, available = ? WHERE id = ?");
        $stmt->bind_param("ssdssii", $name, $category, $price, $description, $image, $available, $id);
        $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM foods WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
?>
