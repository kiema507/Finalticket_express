<template>
<div class="container-fluid">
  <div class="row flex-nowrap">
    <Navbaradm/>
    <div class="col p-0">
      <Headeradm/>

      <!-- ✅ Breadcrumb -->
      <div class="p-4">
        <!-- <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Accueil</a></li>
            <li class="breadcrumb-item active" aria-current="page">Utilisateurs</li>
          </ol>
        </nav> -->

        <!-- ✅ Titre et bouton -->
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h2 class="fw-bold">Page Utilisateur</h2>
            <p class="text-muted mb-0">Gérez vos utilisateurs en toute quiétude</p>
          </div>
          <button class="btn btn-lg btn-success shadow" data-bs-toggle="modal" data-bs-target="#comp_util">
            <i class="fas fa-plus me-1"></i> Nouveau
          </button>
        </div>

        <!-- ✅ Carte d'en-tête -->
        <div class="card shadow-sm mb-3">
          <div class="card-body d-flex justify-content-between align-items-center" @click="toggleListe" style="cursor: pointer;">
            <h5 class="textes fw-bold mb-0">
              <i class="fas fa-history me-2"></i> Liste des Utilisateurs
            </h5>
            <div class="d-flex align-items-center gap-3">
              <button v-if="listeVisible" class="btn btn-outline-success btn-sm" @click.stop="imprimer">
                <i class="fas fa-print me-1"></i> Imprimer
              </button>
              <i :class="['fas', listeVisible ? 'fa-chevron-down' : 'fa-chevron-right', 'text-muted']"></i>
            </div>
          </div>
        </div>

        <!-- ✅ Tableau -->
        <div v-if="listeVisible" class="card shadow-sm rounded-3">
          <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Historique des utilisateurs</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover table-striped table-bordered align-middle text-center small" id="dataTable">
                <thead class="bg-primary text-white">
                  <tr>
                    <th>#</th>
                    <th>Nom & Prénom</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Compagnie</th>
                    <th>Station</th>
                    <th>Compte</th>
                    <th>Réinitialiser</th>
                    <th>Détails</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(util, index) in utilcomps" :key="util.id_uc">
                    <td>{{ index + 1 }}</td>
                    <td>{{ util.nom_uc }} {{ util.prenom_uc }}</td>
                    <td>{{ util.tel_uc }}</td>
                    <td>{{ util.email_uc }}</td>
                    <td>{{ util.compagnie.nom_comp }}</td>
                    <td>{{ util.lieux }}</td>
                    <td>
                      <span :class="['badge', util.statut_uc === 0 ? 'bg-danger' : 'bg-success']">
                        {{ util.statut_uc === 0 ? 'Désactivé' : 'Activé' }}
                      </span>
                    </td>
                    <td>
                      <button class="btn btn-info btn-sm rounded-circle" @click="renitialiser(util.id_uc)" title="Réinitialiser">
                        <i class="fas fa-sync-alt"></i>
                      </button>
                    </td>
                    <td>
                      <button class="btn btn-outline-warning btn-sm" @click="voirDetails(util)" title="Voir détails">
                        <i class="fas fa-eye"></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>



