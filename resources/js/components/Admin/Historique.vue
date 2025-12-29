<template>
  <div class="container-fluid">
    <div class="row flex-nowrap">
      
      <!-- Sidebar -->
      <Navbaradm />

      <!-- Main content -->
      <div class="col p-0">
        <!-- Header -->
        <Headeradm />

        <!-- Historique Content -->
        <div class="p-4">

          <!-- Titre -->
          <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
              <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-history text-success me-2"></i> Historique des actions
              </h2>
              <p class="text-muted mb-0">Journal des activités réalisées par les utilisateurs</p>
            </div>
          </div>

          <!-- Carte -->
          <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-success text-white py-3">
              <h5 class="mb-0">
                <i class="fas fa-database me-2"></i> Journal des utilisateurs
              </h5>
            </div>

            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle" id="dataTable">
                  <thead class="table-success text-center">
                    <tr>
                      <th>#</th>
                      <th>Utilisateur</th>
                      <th>Action</th>
                      <th>Détails</th>
                      <th>Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(histo, index) in historiques" :key="histo.id_histo">
                      <td class="text-center fw-semibold">{{ index + 1 }}</td>
                      
                      <!-- Utilisateur -->
                      <td>
                        <span v-if="histo.utilisateur">
                          {{ histo.utilisateur.nom_util }} {{ histo.utilisateur.prenom_util }}
                        </span>
                        <span v-else class="text-muted fst-italic">Inconnu</span>
                      </td>

                      <!-- Badge Action -->
                      <td>
                        <span
                          class="badge text-uppercase fw-semibold"
                          :class="{
                            'bg-primary': ['Ajout', 'Ajout Trajet', 'Création', 'Enregistrer', 'Enregistrement'].includes(histo.action),
                            'bg-warning text-dark': ['Modification', 'Modifier', 'Modification Trajet'].includes(histo.action),
                            'bg-danger': histo.action === 'Suppression',
                            'bg-secondary': ['Connexion', 'connexion', 'Connecter', 'Déconnexion'].includes(histo.action),
                            'bg-success': ['Activer', 'Activation'].includes(histo.action),
                            'bg-dark text-white': ['Désactiver', 'Désactivation'].includes(histo.action),
                            'bg-info': ['Téléchargement', 'Impression', 'Réinitialiser'].includes(histo.action)
                          }"
                        >
                          {{ histo.action }}
                        </span>
                      </td>

                      <!-- Détails -->
                      <td>{{ histo.operation }}</td>

                      <!-- Date -->
                      <td class="text-end text-muted">
                        {{ moment(histo.created_at).format("DD/MM/YYYY à HH:mm:ss") }}
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
        <!-- End Content -->
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import $ from 'jquery';
import Navbaradm from './Templateadm/Navbaradm.vue';
import Headeradm from './Templateadm/Headeradm.vue';
import moment from 'moment';

export default {
  name: 'HistoriqueActions',
  components: {
    Navbaradm,
    Headeradm
  },
  data() {
    return {
      historiques: [],
      moment: moment
    };
  },
  mounted() {
    this.loadHistoriques();
  },
  methods: {
    tables() {
      this.$nextTick(() => {
        $('#dataTable').DataTable();
      });
    },
    loadHistoriques() {
      axios.get('/historiques')
        .then(response => {
          this.historiques = response.data;
          this.tables();
        })
        .catch(error => {
          console.error("Erreur lors du chargement des historiques :", error);
        });
    }
  }
};
</script>
