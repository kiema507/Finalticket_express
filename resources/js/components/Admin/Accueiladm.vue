<template>
  <div class="container-fluid">
    <div class="row flex-nowrap">
      <!-- Sidebar (desktop) -->
       <Navbaradm/>
      <!-- Main content -->
      <div class="col p-0">
        <!-- Header -->
       <Headeradm/>
        <!-- Dashboard content -->
        <div class="p-4">
          <h2 class="fw-bold">Tableau de bord</h2>
          <p class="text-muted">Gérez vos réservations de bus en temps réel</p>

          <!-- Stats -->
          <div class="row g-3 mb-4 ">
            <div class="col-md-3 col-6">
<div class="card card-stat shadow border-0">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h4>{{ reservationsToday.toString().padStart(2, '0') }}</h4>
      <small>Réservations aujourd’hui</small>
      <p :class="{ 'text-success': variationPourcent() >= 0, 'text-danger': variationPourcent() < 0 }" class="m-0">
        {{ variationPourcent() >= 0 ? '+' : '' }}{{ variationPourcent() }}% depuis hier
      </p>
      <div class="progress" style="height: 6px;">
        <div class="progress-bar bg-primary" :style="{ width: Math.min(reservationsToday, 100) + '%' }" role="progressbar" :aria-valuenow="Math.min(reservationsToday, 100)" aria-valuemin="0" aria-valuemax="100"></div>
      </div>
    </div>
    <div>
      <i class="fa-solid fa-calendar-day fa-2x text-primary"></i>
    </div>
  </div>
</div>

</div>


<div class="col-md-3 col-6">
  <div class="card card-stat shadow border-0">
    <div class="d-flex justify-content-between">
      <div>
        <h4>{{ totalUsers }}</h4>
        <small>Utilisateurs inscrits</small>
        <p :class="{ 'text-success': userPercent >= 0, 'text-danger': userPercent < 0 }" class="m-0">
          {{ userPercent >= 0 ? '+' : '' }}{{ userPercent }}% cette année
        </p>

        <div class="progress" style="height: 6px;">
          <div
            class="progress-bar bg-success"
            role="progressbar"
            :style="{ width: Math.min(Math.abs(userPercent), 100) + '%' }"
            aria-valuenow="70"
            aria-valuemin="0"
            aria-valuemax="100">
          </div>
        </div>
      </div>
      <i class="fa-solid fa-user-group fa-2x text-success"></i>
    </div>
  </div>
</div>


<div class="col-md-3 col-6">
  <div class="card card-stat shadow border-0">
    <div class="d-flex justify-content-between">
      <div>
        <h4>{{ revenuJour.toLocaleString('fr-FR') }} FCFA</h4>
        <small>Revenus du jour</small>
        <p :class="{'text-success': variationRevenu >= 0, 'text-danger': variationRevenu < 0}" class="m-0">
          {{ variationRevenu >= 0 ? '+' : '' }}{{ variationRevenu }}% objectif: {{ objectif.toLocaleString('fr-FR') }} FCFA
        </p>

        <div class="progress" style="height: 6px;">
          <div class="progress-bar bg-warning" role="progressbar"
            :style="{width: ((revenuJour / objectif) * 100).toFixed(0) + '%'}"
            aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
      <i class="fa-solid fa-wallet fa-2x text-warning"></i>
    </div>
  </div>
</div>

                      <!-- Taux d'occupation -->
          <div class="col-md-3 col-6">
            <div class="card card-stat shadow border-0">
              <div class="d-flex justify-content-between">
                <div>
                  <h4>{{ taux }}%</h4>
                  <small>Taux d’occupation</small>
                 <p :class="taux < 50 ? 'text-danger m-0' : (taux < 80 ? 'text-warning m-0' : 'text-success m-0')">
  {{ taux < 50 ? 'Faible occupation' : (taux < 80 ? 'Bon niveau' : 'Excellent !') }}
