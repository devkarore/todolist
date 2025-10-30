<?php

/** 
 * Génère le contenu HTML correspondant à une tache 
 * */ 
function GENERER_HTML_TACHE(array $maTache){
    // On ouvre le buffer de sortie de php
    ob_start();
    ?>
    <a href="#" class="tache card my-3 p-3">
        <div class="d-flex justify-content-between">
            <h6 class="titreTache"><?= $maTache['titre'] ?></h6>
            <div>
                <img src="/images/pencil_icon.png" class="modifierTache" data-tache="<?= $maTache['id']?>">
                <img src="/images/trash.svg" class="supprimerTache img-svg" data-tache="<?= $maTache['id']?>" data-etat="<?= $maTache['id_etat']?>">
            </div>
        </div>
        <p><?= $maTache['description'] ?></p>
        <div class="d-flex justify-content-between">
            <div class="tempsPasse mx-2">
                Temps passé : <?= $maTache['temps_passe'] ?>h
            </div>
            <div class="estimation mx-2">
                Estimation : <?= $maTache['estimation'] ?>h
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <img src="/images/fleche.png" data-direction="precedent" data-tache="<?= $maTache['id']?>" class="fleche previous img-fluid"/>
            <img src="/images/fleche.png" data-direction="suivant"  data-tache="<?= $maTache['id']?>" class="fleche img-fluid"/>
        </div>

    </a>
    <?php
    // on stocke le contenu de l'OB dans une variable et on nettoie l'OB
    $tacheHTML = ob_get_clean();
    //ob_end_flush();
    return $tacheHTML;
}

/**
 * Renvoi un objet de la classe mysqli permettant d'intéragir avec la base de données.
 */
function GET_DATABASE(){
    $database = new mysqli("mysql-osengo-todolist-carole.alwaysdata.net", "436427", "662PGhPz1u", "osengo-todolist-carole_bdd");
    mysqli_set_charset($database, "utf8mb4");
    return $database; 
}

/**
 * Utilise l'id du scrumboard pour calculer le taux de completion et renvoyer le pourcentage + le nombre de taches terminées.
 */
function GET_POURCENTAGE_COMPLETION(int $id_scrumboard){
    $database = GET_DATABASE();
    // CALCUL DU TAUX DE COMPLETION
    // Ici on compte le nb de tâche du scrumboard en cours d'itération
    // On execute la requête, on met le résultat dans un tableau associatif, et on prend la clé "totalTache" du tableau associatif
    $nbTachesTotal = $database->execute_query("SELECT COUNT(*) as totalTache
    FROM tache 
    INNER JOIN etat ON etat.id = tache.id_etat 
    INNER JOIN scrumboard ON scrumboard.id = etat.id_scrumboard 
    WHERE scrumboard.id = ?
    AND tache.status = 1;", array(
        $id_scrumboard
    ))->fetch_assoc()['totalTache'];

    // Cette fois on lui demande le nb de tâche qui ont un état "Terminée"
    // Et on lui demande le champ "totalTacheTerminee" dans le tableau associatif
    $nbTachesTerminees = $database->execute_query("SELECT COUNT(*) as totalTacheTerminee
    FROM tache 
    INNER JOIN etat ON etat.id = tache.id_etat 
    INNER JOIN scrumboard ON scrumboard.id = etat.id_scrumboard 
    WHERE scrumboard.id = ?
    AND tache.status = 1 
    AND etat.libelle = \"Terminée\";", array(
        $id_scrumboard
    ))->fetch_assoc()['totalTacheTerminee'];

    
    if($nbTachesTerminees > 0) {
    $pourcentage = round(($nbTachesTerminees / $nbTachesTotal) * 100);
    } else {
        $pourcentage = 0;
    }

    return array(
        "nbTachesTerminees" => $nbTachesTerminees,
        "pourcentage" => $pourcentage
    );
}

/**
 * Formate une date au format jj/mm/AAAA ou renvoie une chaine vode si date nulle
 */
function FORMAT_DATE($date_a_convertir){
    //FORMATAGE DE LA DATE
    // Si on a une date non null alors on la formate au format dd/mm/YYYY
    if($date_a_convertir != NULL) {
        $tableauDate = explode("-", $date_a_convertir);
        $nouveauFormatDeDate = implode("/", array_reverse($tableauDate));
    } else {
        // Sinon on met une chaîne vie à la place
        $nouveauFormatDeDate = "";
    }
    return $nouveauFormatDeDate;
}

/**
 * On donne un scrumboard en entrée et on récupère son contenu HTML en sortie
*/
function GENERER_HTML_SCRUMBOARD(array $monScrumboard){
     $ratioCompletion = GET_POURCENTAGE_COMPLETION($monScrumboard['id']);
     ob_start();
    ?>
    <!-- On prévoit environ un quart de page par scrumboard -->
    <div class="col-12 col-md-6 col-lg-3 my-3">
        <a href="scrumboard.php?id_scrumboard=<?= $monScrumboard['id'] ?>" class="itemScrumboard card transparent h-100 d-flex flex-column justify-content-between ps-2">
            <h3><?= $monScrumboard['nomProjet'] ?></h3>
            <h4 class="text-end"><?= FORMAT_DATE($monScrumboard['deadline']) ?></h4>
            <?php
            // Calcul du pourcentage d'avancement
            if($ratioCompletion['nbTachesTerminees'] > 0) {                
                ?>
                <!-- Barre de progression -->
                <div>
                    <div class="progress-text">
                        Progression :
                    </div>
                    <div class="progress-container">
                        <div class="progress-bar-custom" style="width: <?= $ratioCompletion['pourcentage'] ?>%;">
                            <?= $ratioCompletion['pourcentage'] ?>%
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </a>
    </div>
    <?php
    $scrumboardHTML = ob_get_clean();
    return $scrumboardHTML;
}

/**
 * On donne en entrée de l'id de l'utilisateur et on récupère la liste de ses scrumboards en sortie 
 */
function GET_LISTE_SCRUMBOARDS_USER(int $id_utilisateur){
    $database = GET_DATABASE();
    // On va lui lister les tableaux qui : 
    // - ont été créés par lui (champ id_user_create)
    // - contiennent des tâches sur lesquelles l'utilisateur est affecté (table tache_utilisateur)
    $listeScrumboards = $database->execute_query("SELECT DISTINCT s.* 
    FROM scrumboard s 
    INNER JOIN etat e ON e.id_scrumboard = s.id 
    LEFT JOIN tache t ON t.id_etat = e.id 
    LEFT JOIN tache_utilisateur tu ON tu.id_tache = t.id 
    WHERE s.id_user_create = ? 
    OR t.id_user_create = ?
    OR tu.id_utilisateur = ?", array(
        $id_utilisateur,
        $id_utilisateur,
        $id_utilisateur
    ));
    return $listeScrumboards;
}