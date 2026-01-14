<?php
include_once 'dbecommerce.php';

$name = $_POST['name'];
$price = $_POST['price'];
$promo = $_POST['promo'];
$description = $_POST['description'];
$images = $_POST['images'];
$stock = $_POST['stock'];
$vendors = $_POST['vendors'];
$category = $_POST['category'];

if(!$name || !$price || !$promo || !$description || !$images || !$stock || !$vendors || !$category){
    echo json_encode(array('message' => 'required field is empty'));
} else {
    $query = "INSERT INTO product_items (name, price, promo, description, images, stock, vendors, category) VALUES ('$name', '$price', '$promo', '$description','$images', '$stock', '$vendors', '$category')";
    $execute = mysqli_query($conn, $query);
    if ($execute){
        echo json_encode(array('message'=>'new product successfully added'));
    } else {
        echo json_encode(array('message'=>'failed'));
    }
}
?>