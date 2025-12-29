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
          <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-0">Page Compagnie</h2>
                <p class="text-muted mb-0">Gérez vos compagnies en toute quiétude</p>
            </div>
            <button class="btn btn-lg btn-success" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            <i class="fas fa-plus"></i> Nouveau
            </button>
            </div>
<!-- 🟦 ESPACE (entre header et la carte) -->
<div class="mb-3"></div>

<div v-if="compagnies.length > 0">
  <!-- Carte d'en-tête -->
  <div class="card shadow-sm">
    <div
      class="card-body d-flex justify-content-between align-items-center"
      @click="toggleListe"
      style="cursor: pointer;"
    >
      <h4 class="mb-0 textes fw-bold d-flex align-items-center">
        <i class="fas fa-history me-2"></i> Liste des Compagnies et Gares
      </h4>
      <div class="d-flex align-items-center gap-3">
        <button
          v-if="listeVisible"
          class="btn btn-outline-success btn-sm"
          @click.stop="imprimer"
          title="Imprimer la liste"
        >
          <i class="fas fa-print me-1"></i> Imprimer
        </button>
        <i
          :class="['fas', listeVisible ? 'fa-chevron-down' : 'fa-chevron-right', 'text-muted', 'fs-5']"
        ></i>
      </div>
    </div>
  </div>

  <!-- Tableau des compagnies -->
  <div v-if="listeVisible" class="row g-3 mt-3">
    <div class="col-12">
      <div class="card shadow border-0">
        <div
          class="card-header bg-success text-white d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2"
        >
          <h3 class="mb-0">
            <i class="fas fa-train me-2"></i>Historique des Compagnies & Gares
          </h3>
        </div>

        <div class="card-body">
          <div class="table-responsive">
          <table
  class="table table-hover table-bordered align-middle shadow-sm text-center"
  id="dataTable"
>
  <thead class="table-success  text-white">
    <tr>
      <th>#</th>
      <th>Logo</th> <!-- ajout -->
      <th>Compagnie</th>
      <th>Adresse</th>
      <th>Téléphone</th>
      <th>Créé le</th>
      <th>Modifié le</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <tr v-for="(comp, index) in compagnies" :key="comp.id_comp">
      <td>{{ index + 1 }}</td>
       <!-- 👇 affichage de l'image -->
      <td>
        <img
    v-if="comp.logo_comp"
    :src="`/${comp.logo_comp}`"
    alt="Logo"
    class="img-fluid rounded"
    style="max-width: 60px; max-height: 60px;"
  />
        <span v-else class="text-muted">Pas de logo</span>
      </td>
      <td>{{ comp.nom_comp }}</td>
      <td>{{ comp.adresse_comp }}</td>
      <td>{{ comp.tele_com }}</td>
      <td>{{ moment(comp.created_at).format("DD/MM/YYYY à HH:mm:ss") }}</td>
      <td>{{ moment(comp.updated_at).format("DD/MM/YYYY à HH:mm:ss") }}</td>
      <td>
        <div class="d-flex justify-content-center gap-2">
          <button
            class="btn btn-sm btn-primary"
            @click="voirGares(comp)"
            title="Afficher les gares"
          >
            <i class="fas fa-eye"></i>
          </button>
          <button
            class="btn btn-sm btn-warning"
            @click="modifierCompagnie(comp)"
            title="Modifier cette compagnie"
          >
            <i class="fas fa-edit"></i>
          </button>
          <button
            class="btn btn-sm btn-danger"
            @click="supprimerCompagnie(comp)"
            title="Supprimer cette compagnie"
          >
            <i class="fas fa-trash-alt"></i>
          </button>
        </div>
      </td>
    </tr>
  </tbody>
</table>

            <p v-if="compagnies.length === 0" class="text-muted text-center mt-3">Aucune compagnie enregistrée.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>





 


        </div>
        <!-- End dashboard -->
      </div>
    </div>
  </div>

