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
                <h2 class="fw-bold mb-0">Page Trajet</h2>
                <p class="text-muted mb-0">Gérez vos trajet en toute quiétude</p>
            </div>
            <button class="btn btn-lg btn-success" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            <i class="fas fa-plus"></i> Nouveau
            </button>
            </div>
              <!-- 🟦 ESPACE (entre header et la carte) -->
  <div class="mb-3"></div>
        <div iv v-if="trajets.length > 0">
<div class="card">
  <div class="card-body d-flex justify-content-between align-items-center" @click="toggleListe" style="cursor: pointer;">
    <h4 class="mb-0 textes fw-bold d-flex align-items-center">
      <i class="fas fa-history me-2"></i> Liste des Trajet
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
                  <h3 class="mb-0">Historique des Trajets</h3>
                </div>
                <div class="card-body ">
                  <div class="table-responsive">
                    <table class="table table-hover mb-0 table-bordered text-center align-middle" id="dataTable">
                      <thead class="table-success  bg-success">
                        <tr>
                            <th scope="col">Ordre</th>
                            <th scope="col">Depart</th>
                            <th scope="col">Distance</th>
                            <th scope="col">Localites</th>
                            <th scope="col">Créé le</th>
                            <th scope="col">Modifié le</th>
                            <th scope="col">Action</th> <!-- Ajout de la colonne -->

                        </tr>
                      </thead>
                      <tbody>
                      <tr v-for="(tra, index) in trajets" :key="tra.id_trajet">
                 <td class="fw-bold text-muted">{{ index + 1 }}</td>
                 <td class="text-nowrap">
  <span class="text-dark fw-semibold">
    {{ tra.depart_trajet }}
    <i class="fas fa-arrow-right mx-2 text-secondary"></i>
    {{ tra.arrive_trajet }}
  </span>
</td>
                        <td>
          <span class="badge bg-secondary">
            <i class="fas fa-ruler-horizontal me-1"></i> {{ tra.distance }} km
          </span>
        </td>
        <td>
          <span
            class="badge rounded-pill bg-info text-dark me-1 mb-1"
            v-for="u in tra.localites"
            :key="u.id_loc"
          >
            {{ u.ordre_loc }}. {{ u.nom_loc }}
          </span>
        </td>
                         <td class="text-muted small">
          {{ moment(tra.created_at).format("DD/MM/YYYY à HH:mm:ss") }}
        </td>
        <td class="text-muted small">
          {{ moment(tra.updated_at).format("DD/MM/YYYY à HH:mm:ss") }}
        </td>
                     <td>
  <div class="d-flex justify-content-center gap-2">
    <button class="btn btn-primary btn-sm me-1" @click="voirDetails(tra)">
      <i class="fas fa-eye"></i>
    </button>
    <button class="btn btn-warning btn-sm me-1" @click="modifiertrajet(tra)">
      <i class="fas fa-edit"></i>
    </button>
    <button class="btn btn-danger btn-sm me-1" @click="supprimerTrajet(tra)">
      <i class="fas fa-trash-alt"></i>
    </button>
  </div>
</td>
                </tr>
                        <!-- Lignes dynamiques générées -->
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


    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header bg-success text-white">
            <h5 class="modal-title"> {{ modeEdition ? 'Modifier trajet' : 'Nouveau Trajet' }}</h5>
           
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-5">
                <label>Départ <span class="text-danger">*</span></label>
                <input
                  type="text"
                  v-model="ajoutertrajet.depart_trajet"
                  class="form-control form-control-lg"
                  placeholder="Départ"
                  @blur="v$.ajoutertrajet.depart_trajet.$touch()"
                />
                <div v-if="v$.ajoutertrajet.depart_trajet.$error">
                  <small class="text-danger" v-if="v$.ajoutertrajet.depart_trajet.required.$invalid">
                    Ce champ est obligatoire
                  </small>
                </div>
              </div>

              <div class="col-md-5">
                <label>Arrivée <span class="text-danger">*</span></label>
                <input
                  type="text"
                  v-model="ajoutertrajet.arrive_trajet"
                  class="form-control form-control-lg"
                  placeholder="Arrivée"
                  @blur="v$.ajoutertrajet.arrive_trajet.$touch()"
                />
                <div v-if="v$.ajoutertrajet.arrive_trajet.$error">
                  <small class="text-danger" v-if="v$.ajoutertrajet.arrive_trajet.required.$invalid">
                    Ce champ est obligatoire
                  </small>
                </div>
              </div>

              <div class="col-md-2">
                <label>Distance (km) <span class="text-danger">*</span></label>
                <input
                  type="text"
                  v-model="ajoutertrajet.distance"
                  class="form-control form-control-lg"
                  placeholder="Distance"
                  @blur="v$.ajoutertrajet.distance.$touch()"
                />
                <div v-if="v$.ajoutertrajet.distance.$error">
                  <small class="text-danger" v-if="v$.ajoutertrajet.distance.required.$invalid">
                    Ce champ est obligatoire
                  </small>
                </div>
              </div>

              <!-- Section Localités -->
