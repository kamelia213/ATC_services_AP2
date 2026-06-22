<?php
// Modele des utilisateurs : requetes SQL pour connexion, inscription et chauffeurs.
require_once __DIR__ . '/../bdd/pdo.php';

// Cherche un utilisateur par email pendant la connexion.
function getUtilisateurByEmail($email) {
    global $bdd;

    $sql = "SELECT * FROM utilisateur WHERE email = ?";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$email]);

    // fetch retourne une seule ligne ou false si aucun resultat.
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Verifie si un email existe deja pendant l'inscription.
function emailExists($email) {
    global $bdd;

    $sql = "SELECT id_utilisateur FROM utilisateur WHERE email = ?";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$email]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Cree un nouvel utilisateur.
// Le mot de passe arrive deja hashe depuis AuthController.php.
function createUtilisateur($nom, $prenom, $email, $motDePasseHash, $role = 'user') {
    global $bdd;

    $sql = "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $bdd->prepare($sql);

    // Par defaut, un compte cree par inscription a le role user.
    return $stmt->execute([$nom, $prenom, $email, $motDePasseHash, $role]);
}

// Recupere uniquement les utilisateurs qui sont chauffeurs.
function getChauffeurs() {
    global $bdd;

    $sql = "SELECT id_utilisateur, nom, prenom
            FROM utilisateur
            WHERE role = 'chauffeur'
            ORDER BY prenom, nom";
    $stmt = $bdd->query($sql);

    // fetchAll retourne plusieurs lignes.
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Verifie qu'un id utilisateur correspond bien a un chauffeur.
// Important pour eviter d'affecter un client comme chauffeur.
function getChauffeurById($idChauffeur) {
    global $bdd;

    $sql = "SELECT id_utilisateur, nom, prenom
            FROM utilisateur
            WHERE id_utilisateur = ? AND role = 'chauffeur'";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$idChauffeur]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
