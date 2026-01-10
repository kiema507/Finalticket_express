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
                <h2 class="fw-bold mb-0">Page Horaire</h2>
                <p class="text-muted mb-0">Gérez vos horaires en toute quiétude</p>
            </div>
            <button class="btn btn-lg btn-success shadow" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            <i class="fas fa-plus"></i> Nouveau
            </button>
            </div>
              <!-- 🟦 ESPACE (entre header et la carte) -->
  <div class="mb-3"></div>
        <div >
<div class="card">
  <div class="card-body d-flex justify-content-between align-items-center" @click="toggleListe" style="cursor: pointer;">
    <h4 class="mb-0 textes fw-bold d-flex align-items-center">
      <i class="fas fa-history me-2"></i> Liste des Horaires
    </h4>
    <div class="d-flex align-items-center gap-3">
      <button v-if="listeVisible" class="btn btn-outline-success btn-sm" @click.stop="imprimer">
        <i class="fas fa-print me-1"></i> Imprimer
      </button>
      <i :class="['fas', listeVisible ? 'fa-chevron-down' : 'fa-chevron-right', 'text-muted']"></i>
    </div>
  </div>
</div>


          <div v-if="listeVisible" class="row g-3 mt-3">
            <div class="col-12">
              <div class="card shadow mb-4">
                <div class="card-header bg-success text-white d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                  <h3 class="mb-0">Historique des Horaires</h3>
                </div>
                <div class="card-body ">
                  <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle text-center shadow-sm rounded" id="dataTable">
  <thead class="table-success text-white bg-success">
    <tr>
      <th>#</th>
      <th>Compagnie</th>
      <th>N° Bus</th>
      <th>Capacité</th>
      <th>Limite</th>
      <th>Heure</th>
      <th>Trajet</th>
      <th>Localités</th>
      <th>Créé</th>
      <th>Modifié</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <tr v-for="(hor, index) in horaires" :key="hor.id_hor">
      <td><span class="badge bg-success">{{ index + 1 }}</span></td>
      <td>{{ hor.bus.compagnie.nom_comp }}</td>
      <td><span class="fw-bold">{{ hor.bus.numero_bus }}</span></td>
      <td>{{ hor.bus.capacite }}</td>
      <td>{{ hor.bus.limite }}</td>
      <td><i class="fas fa-clock me-1 text-muted"></i> {{ hor.heure }}</td>

      <!-- Trajet -->
      <td class="text-start text-nowrap">
        <div class="fw-semibold text-dark">
          {{ hor.trajet.depart_trajet }}
          <i class="fas fa-arrow-right mx-2 text-secondary"></i>
          {{ hor.trajet.arrive_trajet }}
        </div>
        <small class="text-muted">
          <i class="fas fa-route me-1"></i>{{ hor.trajet.distance }} km
        </small>
      </td>

      <!-- Localités (sous-table) -->
      <td class="p-0">
        <div class="table-responsive">
          <table class="table table-sm table-bordered mb-0 " id="dataTable">
            <thead class="table-success text-center small">
              <tr>
                <th>#</th>
                <th>Localité</th>
                <th>Aller</th>
                <th>Retour</th>
                <th>Dist.</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(loc, i) in hor.localites" :key="i.id_hor_loc" class="small text-nowrap">
                <td>{{ loc.ordre_loc }}</td>
                <td>{{ loc.nom_loc }}</td>
                <td>{{ loc.prix_aller }} F</td>
                <td>{{ loc.prix_aller_retour }} F</td>
                <td>{{ loc.distance }} km</td>
              </tr>
            </tbody>
          </table>
        </div>
      </td>

      <td class="small text-muted">
        <i class="fas fa-calendar-plus me-1"></i>
        {{ moment(hor.created_at).format("DD/MM/YYYY à HH:mm:ss") }}
      </td>

      <td class="small text-muted">
        <i class="fas fa-calendar-check me-1"></i>
        {{ moment(hor.updated_at).format("DD/MM/YYYY à HH:mm:ss") }}
      </td>

      <td>
        <div class="d-flex justify-content-center gap-2">
  <button class="btn btn-sm btn-warning me-1" @click="ouvrirEdition(hor)">
    <i class="fas fa-edit"></i>
  </button>

  <button class="btn btn-sm btn-danger" @click="supprimerToutesLocalites(hor.id_hor)">
    <i class="fas fa-trash-alt"></i>
  </button>
  </div>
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
        <!-- End dashboard -->
      </div>
    </div>
  </div>



  <div class="modal fade" id="modalNouveauRole" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalNouveauRoleLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      
      <!-- Header -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalNouveauRoleLabel">Créer un nouveau rôle</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      
      <!-- Body -->
      <div class="modal-body">
        <!-- Ton formulaire ou contenu ici -->
        <form>
          <div class="mb-3">
            <label>Role de l'utilisateur <span class="text-danger">*</span></label>
            <!-- <multiselect  v-model="ajouterrole.role" :options="['Administrateur','Utilisateur','Essai','Nouveau','OK']"  :searchable="true" :close-on-select="true" :show-labels="true" @blur="v$.ajouterrole.role.$touch()" placeholder="Choisissez le rôle ici" class="mb-3"/>
             <div v-if="this.v$.ajouterrole.role.$error">
                <span v-if="this.v$.ajouterrole.role.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
             </div> -->
          </div>
          <!-- Ajoute d'autres champs si nécessaire -->
        </form>
      </div>
      
      <!-- Footer -->
      <div class="modal-footer bg-success text-white">
        <button type="button" class="btn btn-lg btn-danger" data-bs-dismiss="modal"> <i class="fas fa-times"></i> Fermer</button>
        <button type="button" class="btn btn-lg btn-primary" @click="enregistrerrole">Enregistrer</button>
      </div>
      
    </div>
  </div>
