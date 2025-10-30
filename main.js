/******************************************************************************
 * 
 * 
 *                      GESTION DE L'AJOUT D'UNE TÂCHE
 * 
 * 
 *******************************************************************************/


// Détection du click sur chaque bouton "Ajouter une tâche"
$('.boutonAjouterTache').on('click', function(){
    // On récupère la data 'état' du bouton et on l'assigne au select dans la modale
    $('#id_etat').val($(this).data('etat'));
    var nbTaches = $('#etat_' + $(this).data('etat') + ' .tache').length;
    // Ici on doit préciser un + avant chaque chiffre de notre addition
    // Sinon Javascript va interpréter ça comme de la concaténation
    // On peut donc se retrouver avec un 2 + 1 qui nous affiche 21...
    $('#position').val(+nbTaches + +1);
});


$('#ajouterTache').on('submit', function(event){
    // Que faire lorsque l'on détecte l'envoi du formulaire
    // On empêche le comportement par défaut du formulaire
    event.preventDefault();
    $.ajax({
        method: 'POST', 
        url: $('#ajouterTache').attr('action'),
        data: $('#ajouterTache').serialize(),
        success: function(response) {
            var data = JSON.parse(response);
            if(data.insertionReussie == true) {
                // Action N°1 : On masque la modale
                var modal = bootstrap.Modal.getInstance($('#formulaireTache'));
                modal.hide();

                // Action N°2 : On colle le HTML généré pour la nouvelle tâche dans la liste correspondante
                $('#etat_' + $('#id_etat').val() + ' .boutonAjouterTache').before(data.nouvelleTacheHTML);

                // Action N°3 : On va mettre à jour le nombre de tâches pour cet état 
                updateNbTachesDansEtat($('#id_etat').val());

                // Reinitialiser le formulaire a ses valeurs par defaut
                $('#ajouterTache')[0].reset();
            } else {
                // On enlève les boutons de la modale pour empêcher l'utilisateur de réessayer l'insertion
                $('.modal-footer').remove();
                // Et on affiche le message d'erreur à la place des inputs du formulaire
                $('.modal-body').html("<p>" + data.message + "</p>");
            }
            
        },
        error: function(error) {
            console.log(error);
        }
    });
});

/******************************************************************************
 * 
 * 
 *                      FIN DE LA GESTION DE L'AJOUT D'UNE TÂCHE
 * 
 * 
 *******************************************************************************/
/******************************************************************************
 * 
 * 
 *                      GESTION DE LA MODIFICATION
 * 
 * 
 *******************************************************************************/

$('body').on('click', '.modifierTache', function(event) {
    // On empêche la propagation du clic aux éléments derrière 
    // le crayon, comme la balise a par exemple. 
    // Cela va nous permettre de gérer le clic sur le crayon
    // Sans déclencher le clic sur le lien <a>
    event.preventDefault();
    event.stopPropagation();
    $.ajax({
        method: 'POST', 
        url: '/ajax/getTache.ajax.php', 
        data: {id_tache: $(this).data('tache')},
        success: function(response) {
            // Je transforme la chaîne json_encode renvoyée par l'ajax 
            // en objet JSON
            // Puis je définis la valeur de chaque input de la modale
            // En fonction des attribut de l'objet JSON
            var tache = JSON.parse(response);
            $('#modifierTache #id').val(tache.id);
            $('#modifierTache #titreModification').val(tache.titre);
            $('#modifierTache #positionModification').val(tache.position);
            $('#modifierTache #temps_passeModification').val(tache.temps_passe);
            $('#modifierTache #estimationModification').val(tache.estimation);
            $('#modifierTache #descriptionModification').val(tache.description);
            $('#modifierTache #id_etatModification').val(tache.id_etat);

            // Et on affiche la modale
            $('#modaleModifierTache').modal('show');
        }
    });
});

// On écoute l'évènement d'envoi du formulaire #modifierTache
$('#modifierTache').on('submit', function(event){
    // Que faire lorsque l'on détecte l'envoi du formulaire
    // On empêche le comportement par défaut du formulaire
    event.preventDefault();
    $.ajax({
        method: 'POST',
        url: $(this).attr('action'),
        data: $(this).serialize(), 
        success: function(response){
            window.location.reload();
        }        
    });
});


