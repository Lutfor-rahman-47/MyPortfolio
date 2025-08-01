<?php
$correctUsername = "admin";
$correctPassword = "password123";
$Username=$_POST['username'];
$Password=$_POST['password'];

if($Username === $correctUsername && $Password === $correctPassword) {
    echo "Login successful!";
} else {
    echo "Invalid username or password.";
}
?>