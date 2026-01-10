<template>
  <Navbarcli/>

  <section class="alert-gare-section">
    <div class="gare-info">
      <p class="gare-marquee">
        ⚠️ Présentez-vous à la <strong>gare 1 heure avant</strong> le départ. ||
        Toute modification ou annulation doit être effectuée
        <strong>au moins 2 heures avant</strong> le départ. ⚠️
      </p>
    </div>
  </section>

  <!-- HERO SLIDER -->
 <section class="hero p-0">
   <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <div class="hero-slide hero-bg" style="background-image:url('/bootstrap/img/slide3.jpeg')"></div>
      </div>
      <div class="carousel-item">
        <div class="hero-slide hero-bg" style="background-image:url('/bootstrap/img/trajets.jpeg')"></div>
      </div>
      <div class="carousel-item">
        <div class="hero-slide hero-bg" style="background-image:url('/bootstrap/img/slide1.jpeg')"></div>
      </div>
    </div>
  </div>

  <div class="hero-content">
    <div class="container text-center">
      <span class="badge rounded-pill text-bg-warning mb-3">Réservez en ligne 24h/24</span>

      <h1>
        Voyagez à travers le <span>Burkina Faso</span><br>
        en toute sérénité
      </h1>
      <p class="hero-texts mt-3">
        Réservez vos billets de bus en toute simplicité.<br>
        Profitez de trajets confortables,<br> de tarifs accessibles
        et d’un service fiable, partout et à tout moment.
      </p>

      <!-- FORMULAIRE -->
      <div class="container-fluid">
        <div class="row justify-content-center mt-5">
          <div class="col-12">
            <div class="card shadow border-0 search-card w-100">
              <div class="card-body p-4">
                <div class="row g-3 align-items-end">
                  <div class="col-12 col-md-10">
  <label class="form-label fw-semibold">Trajet</label>
  <multiselect
    v-model="ajoutercli.id_trajet"
    :options="trajets"
    :track-by="'id'" 
    :custom-label="trajet => `${trajet.depart_trajet} ↔ ${trajet.arrive_trajet} : ${trajet.distance} Km`"
    placeholder="Sélectionner le trajet ici"
    :append-to-body="true"
    @blur="v$.ajoutercli.id_trajet.$touch()"
  />
  <div v-if="v$.ajoutercli.id_trajet.$error">
    <span v-if="v$.ajoutercli.id_trajet.required.$invalid" class="text-danger">
      Ce champ est obligatoire
    </span>
  </div>
</div>


                  <div class="col-12 col-md-2 d-grid mt-2 mt-md-0">
                    <button class="btn btn-orange" @click="rechercher">
                      <i class="fa fa-search me-2"></i> Rechercher
                    </button>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

     <!-- TABLEAU RESULTATS -->

    </div>
  </div>
</section>

<section>
  <div v-if="resultats.length" class="row justify-content-center mt-5 g-3">

    <template v-for="(res, index) in resultats" :key="index">

      <!-- Carte pour chaque trajet -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">

          <div class="card-body">

            <h5 class="card-title text-primary fw-bold">
              {{ res.depart_trajet }} ↔ {{ res.arrive_trajet }}
            </h5>

            <p class="card-text mb-2">
              <span class="fw-semibold">Compagnie:</span> {{ res.compagnie }}
            </p>

            <p class="card-text mb-2">
              <span class="fw-semibold">Heures:</span>
              <span class="badge bg-light text-dark">
                {{ res.heure }}
              </span>
            </p>

            <!-- Bouton Collapse pour localités -->
            <button class="btn btn-sm btn-outline-success w-100"
                    data-bs-toggle="collapse"
                    :data-bs-target="'#loc-card-'+index">
              <i class="fa fa-map-marker-alt me-1"></i> Localités
            </button>

            <!-- Localités déroulantes -->
            <div class="collapse mt-2" :id="'loc-card-'+index">
              <ul class="list-group list-group-flush">
                <li class="list-group-item py-2" v-for="loc in res.localites" :key="loc.id_hor_loc">
                  <div class="fw-semibold">{{ loc.nom_loc }}</div>
                  <small>
                    Aller: {{ loc.prix_aller }} FCFA<br>
                    Retour: {{ loc.prix_aller_retour }} FCFA<br>
                    Dist: {{ loc.distance }} km
                  </small>
                </li>
              </ul>
            </div>

          </div>

        </div>
      </div>

    </template>

  </div>

  <!-- Message si pas de résultats -->
  <div v-else class="mt-4 text-center text-muted">
    Aucun résultat à afficher.
  </div>
