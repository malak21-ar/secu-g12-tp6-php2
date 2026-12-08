<?php /* formulaire d'ajout : envoie nom, prenom, points à addPerson.php avec method POST (slide 79/93) */ ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
      <form class="form_page" method="post" action="addPerson.php">
        <p><label class="form_label">Nom:</label> <input type="text" name="nom" class="form_field" required></p>
        <p><label class="form_label">Prénom:</label> <input type="text" name="prenom" class="form_field" required></p>
        <p><label class="form_label">Points:</label> <input type="number" name="points" class="form_field" required></p>
        <button type="submit" class="btn-blue">Ajouter</button>
       
        <a href="index.php" class="btn-blue">Annuler</a> 
      </form>
    </div>
</body>
</html>