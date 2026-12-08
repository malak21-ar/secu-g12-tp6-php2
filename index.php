<?php
session_start();   // on ouvre la session pour garder $persons entre les pages (slide 125)

// tableau associatif $persons (slide 64)
if (!isset($_SESSION['persons'])) {   // isset (slide 130) + condition (slide 67)
    $_SESSION['persons'] = [
        ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        ["nom" => "nom3", "prenom" => "prenom3", "points" => 15],
    ];
}
$persons = $_SESSION['persons'];   // affectation (slide 60)

$lignes = count($persons);   // count : nombre de lignes (slide 65)
$points = array_sum(array_column($persons, 'points'));   // fonctions natives (slide 129/130) : total des points
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
     <table id="table" border="1">
       <tr>
         <th class="col_number">N°</th>
         <th class="col_text">Nom</th>
         <th class="col_text">Prénom</th>
         <th class="col_number">Points</th>
         <th class="col_chkbox">Select</th>
       </tr>
       <?php
       // foreach : on parcourt $persons, une ligne <tr> par personne (slide 69/70/71)
       // php mélangé avec le html (slide 27)
       foreach ($persons as $i => $p) { ?>
       <tr class="row">
         <td class="col_number"><?php echo $i + 1; ?></td>
         <td class="col_text"><?php echo htmlspecialchars($p['nom']); ?></td>
         <td class="col_text"><?php echo htmlspecialchars($p['prenom']); ?></td>
         <td class="col_number"><?php echo $p['points']; ?></td>
         <td class="col_chkbox"><input type="checkbox"></td>
       </tr>
       <?php } ?>
     </table>
     <div id="container_summary">
         <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
         <p id="p2"></p>
         <p id="p3">Total point(s)= <?php echo $points; ?></p>
     </div>
     <div id="container_btn">
         <!-- chaque bouton = un lien vers une autre page php -->
         <a class="btn-consol" href="dataJson.php">Console Tableau</a>
         <a class="btn-del" href="formDelete.php">Supprimer</a>
         <a class="btn-add" href="formAdd.php">Ajouter</a>
     </div>
    </div>
</body>
</html>