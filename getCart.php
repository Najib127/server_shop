<?php
include_once 'dbecommerce.php';

$user_id = $_GET['user_id'];

$query = "SELECT cart.id, product_items.name, product_items.price, product_items.image, cart.quantity 
          FROM cart 
          JOIN product_items ON cart.product_id = product_items.id 
          WHERE cart.user_id = ?";

$stat = $conn->prepare($query);
$stat->bind_param("i", $user_id);
$stat->execute();
$stat->bind_result($id, $name, $price, $image, $quantity);
$arraycart = array();

while($stat->fetch()){
    $data = array();
    $data['cart_id'] = $id;
    $data['name'] = $name;
    $data['price'] = $price;
    $data['image'] = $image;
    $data['quantity'] = $quantity;
    
    array_push($arraycart, $data);
}

echo json_encode($arraycart);
?>