</div>



<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content border-0 shadow">
      
      <!-- HEADER -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="staticBackdropLabel"><i class="fas fa-bus"></i> Nouveau Bus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>

      <!-- BODY -->
      <div class="modal-body bg-light">
        <div class="container">
          <div class="row">

            <!-- SECTION 1 : Infos Bus -->
            <div class="card mb-4">
              <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 text-success fw-bold"><i class="fas fa-info-circle"></i> Informations sur le Bus</h6>
              </div>
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-lg-4 col-md-6">
                    <label class="form-label">Capacité</label>
                    <input type="text" class="form-control" v-model="form.capacite" placeholder="Capacité du bus" @blur="v$.form.capacite.$touch()" required />
                    <small class="text-danger" v-if="v$.form.capacite.$error && v$.form.capacite.required.$invalid">Ce champ est requis</small>
                  </div>

                  <div class="col-lg-4 col-md-6">
                    <label class="form-label">Marque du Bus</label>
                    <input type="text" class="form-control" v-model="form.marque" placeholder="Marque du bus" @blur="v$.form.marque.$touch()" required />
                    <small class="text-danger" v-if="v$.form.marque.$error && v$.form.marque.required.$invalid">Ce champ est requis</small>
                  </div>

                  <div class="col-lg-4 col-md-6">
                    <label class="form-label">Place limite</label>
                    <input type="text" class="form-control" v-model="form.limite" placeholder="Place limite" @blur="v$.form.limite.$touch()" required />
                    <small class="text-danger" v-if="v$.form.limite.$error && v$.form.limite.required.$invalid">Ce champ est requis</small>
                  </div>

                  <div class="col-8">
                    <label class="form-label">Compagnie</label>
                    <multiselect v-model="selectedCompagnie" :options="compagnies" label="nom_comp" track-by="id_comp" placeholder="Sélectionnez une compagnie" :clear-on-select="false" :close-on-select="true" @blur="v$.selectedCompagnie.$touch()" />
                    <small class="text-danger" v-if="v$.selectedCompagnie.$error && v$.selectedCompagnie.required.$invalid">Ce champ est requis</small>
                  </div>

                  <div class="col-4">
                    <label class="form-label" >Type de car</label>
                     <multiselect   :options="['VIP','Ordinaire']"  :searchable="true" :close-on-select="true" :show-labels="true"  placeholder="Choisissez le rôle ici" class="mb-3"/>
                  </div>

                </div>
              </div>
            </div>

            <!-- SECTION 2 : Horaire -->
            <div class="card mb-4">
              <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 text-success fw-bold"><i class="fas fa-clock"></i> Horaire</h6>
              </div>
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-md-9">
                    <label>Trajet</label>
                    <multiselect v-model="selectedTrajet" :options="trajetsFormatted" label="label" track-by="id_trajet" placeholder="Sélectionnez un trajet" :clear-on-select="false" :close-on-select="true" @select="chargerLocalites" @blur="v$.selectedTrajet.$touch()" />
                    <small class="text-danger" v-if="v$.selectedTrajet.$error && v$.selectedTrajet.required.$invalid">Ce champ est requis</small>
                  </div>
                  <div class="col-md-3">
                    <label>Heure de départ</label>
                    <input type="time" class="form-control" v-model="form.heure" @blur="v$.form.heure.$touch()" required>
                    <small class="text-danger" v-if="v$.form.heure.$error && v$.form.heure.required.$invalid">Ce champ est requis</small>
                  </div>
                </div>
              </div>
            </div>

            <!-- SECTION 3 : Localités -->
            <div class="card mb-4">
              <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 text-success fw-bold"><i class="fas fa-map-marker-alt"></i> Localités</h6>
              </div>
              <div class="card-body">
                <div class="mb-3">
                  <label>Localités disponibles</label>
                  <multiselect v-model="form.localites" :options="localites" :multiple="true" :close-on-select="false" :clear-on-select="false" :preserve-search="true" placeholder="Choisissez les localités" label="nom_loc" track-by="id_loc" @blur="v$.form.localites.$touch()" />
                </div>

                <div v-if="form.localites.length">
                  <h6 class="text-muted mt-4">💰 Tarification par localité</h6>
                  <div v-for="loc in form.localites" :key="loc.id_loc" class="card mb-3 border shadow-sm">
                    <div class="card-body">
                      <h6 class="card-title mb-3">{{ loc.nom_loc }}</h6>
                      <div class="row g-3">
                        <div class="col-md-4">
                          <label>Prix aller</label>
                          <input type="text" class="form-control" v-model.number="loc.prix_aller" placeholder="Prix aller" min="0" step="100" />
                        </div>
                        <div class="col-md-4">
                          <label>Prix aller-retour</label>
                          <input type="text" class="form-control" v-model.number="loc.prix_aller_retour" placeholder="Prix aller-retour" min="0" step="100" />
                        </div>
                        <div class="col-md-4">
                          <label>Distance</label>
                          <input type="text" class="form-control" v-model.number="loc.distance" placeholder="Distance (km)" min="0" step="1" />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- FOOTER -->
      <div class="modal-footer bg-success border-top">
        <button type="button" class="btn btn-danger btn-lg" data-bs-dismiss="modal">
          <i class="fas fa-times"></i> Fermer
        </button>
       <button type="button" class="btn btn-warning btn-lg" @click="modeEdition ? modifier() : enregistrer()">
  <i :class="modeEdition ? 'fas fa-sync-alt' : 'fas fa-save'"></i>
  {{ modeEdition ? 'Modifier' : 'Enregistrer' }}