</section>



  <!-- Stats Section -->
  <section class="stats-section py-5 bg-light">
    <div class="container text-center">
      <h2 class="stats-title mb-3">Ticket Express en Chiffres</h2>
      <p class="stats-subtitle mb-5">
        Notre expérience et notre fiabilité au service de vos voyages à travers le Burkina Faso.
        Des trajets sûrs, confortables et accessibles à tous.
      </p>

      <div class="row g-4">
        <div class="col-lg-3 col-md-6" v-for="(stat, idx) in stats" :key="idx">
          <div class="stat-card p-4 bg-white shadow-sm rounded">
            <i :class="stat.icon" class="stat-icon fa-2x text-orange mb-3"></i>
            <h3 class="fw-bold">{{ stat.value }}</h3>
            <p class="mb-0">{{ stat.label }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <Footercli/>
</template>

<script>
import Navbarcli from './templatecli/Navbarcli.vue';
import Footercli from './templatecli/Footercli.vue';
import Multiselect from 'vue-multiselect';
import { toast } from 'vue3-toastify';
import {required}   from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';

export default {
  name: 'Header',
  components: { Navbarcli, Footercli, Multiselect },
  setup(){
    return{
        v$: useVuelidate()
    }
  },
  data() {
    return {
      trajets: [],
      ajoutercli: { id_trajet: null, id_loc: null },
      localitesFiltrees: [],
      resultats: [],
      totaltrajets: 0,
      totalcompagnies: 0,
      totalutilisateurs:0,
      stats: [
        { icon: 'fa-solid fa-route', value: '0+', label: 'Trajets' },
        { icon: 'fa-solid fa-bus', value: '0+', label: 'Compagnies qualifiées' },
        { icon: 'fa-solid fa-users', value: '0+', label: 'utilisateurs' },
        { icon: 'fa-solid fa-smile', value: '100%', label: 'Clients satisfaits' }
      ],
      currentPage: 1,        // page courante
      perPage: 5,  
    };
  },
  computed: {
  paginatedResults() {
    const start = (this.currentPage - 1) * this.perPage;
    const end = start + this.perPage;
    return this.resultats.slice(start, end);
  },

  totalPages() {
    return Math.ceil(this.resultats.length / this.perPage);
  },
    // groupedResults() {
    //   const groups = {};

    //   this.resultats.forEach(item => {
    //     const key = `${item.depart_trajet}↔${item.arrive_trajet}`;

    //     if (!groups[key]) {
    //       groups[key] = {
    //         compagnie: item.compagnie,
    //         depart_trajet: item.depart_trajet,
    //         arrive_trajet: item.arrive_trajet,
    //         localites: item.localites,
    //         heures: []
    //       };
    //     }

    //     if (!groups[key].heures.includes(item.heure)) {
    //       groups[key].heures.push(item.heure);
    //     }
    //   });

    //   return Object.values(groups);
    // },
  
},

validations(){
  return {
    ajoutercli:{
      id_trajet:{required}
    }
  }
},
  methods: {
    async affichertrajetclients() {
      try {
        const response = await this.callapi('get', '/listertrajets_clients');
        if (response.status === 200) this.trajets = response.data;
      } catch (err) {
        console.error(err);
      }
    },

    async totaltrajet() {
      const response = await this.callapi('get', '/totaltrajet');
      if (response.status === 200) this.totaltrajets = response.data;
      this.stats[0].value = this.totaltrajets + '+';
    },

    async totalcompagnie() {
      const response = await this.callapi('get', '/totalcompagnies');
      if (response.status === 200) this.totalcompagnies = response.data;
      this.stats[1].value = this.totalcompagnies + '+';
    },

  async totalutilisateur() {
  try {
    const response = await this.callapi('get', '/totalutilisateurs');
    if (response.status === 200) {
      this.totalutilisateurs = response.data;
      this.stats[2].value = this.totalutilisateurs + '+';
    }
  } catch (error) {
    console.error(error);
  }
}
,

    async chargerLocalites() {
      if (!this.ajoutercli.id_trajet) {
        this.localitesFiltrees = [];
        this.ajoutercli.id_loc = null;
        return;
      }

      try {
        const response = await this.callapi(
          'get',
          `/localites-par-trajet_clients/${this.ajoutercli.id_trajet}`
        );
        this.localitesFiltrees = Array.isArray(response.data) ? response.data : [];
        this.ajoutercli.id_loc = null;
      } catch (err) {
        console.error(err);
      }
    },
async rechercher() {
  // ➤ Vérifie que le trajet est sélectionné et que l'ID est valide
  if (
    !this.ajoutercli.id_trajet ||
    (!this.ajoutercli.id_trajet.id_trajet &&
      !this.ajoutercli.id_trajet.id &&
      typeof this.ajoutercli.id_trajet !== "number")
  ) {
    toast.warning("Veuillez sélectionner un trajet avant de rechercher");
    return;
  }

  // ➤ EXTRAIT L’ID DU TRAJET
  const idTrajet =
    this.ajoutercli.id_trajet.id_trajet ??
    this.ajoutercli.id_trajet.id ??
    this.ajoutercli.id_trajet; // fallback si c’est déjà un nombre

  try {
    const response = await axios.get(`/reservclientaccueilles/${idTrajet}`);

    // ➤ Assure-toi que les résultats sont un tableau
    this.resultats = Array.isArray(response.data.data)
      ? response.data.data
      : [];

    if (this.resultats.length === 0) {
      toast.info("Aucun horaire trouvé pour ce trajet");
    }
  } catch (error) {
    console.error("Erreur API :", error);
    toast.error("Erreur lors de la récupération des horaires");
    this.resultats = [];
  }
}


,


    
  },
  watch: {
    'ajoutercli.id_trajet'(newVal) {
      if (newVal) this.chargerLocalites();
      else this.localitesFiltrees = [];
    }
  },
  mounted() {
    this.affichertrajetclients();
    this.totaltrajet();
    this.totalcompagnie();
    this.totalutilisateur();
  }
};
</script>

<style>

  .carousel-inner::before {
  content: "";
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.4);
}