<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <!-- HEADER -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">
          {{ modeEdition ? 'Modifier Compagnie' : 'Nouvelle Compagnie' }}
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- BODY -->
      <div class="modal-body">
        <div class="container-fluid">

          <!-- LOGO + INFOS -->
          <div class="row align-items-center mb-4">

            <!-- LOGO -->
            <div class="col-md-4 text-center mb-3 mb-md-0">
              <label class="fw-bold mb-2 d-block">Logo de la Compagnie</label>

              <div class="photo-circle mx-auto" @click="triggerFileInput">
                <input
                  type="file"
                  ref="photoInput"
                  class="d-none"
                  accept="image/*"
                  @change="onImageChange"
                />

                <img v-if="imagePreview" :src="imagePreview" class="photo-preview" />
                <i v-else class="fas fa-camera photo-icon"></i>
              </div>

              <small class="text-muted d-block mt-2">
                Cliquez pour ajouter un logo
              </small>
            </div>

            <!-- INFOS -->
            <div class="col-md-8">
              <div class="row g-3">

                <div class="col-12">
                  <label>Nom de la Compagnie <span class="text-danger">*</span></label>
                  <input
                    type="text"
                    class="form-control form-control-lg"
                    v-model="nouveauRole.nom_comp"
                    @input="majuscule(nouveauRole, 'nom_comp')"
                    @blur="v$.nouveauRole.nom_comp.$touch()"
                    placeholder="Nom de la compagnie"
                  />
                  <small v-if="v$.nouveauRole.nom_comp.$error" class="text-danger">
                    Champ obligatoire
                  </small>
                </div>

                <div class="col-md-6">
                  <label>Adresse <span class="text-danger">*</span></label>
                  <input
                    type="text"
                    class="form-control form-control-lg"
                    v-model="nouveauRole.adresse_comp"
                    placeholder="Adresse"
                  />
                </div>

                <div class="col-md-6">
                  <label>Téléphone <span class="text-danger">*</span></label>
                  <input
                    type="text"
                    class="form-control form-control-lg"
                    v-model="nouveauRole.tele_com"
                    @input="nouveauRole.tele_com = formatnum(nouveauRole.tele_com)"
                    placeholder="Téléphone"
                  />
                </div>

              </div>
            </div>
          </div>

          <!-- GARES -->
          <div
            class="card shadow-sm"
            v-if="nouveauRole.nom_comp && nouveauRole.adresse_comp && nouveauRole.tele_com"
          >
            <div class="card-header bg-light fw-bold">
              🚏 Gares & Localités
            </div>

            <div class="card-body p-0">
              <table class="table table-hover mb-0" v-if="gares.length">
                <thead class="table-secondary">
                  <tr>
                    <th>#</th>
                    <th>Gare départ</th>
                    <th>Lieu</th>
                    <th>Gare arrivée</th>
                    <th>Lieu</th>
                    <th class="text-center">Sup</th>
                  </tr>
                </thead>

                <tbody>
                  <tr v-for="(gare, index) in gares" :key="index">
                    <td>{{ index + 1 }}</td>

                    <td><input v-model="gare.nom_depart" class="form-control" /></td>
                    <td><input v-model="gare.lieu_gare_dep" class="form-control" /></td>
                    <td><input v-model="gare.nom_arrive" class="form-control" /></td>
                    <td><input v-model="gare.lieu_gare_arriv" class="form-control" /></td>

                    <td class="text-center">
                      <button @click="supprimerGare(index)" class="btn btn-sm btn-danger">
                        <i class="fas fa-trash"></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>

              <div v-else class="p-3 text-center text-muted">
                Aucune gare ajoutée
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- FOOTER -->
      <div class="modal-footer bg-success justify-content-between">

        <button
          class="btn btn-info btn-lg"
          v-if="gares.length < 10 && !v$.$invalid"
          @click="ajouterGare"
        >
          <i class="fas fa-plus"></i> Ajouter une gare
        </button>

        <div>
          <button class="btn btn-danger btn-lg me-2" data-bs-dismiss="modal">
            <i class="fas fa-times"></i> Fermer
          </button>

          <button
            v-if="gares.length"
            @click="modeEdition ? modifierCompagnieServeur() : enregistrer()"
            :class="['btn btn-lg', modeEdition ? 'btn-warning' : 'btn-primary']"
          >
            <i :class="modeEdition ? 'fas fa-sync-alt' : 'fas fa-save'"></i>
            {{ modeEdition ? 'Modifier' : 'Enregistrer' }}
          </button>
        </div>

      </div>

    </div>
  </div>
