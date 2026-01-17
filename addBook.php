<?php
include "db.php";

if (isset($_POST['save'])) {
    $title = $_POST['title'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO books (title, price, quantity)
            VALUES ('$title', '$price', '$quantity')";

    if ($conn->query($sql)) {
        echo "Book added successfully";
    } else {
        echo "Error adding book";
    }
}
?>

<form method="post">
    <input type="text" name="title" placeholder="Book Title" required>
    <input type="number" name="price" placeholder="Price" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <button type="submit" name="save">Save</button>
</form>
