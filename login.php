<?php
include_once 'dbecommerce.php';

$email = $_POST['email'];
$password = $_POST['password'];

if(!$email || !$password){
    echo json_encode(array('message' => 'required field is empty'));
} else {
    $stat = $conn->prepare("SELECT id, username, email, password FROM users WHERE email = ?");
    $stat->bind_param("s", $email);
    $stat->execute();
    $stat->bind_result($id, $username, $db_email, $db_password);
    
    if($stat->fetch()){
        if(password_verify($password, $db_password)){
            $data = array();
            $data['id'] = $id;
            $data['username'] = $username;
            $data['email'] = $db_email;
            $data['message'] = 'login success';
            echo json_encode($data);
        } else {
            echo json_encode(array('message' => 'wrong password'));
        }
    } else {
        echo json_encode(array('message' => 'user not found'));
    }
}
?>