<div class="modal fade" id="comp_util" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

      <!-- ✅ Header -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title fw-bold" id="staticBackdropLabel">
          <i class="fas fa-user-plus me-2"></i> Nouvel Utilisateur
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>

      <!-- ✅ Body -->
      <div class="modal-body py-4">
        <div class="container-fluid">
          <div class="row g-3">

            <!-- Nom -->
            <div class="col-md-4">
              <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
              <input
                type="text"
                class="form-control form-control-lg"
                placeholder="Nom de famille"
                v-model="ajouterutil.nom_util"
                @input="toUppercase(ajouterutil, 'nom_util')"
                @blur="v$.ajouterutil.nom_util.$touch()"
              />
              <div v-if="v$.ajouterutil.nom_util.$error" class="form-text text-danger">
                Ce champ est obligatoire
              </div>
            </div>

            <!-- Prénom -->
            <div class="col-md-8">
              <label class="form-label fw-semibold">Prénom <span class="text-danger">*</span></label>
              <input
                type="text"
                class="form-control form-control-lg"
                placeholder="Prénom de l'utilisateur"
                v-model="ajouterutil.prenom_util"
                @input="capitalizeWords(ajouterutil, 'prenom_util')"
                @blur="v$.ajouterutil.prenom_util.$touch()"
              />
              <div v-if="v$.ajouterutil.prenom_util.$error" class="form-text text-danger">
                Ce champ est obligatoire
              </div>
            </div>

            <!-- Téléphone -->
            <div class="col-md-4">
              <label class="form-label fw-semibold">Téléphone <span class="text-danger">*</span></label>
              <input
                type="text"
                class="form-control form-control-lg"
                placeholder="Numéro de téléphone"
                v-model="ajouterutil.tel_util"
                @input="ajouterutil.tel_util = formatPhone(ajouterutil.tel_util)"
                @blur="v$.ajouterutil.tel_util.$touch()"
              />
              <div v-if="v$.ajouterutil.tel_util.$error" class="form-text text-danger">
                Ce champ est obligatoire
              </div>
            </div>

            <!-- Email -->
            <div class="col-md-8">
              <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
              <input
                type="email"
                class="form-control form-control-lg"
                placeholder="exemple@email.com"
                v-model="ajouterutil.email_util"
                @blur="v$.ajouterutil.email_util.$touch()"
              />
              <div v-if="v$.ajouterutil.email_util.$error" class="form-text text-danger">
                <span v-if="v$.ajouterutil.email_util.required.$invalid">Ce champ est obligatoire</span>
                <span v-if="v$.ajouterutil.email_util.email.$invalid">Format email invalide</span>
              </div>
            </div>

            <!-- Compagnie -->
            <div class="col-md-4">
              <label class="form-label fw-semibold">Compagnie <span class="text-danger">*</span></label>
              <multiselect
                v-model="ajouterutil.id_comp"
                @select="onCompagnieSelected"
                @blur="v$.ajouterutil.id_comp.$touch()"
                :options="compagnies.map(c => c.id_comp)"
                :custom-label="opt => compagnies.find(x => x.id_comp === opt)?.nom_comp || ''"
                :searchable="true"
                :close-on-select="true"
                :show-labels="true"
                placeholder="Choisir une compagnie"
              />
              <div v-if="v$.ajouterutil.id_comp.$error" class="form-text text-danger">
                Ce champ est obligatoire
              </div>
            </div>

            <!-- Gare de départ -->
            <div class="col-md-4" v-if="gares.length">
              <label class="form-label fw-semibold">Gare de départ <span class="text-danger">*</span></label>
              <multiselect
                v-model="ajouterutil.lieu_gare_dep"
                :options="gares.map(g => g.lieu_gare_dep)"
                :custom-label="opt => {
                  const g = gares.find(x => x.lieu_gare_dep === opt);
                  return g ? `${g.nom_depart} - ${g.lieu_gare_dep}` : '';
                }"
                :searchable="true"
                :close-on-select="true"
                :show-labels="true"
                placeholder="Sélectionner la gare"
              />
            </div>

            <!-- Gare d'arrivée -->
            <div class="col-md-4" v-if="gares.length">
              <label class="form-label fw-semibold">Gare d’arrivée <span class="text-danger">*</span></label>
              <multiselect
                v-model="ajouterutil.lieu_gare_arriv"
                :options="gares.map(g => g.lieu_gare_arriv)"
                :custom-label="opt => {
                  const g = gares.find(x => x.lieu_gare_arriv === opt);
                  return g ? `${g.nom_arrive} - ${g.lieu_gare_arriv}` : '';
                }"
                :searchable="true"
                :close-on-select="true"
                :show-labels="true"
                placeholder="Sélectionner la gare d’arrivée"
              />
            </div>

          </div>
        </div>
      </div>

      <!-- ✅ Footer -->
      <div class="modal-footer bg-success">
        <button type="button" class="btn btn-danger btn-lg" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i> Annuler
        </button>
        <button type="button" class="btn btn-primary btn-lg" @click="enregistrer">
          <i class="fas fa-download me-1"></i> Enregistrer
        </button>
      </div>

    </div>
  </div>
</div>



  <!-- Modal stylée -->
<div class="modal fade" id="modalrole" tabindex="-1" aria-labelledby="modalHistoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-4">
      
      <!-- Header -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalHistoLabel">
          <i class="fas fa-info-circle me-2"></i>Détails de l'utilisateur
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      
      <!-- Body -->
      <div class="modal-body" v-if="histoSelectionne">
        <ul class="list-group list-group-flush fs-6">

          <!-- Nom et prénom -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-user me-2 text-primary"></i>Nom & Prénom :</strong>
            <span>{{ histoSelectionne.nom_uc }} {{ histoSelectionne.prenom_uc }}</span>
          </li>

          <!-- Téléphone -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-phone me-2 text-success"></i>Téléphone :</strong>
            <span>{{ formatPhones(histoSelectionne.tel_uc) }}</span>
          </li>

          <!-- Carte Cnib -->
        <li class="list-group-item d-flex justify-content-between">
          <strong><i class="fas fa-warehouse me-2 text-success"></i>Nom Gare :</strong>
          <span>{{ histoSelectionne.compagnie.nom_comp }}</span>
        </li>

        <li class="list-group-item d-flex justify-content-between">
        <strong><i class="fas fa-map-marker-alt me-2 text-warning"></i>Lieu :</strong>
        <span style="max-width: 65%; word-break: break-word;">{{ histoSelectionne.lieux }}</span>
      </li>

          <!-- Rôle -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i :class="['fas', 'fa-envelope', 'me-2', ]"></i>Email :</strong>
            <span>
              <span  class="badge bg-secondary">
                {{ histoSelectionne.email_uc }}
              </span>
            </span>
          </li>

