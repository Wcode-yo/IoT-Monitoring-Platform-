
<?php
try {
    $con = mysqli_connect("database", "iot_user", "iot_password", "iot_platform");

} catch (Exception $e) {
    echo "Erreur de connexion". $e->getMessage();
    exit(); 
}

$Query = "SELECT Devices.*, location.Nom AS lieu
              FROM Devices
              JOIN location ON Devices.location_id = location.id
              ORDER BY Devices.id";
    $result = mysqli_query($con, $Query);
?>

    

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="equipements">
<div class="d-flex gap-3 ms-12">
    <a href="index.php">Dashboard</a>
    <a href="creat.php">Équipements</a>
</div>
    <main class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-5">
            <h1>Liste des équipements</h1>
            <button type="button" class="btn-solid theme-success" >+ Ajouter</button>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Nom</th>
                        <th scope="col">Numéro de série</th>
                        <th scope="col">État</th>
                        <th scope="col">Lieu</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["NOM"]); ?></td>
                            <td><?php echo htmlspecialchars($row["Numero_de_serie"]); ?></td>
                            <td><?php echo htmlspecialchars($row["Etat"]); ?></td>
                            <td><?php echo htmlspecialchars($row["lieu"]); ?></td>
                            <td>
                                <div class="d-flex gap-3">   <a href="edit.php?id=<?php echo $row['id']; ?>"class="btn btn-primary">Modifier</a>
</a>           
                                 <button type="button" class="btn-subtle theme-danger" >Supprimer</button>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
