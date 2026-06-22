<!-- Espace chauffeur : affiche les courses affectees au chauffeur connecte. -->
<section class="fade-in reservations-page">
  <div class="page-heading">
    <span>Espace chauffeur</span>
    <h1>Mes courses</h1>
    <p>Consultez les réservations qui vous sont affectées et mettez à jour leur statut.</p>
  </div>

  <?php // Si le chauffeur n'a aucune course, on affiche un message. ?>
  <?php if (empty($reservations)): ?>
    <div class="empty-state">
      <p>Aucune réservation affectée pour le moment.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive table-card">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Client</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Véhicule</th>
            <th>Date</th>
            <th>Départ</th>
            <th>Arrivée</th>
            <th>Passagers</th>
            <th>Statut</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php // Chaque ligne correspond a une course affectee au chauffeur. ?>
          <?php foreach ($reservations as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['nom']) ?> <?= htmlspecialchars($r['prenom']) ?></td>
              <td><?= htmlspecialchars($r['email']) ?></td>
              <td><?= htmlspecialchars($r['telephone']) ?></td>
              <td><?= htmlspecialchars($r['type']) ?></td>
              <td><?= htmlspecialchars($r['date_prise']) ?></td>
              <td><?= htmlspecialchars($r['lieu_depart']) ?></td>
              <td><?= htmlspecialchars($r['lieu_arrivee']) ?></td>
              <td><?= htmlspecialchars($r['nb_passagers']) ?></td>
              <td>
                <?php if ($r['statut'] === 'en_attente'): ?>
                  <span class="badge bg-warning text-dark">En attente</span>
                <?php elseif ($r['statut'] === 'confirme'): ?>
                  <span class="badge bg-success">Confirmé</span>
                <?php elseif ($r['statut'] === 'annule'): ?>
                  <span class="badge bg-danger">Annulé</span>
                <?php else: ?>
                  <span class="badge bg-secondary"><?= htmlspecialchars($r['statut']) ?></span>
                <?php endif; ?>
              </td>
              <td>
                <!-- Le chauffeur peut accepter ou refuser la course depuis ce formulaire. -->
                <form method="post" action="index.php?page=chauffeur" class="chauffeur-action-form">
                  <input type="hidden" name="id_reservation" value="<?= $r['id_reservation'] ?>">
                  <button type="submit" name="action" value="confirme" class="btn btn-success btn-sm">Accepter</button>
                  <button type="submit" name="action" value="annule" class="btn btn-danger btn-sm">Refuser</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>