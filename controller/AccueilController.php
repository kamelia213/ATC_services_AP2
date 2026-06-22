<?php
// Controleur de la page d'accueil.
// Il affiche simplement le header, la vue accueil et le footer.
function showAccueil(){
  include __DIR__ . '/../view/partials/header.php';
  include __DIR__ . '/../view/accueil.php';
  include __DIR__ . '/../view/partials/footer.php';
}

// Comme ce controleur ne contient qu'une seule page, on l'appelle directement.
showAccueil();
