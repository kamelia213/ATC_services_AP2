<!-- Formulaire d'inscription : cree uniquement un compte client avec le role user. -->
<section class="form-page fade-in">
  <div class="form-heading">
    <span>Nouveau client</span>
    <h1>Inscription</h1>
    <p>Créez votre compte pour effectuer une réservation et retrouver vos trajets facilement.</p>
  </div>

  <!-- Les donnees sont envoyees en POST puis le mot de passe sera hashe cote serveur. -->
  <form method="post" action="index.php?page=inscription" class="row g-3 form-card">
    <div class="col-md-6">
      <label>Nom</label>
      <input type="text" name="nom" class="form-control" required>
    </div>

    <div class="col-md-6">
      <label>Prénom</label>
      <input type="text" name="prenom" class="form-control" required>
    </div>

    <div class="col-md-6">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="col-md-6">
      <label>Mot de passe</label>
      <input type="password" name="mot_de_passe" class="form-control" required>
    </div>

    <div class="col-12 form-actions">
      <button class="btn btn-primary" type="submit">S'inscrire</button>
      <a class="btn btn-light" href="index.php?page=connexion">Déjà un compte ?</a>
    </div>
  </form>
</section>