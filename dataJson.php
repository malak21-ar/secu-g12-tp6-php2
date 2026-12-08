<?php
session_start();   // pour récupérer $persons créé dans index.php (slide 125)
$persons = $_SESSION['persons'] ?? [];
$lignes  = count($persons);   // (slide 65)
$points  = array_sum(array_column($persons, 'points'));   // fonctions natives (slide 129/130)

// json_encode : les 3 variables dans un seul JSON (slide 131)
$json = json_encode(["data" => $persons, "lignes" => $lignes, "points" => $points]);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
      <div class="form_page">
        <div class="json_box"><?php echo htmlspecialchars($json); ?></div>
        <a href="index.php" class="btn-blue">Retour</a>
      </div>
    </div>
</body>
</html>