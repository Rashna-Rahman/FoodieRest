<?php
// Controller: Add Food
require "check-login.php";
require "models/Food.php";

$foodModel = new Food($conn);
$errors = [];
$message = "";
$foodName = $category = $price = $description = "";
$image = "burger.svg";
$available = true;

$categories = ["Burger", "Pizza", "Rice", "Chicken", "Snacks", "Drinks", "Desserts"];
$images = ["burger.svg" => "Burger", "pizza.svg" => "Pizza", "biryani.svg" => "Biryani",
           "chicken.svg" => "Chicken", "fries.svg" => "Fries", "coffee.svg" => "Coffee",
           "lemonade.svg" => "Juice", "cake.svg" => "Cake"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $foodName    = test_input($_POST["food_name"] ?? "");
    $category    = test_input($_POST["category"] ?? "");
    $price       = test_input($_POST["price"] ?? "");
    $description = test_input($_POST["description"] ?? "");
    $image       = test_input($_POST["image"] ?? "");
    $available   = isset($_POST["available"]);

    if ($foodName === "") {
        $errors[] = "Food name is required.";
    }
    if (!in_array($category, $categories)) {
        $errors[] = "Please select a category.";
    }
    if (!is_numeric($price) || $price <= 0) {
        $errors[] = "Price must be more than 0.";
    }
    if (!array_key_exists($image, $images)) {
        $errors[] = "Please select an image.";
    }

    if (count($errors) == 0) {
        $foodModel->create($foodName, $category, $price, $description, $image, $available ? 1 : 0);
        $_SESSION["message"] = $foodName . " added to the menu.";
        header("Location: admin-menu.php");
        exit;
    }
}

$active = "menu";
require "views/admin-add-food.php";
?>
