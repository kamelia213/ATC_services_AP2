<?php
require_once __DIR__ . '/../model/ReservationModel.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkUserAccess() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
        die("Accès interdit");
    }
}

// affiche les réservations du client connecté
function showUserReservations() {
    checkUserAccess();

    $idUtilisateur = $_SESSION['id_utilisateur'];

    $reservations = getReservationsForUser($idUtilisateur);
    // affiche la vue "mes résevations" avec les réservations récupérées
    include __DIR__ . '/../view/partials/header.php';
    include __DIR__ . '/../view/user_reservations.php';
    include __DIR__ . '/../view/partials/footer.php';
}