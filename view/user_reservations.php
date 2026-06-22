<!-- Espace client : affiche uniquement les reservations du client connecte. -->
<section class="fade-in reservations-page">
  <div class="page-heading">
    <span>Espace client</span>
    <h1>Mes réservations</h1>
    <p>Retrouvez ici vos demandes de réservation et leur statut de traitement.</p>
  </div>

  <?php // Si aucune reservation n'est trouvee, on affiche un message simple. ?>
  <?php if (empty($reservations)): ?>
    <div class="empty-state">
      <p>Vous n'avez encore effectué aucune réservation.</p>
      <a class="btn btn-primary" href="index.php?page=vehicules">Choisir un véhicule</a>
    </div>
  <?php else: ?>
    <div class="table-responsive table-card">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Véhicule</th>
            <th>Date</th>
            <th>Départ</th>
            <th>Arrivée</th>
            <th>Passagers</th>
            <th>Statut</th>
            <th>Chauffeur</th>
          </tr>
        </thead>
        <tbody>
          <?php // Chaque ligne correspond a une reservation envoyee par UserController.php. ?>
          <?php foreach ($reservations as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['type']) ?></td>
              <td><?= htmlspecialchars($r['date_prise']) ?></td>
              <td><?= htmlspecialchars($r['lieu_depart']) ?></td>
              <td><?= htmlspecialchars($r['lieu_arrivee']) ?></td>
              <td><?= htmlspecialchars($r['nb_passagers']) ?></td>
              <td>
                <?php if ($r['statut'] === 'en_attente'): ?>
                  <span class="badge bg-warning text-dark">En attente</span>
                <?php elseif ($r['statut'] === 'confirme'): ?>
                  <span class="badge bg-success">Confirmée</span>
                <?php elseif ($r['statut'] === 'annule'): ?>
                  <span class="badge bg-danger">Annulée</span>
                <?php else: ?>
                  <span class="badge bg-secondary"><?= htmlspecialchars($r['statut']) ?></span>
                <?php endif; ?>
              </td>
              <td>
                <?php if (!empty($r['chauffeur_prenom'])): ?>
                  <?= htmlspecialchars($r['chauffeur_prenom']) ?> <?= htmlspecialchars($r['chauffeur_nom']) ?>
                <?php else: ?>
                  Non assigné
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>