<?php
// Model: orders (tables: orders and order_items)
class Order {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // all orders, newest first, with the customer name
    public function all() {
        $sql = "SELECT orders.*, users.full_name
                FROM orders
                LEFT JOIN users ON users.id = orders.user_id
                ORDER BY orders.id DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // orders of one customer, newest first (customer: My Orders)
    public function byCustomer($userId) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // one order of this customer, or null (customer: Order Success page)
    public function findForCustomer($id, $userId) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // new order, returns the new order id (customer: Place Order)
    public function create($userId, $totalPrice, $note) {
        $stmt = $this->conn->prepare(
            "INSERT INTO orders (user_id, total_price, status, note, order_date, order_time)
             VALUES (?, ?, 'Pending', ?, CURDATE(), CURTIME())");
        $stmt->bind_param("ids", $userId, $totalPrice, $note);
        $stmt->execute();
        return $this->conn->insert_id;
    }

    // one food line inside an order
    public function addItem($orderId, $foodId, $foodName, $price, $qty) {
        $stmt = $this->conn->prepare(
            "INSERT INTO order_items (order_id, food_id, food_name, price, qty) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisdi", $orderId, $foodId, $foodName, $price, $qty);
        $stmt->execute();
    }

    // the newest few orders (for the dashboard)
    public function recent($limit) {
        $stmt = $this->conn->prepare(
            "SELECT orders.*, users.full_name
             FROM orders
             LEFT JOIN users ON users.id = orders.user_id
             ORDER BY orders.id DESC LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // the foods inside one order
    public function items($orderId) {
        $stmt = $this->conn->prepare("SELECT food_name, qty FROM order_items WHERE order_id = ?");
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // dashboard numbers
    public function countToday() {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM orders WHERE order_date = CURDATE()");
        return $result->fetch_assoc()["total"];
    }

    public function countPending() {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM orders WHERE status = 'Pending'");
        return $result->fetch_assoc()["total"];
    }

    public function countDeliveredToday() {
        $result = $this->conn->query(
            "SELECT COUNT(*) AS total FROM orders WHERE status = 'Delivered' AND order_date = CURDATE()");
        return $result->fetch_assoc()["total"];
    }

    // admin can only deliver an order that the kitchen marked Ready
    public function markDelivered($id) {
        $stmt = $this->conn->prepare("UPDATE orders SET status = 'Delivered' WHERE id = ? AND status = 'Ready'");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
?>
