<?php
$message="";
if(isset($_GET['message'])){
    $message = htmlentities($_GET['message']); 
    $success = htmlentities($_GET['success']);
}
session_start();
session_destroy();
http_response_code(200);
header("Location: ".$router->url('home')."?message=$message"."&success=$success");