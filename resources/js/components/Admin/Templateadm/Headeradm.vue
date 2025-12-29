<template>
    <div>
          <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-3">
          <!-- Sidebar toggle (mobile) -->
          <button class="btn btn-outline-primary d-md-none me-2" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#mobileSidebar">
            <i class="fa-solid fa-bars"></i>
          </button>

          <span class="navbar-brand fw-bold textes">Tableau de bord</span>

          <!-- Search (desktop only) -->
<!-- Barre de recherche -->
<form
  class="d-none d-md-flex ms-auto me-3 position-relative"
  role="search"
  @submit.prevent="rechercher"
>
  <input
    v-model="termeRecherche"
    class="form-control form-control-sm"
    type="search"
    placeholder="Rechercher..."
    aria-label="Rechercher"
  />

  <!-- Résultats -->
  <div
    v-if="resultats.length > 0"
    class="position-absolute bg-white shadow rounded w-100 mt-1 p-2"
    style="z-index: 2000; max-height: 300px; overflow-y: auto;"
  >
    <div
      v-for="item in resultats"
      :key="item.id"
      class="p-2 border-bottom small"
      style="cursor: pointer;"
      @click="selectionnerResultat(item)"
    >
      🔍 {{ item.nom_pass || item.depart_trajet || item.nom_util }}
    </div>
  </div>
</form>


          <!-- Actions -->
          <div class="d-flex align-items-center">
  <!-- Notifications Dropdown -->
  <div class="dropdown ms-auto me-3">
  <button class="btn btn-link position-relative textes" id="notifDropdown"
          data-bs-toggle="dropdown"
          @click="notificationCount = 0"
          aria-expanded="false" aria-label="Notifications">
    <i class="fa-solid fa-bell fa-lg"></i>

    <!-- Badge animée -->
    <transition name="fade-scale">
      <span v-if="notificationCount > 0"
            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger fw-bold">
        {{ notificationCount }}
      </span>
    </transition>
  </button>

  <ul class="dropdown-menu dropdown-menu-end shadow p-3 border-0"
      aria-labelledby="notifDropdown"
      style="width: 360px; max-height: 400px; overflow-y: auto; border-radius: 0.5rem;">
    
    <li class="dropdown-header fw-bold text-dark mb-3">
      <i class="fa-solid fa-clock me-2 text-primary"></i>
      Réservations récentes
    </li>

    <!-- Notifications -->
    <li v-for="notif in recentReservations" :key="notif.id" class="mb-2">
      <a href="#"
         @click.prevent.stop="marquerCommeLue(notif.id)"
         class="dropdown-item rounded d-flex justify-content-between align-items-start p-2"
         :class="{ 'text-muted': notif.est_lue, 'fw-bold': !notif.est_lue }"
         style="white-space: normal; background-color: #f8f9fa;"
         @mouseover="hover = true" @mouseleave="hover = false">
        <div class="flex-grow-1">
          <div class="text-dark">{{ notif.titre }}</div>
          <small class="text-secondary">{{ notif.contenu }}</small>
        </div>
        <div class="text-end ms-2">
          <i v-if="!notif.est_lue" class="fa-solid fa-circle text-primary" style="font-size: 0.5rem;"></i><br>
          <small class="text-muted fst-italic">{{ formatDate(notif.created_at) }}</small>
        </div>
      </a>
    </li>

    <!-- Aucune notification -->
    <li v-if="recentReservations.length === 0"
        class="dropdown-item text-center text-muted fst-italic">
      Aucune nouvelle réservation
    </li>

    <li><hr class="dropdown-divider" /></li>

    <li>
      <router-link class="dropdown-item text-center textes fw-semibold"
                   :to="{ name: 'admin.liste' }">
        <i class="fa-solid fa-list me-1"></i> Voir toutes les réservations
      </router-link>
    </li>
  </ul>
</div>



            <!-- User Dropdown -->
            <div class="dropdown">
              <a href="#" class="d-flex align-items-center text-decoration-none" id="userDropdown"
                data-bs-toggle="dropdown" aria-expanded="false">
                <span class="me-2 textes">Bienvenue, <strong>{{ infos.nom }} {{ infos.prenom }}</strong></span>
                <img src="/public/bootstrap/img/user.jpg" class="rounded-circle" alt="Photo de profil de Kiema Noe"
                  style="width: 40px; height: 40px;" />
              </a>
              <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                <li><router-link :to="{  name:'admin.profil' }" class="dropdown-item" ><i class="fa-solid fa-user me-2"></i> Profil</router-link></li>
                <!-- <li><a class="dropdown-item" href="#"><i class="fa-solid fa-pen me-2"></i> Modifier</a></li> -->
                <li>
                  <hr class="dropdown-divider" />
                </li>
                <li><a class="dropdown-item text-danger"  @click="deconnexion()" href="#"><i class="fa-solid fa-right-from-bracket me-2"></i>
                    Déconnexion</a></li>
              </ul>
            </div>
          </div>
        </nav>
    </div>