.search-card {
  background: rgba(255, 255, 255, 0.85);
  border-radius: 8px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}




.hero-content h1,
.hero-content p {
  color: #0e0a01;
}

.hero-texts {
  font-size: 1.3rem;
  line-height: 1.9;
  color: #2b1d00;
  max-width: 720px;
  margin: 0 auto;
  font-weight: 400;
  letter-spacing: 0.4px;
  opacity: 0.9;
}



.hero-texts::after {
  content: "";
  display: block;
  width: 60px;
  height: 3px;
  background: linear-gradient(90deg, #198754, #28a745);
  margin: 18px auto 0;
  border-radius: 5px;
}


.hero-texts {
  animation: fadeUp 0.8s ease-out;
}

@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(12px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}



.multiselect__content {
  max-height: 300px;
  overflow-y: auto;
}

.alert-gare-section {
  position: relative;
  width: 100%;
  overflow: hidden;
  padding: 10px 0;
  background: linear-gradient(135deg, #198754, #28a745);
}

.gare-info {
  width: 100%;
  overflow: hidden;
  position: relative;
}

.gare-marquee {
  display: inline-block;
  white-space: nowrap;
  padding-left: 100%;
  animation: scrollText 15s linear infinite;
  font-size: 1.4rem;
  font-weight: 600;
  color: #fff;
}

@keyframes scrollText {
  0% { transform: translateX(0); }
  100% { transform: translateX(-100%); }
}

.table-hover tbody tr:hover {
  background-color: #f6fff9;
}

.locality-table th {
  font-size: 0.75rem;
  text-transform: uppercase;
}

.locality-table td {
  font-size: 0.85rem;
}

.badge {
  font-size: 0.8rem;
}

.btn-outline-success {
  --bs-btn-hover-bg: #198754;
  --bs-btn-hover-color: #fff;
}


</style>

<style src="vue-multiselect/dist/vue-multiselect.css"></style>
