
<!-- Mon code ICI :):) -->
    <?php 
    include('includes/header.inc.php');
    $message = '';

      if(!empty($_POST)){
        $database = GET_DATABASE();

        // gérer la connexion ici si $_POST n'est pas vide
        $requeteUtilisateur = "SELECT * FROM utilisateur WHERE login = ?";
        $utilisateur = $database->execute_query($requeteUtilisateur, array(
            $_POST['login'],
       ))->fetch_assoc();

        if($utilisateur != NULL) {
            // si on a trouvé un utilisateur
            if(password_verify($_POST['mot_de_passe'], $utilisateur['mot_de_passe'])) {
                // si le mot de passe est bien le bon             


                $_SESSION['id_utilisateur'] = $utilisateur['id'];
                $_SESSION['login'] = $utilisateur['login'];
                header('Location: /connexion.php');
                
            } else {
                //Mauvais mot de passe
                $message = "Information incorrect";
            }
        } else {
            // sinon 
            //Login incorrect
            $message =  "Information incorrect";

        }
    }     
    ?>
    
    <div class="container my-5 animate__animated animate__fadeInLeft">
        <div class="row">
            <div class="col-12 col-md-6 offset-md-3">
                <div class="text-center text-danger">
                    <p><?= $message ?></p>
                </div>

                <?php
                // Si la clé id_utilisateur existe dans $_SESSION
                // Alors on souhaite la bienvenue à l'utilisateur
                if(array_key_exists('id_utilisateur', $_SESSION) && !is_null($_SESSION['id_utilisateur'])) {
                ?> <h1 class="text-center text-white">
                    Bienvenue <?= $_SESSION['login'] ?>
                </h1> <?php
                }else {
                // Sinon on lui affiche le formulaire de connexion
                ?>

                <h1 class="text-center mb-4 text-white">Formulaire de connexion</h1>
                <p class="text-center text-white">Connectez vous pour accedez à vos  tableaux en utilisant le formulaire suivent</p>
                <div class="card p-4">
                    <form action="connexion.php" method="POST" name="connexion">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="from-group my-3">
                                    <label for="login">Votre Login</label>
                                    <input required="required" type="text" name="login" id="login" class="form-control" placeholder="Login de connexion"/>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="from-group my-3">
                                    <label for="mot_de_passe">Votre mot de passe</label>
                                    <input required="required" type="password" name="mot_de_passe" id="mot_de_passe" class="form-control" placeholder="Mot de passe"/>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center justify-content-md-center">
                                <button type="submit" class="btn btn-primary">Connexion</button>
                            </div>                            
                        </div>
                    </form>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <?php 
    include('includes/footer.inc.php');
    ?>