<li class="list-group-item d-flex justify-content-between">
  <strong>
    <i :class="['fas', 'fa-user-shield', 'me-2', histoSelectionne.statut_util === 1 ? 'text-success' : 'text-danger']"></i>
    Compte :
  </strong>
  <span>
    <span :class="['badge', histoSelectionne.statut_util === 1 ? 'bg-success' : 'bg-danger']">
      {{ histoSelectionne.statut_util === 1 ? 'Activé' : 'Désactivé' }}
    </span>
  </span>
</li>

          <!-- Date Enregistrement -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-calendar-plus me-2 text-info"></i>Créé le :</strong>
            <span>{{ moment(histoSelectionne.created_at).format('DD/MM/YYYY à HH:mm:ss') }}</span>
          </li>

          <!-- Date Modification -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-calendar-alt me-2 text-info"></i>Modifié le :</strong>
            <span>{{ moment(histoSelectionne.updated_at).format('DD/MM/YYYY à HH:mm:ss') }}</span>
          </li>
        </ul>
      </div>

      <!-- Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger btn-lg" data-bs-dismiss="modal">
          Fermer
        </button>
        <button type="button" class="btn btn-outline-primary btn-lg" @click="exportPDF">
          <i class="fas fa-file-pdf me-1"></i> Imprimer
        </button>
      </div>

    </div>
  </div>
</div>



</template>


<script>
import $ from 'jquery';
import Navbaradm from './Templateadm/Navbaradm.vue';
import Headeradm from './Templateadm/Headeradm.vue';
import { Chart, registerables } from 'chart.js';
import Multiselect from 'vue-multiselect';
import {email, required,helpers }   from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';
import moment from 'moment';
import { jsPDF } from 'jspdf'
import { autoTable } from 'jspdf-autotable';
const cnibFormat = helpers.regex('cnibFormat', /^B\d{8}$/);


Chart.register(...registerables)

