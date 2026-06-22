<!-- Formulaire de connexion : permet de creer la session utilisateur. -->
<section class="form-page fade-in">
  <div class="form-heading">
    <span>Espace client</span>
    <h1>Connexion</h1>
    <p>Connectez-vous pour réserver un trajet et suivre vos demandes en cours.</p>
  </div>

  <!-- Les identifiants sont envoyes en POST pour etre verifies par AuthController.php. -->
  <form method="post" action="index.php?page=connexion" class="row g-3 form-card">
    <div class="col-md-6">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="col-md-6">
      <label>Mot de passe</label>
      <input type="password" name="mot_de_passe" class="form-control" required>
    </div>

    <div class="col-12 form-actions">
      <button class="btn btn-primary" type="submit">Se connecter</button>
      <a class="btn btn-light" href="index.php?page=inscription">Créer un compte</a>
    </div>
  </form>
</section>