<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/library/functions.inc.php');
$database = GET_DATABASE();

$tache = $database->execute_query("SELECT s.id as id_scrumboard, t.id_etat 
    FROM scrumboard s 
    INNER JOIN etat e ON e.id_scrumboard = s.id
    INNER JOIN tache t ON t.id_etat = e.id
    WHERE t.id = ?", array($_POST['id_tache']))->fetch_assoc();

// On veut tous les états de ce scrumboard
$listeEtats = $database->execute_query("SELECT * 
    FROM etat 
    WHERE id_scrumboard = ? 
    ORDER BY position", array(
    $tache['id_scrumboard']
    ))->fetch_all(MYSQLI_ASSOC);

$indexActuelDeLaTache = NULL;
foreach($listeEtats as $index => $etatDuScrumboard){
    // On compare l'id de l'état avec celui en cours dans la boucle pour trouver la position dans le tableau de l'état auquel est la tache
    if($etatDuScrumboard['id'] == $tache['id_etat']){
        $indexActuelDeLaTache = $index;
    }
}

if($_POST['direction'] == "precedent") {
    // Le nouvel index sera laissé à 0 si il est déjà à zéro, sinon il sera diminué de 1
    $nouvelIndex = ($indexActuelDeLaTache != 0) ? $indexActuelDeLaTache - 1 : $indexActuelDeLaTache;
} else {
    $nombreDEtatsDansMonTableau = count($listeEtats);
    // Le nouvel index sera laissé tel quel si il est égal au nombre de colonnes - 1
    // Sinon il sera incrémenté de 1
    $nouvelIndex = ($indexActuelDeLaTache != $nombreDEtatsDansMonTableau - 1) ? $indexActuelDeLaTache + 1 : $indexActuelDeLaTache;
}

// Je prends l'état situé au nouvel index calculé dans le tableau des états
$nouvelEtat = $listeEtats[$nouvelIndex];

$database->execute_query("UPDATE tache 
SET id_etat = ? 
WHERE id = ?", array($nouvelEtat['id'], $_POST['id_tache']));

echo json_encode(array("id_nouvel_etat" => $nouvelEtat['id']));