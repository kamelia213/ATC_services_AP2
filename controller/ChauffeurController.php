<?php
require_once __DIR__ . '/../model/ReservationModel.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkChauffeurAccess() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'chauffeur') {
        die("Accès interdit");
    }
}

// traite l'affectation d'un chauffeur  : accepter ou refuser une course
function updateChauffeurReservationStatus() {
    // protége l'action pour que seul le chauffeur puisse modifier ses courses
    checkChauffeurAccess();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // récupere l'id de la réservation et l'action choisie dans le formulaire
        $idReservation = $_POST['id_reservation'] ?? null;
        $action = $_POST['action'] ?? '';
        // récupere l'id du chauffeur connecté depuis la session
        $idChauffeur = $_SESSION['id_utilisateur'];
        // liste des actions autorisées pour le chauffeur
        $actionsAutorisees = ['confirme', 'annule'];
            // vérifie que l'id de la réservation est bien un entier et que l'action est autorisée
        if (!$idReservation || !in_array($action, $actionsAutorisees, true)) {
            die("Données invalides");
        }
        //  met à jour le statut uniquement si la réservation appartient au chauffeur connecté
        updateReservationStatutByChauffeur($action, $idReservation, $idChauffeur);

        header('Location: index.php?page=chauffeur');
        exit;
    }
}

// Affiche la liste des réservations pour le chauffeur connecté
function showChauffeurReservations() {
    checkChauffeurAccess();
    // récupere l'id du chauffeur connecté depuis la session
    $idChauffeur = $_SESSION['id_utilisateur'];
    // récupere toutes les réservations affectées à ce chauffeur
    $reservations = getReservationsForChauffeur($idChauffeur);

    include __DIR__ . '/../view/partials/header.php';
    include __DIR__ . '/../view/chauffeur_reservations.php';
    include __DIR__ . '/../view/partials/footer.php';
}