/***********************************************************************************
 * 
 * 
 *                       FIN DE LA GESTION DE LA MODIFICATION
 * 
 * 
 ************************************************************************************/




/******************************************************************************
 * 
 * 
 *                      GESTION DE LA SUPPRESSION D'UNE TÂCHE
 * 
 * 
 *******************************************************************************/

// On utilise cette syntaxe pour gérer le fait que les tâches fraîchement ajoutées dans le DOM
// Devront pouvoir être supprimées aussi 
$('body').on('click', '.supprimerTache', function(event) {
    // On empêche la propagation du clic aux éléments derrière 
    // la poubelle, comme la balise a par exemple. 
    // Cela va nous permettre de gérer le clic sur la poubelle
    // Sans déclencher le clic sur le lien <a>
    event.preventDefault();
    event.stopPropagation();
    var baliseAQuiContientMaTache = $(this).parent('div').parent('div').parent('a');
    var id_etat = $(this).data('etat');
    $.ajax({
        method: 'POST',
        url: '/ajax/supprimerTache.ajax.php',
        data: { 
            idDeLaTacheASupprimer: $(this).data('tache') 
        },
        success: function(response) {
            $(baliseAQuiContientMaTache).remove();
            updateNbTachesDansEtat(id_etat);
        }
    });
});



/******************************************************************************
 * 
 * 
 *                      FIN DE LA GESTION DE LA SUPPRESSION D'UNE TÂCHE
 * 
 * 
 *******************************************************************************/



/******************************************************************************
 * 
 * 
 *                      GESTION DU DEPLACEMENT D'UNE TÂCHE
 * 
 * 
 *******************************************************************************/



$('body').on('click','.fleche', function(e){
    e.stopPropagation();
    e.preventDefault();

var baliseAQuiContientMaTache = $(this).parent('div').parent('a');
var etatDeDepart = $(baliseAQuiContientMaTache).parent('div').parent('div');
var id_etat_depart = $(etatDeDepart).attr('id').split("_")[1];
    $.ajax({
        // tableau JSON 
        method: 'POST',
        url: '/ajax/deplacerTache.ajax.php',        
        data: {
            // sous tableau JSON 
            id_tache: $(this).data('tache'),
            direction: $(this).data('direction')
        },
        success: function(response){
            var data = JSON.parse(response);
            var id_etat_destination = data.id_nouvel_etat;
            $(baliseAQuiContientMaTache).insertBefore('#etat_' + id_etat_destination + ' .boutonAjouterTache');
            updateNbTachesDansEtat(id_etat_destination);
            updateNbTachesDansEtat(id_etat_depart);
        }
    });
});









/******************************************************************************
 * 
 * 
 *                      FIN DE LA GESTION DU DEPLACEMENT D'UNE TÂCHE
 * 
 * 
 *******************************************************************************/




/******************************************************************************
 * 
 * 
 *                                     FONCTIONS
 * 
 * 
 *******************************************************************************/
function updateNbTachesDansEtat(id_etat) {
    // On compte le nombre de divs qui ont la classe "tache" dans la colonne
    var nbTaches = $('#etat_' + id_etat + ' .tache').length;
    if(nbTaches > 1) {
        var texte = " Tâches";
    } else {
        var texte = " Tâche";
    }
    $('#etat_' + id_etat + ' .nbTaches').html(nbTaches + texte);

    updatePourcentageCompletion();
}

function updatePourcentageCompletion() {
    // On compte le nombre de tâches dans tout le tableau
    var nbTachesTotal = $('.tache').length;
    // On compte le nombre de tâches dans la colonne avec la data-libelle = Terminée
    var nbTachesTerminees = $('div[data-libelle="Terminée"] .tache').length;
    // On fait notre pourcentage
    var pourcentage = Math.round((nbTachesTerminees / nbTachesTotal) * 100, 2);
    // Puis on se sert de ce pourcentage pour définir la largeur de notre barre de progression
    $('.progress-bar-custom').css('width', pourcentage + '%');
    // Et enfin on écrit notre pourcentage dans la barre de progression
    $('.progress-bar-custom').html(pourcentage + '%');
}