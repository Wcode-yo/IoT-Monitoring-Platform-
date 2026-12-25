<?php
require_once "connect.php";
if (isset($_POST["id"])) {

    $id = $_POST["id"];

$query = "DELETE FROM Devices WHERE id = ?";
$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $id)
    mysqli_stmt_execute($stmt)
    header("Location: index.php");
    exit();
}
?>