<div class="col-12 mt-3"  v-if="ajoutertrajet.depart_trajet && ajoutertrajet.arrive_trajet && ajoutertrajet.distance">
  <h4 > Localités</h4>
<table class="table" v-if="localites.length > 0">
  <thead>
    <tr>
      <th>Num</th>
      <th>Nom localite</th>
      <th>Sup</th>

    </tr>
  </thead>
  <tbody>
    <tr v-for="(local, index) in localites" :key="local.id">
      <th scope="row">{{ index + 1 }}</th>
      <td>
        <input v-model="local.nom_loc" type="text" class="form-control form-control-lg"  :class="{'is-invalid': local.erreur && !local.nom_loc}"/>
        <div v-if="local.erreur && !local.nom_loc">
          <span class="text-danger">Champ requis</span>
        </div>
      </td>
      <td>
        <button @click="supprimerLocalite(index)" class="btn btn-danger btn-lg">
          <i class="fas fa-trash-alt"></i>
        </button>
      </td>
    </tr>
  </tbody>
</table>
</div> 

              <!-- Fin Section Localités -->
            </div>
          </div>

          <div class="modal-footer bg-success texy-white">
<span
  class="btn btn-info btn-lg"
  @click="ajouterLocalite"
  v-if="localites.length < 10 && !v$.ajoutertrajet.depart_trajet.$invalid && !v$.ajoutertrajet.arrive_trajet.$invalid && !v$.ajoutertrajet.distance.$invalid"
>
  <i class="fas fa-plus-circle"></i> Ajouter Localite
</span>

        <button type="button" class="btn btn-danger btn-lg" data-bs-dismiss="modal" @click="resetForm">
          <i class="fas fa-times"></i> Fermer
        </button>

      <button
        v-if="localites.length > 0"
        @click="modeEdition ? modifiertrajetlocal() : enregistrer()"
        :class="['btn btn-lg', modeEdition ? 'btn-warning' : 'btn-primary']"
      >
        <i :class="modeEdition ? 'fas fa-sync-alt' : 'fas fa-download'"></i>
        {{ modeEdition ? 'Modifier' : 'Enregistrer' }}
      </button>
          </div>
        </div>
      </div>
    </div>


<!-- Modale de détails -->
<div class="modal fade" id="modalDetailsTrajet" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">
          <i class="fas fa-road me-2"></i> Détails du trajet
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>

      <div class="modal-body p-4" id="printableTrajet">
        <div class="mb-3">
          <h6 class="text-uppercase text-secondary">Informations générales</h6>
          <hr>
          <p><strong>Départ :</strong> {{ trajetSelectionne.depart_trajet }}</p>
          <p><strong>Arrivée :</strong> {{ trajetSelectionne.arrive_trajet }}</p>
          <p>
            <strong>Distance :</strong>
            <span class="badge bg-secondary">
              <i class="fas fa-ruler-horizontal me-1"></i>{{ trajetSelectionne.distance }} km
            </span>
          </p>
        </div>

        <div class="mb-3">
          <h6 class="text-uppercase text-secondary">Localités traversées</h6>
          <hr>
          <div class="d-flex flex-wrap gap-2">
            <span
              v-for="(loc, i) in trajetSelectionne.localites"
              :key="i"
              class="badge bg-info text-dark"
            >
              {{ loc.ordre_loc }}. {{ loc.nom_loc }}
            </span>
          </div>
        </div>

        <div class="mt-4 text-muted small">
          <p><strong>Créé le :</strong> {{ moment(trajetSelectionne.created_at).format("DD/MM/YYYY à HH:mm") }}</p>
          <p><strong>Modifié le :</strong> {{ moment(trajetSelectionne.updated_at).format("DD/MM/YYYY à HH:mm") }}</p>
        </div>
      </div>

      <div class="modal-footer bg-success">
        <button class="btn btn-danger" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i> Fermer
        </button>
        <button class="btn btn-info" @click="imprimerDetails">
          <i class="fas fa-print me-1"></i> Imprimer
        </button>
      </div>
    </div>
  </div>
</div>


</template>

