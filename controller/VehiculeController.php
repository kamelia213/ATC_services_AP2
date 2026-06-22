<?php
require_once __DIR__ . '/../model/VehiculeModel.php';
// Affiche la liste des véhicules disponibles
function showVehicules() {
    // récupere les véhicules depuis la bd
    $vehicules = getAllVehicules();

    include __DIR__ . '/../view/partials/header.php';
    include __DIR__ . '/../view/vehicules.php';
    include __DIR__ . '/../view/partials/footer.php';
}
// affiche directement la la fonction lorsque le controleur est chargé, c'est le cas pour la page index.php
showVehicules();