<?php
session_start();   // (slide 125)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {   // (slide 77/78)
    $id = (int)$_POST['id'];   // id saisi dans le formulaire (slide 91/93), casting en entier (slide 62)
    $index = $id - 1;          // le tableau commence à 0 mais l'affichage à 1

    // on supprime seulement si la ligne existe (isset slide 130, condition slide 67)
    if (isset($_SESSION['persons'][$index])) {
        unset($_SESSION['persons'][$index]);   // unset supprime la case
        // array_values remet les index 0,1,2... sans trou (slide 65)
        $_SESSION['persons'] = array_values($_SESSION['persons']);
    }
}
header('Location: index.php');   // retour à l'accueil (énoncé TP6, slide 8)
exit;