<?php
// Controleur des reservations client.
// Il affiche le formulaire et traite l'enregistrement d'une reservation.
require_once __DIR__ . '/../model/VehiculeModel.php';
require_once __DIR__ . '/../model/ReservationModel.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Affiche le formulaire de reservation.
function showReservationForm() {
    // Seuls les clients connectes peuvent reserver.
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
        die("Acces reserve aux utilisateurs");
    }

    // La vue a besoin de la liste des vehicules pour le menu deroulant.
    $vehicules = getAllVehicules();

    include __DIR__ . '/../view/partials/header.php';
    include __DIR__ . '/../view/reservation.php';
    include __DIR__ . '/../view/partials/footer.php';
}

// Traite le formulaire envoye en POST.
function saveReservation() {
    // Verification de connexion.
    if (!isset($_SESSION['id_utilisateur'])) {
        die("Vous devez etre connecte pour reserver");
    }

    // Verification du role : un admin ou un chauffeur ne reserve pas ici.
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
        die("Acces interdit");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Liste des champs obligatoires du formulaire.
        $required = [
            'id_vehicule', 'nom', 'prenom', 'email', 'telephone',
            'date_prise', 'lieu_depart', 'lieu_arrivee', 'nb_passagers'
        ];

        // Controle serveur : le required HTML ne suffit pas car il peut etre contourne.
        foreach ($required as $r) {
            if (empty($_POST[$r])) {
                die("Champ manquant : $r");
            }
        }

        // On force les valeurs numeriques en entiers.
        $idUtilisateur = (int) $_SESSION['id_utilisateur'];
        $idVehicule = (int) $_POST['id_vehicule'];
        $nbPassagers = (int) $_POST['nb_passagers'];

        // Validation ajoutee : impossible de reserver dans le passe.
        if (strtotime($_POST['date_prise']) < time()) {
            die("La date de prise en charge ne peut pas etre dans le passe");
        }

        // On verifie que le vehicule existe vraiment en base.
        $vehicule = getVehiculeById($idVehicule);

        if (!$vehicule) {
            die("Vehicule introuvable");
        }

        // Regle metier : pas plus de passagers que de places dans le vehicule.
        if ($nbPassagers > (int) $vehicule['nb_places']) {
            die("Le nombre de passagers depasse la capacite du vehicule");
        }

        // Tableau envoye au modele pour creer la reservation.
        $data = [
            'id_utilisateur' => $idUtilisateur,
            'id_vehicule' => $idVehicule,
            'nom' => $_POST['nom'],
            'prenom' => $_POST['prenom'],
            'email' => $_POST['email'],
            'telephone' => $_POST['telephone'],
            'date_prise' => $_POST['date_prise'],
            'lieu_depart' => $_POST['lieu_depart'],
            'lieu_arrivee' => $_POST['lieu_arrivee'],
            'nb_passagers' => $nbPassagers,
            'commentaire' => $_POST['commentaire'] ?? null
        ];

        createReservation($data);

        // Redirection vers la page de confirmation.
        header('Location: index.php?page=success');
        exit;
    }
}

// Affiche la page de succes apres une reservation.
function showSuccess() {
    include __DIR__ . '/../view/partials/header.php';
    include __DIR__ . '/../view/success.php';
    include __DIR__ . '/../view/partials/footer.php';
}
