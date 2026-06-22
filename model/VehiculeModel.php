<?php
require_once __DIR__ . '/../bdd/pdo.php';

// récupère tous les véhicules de la base de données
function getAllVehicules() {
    global $bdd;
   // Requête SQL pour récupérer tous les véhicules triés par type
    $sql = "SELECT * FROM vehicule ORDER BY type";
    $stmt = $bdd->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// récupère un véhicule spécifique par son ID
function getVehiculeById($idVehicule) {
    global $bdd;
    // requete préparée pour éviter les injections SQL, on récupère le véhicule correspondant à l'ID fourni
    $sql = "SELECT * FROM vehicule WHERE id_vehicule = ?";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$idVehicule]);
    // retourne le véhicule trouvé ou false si aucun véhicule n'est trouvé
    return $stmt->fetch(PDO::FETCH_ASSOC);
}