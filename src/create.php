<?php
require_once "connect.php";

if (isset($_POST["nom"], $_POST["serie"], $_POST["etat"], $_POST["location_id"])) {

    $nom = $_POST["nom"];
    $serie = $_POST["serie"];
    $etat = $_POST["etat"];
    $location = $_POST["location_id"];
 $query = "INSERT INTO Devices (NOM, Numero_de_serie, Etat, location_id)
          VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($con, $query);

mysqli_stmt_bind_param($stmt, "sssi", $nom, $serie, $etat, $location);

mysqli_stmt_execute($stmt);
 header("Location: index.php");
  exit();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouvel équipement | iot_platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <form action="create.php" method="POST" class="card shadow-sm p-4 mx-auto col-lg-8">
            <h1 class="h4 mb-4">Nouvel équipement</h1>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="nom">Nom de l’équipement</label>
                    <input class="form-control" type="text" name="nom" id="nom" placeholder="Ex. Caméra IP" maxlength="50" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="serie">Numéro de série</label>
                    <input class="form-control" type="text" name="serie" id="serie" placeholder="Ex. SN006" maxlength="300" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="etat">État</label>
                    <select class="form-select" name="etat" id="etat" required>
                        <option value="">Choisir un état</option>
                        <option>En ligne</option>
                        <option>Hors ligne</option>
                        <option>En maintenance</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="location_id">Identifiant du lieu</label>
                    <input class="form-control" type="number" name="location_id" id="location_id" placeholder="Ex. 1" min="1" required>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="index.php" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-success">Enregistrer</button>
            </div>
        </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