</div>



  <!-- Modal stylée -->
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
            <span>{{ histoSelectionne.nom_util }} {{ histoSelectionne.prenom_util }}</span>
          </li>

          <!-- Téléphone -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-phone me-2 text-success"></i>Téléphone :</strong>
            <span>{{ formatPhones(histoSelectionne.tel_util) }}</span>
          </li>

          <!-- Email -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-envelope me-2 text-warning"></i>Email :</strong>
            <span style="max-width: 65%; word-break: break-word;">{{ histoSelectionne.email_util }}</span>
          </li>

          <!-- Rôle -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i :class="['fas', 'fa-user-shield', 'me-2', histoSelectionne.role.role === 'Administrateur' ? 'text-success' : 'text-danger']"></i>Rôle :</strong>
            <span>
              <span :class="['badge', histoSelectionne.role.role === 'Administrateur' ? 'bg-primary' : 'bg-dark']">
                {{ histoSelectionne.role.role }}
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


<!-- 
<div class="modal show d-block" v-if="garesVisible" tabindex="-1" aria-labelledby="staticBackdropLabel" role="dialog">

  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Compagnie: {{ compagnieSelectionnee.nom_comp }}, Adresse: {{ compagnieSelectionnee.adresse_comp }},telephone: {{ compagnieSelectionnee.tele_com  }}</h1>
        <button type="button" class="btn-close" @click="garesVisible = false" aria-label="Close"></button>
      </div>
      <div class="modal-body">
 <h3>Gares de {{ compagnieSelectionnee.nom_comp }}</h3>
  <table class="table">
  <thead>
    <tr>
      <th >Num</th>
      <th >Gare</th>
      <th >Lieu</th>
      <th >Arrive</th>
      <th >lieu</th>
    </tr>
  </thead>
  <tbody>
    <tr v-for="(gare,index) in compagnieSelectionnee.gares" :key="gare.id_gare">
      <th scope="row">{{ index + 1 }}</th>
      <td>
        <input v-model="gare.nom_depart" type="text" class="form-control form-control-lg"  />

      </td>
      <td>
        <input v-model="gare.lieu_gare_dep" type="text" class="form-control form-control-lg"  />
      </td>
      <td>
        <input v-model="gare.nom_arrive" type="text" class="form-control form-control-lg" />
      </td>
      <td>
        <input v-model="gare.lieu_gare_arriv" type="text" class="form-control form-control-lg"/>
  
      </td>

    </tr>
  </tbody>
</table>

      </div>
      <div class="modal-footer bg-success">
        <button type="button"  @click="garesVisible = false" class="btn btn-danger btn-lg" data-bs-dismiss="modal"> <i class="fas fa-times"></i> Fermer</button>
      </div>
    </div>
  </div>
</div> -->

<div
  class="modal show d-block"
  v-if="garesVisible"
  tabindex="-1"
  aria-labelledby="staticBackdropLabel"
  role="dialog"
