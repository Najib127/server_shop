<?php
include_once 'dbecommerce.php';

$user_id = $_POST['user_id'];
$product_id = $_POST['product_id'];

if(!$user_id || !$product_id){
    echo json_encode(array('message' => 'required field is empty'));
} else {
    $check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id=? AND product_id=?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $check->store_result();
    
    if($check->num_rows > 0){
        $check->bind_result($cart_id, $qty);
        $check->fetch();
        $new_qty = $qty + 1;
        
        $update = $conn->prepare("UPDATE cart SET quantity=? WHERE id=?");
        $update->bind_param("ii", $new_qty, $cart_id);
        if($update->execute()){
            echo json_encode(array('message'=>'added to cart'));
        } else {
            echo json_encode(array('message'=>'failed to update'));
        }
    } else {
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $insert->bind_param("ii", $user_id, $product_id);
        if ($insert->execute()){
            echo json_encode(array('message'=>'added to cart'));
        } else {
            echo json_encode(array('message'=>'failed'));
        }
    }
}
?>