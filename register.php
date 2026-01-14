<?php
include_once 'dbecommerce.php';

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

if(!$username || !$email || !$password){
    echo json_encode(array('message' => 'required field is empty'));
} else {
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    
    if($check->num_rows > 0){
        echo json_encode(array('message' => 'email already registered'));
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
        $execute = mysqli_query($conn, $query);
        
        if ($execute){
            echo json_encode(array('message'=>'register success'));
        } else {
            echo json_encode(array('message'=>'failed'));
        }
    }
}
?>