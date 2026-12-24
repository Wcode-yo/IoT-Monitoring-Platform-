<?php
try {
    $con = mysqli_connect("database", "iot_user", "iot_password", "iot_platform");

} catch (Exception $e) {
    echo "Erreur de connexion". $e->getMessage();
    exit(); 
}