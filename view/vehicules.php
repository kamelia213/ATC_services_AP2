<!-- Page flotte : affiche les vehicules recuperes depuis la base de donnees. -->
<section class="fleet-page fade-in">
  <div class="page-heading">
    <span>Notre flotte</span>
    <h1>Choisissez le véhicule adapté à votre trajet</h1>
    <p>
      ATC Services propose plusieurs types de véhicules selon le nombre de passagers,
      le confort souhaité et les besoins du déplacement.
    </p>
  </div>

  <?php // Securite : si la variable n'existe pas, on evite une erreur d'affichage. ?>
<?php if (!isset($vehicules) || !is_array($vehicules)) { $vehicules = []; } ?>

  <?php
  // Tableau qui associe chaque type de vehicule a une image locale.
  $vehicule_images = [
      'Berline' => 'Berline.webp',
      'Van' => 'VAN.png',
      'SUV' => 'SUV.png'
  ];
  ?>

  <?php if (count($vehicules) === 0): ?>
    <p class="text-muted">Aucun véhicule trouvé. Ajoutez des données dans la table <code>vehicule</code>.</p>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($vehicules as $v): ?>
        <div class="col-md-4">
          <div class="card shadow-sm h-100 card-custom vehicle-card">
            <img src="images/<?= $vehicule_images[$v['type']] ?>" class="card-img-top" alt="<?= htmlspecialchars($v['type']) ?>">

            <div class="card-body">
              <span class="vehicle-badge">Disponible</span>
              <h5 class="card-title"><?= htmlspecialchars($v['type']) ?></h5>

              <div class="vehicle-details">
                <div>
                  <strong><?= (int)$v['nb_places'] ?></strong>
                  <span>places</span>
                </div>
                <div>
                  <strong><?= number_format((float)$v['tarif_base_km'], 2, ',', ' ') ?> €</strong>
                  <span>par km</span>
                </div>
                <div>
                  <strong><?= number_format((float)$v['tarif_base_heure'], 2, ',', ' ') ?> €</strong>
                  <span>par heure</span>
                </div>
              </div>

              <!-- L'id du vehicule est envoye dans l'URL pour le preselectionner dans le formulaire. -->
              <a class="btn btn-primary w-100" href="index.php?page=reservation&id_vehicule=<?= (int)$v['id_vehicule'] ?>">Choisir ce véhicule</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>