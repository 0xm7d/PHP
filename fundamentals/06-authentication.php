<?php
$registeredEmail = "admin@shop.com";
$registeredPassword = "Admin123";
$inputEmail = "admin@shop.com";
$inputPassword = "Admin123";
$isBlocked = false;
$role = "admin";
$attempts = 2;
$maxAttempts = 3;
if($attempts >= $maxAttempts){
    echo "Too many attempts";
}
elseif($isBlocked === true){
    echo "Account blocked";
}
elseif($registeredEmail !== $inputEmail){
    echo "Invalid credentials";
}
elseif($registeredPassword !== $inputPassword){
    echo "Invalid credentials";
}
elseif($registeredEmail === $inputEmail && $registeredPassword === $inputPassword && $role === "admin"){
    echo "Admin Dashboard";
}
elseif($role === "user"){
    echo "User Dashboard";
}
else{
    echo "Access denied";
}