</p>
                  <div class="progress" style="height: 6px;">
                    <div class="progress-bar bg-danger" role="progressbar" :style="{ width: taux + '%' }" :aria-valuenow="taux" aria-valuemin="0" aria-valuemax="100"></div>
                  </div>
                </div>
                <i class="fa-solid fa-chart-line fa-2x text-danger"></i>
              </div>
            </div>
          </div>
        </div>

          <!-- Actions rapides -->
           <div class="row g-3 mb-4">
  <div class="col-12">
    <div class="card shadow border-0">
      <div class="card-header bg-white fw-semibold d-flex align-items-center">
        <i class="fa-solid fa-bolt text-warning me-2 fs-5"></i>
        <span class="text-dark">Actions rapides</span>
      </div>

      <div class="card-body">
        <div class="row g-3">

          <div class="col-md-4 col-sm-6">
            <router-link :to="{ name: 'admin.role' }" class="btn btn-outline-success w-100 d-flex align-items-center shadow justify-content-center gap-2">
              <i class="fa-solid fa-user-shield"></i> Ajouter rôle
            </router-link>
          </div>

          <div class="col-md-4 col-sm-6">
            <router-link :to="{ name: 'admin.util' }" class="btn btn-outline-primary w-100 d-flex shadow align-items-center justify-content-center gap-2">
              <i class="fa-solid fa-user-plus"></i> Ajouter utilisateur
            </router-link>
          </div>

          <div class="col-md-4 col-sm-6">
            <router-link :to="{ name: 'admin.comp' }" class="btn btn-outline-dark w-100 d-flex shadow align-items-center justify-content-center gap-2">
              <i class="fa-solid fa-car"></i> Ajouter compagnie
            </router-link>
          </div>

          <div class="col-md-4 col-sm-6">
            <router-link :to="{ name: 'admin.trajet' }" class="btn btn-outline-danger w-100 d-flex shadow align-items-center justify-content-center gap-2">
              <i class="fa-solid fa-route"></i> Ajouter trajet
            </router-link>
          </div>

          <div class="col-md-4 col-sm-6">
            <router-link :to="{ name: 'admin.horaire' }" class="btn btn-outline-warning w-100 d-flex shadow align-items-center justify-content-center gap-2">
              <i class="fa-solid fa-clock"></i> Ajouter horaire
            </router-link>
          </div>

          <div class="col-md-4 col-sm-6">
            <router-link :to="{ name: 'admin.reser' }" class="btn btn-outline-info w-100 d-flex shadow align-items-center justify-content-center gap-2">
              <i class="fa-solid fa-calendar-plus"></i> Ajouter réservation
            </router-link>
          </div>

          <div class="col-md-4 col-sm-6">
            <router-link :to="{ name: 'admin.liste' }" class="btn btn-outline-secondary w-100 d-flex shadow align-items-center justify-content-center gap-2">
              <i class="fa-solid fa-list"></i> Liste des réservations
            </router-link>
          </div>

                   <!-- ✅ Nouveau : Historique -->
          <div class="col-md-4 col-sm-6">
            <router-link :to="{ name: 'admin.historique' }" class="btn btn-outline-secondary shadow w-100 d-flex align-items-center justify-content-center gap-2">
              <i class="fa-solid fa-clock-rotate-left"></i> Historique
            </router-link>
          </div>

          <!-- ✅ Nouveau : Paiement -->
          <div class="col-md-4 col-sm-6">
            <router-link :to="{ name: 'admin.paiement' }" class="btn btn-outline-success w-100 d-flex align-items-center justify-content-center gap-2">
              <i class="fa-solid fa-money-bill-wave"></i> Paiement
            </router-link>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>






          <!-- Réservations récentes + Trajets populaires -->
          <div class="row g-3 mb-4 align-items-stretch ">
            <div class="col-md-6 ">
              <div class="card h-100 shadow border-0">
                <div class="card-header bg-white fw-bold">Réservations récentes</div>
                <div class="card-body">
        
                          
        <div
          class="reservation-item d-flex justify-content-between mb-3"
          v-for="reservation in recentThree"
          :key="reservation.id"
        >
        <!-- <pre>{{ reservation }}</pre> -->
          <div>
            <b>{{ reservation.nom }} {{ reservation.prenom }}</b><br />
            <small
          class="badge"
          :style="{ backgroundColor: getLocalColor(reservation.nom_loc), color: '#fff' }"
        >
          {{ reservation.nom_loc }}
        </small><br />
            <small>
              {{ reservation.depart_trajet }} → {{ reservation.arrivee_trajet }} · {{ reservation.heure }}
            </small>
            <small class="text-muted">
          Réservé le {{ reservation.date_reserv }}
        </small>
          </div>
          <div>
            <b>{{ formatPrice(reservation.prix) }}</b><br />
            <span 
              class="badge badge-status shadow"
              :class="{
                'bg-success': reservation.status === 'confirmé',
                'bg-warning text-dark': reservation.status === 'En attente',
                'bg-danger': reservation.status === 'annulé'
              }"
            >
              {{ capitalize(reservation.status) }}
            </span>
          </div>
        </div>



                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="card h-100 shadow border-0">
                <div class="card-header bg-white fw-bold">Trajets populaires</div>

                <div class="card-body">
                  <p v-for="trajet in popularTrajets" :key="trajet.trajet">
                    <i class="fa-solid fa-location-dot text-primary me-2"></i>
                    {{ trajet.trajet }}
                    <span class="float-end">{{ trajet.total }}  <i class="fa-solid fa-users text-primary me-2"></i></span>
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Évolution des revenus + Passagers -->
          <div class="row g-3 align-items-stretch">
            <div class="col-md-6">
              <div class="card h-100 shadow border-0">
                <div class="card-header bg-white fw-bold">Évolution des revenus</div>
                <div class="card-body">
                  <canvas id="revenusChart"></canvas>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="card h-100 shadow border-0">
                <div class="card-header bg-white fw-bold">Passagers par trajet</div>
                <div class="card-body">
                  <canvas id="passagersChart"></canvas>
                </div>
              </div>
            </div>
          </div>

        </div>
        <!-- End dashboard -->
      </div>
    </div>
  </div>