export default {
  name: 'Dashboard', // tu peux changer le nom
  components:{
    Navbaradm,
    Headeradm,
    Multiselect 
  },
  setup(){
    return{v$: useVuelidate()}
  },
 data() {
        return {
            msg: false,
            moment: moment,
            compagnies: [], // [{id_comp:1, nom_comp:'SOTRACO'}, ...]
            gares: [], // les gares filtrées après choix compagnie
            utilcomps: [],
            ajouterutil: {
                nom_util: '',
                prenom_util: '',
                tel_util: '',
                email_util: '',
                id_comp: null,
                id_gare: null,
                lieu_gare_arriv:'',
                lieu_gare_dep:''

            },
            editerutil: {
                id_util: '',
                nom_util: '',
                prenom_util: '',
                tel_util: '',
                email_util: '',
                id_serv: '',
                id_fonct: '',
                id_comp: ''
            },
            id_util: '',
            listeVisible: true,
            histoSelectionne: null, 

        }
    },
     validations() {
        return {
            ajouterutil: {
                nom_util: { required },
                prenom_util: { required },
                tel_util: { required },
                email_util: { required, email },
                id_comp: { required }
            },
            editerutil: {
                nom_util: { required },
                prenom_util: { required },
                tel_util: { required },
                email_util: { required, email },
                id_comp: { required }
            }
        }
  },
  methods: {
        formatPhone(value) {
            return value
            .replace(/\D/g, '')
            .replace(/(\d{2})(?=\d)/g, '$1 ')
            .trim();
        },
        toUppercase(obj, key) {
            if (obj[key]) {
            obj[key] = obj[key].toUpperCase();
            }
        },
        capitalizeWords(obj, key) {
            if (obj[key]) {
                obj[key] = obj[key]
                .toLowerCase()
                .replace(/\b\w/g, char => char.toUpperCase());
            }
        },

        tables() {
            this.$nextTick(() => { $("#dataTable").DataTable(); })
        },
        viderformulaire(object) {
            Object.keys(object).forEach(function(key, index) { object[key] = '' })
        },

        toggleListe() {
        this.listeVisible = !this.listeVisible;
      },

        async afficherrolecomp() {
            const response = await this.callapi('get', '/listercompagnies');
            if (response.status == 200) {
                this.compagnies = response.data;
            }
        },

        async afficherutilcompagnie() {
            const response = await this.callapi('get', '/listerutilcomps');
            if (response.status == 200) {
                this.utilcomps = response.data;
                this.tables();
            }
        },
           formatPhones(number) {
    if (!number) return '';
    const cleaned = number.toString().replace(/\D/g, '');
    if (cleaned.length === 8) {
      return '+226 ' + cleaned.replace(/(\d{2})(?=\d)/g, '$1 ').trim();
    }
    return number;
  },

  
      formatPhone(number) {
      if (!number) return '';
      // Supprimer les espaces et autres caractères non numériques
      const cleaned = number.toString().replace(/\D/g, '');

      // S’assurer qu’on a bien 8 chiffres pour le numéro local
      if (cleaned.length === 8) {
        return '+226 ' + cleaned.replace(/(\d{2})(?=\d)/g, '$1 ').trim();
      }

      // Sinon, on retourne tel quel
      return number;
    
  },

      
    async enregistrer() {
    // Valider le formulaire
    this.v$.ajouterutil.$validate();

    if (this.v$.ajouterutil.$error) return;

    try {
        const response = await this.callapi('post', '/insererutilcomp/', this.ajouterutil);

        // Si utilisateur existe déjà
        if (response.data?.existe) {
            this.msg = response.data.existe;
            this.$swal.fire(this.msg, "Cliquer sur OK pour fermer", "warning");
        } else {
            this.$swal.fire({
                position: 'center',
                icon: 'success',
                title: 'Enregistrement effectué avec succès',
                showConfirmButton: false,
                timer: 2000
            });

            this.viderformulaire(this.ajouterutil);
            this.utilcomps = response.data.success;
        }

    } catch (error) {
        console.error('Erreur API :', error);
        this.$swal.fire({
            position: 'center',
            icon: 'error',
            title: 'Erreur lors de l’enregistrement',
            text: error.message || 'Une erreur est survenue.',
            showConfirmButton: true
        });
    } finally {
        window.$("#comp_util").modal('hide');
    }
},


afficher(data) {
    this.editerutil = {
        ...this.editerutil,
        ..._.pick(data, ['id_util', 'nom_util', 'prenom_util', 'tel_util', 'email_util', 'id_role'])
    };
}
,

async renitialiser(id_uc) {
    const confirmation = await this.$swal.fire({
        title: 'Voulez-vous vraiment réinitialiser ?',
        text: 'Cliquez sur "Valider" pour confirmer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#75d630',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Valider',
        cancelButtonText: 'Annuler',
        reverseButtons: true
    });

    if (!confirmation.isConfirmed) return;

    try {
        await this.callapi('put', `/renitialiserutilcomps/${id_uc}`);
        await this.$swal.fire({
            position: 'center',
            icon: 'success',
            title: 'Réinitialisation effectuée avec succès',
            showConfirmButton: false,
            timer: 1500
        });
        this.afficherutilcompagnie(); // rafraîchir la liste après succès
    } catch (error) {
        console.error('Erreur lors de la réinitialisation :', error);
        this.$swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: 'Une erreur est survenue lors de la réinitialisation.',
        });
    }
},


       async activation(id_uc) {
            try {
                const response = await this.callapi('put', `/activicomptecom/${id_uc}`);
                this.msg=response.data.success;
                if (response.status === 200) {
                    this.$swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: this.msg,
                        showConfirmButton: false,
                        timer: 2000
                    });
                      this.afficherutilcompagnie();
                } else {
                    throw new Error('Réponse non attendue');
                }

            } catch (error) {
                console.error(error);
                this.$swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: 'Échec de l\'opération',
                    text: 'Veuillez réessayer plus tard.',
                    showConfirmButton: false,
                    timer: 2500
                });
            }
        },
          async onCompagnieSelected(id_comp) {
    try {
      const response = await axios.get(`/compagnies/${id_comp}/gares`);
      this.gares = response.data; // Ex: [{id_gare:1, nom_gare:'Gare Centrale'}, ...]
      this.ajouterutil.id_gare = null; // reset la gare sélectionnée
    } catch (error) {
      console.error('Erreur lors du chargement des gares', error);
      this.gares = [];
    }
  },

   voirDetails(util) {
    this.histoSelectionne = util;
    const modal = new bootstrap.Modal(document.getElementById('modalrole'));
    modal.show();
    },




    },
    mounted() {

        this.afficherrolecomp();
        this.afficherutilcompagnie();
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

/* Multiselect style fix */

</style>

<style  src="vue-multiselect/dist/vue-multiselect.css"></style>
