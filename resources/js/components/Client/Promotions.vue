<template>
  <Navbarcli/>

  <!-- Hero -->
  <section class="promotion-hero text-white text-center py-5">
    <div class="container">
      <h1 class="fw-bold">Offres Spéciales</h1>
      <p class="lead">Réservez maintenant et économisez jusqu’à 30%</p>
      
    </div>
  </section>

  <!-- Promotions -->
  <section class="py-5 bg-light">
    <div class="container">

      <!-- Si promotions actives -->
      <div class="row g-4" v-if="paginatedPromotions.length > 0">
        <div class="col-sm-12 col-md-6" v-for="promo in paginatedPromotions" :key="promo.id_prom">
          <div class="card h-100 shadow-sm position-relative card-promo">
            <!-- Badge promo -->
            <span class="badge bg-danger promo-badge text-white position-absolute">
              🔥 Promo
            </span>

            <div class="card-body d-flex flex-column justify-content-between">
              <!-- Titre et compagnie -->
              <div class="mb-3">
                <h5 class="fw-bold">{{ promo.titre }}</h5>
                <small class="text-muted">Compagnie: {{ promo.compagnie.nom_comp }}</small>
                <p class="mt-2 text-muted">{{ promo.description }}</p>
              </div>

              <!-- Localités et prix -->
              <div v-for="bus in promo.bus" :key="bus.id_bus" class="mb-3">
                <div v-for="horaire in bus.horaires" :key="horaire.id_hor">
                  <div v-for="horloc in horaire.horlocs" :key="horloc.id_hor_loc" class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">{{ horloc.nom_loc }}</small>
                    <div class="text-end">
                      <small class="text-muted d-block"><del>{{ horloc.prix_initial }} FCFA</del></small>
                      <span class="text-success fw-bold fs-5">{{ horloc.prix_promo }} FCFA</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Type remise -->
              <p class="mb-2" v-if="promo.type_remise === 'pourcentage'">
                <span class="fw-bold text-success fs-5">{{ promo.remise }}%</span> de réduction
              </p>
              <p class="mb-2" v-else>
                <span class="fw-bold text-success fs-5">{{ promo.remise }} FCFA</span> de réduction
              </p>

              <!-- Dates -->
              <p class="small text-muted mb-3">
                ⏰ Valable du {{ moment(promo.date_debut).format('DD/MM/YYYY') }}
                au {{ moment(promo.date_fin).format('DD/MM/YYYY') }}
              </p>

              <!-- Bouton -->
              <button class="btn btn-success w-100 btn-lg mt-auto">Réserver</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Si aucune promotion -->
      <div v-else class="col-12 text-center py-5">
        <h5 class="text-muted">Il n'y a rien pour le moment.</h5>
      </div>

      <!-- Pagination -->
      <nav class="mt-4" v-if="totalPages > 1">
        <ul class="pagination justify-content-center">
          <li class="page-item" :class="{ disabled: currentPage === 1 }">
            <button class="page-link" @click="changePage(currentPage - 1)">Précédent</button>
          </li>

          <li class="page-item"
              v-for="page in totalPages"
              :key="page"
              :class="{ active: page === currentPage }">
            <button class="page-link" @click="changePage(page)">{{ page }}</button>
          </li>

          <li class="page-item" :class="{ disabled: currentPage === totalPages }">
            <button class="page-link" @click="changePage(currentPage + 1)">Suivant</button>
          </li>
        </ul>
      </nav>

    </div>
  </section>

  <Footercli/>
</template>

<script>
import Navbarcli from './templatecli/Navbarcli.vue';
import Footercli from './templatecli/Footercli.vue';
import moment from 'moment';

export default {
  components: { Navbarcli, Footercli },

  data() {
    return {
      promotions: [],
      currentPage: 1,
      itemsPerPage: 4, // 4 cartes par page
      moment: moment,
    };
  },

  computed: {
    activePromotions() {
      const today = new Date();
      return this.promotions.filter(promo => {
        const debut = new Date(promo.date_debut);
        const fin = new Date(promo.date_fin);
        return today >= debut && today <= fin;
      });
    },

    paginatedPromotions() {
      const start = (this.currentPage - 1) * this.itemsPerPage;
      return this.activePromotions.slice(start, start + this.itemsPerPage);
    },

    totalPages() {
      return Math.ceil(this.activePromotions.length / this.itemsPerPage);
    }
  },

  methods: {
    async fetchPromotions() {
      try {
        const response = await this.callapi('get','/promotionclients'); 
        if (response.status == 200) {
          this.promotions = response.data;
        }
      } catch (error) {
        console.error("Erreur lors de la récupération des promotions :", error);
      }
    },

    changePage(page) {
      if (page >= 1 && page <= this.totalPages) {
        this.currentPage = page;
      }
    }
  },

  mounted() {
    this.fetchPromotions();
  }
};
</script>

<style scoped>
.promotion-hero {
  background: linear-gradient(135deg, #198754, #28a745);
}

.card-promo {
  border-radius: 15px;
  transition: transform 0.3s, box-shadow 0.3s;
}

.card-promo:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.promo-badge {
  top: 10px;
  right: 10px;
  font-size: 0.9rem;
  padding: 0.5rem 0.8rem;
}

.card del {
  font-size: 0.9rem;
}
</style>