</button>
      </div>

    </div>
  </div>
</div>



</template>

<script>
import Navbaradm from './Templateadm/Navbaradm.vue';
import Headeradm from './Templateadm/Headeradm.vue';
import $ from 'jquery';
import moment       from 'moment';
import {required, minLength }   from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';
import Multiselect  from 'vue-multiselect';
import { jsPDF } from 'jspdf'
import { autoTable } from 'jspdf-autotable';
export default {
  components:{
    Navbaradm,
    Headeradm,
    Multiselect
  },
  setup(){
    return{
      v$: useVuelidate()
    }
  },
  computed: {
  trajetsFormatted() {
    return this.trajets.map(t => ({
      ...t,
      label: `${t.depart_trajet || ''} → ${t.arrive_trajet || ''} (${t.distance || 0} km)`
    }));
  }
},
  data(){
    return{
       msg:false,
        moment:moment,
      form: {
        capacite: '',
        marque: '',
        limite: '',
        heure: '',
        localites: []
      },
      compagnies: [],
      trajets: [],
      selectedCompagnie: null,
      selectedTrajet: null,
      selectedLocalites: [],
      localites: [],
      trajetsFormatted:[], // toutes les localités possibles
      horaires:[],
      listeVisible: true,
    }
  },
  validations(){
    return{
       form:{
            limite:{required},
            marque:{required},
            capacite:{required},
            heure:{required},
          },
          selectedCompagnie: {required},
          selectedTrajet: { required }
    }
  },
  methods:{
    toggleListe() {
      this.listeVisible = !this.listeVisible;
    },
    
  chargerLocalites() {
    if (this.selectedTrajet && this.selectedTrajet.localites) {
      // Charger les localités associées au trajet
      this.localites = this.selectedTrajet.localites.map(loc => ({
        ...loc,
        prix_aller: 0,
        prix_aller_retour: 0
      }));

      this.form.localites = []; // reset sélection
    }
  },
   tables(){
this.$nextTick(() => {
  if ($.fn.dataTable.isDataTable('#dataTable')) {
    $('#dataTable').DataTable().destroy();
  }
  $('#dataTable').DataTable();
});
        },
        viderformulaire(object){
              Object.keys(object).forEach(key => {
    if (Array.isArray(object[key])) {
      object[key] = [];
    } else {
      object[key] = '';
    }
  });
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
        async afficherhoraires(){
        try {
        const response = await this.callapi('get', '/listerhoraires');
        if (response.status === 200) {
            this.horaires = response.data;
            this.tables();
        }
    } catch (error) {
        console.error('Erreur chargement droits :', error);
    }
        },
            async affichertrajets() {
            try {
                const response = await this.callapi('get', '/listertrajetes');
                
                if (response.status === 200 && Array.isArray(response.data)) {
                    this.trajetsFormatted = response.data;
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
    async enregistrer() {
    if (!this.selectedCompagnie || !this.selectedTrajet) {
      alert("Veuillez sélectionner une compagnie et un trajet.");
      return;
    }

    // Construction de la charge utile à envoyer
    const payload = {
      // numero_bus: this.form.numero_bus,
      marque: this.form.marque,
      limite: this.form.limite,
      capacite: this.form.capacite,
      heure: this.form.heure,
      id_comp: this.selectedCompagnie.id_comp,
      id_trajet: this.selectedTrajet.id_trajet,
      localites: this.form.localites.map(loc => ({
        id_loc: loc.id_loc,
        prix_aller: loc.prix_aller || 0,
        prix_aller_retour: loc.prix_aller_retour || 0,
        distance: loc.distance || 0
      }))
    }

    try {
      const response = await axios.post('/bus', payload);
      // Afficher un message de succès ou fermer le modal
      this.$swal.fire("✅ Succès", "Le bus a été enregistré avec succès.", "success");
      // window.$("#staticBackdrop").modal('hide');
      this.resetForm();
    } catch (error) {
      console.error(error);
      this.$swal.fire("❌ Erreur", "Une erreur est survenue lors de l'enregistrement"+error);
       this.$swal.fire("Erreur", "Enregistrement échoué."+error);
    }
  },

  ouvrirEdition(horaire) {
    // Remplir les champs du formulaire avec les données de la ligne sélectionnée
    this.form = {
      capacite: horaire.bus.capacite,
      marque: horaire.bus.marque,
      limite: horaire.bus.limite,
      heure: horaire.heure,
      localites: JSON.parse(JSON.stringify(horaire.localites)) // cloner pour éviter la liaison directe
    };

    this.selectedCompagnie = horaire.bus.compagnie;
    this.selectedTrajet = horaire.trajet;
    this.modeEdition = true;
    this.horaireEnCours = horaire;

    // Ouvrir le modal Bootstrap
    const modal = new bootstrap.Modal(document.getElementById('staticBackdrop'));
    modal.show();
  },
  resetForm() {
    this.form = {
      marque: '',
      limite: '',
      capacite: '',
      heure_depart: '',
      localites: []
    };
    this.selectedCompagnie = null;
    this.selectedTrajet = null;
  },

  async modifier() {
    try {
      const response = await axios.put(`/horaires/${this.horaireEnCours.id_hor}`, {
        capacite: this.form.capacite,
        marque: this.form.marque,
        limite: this.form.limite,
        heure: this.form.heure,
        compagnie_id: this.selectedCompagnie.id_comp,
        trajet_id: this.selectedTrajet.id_trajet,
        localites: this.form.localites
      });

      // Mettre à jour localement ou recharger
      this.chargerHoraires(); // ou update dans le tableau
      this.resetForms();
    } catch (error) {
      console.error('Erreur lors de la modification', error);
    }
  },
  resetForms() {
  this.form = { capacite: '', marque: '', limite: '', heure: '', localites: [] };
  this.selectedCompagnie = null;
  this.selectedTrajet = null;
  this.modeEdition = false;
  this.horaireEnCours = null;

  const modal = bootstrap.Modal.getInstance(document.getElementById('staticBackdrop'));
  if (modal) modal.hide();
},
    supprimerLocalite(id_hor, id_loc) {
      this.$swal.fire({
        title: 'Êtes-vous sûr ?',
        text: "Cette localité sera supprimée définitivement !",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer !'
      }).then((result) => {
        if (result.isConfirmed) {
          // Appel API pour supprimer la localité
          axios.delete(`/localites/${id_loc}`)
            .then(() => {
              Swal.fire('Supprimé !', 'La localité a été supprimée.', 'success');
              // Met à jour localement
              const h = this.horaires.find(h => h.id_hor === id_hor);
              h.localites = h.localites.filter(l => l.id_hor_loc !== id_loc);
            })
            .catch(() => this.$swal.fire('Erreur', 'Impossible de supprimer', 'error'));
        }
      });
    },

    // Supprimer toutes les localités d’un horaire
    supprimerToutesLocalites(id_hor) {
      this.$swal.fire({
        title: 'Tout supprimer ?',
        text: "Toutes les localités de cet horaire seront supprimées !",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, tout supprimer !'
      }).then((result) => {
        if (result.isConfirmed) {
          axios.delete(`/localites/horaire/${id_hor}`)
            .then(() => {
              this.$swal.fire('Supprimé !', 'Toutes les localités ont été supprimées.', 'success');
              const h = this.horaires.find(h => h.id_hor === id_hor);
              h.localites = [];
            })
            .catch(() => Swal.fire('Erreur', 'Impossible de supprimer', 'error'));
        }
      });
    }



  },
  mounted(){
      this.afficherhoraires();
       this.affichercompagnie();
       this.affichertrajets();
  }
}
</script>
<style  src="vue-multiselect/dist/vue-multiselect.css"></style>
<style>
.table th, .table td {
  vertical-align: middle;
}

#dataTable thead th {
  vertical-align: middle;
  font-size: 0.875rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

#dataTable tbody td {
  font-size: 0.9rem;
}

.table-sm th,
.table-sm td {
  padding: 0.4rem;
}

.table-bordered {
  border-color: #dee2e6;
}

.table-hover tbody tr:hover {
  background-color: #f1f1f1;
}

</style>