</template>

<script>
import Navbaradm from './Templateadm/Navbaradm.vue'
import Headeradm from './Templateadm/Headeradm.vue'
import axios from 'axios'
import { Chart, registerables } from 'chart.js'

Chart.register(...registerables)

export default {
  name: 'Dashboard',
  components: {
    Navbaradm,
    Headeradm
  },

  data() {
    return {
      recentThree: [],
      reservationsToday: 0,
      reservationsYesterday: 0,
      popularTrajets: [],
      totalUsers: 0,
      usersLastYear: 0,
      userPercent: 0,
      revenuJour: 0,
      revenuHier: 0,
      variationRevenu: 0,
      objectif: 10000,
      taux: 0,
      variationTaux: 0
    }
  },

  methods: {
    async fetchRecentThree() {
      try {
        const response = await this.callapi('get', '/reservations-recentes')
        this.recentThree = response.data.slice(0, 3).map(r => ({
          id: r.id_reserv || r.id || null,
          nom: r.passager?.nom_pass || 'Inconnu',
          prenom: r.passager?.prenom_pass || '',
          depart_trajet: r.horaire?.trajet?.depart_trajet || 'N/A',
          arrivee_trajet: r.horaire?.trajet?.arrive_trajet || 'N/A',
          heure: r.horaire?.heure || 'Non défini',
          nom_loc: r.local?.nom_loc || 'N/A',
          prix: r.paiement?.montant_paie || 0,
          status: this.convertStatut(r.statut)
        }))
      } catch (error) {
        console.error('Erreur chargement réservations récentes:', error)
      }
    },

    formatPrice(value) {
      if (!value && value !== 0) return '0 FCFA'
      return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'XOF',
        minimumFractionDigits: 0
      }).format(value)
    },

    convertStatut(str) {
      const statusMap = {
        'en attente': 'En attente',
        'confirme': 'Confirmé',
        'annule': 'Annulé'
      }
      return statusMap[str?.toLowerCase()] || 'Inconnu'
    },

    capitalize(str) {
      return str ? str.charAt(0).toUpperCase() + str.slice(1) : ''
    },

    async fetchReservationsStats() {
      try {
        const response = await this.callapi('get', '/reservations-stats')
        this.reservationsToday = response.data.today
        this.reservationsYesterday = response.data.yesterday
      } catch (error) {
        console.error('Erreur chargement statistiques réservations:', error)
      }
    },

    variationPourcent() {
      const today = this.reservationsToday || 0
      const yesterday = this.reservationsYesterday || 0
      if (yesterday === 0) return today > 0 ? 100 : 0
      const variation = ((today - yesterday) / yesterday) * 100
      return variation.toFixed(1)
    },

    async fetchPopularTrajets() {
      try {
        const response = await this.callapi('get', '/popular-trajets')
        this.popularTrajets = response.data
      } catch (error) {
        console.error('Erreur chargement trajets populaires:', error)
      }
    },

    getLocalColor(nom_loc) {
      const couleurs = {
        'Tenkodogo': '#1abc9c',
        'Mogtedo': '#3498db',
        'Pouitenga': '#e67e22'
      }
      return couleurs[nom_loc] || '#7f8c8d'
    },

    async fetchUserStats() {
      try {
        const response = await this.callapi('get', '/user-stats')
        this.totalUsers = response.data.this_year || 0
        this.usersLastYear = response.data.last_year || 0

        if (this.usersLastYear > 0) {
          const diff = this.totalUsers - this.usersLastYear
          this.userPercent = ((diff / this.usersLastYear) * 100).toFixed(1)
        } else {
          this.userPercent = this.totalUsers > 0 ? 100 : 0
        }
      } catch (error) {
        console.error('Erreur chargement statistiques utilisateurs:', error)
      }
    },

    async fetchRevenus() {
      try {
        const response = await this.callapi('get', '/revenus')
        this.revenuJour = response.data.revenu_jour
        this.revenuHier = response.data.revenu_hier
        this.variationRevenu = response.data.variation
        this.objectif = response.data.objectif
      } catch (error) {
        console.error('Erreur chargement revenus :', error)
      }
    },

  async calcultaux() {
  try {
    const response = await axios.get('/taux-occupation-aujourdhui');
    this.taux = response.data.taux;
    this.variationTaux = response.data.variation || 0;
  } catch (err) {
    console.error("Erreur récupération taux :", err);
    this.taux = 0; // optionnel : valeur par défaut en cas d'erreur
  }
}
    
  },

  // ✅ Doit être async pour utiliser "await"
  async mounted() {
    try {
      // Appel de l’API Laravel
      const response = await axios.get("/revenus-par-mois")
      console.log("Réponse complète :", response.data)

      const labels = response.data.labels
      const totaux = response.data.totaux

      const revenusCtx = document.getElementById('revenusChart')
      if (revenusCtx) {
        new Chart(revenusCtx, {
          type: 'line',
          data: {
            labels: labels,
            datasets: [{
              label: "Revenus mensuels (FCFA)",
              data: totaux,
              backgroundColor: "rgba(54, 162, 235, 0.3)",
              borderColor: "rgba(54, 162, 235, 1)",
              borderWidth: 2,
              tension: 0.4
            }]
          },
          options: {
            responsive: true,
            plugins: { legend: { display: true } },
            scales: {
              y: { beginAtZero: true },
              x: { title: { display: true, text: "Mois" } }
            }
          }
        })
      }
    } catch (error) {
      console.error("Erreur chargement des revenus :", error)
    }




const passagersCtx = document.getElementById('passagersChart');

if (passagersCtx) {
  axios.get('/passagers-annuel')
    .then(response => {
      const data = response.data;

      const labels = data.map(d => `${d.depart_trajet} -> ${d.arrive_trajet}`);
      const totaux = data.map(d => d.nb_passagers);

      // Générer un tableau de couleurs aléatoires ou prédéfinies
      const colors = data.map(() => `hsl(${Math.floor(Math.random() * 360)}, 70%, 60%)`);

      new Chart(passagersCtx, {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Nombre de passagers',
            data: totaux,
            backgroundColor: colors,  // <-- un tableau pour des couleurs différentes
            borderColor: colors.map(c => c.replace('60%', '80%')), // optionnel : bordures légèrement plus foncées
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: true } },
          scales: {
            y: {
              beginAtZero: true,
              title: {
                display: true,
                text: 'Nombre de passagers'
              }
            },
            x: {
              title: {
                display: true,
                text: 'Trajet (Départ -> Arrivée)'
              }
            }
          }
        }
      });
    })
    .catch(err => console.error("Erreur chargement passagers :", err));
}

    // 🚀 Appels des autres fonctions
    await this.fetchRecentThree()
    await this.fetchReservationsStats()
    await this.fetchPopularTrajets()
    await this.fetchUserStats()
    await this.fetchRevenus();
    await this.calcultaux();
  }
}
</script>



<style>
.card-stat {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: pointer;
  border-radius: 8px;
}

.card-stat:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
}
</style>
