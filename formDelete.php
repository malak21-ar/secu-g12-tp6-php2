<?php /* formulaire de suppression : envoie l'id à deletePerson.php avec POST (slide 79/93) */ ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
      <form class="form_page" method="post" action="deletePerson.php">
        <p><label class="form_label">ID:</label> <input type="number" name="id" min="1" class="form_field" required></p>
        <button type="submit" class="btn-blue">Supprimer</button>
        <a href="index.php" class="btn-blue">Annuler</a>
      </form>
    </div>
</body>
</html>