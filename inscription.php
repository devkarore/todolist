
<!-- Mon code ICI :):) -->
    <?php 
    include('includes/header.inc.php');
    // var_dump($_POST);
    $message = '';
    // code qui ne s'exécute que lorsque le formulaire est envoyé
    if(!empty($_POST)){
        // Par défaut, on n'autorise pas l'insertion puis on vérifié que les champs sont bien remplis
        $autoriserInsertion = true;
        // On va itérer sur toutes les valeurs contenues dans $_POST
        foreach($_POST as $key => $value) {
            // Et si on a ne serait-ce qu'une seule valeur vide, ça nous suffit pour passer la variable à false
            if($value == ""){
                $autoriserInsertion = false;
            }
        }

        // Code qui ne s'exécute que si tous les champs sont bien remplis ($autoriserInsertion == true)
        if($autoriserInsertion){        
        $database = GET_DATABASE();
        
        $utilisateur = $database->execute_query("SELECT * FROM utilisateur WHERE login = ?", array(
            $_POST['login']
        ))->fetch_assoc();
        
        // Si on n'a trouvé aucun résultat en base, alors ça veut dire que login est disponible
        if($utilisateur == NULL) {
            // Ici on "hash" le mot de passe pour le crypter en base
            $hashed_password = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);  
            $stmt = $database->prepare("INSERT INTO utilisateur (nom, prenom, email, login, mot_de_passe)
            VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss",
                $_POST['nom'],
                $_POST['prenom'],
                $_POST['email'],
                $_POST['login'],
                $hashed_password
            );      
            if($stmt->execute()) {
                $message = "Votre compte a été créé avec succès. Vous pouvez vous connecter en cliquant sur le lien suivent : ";
                $message .= "<a href='/connexion.php' class='btn btn-primary'>Se connecter</a>";
            } else {
                $message = "Une erreur est survenue. Vauillez contacter votre webmaster ou réessayer ultérieurement.";
            }
        }else {
            $message = "Ce login existe déjà";
        }
    } else {
        $message = "Merci de bien renseigner tous les champs.";
    } // Fermeture du if($autoriserInsertion)
} // Fermeture du if(!empty($_POST))

    
    ?>
    
    

    <div class="container animate__animated animate__fadeInLeft">
        <h1 class="d-flex justify-content-center text-white pt-4">Formulaire d'inscription</h1>
        <div class="text-center">
        <p><?= $message?></p>
        </div>
        <div class="row">
            <div class="col-12 col-md-6 offset-md-3">
                <div class="card p-4">
                    <form action="/inscription.php" method="post" name="inscription">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="from-group my-3">
                                    <label for="nom">Votre nom</label>
                                    <input required="required" type="text" name="nom" id="nom" class="form-control" placeholder="Ecrivez votre nom"/>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="from-group my-3">
                                    <label for="prenom">Votre prénom</label>
                                    <input required="required" type="text" name="prenom" id="prenom" class="form-control" placeholder="Ecrivez votre prénom"/>
                                </div>
                            </div>
                        </div>
                        <div class="from-group my-3">
                            <label for="email">Votre mail</label>
                            <input required="required" type="text" name="email" id="email" class="form-control" placeholder="Ecrivez votre mail"/>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="from-group my-3">
                                    <label for="login">Votre Login</label>
                                    <input required="required" type="text" name="login" id="login" class="form-control" placeholder="Choisissez un login"/>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="from-group my-3">
                                    <label for="mot_de_passe">Votre mot de passe</label>
                                    <input required="required" type="password" name="mot_de_passe" id="mot_de_passe" class="form-control" placeholder="Rentrez un mot de passe"/>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center justify-content-md-center">
                                <button type="submit" class="btn btn-primary">S'inscrire</button>
                            </div>                            
                        </div>
                    </form>
                </div>

            </div>
        </div>   
    </div>
    <?php 
    include('includes/footer.inc.php');
    ?>

        