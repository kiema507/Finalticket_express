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
          <div class="hero-slide" style="background-image:url('/bootstrap/img/slide3.jpeg')"></div>
        </div>
        <div class="carousel-item">
          <div class="hero-slide" style="background-image:url('/bootstrap/img/trajets.jpeg')"></div>
        </div>
        <div class="carousel-item">
          <div class="hero-slide" style="background-image:url('/bootstrap/img/slide1.jpeg')"></div>
        </div>
      </div>
    </div>

    <!-- CONTENU PAR-DESSUS -->
    <div class="hero-content">
      <div class="container text-center">
        <span class="badge rounded-pill text-bg-warning mb-3">Réservez en ligne 24h/24</span>

        <h1>
          Voyagez à travers le <span>Burkina Faso</span><br>
          en toute sérénité
        </h1>

        <p class="hero-texts mt-3">
          Réservez vos billets de bus en quelques clics.
          Des trajets confortables, des prix abordables et un service fiable.
        </p>

        <!-- FORMULAIRE -->
        <div class="container-fluid">
          <div class="row justify-content-center mt-5">
            <div class="col-12">
              <div class="card shadow border-0 search-card w-100">
                <div class="card-body p-4">
                  <div class="row g-3 align-items-end">
                    <!-- TRAJET -->
                    <div class="col-12 col-md-10">
                      <label class="form-label fw-semibold">Trajet</label>
                      <multiselect
                        v-model="ajoutercli.id_trajet"
                        :options="trajets"
                        :custom-label="trajet => `${trajet.depart_trajet}↔${trajet.arrive_trajet}:${trajet.distance} Km`"
                        :searchable="true"
                        :close-on-select="true"
                        placeholder="Sélectionner le trajet ici"
                        :append-to-body="true"
                      />
                    </div>

                    <!-- BOUTON -->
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
        <div v-if="resultats.length" class="row justify-content-center mt-5">
          <div class="col-12">
            <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead class="table-dark">
                  <tr>
                    <th>#</th>
                    <th>Compagnie</th>
                    <th>Départ</th>
                    <th>Arrivée</th>
                    <th>Localité</th>
                    <th>Heure</th>
                    <th>Prix</th>
                    <th>Réserver</th>
                  </tr>
                </thead>
                <tbody>
                 <tr v-for="(res, index) in resultats" :key="index">
  <td>{{ index + 1 }}</td>
  <td>{{ res.compagnie }}</td>
  <td>{{ res.depart_trajet }}</td>
  <td>{{ res.arrive_trajet }}</td>
  <td class="p-0">
    <div class="table-responsive">
      <table class="table table-sm table-bordered mb-0 text-center align-middle">
        <thead class="table-success small text-white bg-success">
          <tr>
            <th>#</th>
            <th>Localité</th>
            <th>Aller</th>
            <th>Retour</th>
            <th>Dist.</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="loc in res.localites" :key="loc.id_hor_loc" class="small text-nowrap">
            <td>{{ loc.ordre_loc }}</td>
            <td>{{ loc.nom_loc }}</td>
            <td>{{ loc.prix_aller }} FCFA</td>
            <td>{{ loc.prix_aller_retour }} FCFA</td>
            <td>{{ loc.distance }} km</td>
          </tr>
        </tbody>
      </table>
    </div>
  </td>
  <td>{{ res.heure }}</td>
  <td>{{ res.prix }} FCFA</td>
  <td>
    <button class="btn btn-success btn-sm" @click="reserver(res)">Réserver</button>
  </td>
</tr>

                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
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

export default {
  name: 'Header',
  components: { Navbarcli, Footercli, Multiselect },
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
      ]
    };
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
  if (!this.ajoutercli.id_trajet) return;

  try {
    const response = await this.callapi(
      'get',
      `/reservclientaccueilles/${this.ajoutercli.id_trajet}`
    );

    let data = [];
    if (Array.isArray(response.data.data)) {
      data = response.data.data;
    } else if (Array.isArray(response.data)) {
      data = response.data;
    } else {
      console.error("Format API inattendu :", response.data);
    }

    this.resultats = data;

  } catch (error) {
    console.error("Erreur API :", error);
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
.hero-content h1,
.hero-content p {
  color: #0e0a01;
}

.hero-texts {
  font-size: 1.15rem;
  line-height: 1.8;
  color: #86102d !important;
  max-width: 700px;
  margin: 0 auto;
  font-weight: 400;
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
</style>

<style src="vue-multiselect/dist/vue-multiselect.css"></style>
