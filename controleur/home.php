<?php 
if(isset($_SESSION['prenom'], $_SESSION['nom'])) {
    echo "<p style='text-align:center; margin:15px 0;'>Bienvenue, " . 
        htmlspecialchars($_SESSION['prenom']) . " " . 
        htmlspecialchars($_SESSION['nom']) . " !</p>";
} else {
    echo "<p style='text-align:center; margin:15px 0;'>Bienvenue, invité !</p>";
}

require_once("controleur/controleur.class.php");
$unControleur = new Controleur();
$lesAppartements = $unControleur->selectAll_appartements();
?>


<div class="container">
  <!-- === HEADER === -->
  <header class="header">
    <nav class="nav">
      <button class="outline" onclick="scrollToSection('listings')">Voir les appartements</button>
      <button class="outline" onclick="scrollToSection('contact')">Contact</button>
    </nav>
  </header>

  <!-- === HERO SECTION === -->
  <section class="hero" aria-label="Recherche d'appartement">
    <div class="hero-content">
      <h1>Trouvez votre prochain appartement en quelques clics</h1>
      <p class="muted">Filtrez par quartier, budget, nombre de pièces et plus.</p>

      <div class="search" style="margin-top:14px">
        <input id="q" placeholder="Ville, quartier ou mot-clé" />
        <select id="type">
          <option value="">Tous types</option>
          <option value="studio">Studio</option>
          <option value="1">1 chambre</option>
          <option value="2">2 chambres</option>
        </select>
        <button class="btn" onclick="applyFilters()">Rechercher</button>
      </div>
    </div>
  </section>

  <!-- === LISTINGS === -->
  <main id="listings">
    <div class="list-header">
      <h2>Appartements disponibles</h2>
      <div class="muted"><?= count($lesAppartements) ?> résultats</div>
    </div>

    <div class="grid" id="cards" 
      data-apartments='<?= json_encode($lesAppartements, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>'>
      <!-- Les cartes seront injectées par JS -->
    </div>

    <div class="center">
      <button class="outline" onclick="loadMore()">Charger plus</button>
    </div>
  </main>

  <!-- === CONTACT SECTION === -->
  <section id="contact" class="contact-section">
    <div class="contact-card">
      <h3>Contactez-nous</h3>
      <p class="muted">Envoyez-nous un message et nous répondrons sous 24h.</p>

      <form onsubmit="event.preventDefault();alert('Message envoyé — exemple');" class="contact-form">
        <input placeholder="Nom" required />
        <input placeholder="Email" type="email" required />
        <input placeholder="Téléphone (optionnel)" />
        <input placeholder="Objet" />
        <textarea placeholder="Message" rows="4"></textarea>
        <button class="btn">Envoyer</button>
      </form>
    </div>
  </section>

  
</div>

<!-- === MODAL === -->
<div id="modal" class="modal" role="dialog" aria-modal="true" aria-hidden="true">
  <div class="modal-card">
    <div class="modal-header">
      <strong id="modalTitle">Titre</strong>
      <button class="outline" aria-label="Fermer la fenêtre" onclick="closeModal()">Fermer</button>
    </div>
    <div class="modal-body" id="modalBody"></div>
  </div>
</div>

<!-- JS -->
<script src="js/home.js" defer></script>
</body>
</html>