>
  <div class="modal-dialog modal-lg">
    <div class="modal-content shadow-lg rounded-3 border-0">

      <!-- En-tête -->
      <div class="modal-header bg-success text-white flex-column align-items-start position-relative">
        <h5 class="modal-title mb-1" id="staticBackdropLabel">
          <i class="fas fa-building me-2"></i>
          Compagnie : <strong>{{ compagnieSelectionnee.nom_comp }}</strong>
        </h5>
        <p class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Adresse : {{ compagnieSelectionnee.adresse_comp }}</p>
        <p><i class="fas fa-phone me-2"></i>Téléphone : {{ compagnieSelectionnee.tele_com }}</p>
        <button
          type="button"
          class="btn-close position-absolute top-0 end-0 m-3"
          @click="garesVisible = false"
          aria-label="Close"
        ></button>
      </div>

      <!-- Corps du modal -->
      <div class="modal-body">
        <h4 class="mb-4 text-primary">🛤️ Gares de {{ compagnieSelectionnee.nom_comp }}</h4>
        
        <table class="table table-striped table-hover align-middle">
          <thead class="table-success">
            <tr>
              <th scope="col">#</th>
              <th scope="col">Gare de départ</th>
              <th scope="col">Lieu de départ</th>
              <th scope="col">Gare d’arrivée</th>
              <th scope="col">Lieu d’arrivée</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(gare, index) in compagnieSelectionnee.gares" :key="gare.id_gare">
              <th scope="row">{{ index + 1 }}</th>
              <td>
                <input
                  v-model="gare.nom_depart"
                  type="text"
                  class="form-control form-control-sm"
                  placeholder="Nom gare départ"
                />
              </td>
              <td>
                <input
                  v-model="gare.lieu_gare_dep"
                  type="text"
                  class="form-control form-control-sm"
                  placeholder="Lieu de départ"
                />
              </td>
              <td>
                <input
                  v-model="gare.nom_arrive"
                  type="text"
                  class="form-control form-control-sm"
                  placeholder="Nom gare arrivée"
                />
              </td>
              <td>
                <input
                  v-model="gare.lieu_gare_arriv"
                  type="text"
                  class="form-control form-control-sm"
                  placeholder="Lieu d’arrivée"
                />
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pied de page -->
      <div class="modal-footer bg-light justify-content-between">
        <small class="text-muted">Nombre total de gares : {{ compagnieSelectionnee.gares.length }}</small>
        <button
          type="button"
          @click="garesVisible = false"
          class="btn btn-danger btn-lg"
        >
          <i class="fas fa-times me-2"></i>Fermer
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
import moment       from 'moment';
import {required}   from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';
import Multiselect  from 'vue-multiselect';
import { jsPDF } from 'jspdf'
import { autoTable } from 'jspdf-autotable';
// import { ref } from 'vue';

