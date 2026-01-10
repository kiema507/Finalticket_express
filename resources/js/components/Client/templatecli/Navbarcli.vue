<template>
  <nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top py-3" aria-label="Navigation principale">
    <div class="container">
      <!-- Logo -->
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold">
        <img src="/public/bootstrap/img/logo.jpg" class="logo" >
        Ticket<span>Express</span>
      </a>

      <!-- Toggle mobile -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu -->
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav mb-2 mb-lg-0">
  <li class="nav-item">
    <router-link :to="{ name:'accueilutil.index' }" class="nav-link" exact-active-class="active">Accueil</router-link>
  </li>
  <li class="nav-item">
    <router-link :to="{ name:'client.compagnie' }" class="nav-link" exact-active-class="active">Compagnies</router-link>
  </li>
  <li class="nav-item">
    <router-link :to="{ name:'client.trajet'}" class="nav-link" exact-active-class="active">Trajets</router-link>
  </li>
  <li class="nav-item">
    <router-link :to="{ name:'client.promo'}" class="nav-link" exact-active-class="active">Promotion(s)</router-link>
  </li>
  <li class="nav-item">
    <router-link :to="{ name:'client.contacte' }" class="nav-link" exact-active-class="active">Contact</router-link>
  </li>
  <li class="nav-item">
    <router-link :to="{ name:'client.propos'}" class="nav-link" exact-active-class="active">Présentation</router-link>
  </li>

 

  <!-- <li class="nav-item">
    <router-link :to="{ }" class="nav-link" exact-active-class="active">Fonctionnement</router-link>
  </li> -->
</ul>

<!-- Boutons utilisateur -->
<div class="d-flex gap-2 ms-auto" v-if="!loadingUser">
  <template v-if="user">
    <router-link :to="{ name: 'client.reservation' }" class="btn btn-orange btn-sm">Réserver</router-link>
    <button class="btn btn-outline-danger btn-sm" @click="logout">Déconnexion</button>
  </template>
  <template v-else>
    <a class="btn btn-orange btn-sm" @click.prevent="redirectToLogin">Réserver</a>
  </template>
</div>

      </div>
    </div>
  </nav>
</template>

<script>
import axios from "axios";

export default {
   name:'Navbarcli',
  data() {
    return {
      user: null,
      loadingUser: true,
    };
  },

  async mounted() {
    await this.fetchUser();
  },

  methods: {
    async fetchUser() {
      try {
        const response = await axios.get("/user");
        this.user = response.data || null;
      } catch {
        this.user = null;
      } finally {
        this.loadingUser = false;
      }
    },

    async logout() {
      try {
        await axios.post("/logout");
        this.user = null;
        window.location.href = "/auths/login";
      } catch (error) {
        console.error("Erreur lors de la déconnexion :", error);
      }
    },

    redirectToLogin() {
      window.location.href = "/auths/login";
    },
  },
};
</script>

<style scoped>
.navbar-nav .nav-link.active {
  font-weight: 600;
  color: #28a745 !important;
}

.btn-orange {
  background-color: #ff7f50;
  color: #fff;
}

.btn-orange:hover {
  background-color: #ff6433;
  color: #fff;
}
</style>

