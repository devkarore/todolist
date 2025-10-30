<?php
include('includes/header.inc.php');
$database = GET_DATABASE();

if(array_key_exists('id_utilisateur', $_SESSION)) {
    if(!array_key_exists('id_scrumboard', $_GET)) {
        // Partie création puisqu'on n'a pas d'ID
        if(!empty($_POST)) {
            // ici on force le champ deadline à prendre la valeur NULL si il n'est pas renseigné dans le formulaire
            // Parce que la base de donnée n'admet pas qu'un champ de type DATE prenne la valeur "" 
            if($_POST['deadline'] == '') {
                $_POST['deadline'] = NULL;
            }
            // On prépare la requête d'insertion du scrumboard
            $stmt = $database->prepare("INSERT INTO scrumboard (nomProjet, deadline, id_user_create, date_create) 
            VALUES (?, ?, ?, ?)");
            $dateDuJour = date('Y-m-d');
            $stmt->bind_param("ssis", 
                $_POST['nomProjet'],
                $_POST['deadline'],
                $_SESSION['id_utilisateur'], 
                $dateDuJour
            );
            if($stmt->execute()) {
                // Ici on sait que l'insertion du scrumboard a fonctionné donc on insère ses états
                // On lui passe trois tableaux de valeurs dans VALUES, pour les trois états par défaut
                $stmtEtat = $database->prepare("INSERT INTO etat (libelle, position, id_scrumboard, id_user_create, date_create) 
                VALUES (?, ?, ?, ?, ?), 
                (?, ?, ?, ?, ?), 
                (?, ?, ?, ?, ?)");

                // Assignation de variable
                $afaire = "A faire";
                $encours = "En cours";
                $terminee = "Terminée";
                $position1 = 1;
                $position2 = 2;
                $position3 = 3;
                $id_scrumboard = $stmt->insert_id;
                // Assignation des paramètres. On est obligé de passer par des variables pour envoyer les paramètres dans la requête...
                $stmtEtat->bind_param("siiissiiissiiis", 
                    $afaire,
                    $position1,
                    $id_scrumboard,
                    $_SESSION['id_utilisateur'], 
                    $dateDuJour,
                    $encours,
                    $position2,
                    $id_scrumboard,
                    $_SESSION['id_utilisateur'], 
                    $dateDuJour,
                    $terminee,
                    $position3,
                    $id_scrumboard,
                    $_SESSION['id_utilisateur'], 
                    $dateDuJour
                );
                // Enfin on exécute la requête qui va insérer les trois états
                $stmtEtat->execute();
                // Et on redirige vers le scrumboard que l'on vient de créer :) 
                header('Location: scrumboard.php?id_scrumboard=' . $id_scrumboard);
            } else {
                echo "Insertion echouée, gros nullos";
            }
        }
        ?>
        <div class="container my-5">
            <div class="row">
                <div class="col-12 col-md-6 offset-md-3">
                    <h1 class="text-center mb-4">Créer un scrumboard</h1>
                    <div class="card p-4 transparent">
                        <form action="/scrumboard.php" method="POST" name="scrumboard">
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <div class="form-group my-3">
                                        <label for="nomProjet">Nom du projet</label>
                                        <input required="required" type="text" name="nomProjet" id="nomProjet" class="form-control"/>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-group my-3">
                                        <label for="deadline">Deadline</label>
                                        <!-- L'attribut min permet de verrouiller les dates précédentes -->
                                        <input type="date" min="<?= date('Y-m-d') ?>" name="deadline" id="deadline" class="form-control"/>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center justify-content-md-end">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php
    } else {
        // Partie consultation
        $scrumboard = $database->execute_query("SELECT * 
        FROM scrumboard 
        WHERE id = ? ", array(
            $_GET['id_scrumboard']
        ))->fetch_assoc();


        //FORMATTAGE DE LA DATE
        // Si on a une deadline précisée en base alors on la formate au format dd/mm/YYYY
        if($scrumboard['deadline'] != NULL) {
            $tableauDate = explode("-", $scrumboard['deadline']);
            $nouveauFormatDeDate = implode("/", array_reverse($tableauDate));
        } else {
            // Sinon on met une chaîne vie à la place
            $nouveauFormatDeDate = "";
        }


        // CALCUL DU TAUX DE COMPLETION
        // Ici on compte le nb de tâche du scrumboard en cours d'itération
        // On execute la requête, on met le résultat dans un tableau associatif, et on prend la clé "totalTache" du tableau associatif
        $nbTachesTotal = $database->execute_query("SELECT COUNT(*) as totalTache
        FROM tache 
        INNER JOIN etat ON etat.id = tache.id_etat 
        INNER JOIN scrumboard ON scrumboard.id = etat.id_scrumboard 
        AND scrumboard.id = ?;", array(
            $scrumboard['id']
        ))->fetch_assoc()['totalTache'];

        // Cette fois on lui demande le nb de tâche qui ont un état "Terminée"
        // Et on lui demande le champ "totalTacheTerminee" dans le tableau associatif
        $nbTachesTerminees = $database->execute_query("SELECT COUNT(*) as totalTacheTerminee
        FROM tache 
        INNER JOIN etat ON etat.id = tache.id_etat 
        INNER JOIN scrumboard ON scrumboard.id = etat.id_scrumboard 
        AND scrumboard.id = ? 
        AND etat.libelle = \"Terminée\";", array(
            $scrumboard['id']
        ))->fetch_assoc()['totalTacheTerminee'];


        ?>
        <!-- EN-TÊTE DU SCRUMBOARD  -->
        <div class="container my-3 card transparent p-2">
            <div class="row">
                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                    <h1><?= $scrumboard['nomProjet'] ?></h1>
                </div>
                <div class="col-12 col-md-4 ">
                    <?php
                    // Calcul du pourcentage d'avancement
                    if($nbTachesTerminees > 0) {
                        $pourcentage = round(($nbTachesTerminees / $nbTachesTotal) * 100);
                        ?>
                        <!-- Barre de progression -->
                        <div>
                            <div class="progress-text">
                                Progression :
                            </div>
                            <div class="progress-container">
                                <div class="progress-bar-custom" style="width: <?= $pourcentage ?>%;">
                                    <?= $pourcentage ?>%
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                    <h4>Livraison : <?= $nouveauFormatDeDate ?></h4>
                </div>
            </div>
        </div>
        <!-- FIN DE L'EN-TÊTE -->
        <?php
        
        ?>

        <!-- DÉBUT DE LA LISTE DES ÉTATS -->
        <!-- On met un overflow automatique sur l'axe X icci pour permettre de scroller horizontalement si on a beaucoup d'états -->
        <div class="container overflow-x-auto">
            <!-- DÉBUT D'UN ÉTAT -->
            <div class="card transparent etat">
                <!-- Dans l'en-tête, on sépare le nom de la tâche du nombre de tâches en les alignant et en les collant de part et d'autre -->
                <div class="enteteEtat d-flex justify-content-between align-items-center">
                    <h5 class="d-inline-block">A faire</h5>
                    <h5>3 Tâche(s)</h5>
                </div>
                <!-- DÉBUT DE LA LISTE DES TÂCHES DANS L'ÉTAT EN COURS -->
                <div class="listeTaches">
                    <!-- DÉBUT D'UNE SEULE TÂCHE -->
                    <a href="#" class="tache card my-3 p-3">
                        <h6 class="titreTache">TacheSurScrumboardCreate</h6>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugiat vero velit itaque porro excepturi suscipit.</p>
                        <div class="d-flex justify-content-between">
                            <div class="tempsPasse mx-2">
                                Temps passé : 0
                            </div>
                            <div class="estimation mx-2">
                                Estimation : 5
                            </div>
                        </div>
                    </a>
                    <!-- FIN DE LA TÂCHE -->
                </div>
                <!-- FIN DE LA LISTE DES TÂCHES DE L'ÉTAT EN COURS -->
            </div>
            <!-- FIN DE L'ÉTAT -->
        </div>
        <?php
    }
} else {
    ?>
    <div class="container my-5">
        <p class="text-white text-center">
            Vous n'êtes pas autorisés à consulter cette page.
        </p>
    </div>
    <?php
}
include('includes/footer.inc.php');
?>