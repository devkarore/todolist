<?php
session_start();

require_once($_SERVER['DOCUMENT_ROOT'] . '/library/functions.inc.php');
$database = GET_DATABASE();


$dateDuJour = date('Y-m-d');

$stmt = $database->prepare("INSERT INTO tache (titre, description, estimation, temps_passe, position, id_etat, id_user_create, date_create) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssddiiis",
    $_POST['titre'], // " s "  dans bind_param position 1
    $_POST['description'],  // " s "  dans bind_param position 2
    $_POST['estimation'],  // " d "  dans bind_param position 3
    $_POST['temps_passe'],  // " d "  dans bind_param position 4
    $_POST['position'],  // " i "  dans bind_param position 5
    $_POST['id_etat'],  // " i "  dans bind_param position 6
    $_SESSION['id_utilisateur'], // " i "  dans bind_param position 7
    $dateDuJour // " s "  dans bind_param position 8
);
if($stmt->execute()) {
    $insertionReussie = true;
    $message = "Votre tache a bien été créée";
    // Ouverture du Buffer de sortie
   
    
    $tache = array(
        "id" => $stmt->insert_id,
        "titre" => $_POST['titre'],
        "description" => $_POST['description'],
        "temps_passe" => $_POST['temps_passe'],
        "estimation" => $_POST['estimation'],
        "id_etat" => $_POST['id_etat']
    );
    $nouvelleTacheHTML = GENERER_HTML_TACHE($tache);
    
} else {
    $insertionReussie = false;
    $message = "Une erreur est survenue.";
    $nouvelleTacheHTML = "";
}

echo json_encode(array(
    "insertionReussie" => $insertionReussie, 
    "message" => $message,
    "nouvelleTacheHTML" => $nouvelleTacheHTML
));