export default {
    setup(){
    return {
      v$: useVuelidate(),
      newgare:[],
    
    }
    },
    components: {
       Navbaradm,
        Headeradm,
        Multiselect
    },
    data(){
 return {
    v$: useVuelidate(),
    moment: moment,
    compagnies: [],
    roles: [],
    gareId: 1,
    nouveauRole: {
      nom_comp: '',
      adresse_comp:'',
      tele_com:''
    },
    gares: [],
    imagePreview: null, // ← aperçu
    garesVisible: false,     // afficher ou cacher la liste des gares
    compagnieSelectionnee: null,
    modeEdition: false,
    idCompagnieAModifier: null,
     listeVisible: true,
      photo: null, // ← photo
  };
    },
    validations(){
        return{
  
            nouveauRole:{
                nom_comp:{required},
                adresse_comp:{required},
                tele_com:{required}
            }

        }
    },
    methods:{
      formatnum(value) {
          // Supprimer tout sauf les chiffres
          value = value.replace(/\D/g, '');

          // Limiter à 11 chiffres
          value = value.slice(0, 11);

          // Appliquer le format : 226 66 66 66 66
          let result = '';
          if (value.length > 0) result += value.slice(0, 3);
          if (value.length > 3) result += ' ' + value.slice(3, 5);
          if (value.length > 5) result += ' ' + value.slice(5, 7);
          if (value.length > 7) result += ' ' + value.slice(7, 9);
          if (value.length > 9) result += ' ' + value.slice(9, 11);

          return result;
      },

      majuscule(obj, key) {
            if (obj[key]) {
            obj[key] = obj[key].toUpperCase();
            }
        },

        capitalizeWord(obj, key) {
            if (obj[key]) {
                obj[key] = obj[key]
                .toLowerCase()
                .replace(/\b\w/g, char => char.toUpperCase());
            }
        },

        capitalizeWor(obj, key) {
            if (obj[key]) {
                obj[key] = obj[key]
                .toLowerCase()
                .replace(/\b\w/g, char => char.toUpperCase());
            }
        },

        capitalizeWo(obj, key) {
            if (obj[key]) {
                obj[key] = obj[key]
                .toLowerCase()
                .replace(/\b\w/g, char => char.toUpperCase());
            }
        },

                capitalize(obj, key) {
            if (obj[key]) {
                obj[key] = obj[key]
                .toLowerCase()
                .replace(/\b\w/g, char => char.toUpperCase());
            }
        },
      resetForm() {
        this.viderformulaire(this.nouveauRole);
        this.gares = [];
        this.modeEdition = false;
        this.idCompagnieAModifier = null;
        this.v$.$reset();
      },
      
      voirGares(comp) {
        this.compagnieSelectionnee = comp;
        this.garesVisible = true;
      },

      fermerModalGares() {
        this.garesVisible = false;
        this.compagnieSelectionnee = null;
      },

      supprimerGare(index) {
        this.gares.splice(index, 1);
      },
        ajouterGare() {
        if (this.gares.length < 4) {
            this.gares.push({
            id: this.gareId++,
           //id: Date.now(), // plus fiable que `gareId++`
          nom_depart: '',
          lieu_gare_dep: '',
          nom_arrive: '',
          lieu_gare_arriv: '',
          erreur: false,
            });
        }
        },
        tables(){
            this.$nextTick(()=>{$("#dataTable").DataTable();})
        },
        viderformulaire(object){
            Object.keys(object).forEach(function(key,index){object[key]=''})
        },

      triggerFileInput() {
    this.$refs.photoInput.click();
  },

  onImageChange(event) {
    const file = event.target.files[0];
    if (!file) return;

    this.nouveauRole.photo = file;
    this.imagePreview = URL.createObjectURL(file);
  },
            toggleListe() {
      this.listeVisible = !this.listeVisible;
    },
        async affichercompagnie(){
            try {
                const response = await this.callapi('get', '/listercompagnies');
                
                if (response.status === 200 && Array.isArray(response.data)) {
                    this.compagnies = response.data;
                    this.tables(); // Assure-toi que cette méthode est bien définie
                } else {
                    throw new Error('Réponse inattendue du serveur.');
                }
            } catch (error) {
                this.$swal.fire({
                    icon: 'error',
                    title: 'Erreur de chargement',
                    text: error.message || 'Impossible de charger les compagnies. Veuillez réessayer plus tard.'
                });
                console.error('Erreur lors du chargement des compagnies :', error);
            }
        },
// async enregistrer() {
//   this.v$.$touch();
//   if (this.v$.$invalid) {
//     this.$swal.fire("Erreur", "Veuillez remplir le nom de la compagnie.", "warning");
//     return;
//   }

//   // Valider gares
//   let erreur = false;
//   this.gares.forEach(gare => {
//     if (!gare.nom_depart || !gare.lieu_gare_dep || !gare.nom_arrive || !gare.lieu_gare_arriv) {
//       gare.erreur = true;
//       erreur = true;
//     } else {
//       gare.erreur = false;
//     }
//   });

//   if (erreur) {
//     this.$swal.fire("Erreur", "Veuillez remplir tous les champs des gares.", "warning");
//     return;
//   }

//   const payload = {
//     nom_comp: this.nouveauRole.nom_comp,
//     adresse_comp: this.nouveauRole.adresse_comp,
//     tele_com: this.nouveauRole.tele_com,
//     gares: this.gares,
//   };

//   try {
//     const response = await this.callapi('post', '/inserercomp', payload);
//     if (response.status === 200) {
//       if (response.data.existe) {
//         return this.$swal.fire({
//           icon: 'warning',
//           title: 'Compagnie existante',
//           text: response.data.existe,
//         });
//       }

//       else{
      
//                      this.$swal.fire({
//                             position: 'center',
//                             icon: 'success',
//                             text: response.data.message,
//                             showConfirmButton: false,
//                             timer: 2000
//             });
      
           
//             this.affichercompagnie(); // recharge liste
//             this.nouveauRole.nom_comp = '';
//             this.gares = [];
//             // window.$("#staticBackdrop").modal('hide');
          

//       }

     


//     } else {
//       throw new Error();
//     }
//   } catch (error) {
//     this.$swal.fire("Erreur", "Enregistrement échoué."+error);
//   }
// }
async enregistrer() {
  // 🔴 Validation Vuelidate
  this.v$.$touch();
  if (this.v$.$invalid) {
    this.$swal.fire(
      "Erreur",
      "Veuillez remplir les champs obligatoires.",
      "warning"
    );
    return;
  }

  // 🔴 Validation des gares
  let erreur = false;
  this.gares.forEach(gare => {
    if (!gare.nom_depart || !gare.lieu_gare_dep || !gare.nom_arrive || !gare.lieu_gare_arriv) {
      gare.erreur = true;
      erreur = true;
    } else {
      gare.erreur = false;
    }
  });

  if (erreur) {
    this.$swal.fire(
      "Erreur",
      "Veuillez remplir tous les champs des gares.",
      "warning"
    );
    return;
  }

  // ✅ FormData (OBLIGATOIRE pour la photo)
  const formData = new FormData();

  formData.append('nom_comp', this.nouveauRole.nom_comp);
  formData.append('adresse_comp', this.nouveauRole.adresse_comp);
  formData.append('tele_com', this.nouveauRole.tele_com);

  // 🔵 Envoi des gares (tableau → JSON)
  formData.append('gares', JSON.stringify(this.gares));

  // 🔵 Photo (si présente)
  if (this.nouveauRole.photo) {
    formData.append('photo', this.nouveauRole.photo);
  }

  try {
    const response = await this.callapi(
      'post',
      '/inserercomp',
      formData,
      {
        headers: {
          'Content-Type': 'multipart/form-data'
        }
      }
    );

    if (response.status === 200) {

      if (response.data.existe) {
        return this.$swal.fire({
          icon: 'warning',
          title: 'Compagnie existante',
          text: response.data.existe,
        });
      }

      // ✅ Succès
      this.$swal.fire({
        position: 'center',
        icon: 'success',
        text: response.data.message,
        showConfirmButton: false,
        timer: 2000
      });

      // 🔄 Reset
      this.affichercompagnie();
      this.nouveauRole = {
        nom_comp: '',
        adresse_comp: '',
        tele_com: '',
        photo: null
      };
      this.imagePreview = null;
      this.gares = [];

      // $("#staticBackdrop").modal('hide');
    }

  } catch (error) {
    this.$swal.fire(
      "Erreur",
      "Enregistrement échoué : " + error,
      "error"
    );
  }
}
,

async imprimer() {
  const response = await this.callapi('get', '/listercompagnies');
  if (response.status === 200) {
    this.compagnies = response.data;

    if (!this.compagnies || this.compagnies.length === 0) {
      this.$swal.fire({
        icon: 'warning',
        title: 'Aucun droit à imprimer',
        text: 'La liste des droits est vide.',
      });
      return;
    }

    const doc = new jsPDF();
    const image = new Image();
    image.src = '/bootstrap/img/logo.jpg';
    doc.addImage(image, 10, 5, 30, 12);

    doc.setFontSize(12);
    doc.setFont('custom', 'bold');
    doc.setLineWidth(1);
    doc.setDrawColor(200, 200, 200);
    doc.line(10, 18, 200, 18);
    doc.line(10, 18, 10, 38);
    doc.text("TICKET EXPRESS", 13, 23);
    doc.setFont('custom', 'normal');
    doc.text("Couper un ticket sans déplacement", 13, 28);
    doc.text("Moyens sûrs", 13, 33);
    doc.text("Vos soucis, nous en faisons notre métier", 110, 23);
    doc.text("Marché de Gounghin (Ouagadougou, secteur Nº:08)", 110, 28);
    doc.text("Tel:(+00226) 72 21 09 09 / 76 61 15 00 - BF", 110, 33);
    doc.line(10, 38, 200, 38);
    doc.line(200, 18, 200, 38);

    doc.setFontSize(16);
    doc.setFont('Newsreader', 'bold');
    doc.text("Liste des Compagnies et de leurs Gares", doc.internal.pageSize.getWidth() / 2, 47, { align: 'center' });

    let currentY = 55;

    for (let idx = 0; idx < this.compagnies.length; idx++) {
      const comp = this.compagnies[idx];

      if (currentY > 250) {
        doc.addPage();
        currentY = 20;
      }

      doc.setFont('Newsreader', 'bold');
      doc.setFontSize(13);
      doc.text(`${idx + 1}. ${comp.nom_comp}`, 13, currentY);
      currentY += 6;

      doc.setFont('Newsreader', 'normal');
      doc.setFontSize(11);
      doc.text(`Adresse : ${comp.adresse_comp}`, 13, currentY);
      currentY += 5;
      doc.text(`Téléphone : ${comp.tele_com}`, 13, currentY);
      currentY += 7;

      const gares = comp.gares || [];

      if (gares.length > 0) {
        autoTable(doc, {
          head: [['#', 'Lieu', 'Depart', 'Arrive','Lieu']],
          body: gares.map((g, i) => [
            i + 1,
            g.nom_depart,
            g.lieu_gare_dep,
            g.nom_arrive,
            g.lieu_gare_arriv
          ]),
          startY: currentY,
          theme: 'grid',
          headStyles: {
            fillColor: [240, 240, 240],
            textColor: [0],
            fontFamily: 'Newsreader',
            fontStyle: 'bold',
            fontSize: 11,
            halign: 'center',
          },
          bodyStyles: {
            fontSize: 10,
            textColor: [33, 33, 33],
            halign: 'center',
            valign: 'middle',
            cellPadding: 4,
          },
          columnStyles: {
              0: { halign: 'center', cellWidth: 10 },
              1: { cellWidth: 45 },
              2: { cellWidth: 45 },
              3: { cellWidth: 45 },
              4: { cellWidth: 45 },
          },
          margin: { left: 13, right: 13 },
          didDrawPage: (data) => {
            currentY = data.cursor.y + 10;
          }
        });
      } else {
        doc.setFontSize(10);
        doc.text("Aucune gare enregistrée.", 13, currentY);
        currentY += 10;
      }
    }

    const totalPages = doc.internal.getNumberOfPages();
    for (let i = 1; i <= totalPages; i++) {
      doc.setPage(i);
      doc.setLineWidth(1);
      doc.line(10, 283, 200, 283);
      doc.setFont('custom', 'bold');
      doc.setFontSize(10);
      doc.text(` ${i}/${totalPages}`, 200, 290);
      doc.setFontSize(15);
      doc.text("Tout Droit Reservé BC-HOLDINGS BURKINA SARL", 13, 290);
    }

    const pdfDataUri = doc.output('datauristring');
    const newTab = window.open();
    newTab?.document.write(`<iframe width='100%' height='100%' src='${pdfDataUri}'></iframe>`);
  }
}

,

modifierCompagnie(comp) {
  this.nouveauRole = {
    nom_comp: comp.nom_comp,
    adresse_comp: comp.adresse_comp,
    tele_com: comp.tele_com,
     photo: null, // pas de valeur ici, on la charge en aperçu
    existingLogo: comp.logo_comp ?? null // on stocke le chemin existant
  };

    this.imagePreview = comp.logo_comp ? `/${comp.logo_comp}` : null;

  this.gares = comp.gares.map((gare, i) => ({
    id: gare.id_gare || i + 1,
    nom_depart: gare.nom_depart,
    lieu_gare_dep: gare.lieu_gare_dep,
    nom_arrive: gare.nom_arrive,
    lieu_gare_arriv: gare.lieu_gare_arriv,
    erreur: false
  }));

  this.modeEdition = true;
  this.idCompagnieAModifier = comp.id_comp;

  // Ouvrir le modal de création en mode édition
  const modal = new bootstrap.Modal(document.getElementById('staticBackdrop'));
  modal.show();
},

async modifierCompagnieServeur() {
  const isValid = await this.v$.$validate();
  if (!isValid) return;

  if (this.gares.some(g => !g.nom_depart || !g.lieu_gare_dep || !g.nom_arrive || !g.lieu_gare_arriv)) {
    this.gares.forEach(g => g.erreur = !g.nom_depart || !g.lieu_gare_dep || !g.nom_arrive || !g.lieu_gare_arriv);
    return;
  }

  try {
    // 💡 on construit un FormData comme pour l'enregistrement
    const formData = new FormData();
    formData.append('nom_comp', this.nouveauRole.nom_comp);
    formData.append('adresse_comp', this.nouveauRole.adresse_comp);
    formData.append('tele_com', this.nouveauRole.tele_com);

    // gares → JSON encodé
    formData.append('gares', JSON.stringify(this.gares));

    // ajouter l'image si présente
    if (this.nouveauRole.photo) {
      formData.append('photo', this.nouveauRole.photo);
    }

    // 💡 utiliser POST avec méthode spoofing PUT/PATCH
    // Laravel ne supporte pas nativement PUT avec FormData sinon
    formData.append('_method', 'PUT');

    const response = await this.callapi(
      'post',
      `/modifiercompagnie/${this.idCompagnieAModifier}`,
      formData,
      {
        headers: {
          'Content-Type': 'multipart/form-data'
        }
      }
    );

    if (response.status === 200) {
      this.$swal.fire('Succès', 'Compagnie mise à jour avec succès', 'success');

      this.viderformulaire(this.nouveauRole);
      this.gares = [];
      this.modeEdition = false;

      this.affichercompagnie();

      const modalEl = document.getElementById('staticBackdrop');
      const modalInstance = bootstrap.Modal.getInstance(modalEl);
      if (modalInstance) modalInstance.hide();
    }
  } catch (error) {
    this.$swal.fire('Erreur', 'Erreur lors de la mise à jour de la compagnie.', 'error');
    console.error(error);
  }
},

async supprimerCompagnie(comp) {
  // Vérifie s’il y a des gares liées
  if (comp.gares && comp.gares.length > 0) {
    const choix = await this.$swal.fire({
      title: 'Cette compagnie a des gares associées !',
      text: "Voulez-vous supprimer uniquement les gares ou toute la compagnie ?",
      icon: 'warning',
      showDenyButton: true,
      showCancelButton: true,
      confirmButtonText: 'Supprimer tout',
      denyButtonText: `Supprimer gares`,
      cancelButtonText: 'Annuler',
    });

    if (choix.isConfirmed) {
      // Supprimer compagnie + gares
      try {
        const response = await this.callapi('delete', `/api/supprimercompagnie/${comp.id_comp}`);
        if (response.status === 200) {
          this.compagnies = this.compagnies.filter(c => c.id_comp !== comp.id_comp);
          this.$swal.fire('Supprimé !', 'Compagnie et gares supprimées.', 'success');
        } else {
          this.$swal.fire('Erreur', 'Échec de suppression.', 'error');
        }
      } catch (error) {
        this.$swal.fire('Erreur', 'Erreur serveur lors de la suppression.', 'error');
      }

    } else if (choix.isDenied) {
      // Supprimer uniquement les gares
      try {
        const response = await this.callapi('delete', `/supprimergarescompagnie/${comp.id_comp}`);
        if (response.status === 200) {
          comp.gares = [];
          this.$swal.fire('Supprimé !', 'Les gares ont été supprimées.', 'success');
        } else {
          this.$swal.fire('Erreur', 'Échec lors de la suppression des gares.', 'error');
        }
      } catch (error) {
        this.$swal.fire('Erreur', 'Erreur serveur lors de la suppression des gares.', 'error');
      }
    }

  } else {
    // Pas de gares liées, suppression directe
    const confirm = await this.$swal.fire({
      title: 'Êtes-vous sûr ?',
      text: "Cette action est irréversible !",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Oui, supprimer !',
      cancelButtonText: 'Annuler'
    });

    if (confirm.isConfirmed) {
      try {
        const response = await this.callapi('delete', `/supprimercompagnie/${comp.id_comp}`);
        if (response.status === 200) {
          this.compagnies = this.compagnies.filter(c => c.id_comp !== comp.id_comp);
          this.$swal.fire('Supprimé !', 'La compagnie a été supprimée.', 'success');
        } else {
          this.$swal.fire('Erreur !', 'Échec de suppression.', 'error');
        }
      } catch (error) {
        this.$swal.fire('Erreur !', 'Erreur serveur.', 'error');
      }
    }
  }
}




    },
    mounted(){
       this.affichercompagnie();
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

.photo-circle {
  width: 140px;
  height: 140px;
  border-radius: 50%;
  border: 3px dashed #198754;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: 0.3s;
  overflow: hidden;
  background-color: #f8f9fa;
}

.photo-circle:hover {
  background-color: #e9f7ef;
}

.photo-icon {
  font-size: 32px;
  color: #198754;
}

.photo-preview {
  width: 100%;
  height: 100%;
  object-fit: cover;
}


</style>

<style  src="vue-multiselect/dist/vue-multiselect.css"></style>
