<?php
require_once __DIR__ . '/../bdd/pdo.php';
// crée une nouvelle réservation dans la base de données
// cette fonction est appelée par le controller ReservationController.php
function createReservation($data) {
    global $bdd;
// Requete préparée pour insérer une réservation 
//le statut par défaut est "en_attente"
    $sql = "INSERT INTO reservation
            (id_utilisateur, id_vehicule, nom, prenom, email, telephone, date_prise, lieu_depart, lieu_arrivee, nb_passagers, commentaire, statut)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'en_attente')";
    $stmt = $bdd->prepare($sql);

    // exécute la requete avec les données recues du controleur 
    return $stmt->execute([
        $data['id_utilisateur'],
        $data['id_vehicule'],
        $data['nom'],
        $data['prenom'],
        $data['email'],
        $data['telephone'],
        $data['date_prise'],
        $data['lieu_depart'],
        $data['lieu_arrivee'],
        $data['nb_passagers'],
        $data['commentaire']
    ]);
}
// Récupère toutes les réservations pour l'admin
// on joint la table vehicule pour afficher le type de véhicule 
// on joint aussi la table utilisateur pour afficher le chauffeur affecté 
function getReservationsForAdmin() {
    global $bdd;

    $sql = "SELECT r.*, v.type,
                   u.nom AS chauffeur_nom,
                   u.prenom AS chauffeur_prenom
            FROM reservation r
            JOIN vehicule v ON r.id_vehicule = v.id_vehicule
            LEFT JOIN utilisateur u ON r.id_chauffeur = u.id_utilisateur
            ORDER BY r.id_reservation DESC";
    $stmt = $bdd->query($sql);
// retoune toutes les réservations 
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
//affecte un chauffeur à une réservation , elle est utilisée par l'admin pour affecter un chauffeur à une réservation
function assignChauffeurToReservation($idChauffeur, $idReservation) {
    global $bdd;

    $sql = "UPDATE reservation
            SET id_chauffeur = ?,
                statut = 'en_attente'
            WHERE id_reservation = ?
            AND statut != 'confirme'";
    $stmt = $bdd->prepare($sql);

    return $stmt->execute([$idChauffeur, $idReservation]);
}

// Récupère toutes les réservations à un chauffeur précis 
function getReservationsForChauffeur($idChauffeur) {
    global $bdd;

    $sql = "SELECT r.*, v.type
            FROM reservation r
            JOIN vehicule v ON r.id_vehicule = v.id_vehicule
            WHERE r.id_chauffeur = ?
            ORDER BY r.date_prise DESC";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$idChauffeur]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

//met à jour le statut d'une réserv par le chauffeur 
function updateReservationStatutByChauffeur($statut, $idReservation, $idChauffeur) {
    global $bdd;

    $sql = "UPDATE reservation
            SET statut = ?
            WHERE id_reservation = ? AND id_chauffeur = ?";
    $stmt = $bdd->prepare($sql);

    return $stmt->execute([$statut, $idReservation, $idChauffeur]);
}
// réupère toutes les réservations d'un utilisateur connecté dans l'espace client "mes réservations"
function getReservationsForUser($idUtilisateur) {
    global $bdd;

    $sql = "SELECT r.*, v.type,
                   u.nom AS chauffeur_nom,
                   u.prenom AS chauffeur_prenom
            FROM reservation r
            JOIN vehicule v ON r.id_vehicule = v.id_vehicule
            JOIN utilisateur u ON r.id_chauffeur = u.id_utilisateur
            WHERE r.id_utilisateur = ?
            ORDER BY r.date_prise DESC";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$idUtilisateur]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}