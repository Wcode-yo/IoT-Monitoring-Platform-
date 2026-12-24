<?php

require_once "connect.php";
$query_total = "SELECT COUNT(*) AS total_devices FROM Devices";
$query_en_ligne = "SELECT COUNT(*) AS en_ligne FROM Devices WHERE Etat = 'En ligne'";
$query_hors_ligne = "SELECT COUNT(*) AS hors_ligne FROM Devices WHERE Etat = 'Hors ligne'";
$query_maintenance = "SELECT COUNT(*) AS en_maintenance FROM Devices WHERE Etat = 'En maintenance'";

try {
    $con = mysqli_connect("database", "iot_user", "iot_password", "iot_platform");

    $result_total = mysqli_query($con, $query_total);
    $result_en_ligne = mysqli_query($con, $query_en_ligne);
    $result_hors_ligne = mysqli_query($con, $query_hors_ligne);
    $result_maintenance = mysqli_query($con, $query_maintenance);
} catch (Exception $e) {
    echo "Erreur de connexion ou de requête". $e->getMessage();
    exit();
}

$row_total = mysqli_fetch_assoc($result_total);
$row_en_ligne = mysqli_fetch_assoc($result_en_ligne);
$row_hors_ligne = mysqli_fetch_assoc($result_hors_ligne);
$row_maintenance = mysqli_fetch_assoc($result_maintenance);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css">
</head>
<body class="container">
<div class="d-flex gap-3">
    <a href="Dashboard.php">Dashboard</a>
    <a href="index.php">Équipements</a>
</div>
    <section id="dashboard" class="row row-cols-2 lg:row-cols-4 g-4 text-center my-5">
        <div class="card p-4">
            Total équipements
            <strong id="total_devices" class="h2 mb-0" style="color: #1657b8">
                <?php echo $row_total["total_devices"]; ?>
            </strong>
        </div>

        <div class="card p-4">
            En ligne
            <strong id="en_ligne" class="h2 mb-0" style="color: #087253">
                <?php echo $row_en_ligne["en_ligne"]; ?>
            </strong>
        </div>

        <div class="card p-4">
            Hors ligne
            <strong id="hors_ligne" class="h2 mb-0" style="color: #be263e">
                <?php echo $row_hors_ligne["hors_ligne"]; ?>
            </strong>
        </div>

        <div class="card p-4">
            En maintenance
            <strong id="en_maintenance" class="h2 mb-0" style="color: #a35600">
                <?php echo $row_maintenance["en_maintenance"]; ?>
            </strong>
        </div>
    </section>


</body>
</html>
