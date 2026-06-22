<?php
// Controleur de l'espace administrateur.
// Il sert a afficher les reservations et a affecter un chauffeur.
require_once __DIR__ . '/../model/ReservationModel.php';
require_once __DIR__ . '/../model/UtilisateurModel.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifie que l'utilisateur connecte est bien admin.
function checkAdminAccess() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        die("Acces interdit");
    }
}

// Traite le formulaire d'affectation d'un chauffeur a une reservation.
function updateReservationStatus() {
    checkAdminAccess();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Ces deux valeurs viennent du formulaire admin.
        $idReservation = $_POST['id_reservation'] ?? null;
        $idChauffeur = $_POST['id_chauffeur'] ?? null;

        // Sans id de reservation, on ne sait pas quelle reservation modifier.
        if (!$idReservation) {
            die("Donnees invalides");
        }

        // Si l'admin choisit "aucun chauffeur", on stocke NULL en base.
        if ($idChauffeur === '') {
            $idChauffeur = null;
        }

        // Si un chauffeur est choisi, on verifie qu'il existe vraiment
        // et qu'il a bien le role chauffeur.
        if ($idChauffeur !== null) {
            $chauffeur = getChauffeurById($idChauffeur);

            if (!$chauffeur) {
                die("Chauffeur invalide");
            }
        }

        // Mise a jour de la reservation dans la base.
        assignChauffeurToReservation($idChauffeur, $idReservation);

        // Redirection pour eviter de renvoyer le formulaire au rechargement.
        header('Location: index.php?page=admin');
        exit;
    }
}

// Affiche la page admin avec les reservations et la liste des chauffeurs.
function showAdminReservations() {
    checkAdminAccess();

    // Donnees envoyees a la vue admin_reservations.php.
    $reservations = getReservationsForAdmin();
    $chauffeurs = getChauffeurs();

    include __DIR__ . '/../view/partials/header.php';
    include __DIR__ . '/../view/admin_reservations.php';
    include __DIR__ . '/../view/partials/footer.php';
}
