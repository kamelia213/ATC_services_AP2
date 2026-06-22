<!-- Espace admin : permet de consulter les reservations et d'affecter un chauffeur. -->
<section class="fade-in reservations-page">
  <div class="page-heading">
    <span>Espace administrateur</span>
    <h1>Gestion des réservations</h1>
    <p>Consultez les demandes clients, suivez leur statut et affectez un chauffeur si nécessaire.</p>
  </div>

  <div class="table-responsive table-card">
    <table class="table align-middle mb-0">
      <thead>
        <tr>
          <th>Client</th>
          <th>Email</th>
          <th>Véhicule</th>
          <th>Date</th>
          <th>Statut</th>
          <th>Chauffeur affecté</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php // Parcourt toutes les reservations recuperees par AdminController.php. ?>
        <?php foreach ($reservations as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['nom']) ?> <?= htmlspecialchars($r['prenom']) ?></td>
            <td><?= htmlspecialchars($r['email']) ?></td>
            <td><?= htmlspecialchars($r['type']) ?></td>
            <td><?= htmlspecialchars($r['date_prise']) ?></td>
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
              <?php if (!empty($r['chauffeur_prenom'])): ?>
                <?= htmlspecialchars($r['chauffeur_prenom']) ?> <?= htmlspecialchars($r['chauffeur_nom']) ?>
              <?php else: ?>
                Non assigné
              <?php endif; ?>
            </td>
            <td>
              <!-- Formulaire d'affectation : l'id de reservation reste cache mais utile au traitement. -->
              <form method="post" action="index.php?page=admin" class="admin-action-form">
                <input type="hidden" name="id_reservation" value="<?= $r['id_reservation'] ?>">
                <select name="id_chauffeur" class="form-select form-select-sm">
                  <option value="">-- Aucun chauffeur --</option>
                  <?php // Liste des utilisateurs ayant le role chauffeur. ?>
                  <?php foreach ($chauffeurs as $c): ?>
                    <option value="<?= $c['id_utilisateur'] ?>" <?= (isset($r['id_chauffeur']) && $r['id_chauffeur'] == $c['id_utilisateur']) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($c['prenom']) ?> <?= htmlspecialchars($c['nom']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Affecter</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>