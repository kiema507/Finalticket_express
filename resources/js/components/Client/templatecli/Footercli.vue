<template >


      <footer class="footer-section text-white pt-5">
  <div class="container">
    <div class="row gy-4">

      <!-- Logo & description -->
      <div class="col-lg-3 col-md-6">
        <h4 class="fw-bold">Ticket<span class="text-orange">Express</span></h4>
        <p class="small mt-3">
          Une nouvelle référence pour vos voyages à travers le Burkina Faso.
          Confort, sécurité et ponctualité dès aujourd’hui.
        </p>

        <div class="d-flex gap-3 mt-3">
          <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

      <!-- Liens rapides -->
      <div class="col-lg-3 col-md-6">
  <h6 class="fw-semibold mb-3">Liens rapides</h6>
  <ul class="list-unstyled footer-links">
    <li><a href="#">Réserver un billet</a></li>
    <li>
      <router-link :to="{ name:'client.trajet'}" class="nav-link">Nos destinations</router-link>
    </li>
    <li>
      <a
        href="/apk/TicketExpress.apk"
        class="nav-link"
        download
        target="_blank"
      >
        Télécharger l'application
      </a>
    </li>
  </ul>
</div>


      <!-- Informations -->
      <div class="col-lg-3 col-md-6">
        <h6 class="fw-semibold mb-3">Informations</h6>
        <ul class="list-unstyled footer-links">
          <li><router-link :to="{ name:'client.propos'}" class="nav-link" >À propos</router-link></li>
          <li><router-link :to="{ name:'client.condition'}">Conditions générales</router-link></li>
          <li><router-link :to="{ name:'client.politique'}">Politique de confidentialité</router-link></li>

        </ul>
      </div>

      <!-- Contact -->
      <div class="col-lg-3 col-md-6">
        <h6 class="fw-semibold mb-3">Contact</h6>
        <p class="small"><i class="fa fa-location-dot text-orange me-2"></i>
          Avenue de l'Indépendance<br>Ouagadougou, Burkina Faso
        </p>
        <p class="small"><i class="fa fa-phone text-orange me-2"></i>+226 03 27 85 34</p>
        <p class="small"><i class="fa fa-envelope text-orange me-2"></i>ticketexpress226@gmail.com</p>
      </div>

    </div>

    <hr class="border-secondary my-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pb-3">
      <p class="mb-2 mb-md-0 small">&#169;&nbsp; {{ new Date().getFullYear() }}Ticket Express. Tous droits réservés.</p>
     <p class="mb-0 small">
      Paiements sécurisés via : 
      <i class="fas fa-money-bill text-orange"></i> Espèces & 
      <i class="fas fa-phone text-orange"></i> Mobile Money 
    </p>

    </div>
  </div>
</footer>


</template>
<script>
export default {
   name:'Footercli' 
}
</script>
