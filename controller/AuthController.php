<?php
// Charge le modèle utilisateur pour accéder aux fonctions liées à la table utilisateur.
require_once __DIR__ . '/../model/UtilisateurModel.php';

// Démarre la session si elle n'est pas déjà active.
// La session sert à mémoriser l'utilisateur connecté.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Affiche le formulaire de connexion.
function showLoginForm() {
    include __DIR__ . '/../view/partials/header.php';
    include __DIR__ . '/../view/connexion.php';
    include __DIR__ . '/../view/partials/footer.php';
}

// Traite la connexion lorsque le formulaire est envoyé en POST.
function loginUser() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'] ?? '';
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        if (empty($email) || empty($motDePasse)) {
            die('Email ou mot de passe manquant');
        }
        // Recherche l'utilisateur correspondant à l'email saisi.
        $utilisateur = getUtilisateurByEmail($email);

  // Vérifie que l'utilisateur existe et que le mot de passe correspond au hash stocké.
        if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            // Stocke les informations utiles dans la session.
            $_SESSION['id_utilisateur'] = $utilisateur['id_utilisateur'];
            $_SESSION['nom'] = $utilisateur['nom'];
            $_SESSION['prenom'] = $utilisateur['prenom'];
            $_SESSION['email'] = $utilisateur['email'];
            $_SESSION['role'] = $utilisateur['role'];

            header('Location: index.php');
            exit;
        } else {
            die('Identifiants invalides');
        }
    }
}

// Affiche le formulaire d'inscription
function showRegisterForm() {
    include __DIR__ . '/../view/partials/header.php';
    include __DIR__ . '/../view/inscription.php';
    include __DIR__ . '/../view/partials/footer.php';
}

// Traite l'inscription lorsque le formulaire est envoyé en POST
function registerUser() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $email = $_POST['email'] ?? '';
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        if (empty($nom) || empty($prenom) || empty($email) || empty($motDePasse)) {
            die('Tous les champs sont obligatoires');
        }

        if (emailExists($email)) {
            die('Cet email existe déjà');
        }

        // Hash le mot de passe avant de le stocker en base.
        $motDePasseHash = password_hash($motDePasse, PASSWORD_DEFAULT);

        // Crée l'utilisateur avec le rôle "user" par défaut.
        createUtilisateur($nom, $prenom, $email, $motDePasseHash, 'user');

        header('Location: index.php?page=connexion');
        exit;
    }
}

// Déconnecte l'utilisateur
function logoutUser() {
    // Vide les variables de session
    session_unset();
    // Détruit la session
    session_destroy();
    // Redirige vers la page de connexion
    header('Location: index.php?page=connexion');
    exit;
}