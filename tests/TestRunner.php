<?php

require_once __DIR__ . '/../bdd/pdo.php';
require_once __DIR__ . '/../model/UtilisateurModel.php';
require_once __DIR__ . '/../model/VehiculeModel.php';
require_once __DIR__ . '/../model/ReservationModel.php';

echo '<pre>';

$erreurs = [];

/*
 Test 1 : connexion à la base de données
*/
if (!isset($bdd) || !($bdd instanceof PDO)) {
    $erreurs[] = "La connexion PDO ne fonctionne pas.";
}

/*
 Test 2 : rechercher l'admin avec son email
*/
$admin = getUtilisateurByEmail('admin@atc.com');

if (!$admin) {
    $erreurs[] = "La fonction getUtilisateurByEmail() ne trouve pas admin@atc.com.";
} elseif ($admin['role'] !== 'admin') {
    $erreurs[] = "L'utilisateur admin@atc.com n'a pas le rôle admin.";
}

/*
 Test 3 : vérifier si un email existe déjà
*/
$emailExiste = emailExists('admin@atc.com');

if (!$emailExiste) {
    $erreurs[] = "La fonction emailExists() ne détecte pas admin@atc.com.";
}

/*
 Test 4 : récupérer tous les véhicules
*/
$vehicules = getAllVehicules();

if (!is_array($vehicules) || count($vehicules) === 0) {
    $erreurs[] = "La fonction getAllVehicules() ne retourne aucun véhicule.";
}

/*
 Test 5 : récupérer un véhicule précis
  ici on teste l'id 4 
*/
$vehicule = getVehiculeById(4);

if (!$vehicule) {
    $erreurs[] = "La fonction getVehiculeById(4) ne trouve aucun véhicule.";
}


/*
 Test 6 : récupérer les réservations pour l'admin
 On vérifie que la fonction retourne bien un tableau.
*/
$reservationsAdmin = getReservationsForAdmin();

if (!is_array($reservationsAdmin)) {
    $erreurs[] = "La fonction getReservationsForAdmin() ne retourne pas un tableau.";
}

/*
 Test 7 : récupérer les réservations d'un utilisateur
 Ici on teste avec l'utilisateur id 6
*/
$reservationsUser = getReservationsForUser(6);

if (!is_array($reservationsUser)) {
    $erreurs[] = "La fonction getReservationsForUser(6) ne retourne pas un tableau.";
}

/*
 Test 8 : récupérer les réservations d'un chauffeur
 Ici on teste avec le chauffeur id 5
*/
$reservationsChauffeur = getReservationsForChauffeur(5);

if (!is_array($reservationsChauffeur)) {
    $erreurs[] = "La fonction getReservationsForChauffeur(5) ne retourne pas un tableau.";
}

/*
 Test 9 : vérifier que les mots de passe sont hashés
 On vérifie aussi qu'aucun mot de passe simple n'est stocké en clair.
*/
$utilisateurs = $bdd->query("SELECT email, mot_de_passe, role FROM utilisateur")->fetchAll(PDO::FETCH_ASSOC);

$motsDePasseInterdits = ['admin123', 'chauffeur123', 'kamelia123'];

foreach ($utilisateurs as $utilisateur) {
    $motDePasse = $utilisateur['mot_de_passe'];

    if (!str_starts_with($motDePasse, '$2y$')) {
        $erreurs[] = "Le mot de passe de " . $utilisateur['email'] . " ne semble pas hashé.";
    }

    if (in_array($motDePasse, $motsDePasseInterdits, true)) {
        $erreurs[] = "Le mot de passe de " . $utilisateur['email'] . " est stocké en clair.";
    }
}

/*
 Test 10 : vérifier que les rôles sont contrôlés
 On accepte seulement user, admin ou chauffeur.
*/
$rolesAutorises = ['user', 'admin', 'chauffeur'];

foreach ($utilisateurs as $utilisateur) {
    if (!in_array($utilisateur['role'], $rolesAutorises, true)) {
        $erreurs[] = "Le rôle " . $utilisateur['role'] . " n'est pas autorisé.";
    }
}

/*
 Résultat final
 On prépare le message qui sera affiché dans le navigateur.
*/
$resultat = "";

if (empty($erreurs)) {
    $resultat .= "[OK] Tous les tests des fonctions sont passés.\n";
} else {
    $resultat .= "[ERREUR] Certains tests ont échoué :\n\n";

    foreach ($erreurs as $erreur) {
        $resultat .= "- " . $erreur . "\n";
    }
}

/*
 Log minimal et sécurisé.
 On garde seulement la date, le statut global et le nombre d'erreurs.
 On n'écrit pas les mots de passe, les cookies ou les données personnelles.
*/
$statut = empty($erreurs) ? 'OK' : 'ERREUR';
$nombreErreurs = count($erreurs);

$log = date('d/m/Y H:i:s') . " - " . $statut . " - " . $nombreErreurs . " erreur(s)\n";

file_put_contents(__DIR__ . '/logs_tests.txt', $log, FILE_APPEND);

/*
 Affichage du résultat dans le navigateur.
*/
echo $resultat;

echo '</pre>';