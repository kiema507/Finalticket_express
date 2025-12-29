<template >
       
    <Navbarcli/>
<!-- HERO -->
<section class="bg-light py-5">
  <div class="container text-center">
    
    <h1 class="fw-bold display-6">
      À propos de Ticket<span class="text-orange">Express</span>
    </h1>
    <p class="text-muted mt-3 col-lg-8 mx-auto">
      La plateforme qui simplifie la réservation de billets de bus
      à travers tout le Burkina Faso.
    </p>
  </div>
</section>


<!-- PRESENTATION -->
<section class="py-5">
  <div class="container">
    <div class="row align-items-center g-4">

      <div class="col-lg-6">
        <h3 class="fw-bold mb-3">
  Qui sommes-nous ?
  <span class="d-block bg-orange mt-2" style="width:60px;height:4px;"></span>
</h3>
        <p class="text-muted">
          TicketExpress est né d’un constat simple : réserver un billet
          de bus devait être plus rapide, plus fiable et accessible à tous.
        </p>
        <p class="text-muted">
          Nous collaborons avec les meilleures compagnies de transport
          afin de proposer des trajets sécurisés, des bus modernes
          et des horaires fiables partout au Burkina Faso.
        </p>
      </div>

      <div class="col-lg-6 text-center logos-container">
        <img src="/public/bootstrap/img/logo.jpg" class="logos img-fluid rounded shadow" alt="TicketExpress">
      </div>

    </div>
  </div>
</section>



<!-- MISSION / VISION -->
<section class="bg-light py-5">
  <div class="container">
    <div class="row g-4">

      <div class="col-md-6">
        <div class="p-4 bg-white shadow-sm rounded h-100">
          <i class="fa fa-bullseye fa-2x text-orange mb-3"></i>
          <h5 class="fw-bold">Notre mission</h5>
          <p class="text-muted">
            Simplifier la réservation de billets de bus
            en offrant une plateforme rapide, fiable et sécurisée.
          </p>
        </div>
      </div>

      <div class="col-md-6">
        <div class="p-4 bg-white shadow-sm rounded h-100">
          <i class="fa fa-eye fa-2x text-orange mb-3"></i>
          <h5 class="fw-bold">Notre vision</h5>
          <p class="text-muted">
            Devenir la référence du transport interurbain
            en Afrique de l’Ouest grâce à l’innovation digitale.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- POURQUOI NOUS -->
<section class="py-5">
  <div class="container text-center">

    <h2 class="fw-bold mb-4">Pourquoi choisir TicketExpress ?</h2>

    <div class="row g-4">

      <div class="col-md-4">
        <i class="fa fa-shield-halved fa-2x text-orange mb-3"></i>
        <h6 class="fw-bold">Sécurité</h6>
        <p class="small text-muted">
          Compagnies certifiées et trajets fiables.
        </p>
      </div>

      <div class="col-md-4">
        <i class="fa fa-clock fa-2x text-orange mb-3"></i>
        <h6 class="fw-bold">Gain de temps</h6>
        <p class="small text-muted">
          Réservation rapide en quelques clics.
        </p>
      </div>

      <div class="col-md-4">
        <i class="fa fa-mobile-screen fa-2x text-orange mb-3"></i>
        <h6 class="fw-bold">Accessible partout</h6>
        <p class="small text-muted">
          Disponible sur mobile, tablette et ordinateur.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- CHIFFRES -->
<section class="stats-section">
  <div class="container text-center">

    <h2 class="stats-title">TicketExpress en chiffres</h2>
    <p class="stats-subtitle">
      Des résultats qui illustrent notre engagement envers nos clients.
    </p>

    <div class="row g-4 mt-4">

      <div class="col-lg-3 col-md-6">
        <div class="stat-card">
          <i class="fa-solid fa-bus stat-icon"></i>
          <h3>05+</h3>
          <p>Compagnies partenaires</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="stat-card">
          <i class="fa-solid fa-route stat-icon"></i>
          <h3>10+</h3>
          <p>Trajets disponibles</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="stat-card">
          <i class="fa-solid fa-users stat-icon"></i>
          <h3> 200+</h3>
          <p>Clients satisfaits</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="stat-card">
          <i class="fa-solid fa-circle-check stat-icon"></i>
          <h3>98%</h3>
          <p>Satisfaction client</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- CTA -->
<section class="bg-orange  py-5">
  <div class="container text-center">
    <h3 class="fw-bold mb-3">Prêt à voyager avec TicketExpress ?</h3>
    <p class="mb-4">
      Réservez votre billet dès maintenant et voyagez en toute sérénité.
    </p>
    <router-link :to="{ name:'client.trajet' }" class="btn btn-orange px-4 py-2 fw-semibold">
      Voir les trajets
    </router-link>
  </div>
</section>
  
    <Footercli/>

</template>
<script>
import Navbarcli from './templatecli/Navbarcli.vue';
import Footercli from './templatecli/Footercli.vue';
export default {
   components:{
    Navbarcli,
    Footercli
   },

    data() {
    return {
      
    };
  },
  methods: {
   
  }
}
</script>

<style>
/* Conteneur du logo */
.logos-container {
  margin: 20px auto;      /* espace autour du logo */
  max-width: 300px;       /* largeur max du conteneur */
}

/* Le logo lui-même */
.logos {
  border-radius: 15px;    /* coins arrondis */
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15); /* ombre */
  transition: transform 0.3s ease; /* animation hover */
}

/* Effet au survol */
.logos:hover {
  transform: scale(1.05); /* zoom léger */
}
</style>