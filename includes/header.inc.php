<?php
session_start();

if(array_key_exists('logout', $_GET)){
    session_destroy();
    header('Location: /');
}
// On se sert de $_SERVER['DOCUMENT_ROOT'] pour démarrer notre chemin depuis la racine du projet. 
// En faisant ainsi, le chemin sera toujours le bon , peu importe où on décrit ce chemin, 
// puisqu'il partira d'une variable $_SERVER
require_once($_SERVER['DOCUMENT_ROOT'] . '/library/functions.inc.php');

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma TodoList</title>
    <link rel="stylesheet" href="/style.css">
    <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

</head>
<body style="background-color: #4d7c88;">
<header class="bg-white">
    <?php 
    include('includes/animationheader.inc.php'); 
    ?>
    <nav class="navbar py-3 shadow-lg">
        <div class="container">            
            <div class="logo">
                <a href="/index.php">
                <img src="/images/logo.png" class="img-fluid" alt="logo_TodoList" href="/"/>
                </a>
            </div>  
            <?php
            if(array_key_exists('id_utilisateur', $_SESSION) && !is_null($_SESSION['id_utilisateur'])){
                ?> 
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Mon compte
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/profil.php">Mon profil</a></li>
                        <li><a class="dropdown-item" href="/?logout=1">Deconnexion</a></li>
                    </ul>
                </div>
                <?php
            }else {
            ?>             
                <!-- ce dropdown s'affiche par defaut lorsque personne n'est connecté -->
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle connexion" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Connexion
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/inscription.php">S'inscrire</a></li>
                        <li><a class="dropdown-item" href="/connexion.php">Se connecter</a></li>
                    </ul>
                </div>
            <?php } ?>                
        </div>
    </nav>
</header>