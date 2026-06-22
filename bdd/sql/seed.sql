USE atc_services;

INSERT INTO vehicule (id_vehicule, type, nb_places, tarif_base_km, tarif_base_heure) VALUES
(4, 'Berline', 4, 1.20, 25.00),
(5, 'Van', 7, 1.80, 35.00),
(6, 'SUV', 5, 1.50, 30.00);

INSERT INTO utilisateur (id_utilisateur, nom, prenom, email, mot_de_passe, role) VALUES
(1, 'Admin', 'Principal', 'admin@example.com', '$2y$10$.LOIHM1cAeKPTieAuDPJx.pmgaRk9gTpq36q2cln1PYh8cDmotd.K', 'admin'),
(5, 'Martin', 'Alex', 'chauffeur@example.com', '$2y$10$y5T8mV3AhMhiPL7jGkC4qe/E1SE5DQrTlblYJNFkHksDM3bCq26QC', 'chauffeur'),
(6, 'Durand', 'Emma', 'client@example.com', '$2y$10$smXtBO72Xmq6Qo3LU1TfnOeFeA/j4ErnHzYWEPAaxlXefWzK5KUUO', 'user');

INSERT INTO reservation (
  id_reservation,
  id_utilisateur,
  id_vehicule,
  nom,
  prenom,
  email,
  telephone,
  date_prise,
  lieu_depart,
  lieu_arrivee,
  nb_passagers,
  commentaire,
  statut,
  id_chauffeur
) VALUES
(1, 6, 4, 'Durand', 'Emma', 'client@example.com', '0600000000', '2026-04-30 01:13:00', 'Paris', 'Aéroport CDG', 1, '', 'en_attente', NULL),
(2, 6, 5, 'Durand', 'Emma', 'client@example.com', '0600000000', '2026-04-30 10:00:00', 'Paris', 'Lyon', 4, '', 'confirme', 5),
(3, 6, 6, 'Durand', 'Emma', 'client@example.com', '0600000000', '2026-05-01 08:30:00', 'Paris', 'Aéroport CDG', 2, 'Demande de test', 'annule', 5);