<script>
import Navbaradm from './Templateadm/Navbaradm.vue';
import Headeradm from './Templateadm/Headeradm.vue';
import moment from 'moment';
import { required } from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';
import { jsPDF } from 'jspdf';
import autoTable from 'jspdf-autotable';
import $ from 'jquery';
export default {
    components:{
    Navbaradm,
    Headeradm,
  },  
  setup() {
  return { v$: useVuelidate()}
},  
   data() {
        return {
            listeVisible: true,
            moment: moment,
            trajetSelectionne: {}, // utilisé pour voir les détails
            trajets: [],
            localId: 1,
            ajoutertrajet: {
                depart_trajet: '',
                arrive_trajet: '',
                distance: '',
            },
            localites: [],
            modeEdition: false,
            idtrajey: null,
        }
    },
     validations() {
    return {
      ajoutertrajet: {
        depart_trajet: { required },
        arrive_trajet: { required },
        distance: { required },
      }
    };
  },
    methods: {
    validerLocalites() {
      // Exemple simple de validation
      return this.localites.every(loc => loc.nom_loc && loc.nom_loc.trim() !== '');
    },
    ajouterLocalite() {
        if (this.localites.length < 10) {
            this.localites.push({
            id: this.localId++,
            nom_loc: '',
            erreur: false,
            });
        }
    },
    toggleListe() {
        this.listeVisible = !this.listeVisible;
    },

    supprimerLocalite(index) {
     this.localites.splice(index, 1);
    },

    resetForm() {
    this.ajoutertrajet = {
        depart_trajet: '',
        arrive_trajet: '',
        distance: '',
    };
    this.localites = [];
    this.modeEdition = false;
    this.idtrajey = null;
    this.v$.$reset();
    },
    imprimerDetails() {
  const printContents = document.getElementById("printableTrajet").innerHTML;
  const printWindow = window.open('', '', 'height=700,width=900');
  printWindow.document.write('<html><head><title>Détails du trajet</title>');
  printWindow.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">');
  printWindow.document.write('</head><body class="p-4">');
  printWindow.document.write(printContents);
  printWindow.document.write('</body></html>');
  printWindow.document.close();
  printWindow.print();
}
,

    tables() {
 this.$nextTick(()=>{$("#dataTable").DataTable();})
},
    viderformulaire(obj) {
      Object.keys(obj).forEach(key => {
        if (Array.isArray(obj[key])) {
          obj[key] = [{ nom_loc: '' }];
        } else {
          obj[key] = '';
        }
      });
    },
    voirDetails(tra) {
  this.trajetSelectionne = tra;

  // Par exemple, ouvrir une modale de détails :
  const modalEl = document.getElementById('modalDetailsTrajet');
  if (modalEl) {
    const modal = new bootstrap.Modal(modalEl);
    modal.show();
  }
},

    async affichertrajets() {
  const response = await this.callapi('get', '/listertrajets');
  if(response.status==200){
      this.trajets=response.data;
      this.tables();
  }
  else{
     this.$swal.fire({
     icon: 'error',
      title: 'Erreur de chargement',
      text: 'Impossible de charger les rôles. Veuillez réessayer plus tard.'
     });
 }    
},
  async enregistrer() {
  this.v$.$touch();
  if (this.v$.$invalid) {
    this.$swal.fire("Erreur", "Veuillez remplir tous les champs obligatoires.", "warning");
    return;
  }

  let erreur = false;
  this.localites.forEach(local => {
    if (!local.nom_loc) {
      local.erreur = true;
      erreur = true;
    } else {
      local.erreur = false;
    }
  });

  if (erreur) {
    this.$swal.fire("Erreur", "Veuillez remplir tous les champs des localités.", "warning");
    return;
  }

  const payload = {
    depart_trajet: this.ajoutertrajet.depart_trajet,
    arrive_trajet: this.ajoutertrajet.arrive_trajet,
    distance: this.ajoutertrajet.distance,
    localites: this.localites,
  };

try {
  const response = await this.callapi('post', '/inserertrajet', payload);

  if (response.status === 409 && response.data.existe) {
    return this.$swal.fire({
      icon: 'warning',
      title: 'Trajet existant',
      text: response.data.existe,
    });
  }

  if (response.status === 200 || response.status === 201) {
    this.$swal.fire({
      icon: 'success',
      title: 'Succès',
      text: response.data.message,
    });

    // window.$('#staticBackdrops').modal('hide');
    this.affichertrajets();
    this.resetForm();
    return;
  }

  throw new Error("Erreur d'enregistrement");
} catch (error) {
  this.$swal.fire("Erreur", "Enregistrement échoué."+error);
  // this.$swal.fire({
  //   icon: 'error',
  //   title: 'Erreur',
  //   text: error.response?.data?.message || "Enregistrement échoué.",error
  // });
  // console.error("Erreur lors de l'enregistrement :", error);
}

},
modifiertrajet(tra) {
  this.ajoutertrajet = {
    depart_trajet: tra.depart_trajet,
    arrive_trajet: tra.arrive_trajet,
    distance: tra.distance,
  };
  this.localites = tra.localites.map((local, i) => ({
    id: local.id_loc || i + 1,
    nom_loc: local.nom_loc,
    erreur: false,
  }));
  this.modeEdition = true;
  this.idtrajey = tra.id_trajet;

  this.$nextTick(() => {
    const modalEl = document.getElementById('staticBackdrop');
    if (modalEl) {
      const modal = new bootstrap.Modal(modalEl);
      modal.show();
    } else {
      console.error("⚠️ Modale introuvable : #staticBackdrop n’existe pas dans le DOM");
    }
  });
},

// modifiertrajet(tra) {
//   this.ajoutertrajet = {
//     depart_trajet: tra.depart_trajet,
//     arrive_trajet: tra.arrive_trajet,
//     distance: tra.distance,
//   };
//   this.localites = tra.localites.map((local, i) => ({
//     id: local.id_loc || i + 1,
//     nom_loc: local.nom_loc,
//     erreur: false,
//   }));
//   this.modeEdition = true;
//   this.idtrajey = tra.id_trajet;

//   const modal = new bootstrap.Modal(document.getElementById('staticBackdrop'));
//   modal.show();
// // const modal = new bootstrap.Modal(document.getElementById('staticBackdrop'));
// // modal.show();
// },

async modifiertrajetlocal() {
  if (!this.validerLocalites() || this.v$.$invalid) {
    this.$swal.fire("Erreur", "Veuillez corriger les champs du formulaire.", "warning");
    return;
  }

  const payload = {
    id_trajet: this.idtrajey,
    ...this.ajoutertrajet,
    localites: this.localites
  };

  try {
    const response = await this.callapi('put', `/modifiertrajet/${this.idtrajey}`, payload);
    if (response.status === 200) {
      this.$swal.fire("Succès", response.data.message, "success");
      this.affichertrajets();
      this.resetForm();
    } else {
      throw new Error("Échec de la mise à jour");
    }
  } catch (err) {
    this.$swal.fire("Erreur", "Échec de la modification", "error");
  }
}
,

async supprimerTrajet(tra) {
  // Vérifie s’il y a des gares liées
  if (tra.localites && tra.localites.length > 0) {
const choix = await this.$swal.fire({
  title: 'Ce trajet a des localités associées !',
  text: "Voulez-vous supprimer uniquement les localités ou tout le trajet ?",
  icon: 'warning',
  showDenyButton: true,
  showCancelButton: true,
  confirmButtonText: 'Supprimer tout',
  denyButtonText: `Supprimer localités`,
  cancelButtonText: 'Annuler',
});

    if (choix.isConfirmed) {
      // Supprimer compagnie + gares
      try {
        const response = await this.callapi('delete', `/supprimertrajet/${tra.id_trajet}`);
        if (response.status === 200) {
          this.trajets = this.trajets.filter(t => t.id_trajet !== tra.id_trajet);
          this.$swal.fire('Supprimé !', 'Trajet et localités supprimés.', 'success');
        } else {
          this.$swal.fire('Erreur', 'Échec de suppression.', 'error');
        }
      } catch (error) {
        this.$swal.fire('Erreur', 'Erreur serveur lors de la suppression.', 'error');
      }

    } else if (choix.isDenied) {
      // Supprimer uniquement les gares
      try {
        const response = await this.callapi('delete', `/supprimertrajetlocalite/${tra.id_trajet}`);
        if (response.status === 200) {
          tra.localites = [];
         this.$swal.fire('Supprimé !', 'Les localités ont été supprimées.', 'success');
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
        const response = await this.callapi('delete', `/supprimertrajet/${tra.id_trajet}`);
        if (response.status === 200) {
         this.trajets = this.trajets.filter(c => c.id_trajet !== tra.id_trajet);
          this.$swal.fire('Supprimé !', 'Le trajet a été supprimé.', 'success');
        } else {
          this.$swal.fire('Erreur !', 'Échec de suppression.', 'error');
        }
      } catch (error) {
        this.$swal.fire('Erreur !', 'Erreur serveur.', 'error');
      }
    }
  }
},

    },
  mounted() {
      this.affichertrajets(); 
  }
}
</script>
<style >
  .badge {
  font-size: 0.85rem;
}

.table th, .table td {
  vertical-align: middle !important;
}

.table-hover tbody tr:hover {
  background-color: #f1fdf6;
}

.btn-sm i {
  font-size: 0.9rem;
}
  
</style>