</template>
<script>
export default {
   name:'Headeradm' ,
   data(){
    return{
      infos: {
      nom: '',
      prenom: '',
    },
      notificationCount: 0,
      recentReservations: [],
      termeRecherche: '',
      resultats: [] // pour stocker les résultats de recherche
    }
},
methods:{
async informations() {
  try {
    const response = await this.callapi('get', '/obtenirinfoadms');

    if (response.status === 200) {
      // Les infos sont bien retournées
      this.infos = response.data;
    } else {
      console.error('Réponse inattendue:', response);
      this.$swal.fire('Erreur', 'Impossible de récupérer les informations.', 'error');
    }
  } catch (error) {
    console.error('Erreur lors de la récupération des informations:', error);
    this.$swal.fire('Erreur', 'Une erreur est survenue.', 'error');
  }
},
async deconnexion() {
  try {
    const response = await this.callapi('get', '/deconnexionadm');

    if (response.status === 200 && response.data?.message) {
      // Afficher le message et attendre que l'utilisateur clique sur "OK"
      await this.$swal.fire({
        icon: 'success',
        title: 'Déconnexion réussie',
        text: 'Vous allez être redirigé vers la page de connexion.',
        showConfirmButton: false,
        timer: 1000
      });

      // Puis rediriger
      window.location.href = "/auths/login";
    } else {
      this.$swal.fire(
        'Erreur',
        'La déconnexion n’a pas pu être effectuée.',
        'error'
      );
    }
  } catch (error) {
    console.error('Erreur lors de la déconnexion:', error);
    this.$swal.fire(
      'Erreur',
      'Une erreur est survenue lors de la déconnexion.',
      'error'
    );
  }
},
async loadNotifications() {
  try {
    const response = await axios.get('/notifications-recents');

    this.recentReservations = response.data.notifications.map(n => ({
      ...n,
      est_lue: n.est_lue || false
    }));

    this.notificationCount = this.recentReservations.filter(n => !n.est_lue).length;

  } catch (error) {
    console.error('Erreur lors du chargement des notifications :', error);
  }
}
,

async marquerCommeLue(id) {
  try {
    await axios.post(`/notifications/${id}/lue`);
    
    // Trouver la notif et la marquer comme lue
    const notif = this.recentReservations.find(n => n.id === id);
    if (notif) notif.est_lue = true;
    
    // Mettre à jour le compteur (si tu comptes seulement les non-lues)
    this.notificationCount = this.recentReservations.filter(n => !n.est_lue).length;
    
  } catch (error) {
    console.error('Erreur lors du marquage comme lue :', error);
  }
},
formatDate(dateStr) {
    const date = new Date(dateStr);
    const now = new Date();
    const diff = Math.floor((now - date) / 60000); // minutes

    if (diff < 1) return "à l'instant";
    if (diff < 60) return `il y a ${diff} min`;
    const hours = Math.floor(diff / 60);
    return `il y a ${hours}h`;
  },

   async rechercher() {
    if (!this.termeRecherche.trim()) {
      this.resultats = [];
      return;
    }

    try {
      const response = await axios.get(`/recherche`, {
        params: { q: this.termeRecherche }
      });
      this.resultats = response.data;
      console.log('Résultats trouvés :', this.resultats);
    } catch (error) {
      console.error("Erreur lors de la recherche :", error);
    }
  },
  selectionnerResultat(item) {
  console.log('Élément choisi :', item);
  this.termeRecherche = ''; // vide le champ
  this.resultats = []; // ferme la liste

  // Exemple : si c’est une réservation
  // this.$router.push({ name: 'admin.reservation.detail', params: { id: item.id } });
}




},
mounted(){
 this.informations();
 this.loadNotifications();
  // 👂 Quand une notif est créée ailleurs
  window.addEventListener('nouvelle-notification', this.loadNotifications);
},
  beforeUnmount() {
    // ❌ Nettoie l'écouteur pour éviter les fuites mémoire
    window.removeEventListener('nouvelle-notification', this.loadNotifications);
  }
}
</script>

<style>
.fade-scale-enter-active,
.fade-scale-leave-active {
  transition: all 0.3s ease;
}
.fade-scale-enter-from,
.fade-scale-leave-to {
  transform: scale(0.5);
  opacity: 0;
}

</style>