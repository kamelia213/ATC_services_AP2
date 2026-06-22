</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <strong class="footer-brand">ATC Services</strong>
      <p>
        Service de transport privé pour vos trajets personnels et professionnels,
        avec réservation en ligne et suivi des demandes.
      </p>
    </div>

    <div>
      <strong>Navigation</strong>
      <a href="index.php?page=accueil">Accueil</a>
      <a href="index.php?page=vehicules">Véhicules</a>
      <a href="index.php?page=reservation">Réservation</a>
    </div>

    <div>
      <strong>Contact</strong>
      <span>contact@atc-services.fr</span>
      <span>01 89 00 00 00</span>
      <span>Île-de-France</span>
    </div>

    <div>
      <strong>Informations</strong>
      <span>Réservation en ligne 24h/24</span>
      <span>Trajets privés et professionnels</span>
      <span>Service client réactif</span>
    </div>
  </div>

  <div class="container footer-bottom">
    <small>© <?php echo date('Y'); ?> ATC Services. Tous droits réservés.</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.fade-in').forEach(el => {
      setTimeout(() => { el.classList.add('active'); }, 100);
    });
  });
</script>
</body>
</html>