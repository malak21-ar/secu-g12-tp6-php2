<?php
session_start();   // on récupère la session pour modifier $persons (slide 125)

//(slide 77/78 : $_SERVER)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom    = trim($_POST['nom']);       // $_POST récupère les champs (slide 91/93), trim enlève les espaces (slide 130)
    $prenom = trim($_POST['prenom']);
    $points = $_POST['points'];

    // on vérifie que rien n'est vide (condition, slide 67 / opérateurs, slide 66)
    if ($nom !== '' && $prenom !== '' && is_numeric($points)) {
        // on rajoute une personne à la fin du tableau (slide 64)
        // (int) : conversion en entier (slide 62, casting)
        $_SESSION['persons'][] = ["nom" => $nom, "prenom" => $prenom, "points" => (int)$points];
    }
}
header('Location: index.php');   
exit;