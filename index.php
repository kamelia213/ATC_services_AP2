<?php
$page = $_GET['page'] ?? 'accueil';

switch ($page) {
  case 'vehicules':
  // Affiche la liste des véhicules.
    require __DIR__ . '/controller/VehiculeController.php';
    break;

case 'reservation':
  // Gère la page de réservation.
  require __DIR__ . '/controller/ReservationController.php';
  // Si le formulaire est envoyé, on enregistre la réservation.
  // Sinon, on affiche le formulaire.
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    saveReservation();
  } else {
    showReservationForm();
  }
  break;

  case 'success':
    require __DIR__ . '/controller/ReservationController.php';
    showSuccess();
    break;

  case 'connexion':
    require __DIR__ . '/controller/AuthController.php';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      loginUser();
    } else {
      showLoginForm();
    }
    break;

  case 'inscription':
    require __DIR__ . '/controller/AuthController.php';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      registerUser();
    } else {
      showRegisterForm();
    }
    break;

  case 'deconnexion':
    require __DIR__ . '/controller/AuthController.php';
    logoutUser();
    break;

  case 'admin':
    require __DIR__ . '/controller/AdminController.php';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      updateReservationStatus();
    } else {
      showAdminReservations();
    }
    break;

case 'chauffeur':
  require __DIR__ . '/controller/ChauffeurController.php';
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    updateChauffeurReservationStatus();
  } else {
    showChauffeurReservations();
  }
  break;

case 'user':
  require __DIR__ . '/controller/UserController.php';
  showUserReservations();
  break;



  default:
    require __DIR__ . '/controller/AccueilController.php';
    break;
}