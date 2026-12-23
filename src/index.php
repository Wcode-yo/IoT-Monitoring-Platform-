<?php

$host = "database";
$user = "iot_user";
$password = "iot_password";
$dbName = "iot_platform";

try {

    $con = mysqli_connect($host, $user, $password, $dbName);

    mysqli_set_charset($con, "utf8mb4");

    $Query = "SELECT * FROM location";

    $result = mysqli_query($con, $Query);

} catch (mysqli_sql_exception $e) {

    echo "Erreur de connexion ou de requête";
    exit();

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>IoT Platform</title>
</head>

<body>

    <h1>Liste des équipements</h1>

    <?php
    while ($row = mysqli_fetch_assoc($result)) {

        echo htmlspecialchars($row["Nom"]);
        echo "<br>";

    }
    ?>

</body>

</html>