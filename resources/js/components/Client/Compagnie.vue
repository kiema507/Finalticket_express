<template>
  <Navbarcli/>

  <!-- HERO -->
  <section class="hero-companies d-flex align-items-center text-white">
    <div class="container text-center">
      <h1 class="fw-bold mb-3">Nos Compagnies Partenaires</h1>
      <p class="lead opacity-75">
        Voyagez en toute sécurité avec des compagnies fiables,
        sélectionnées pour leur confort et leur ponctualité.
      </p>
    </div>
  </section>

  <!-- COMPAGNIES -->
  <section class="py-5">
    <div class="container">


          <!-- ✨ Barre de recherche -->
    <div class="row mb-4">
      <div class="col-12 col-md-6 offset-md-3">
        <input
          type="text"
          class="form-control"
          placeholder="Rechercher une compagnie..."
          v-model="searchQuery"
        />
      </div>
    </div>



        <!-- Message “Aucune compagnie trouvée” -->
    <div v-if="filteredCompagnies.length === 0" class="text-center text-muted mb-4">
      Aucune compagnie trouvée.
    </div>




      <div class="row g-4">
        <div class="col-lg-4 col-md-6 mb-4"
             v-for="comp in paginatedCompagnies"
             :key="comp.id_comp">

          <div class="company-card h-100 text-center">
            <div class="company-logo-box mb-3">
              <img :src="`/${comp.logo_comp}`" :alt="comp.nom_comp">
            </div>

            <div class="company-body">
              <h5 class="fw-bold">{{ comp.nom_comp }}</h5>

              <div class="company-rating mb-2">
                <i class="fa fa-star"></i><i class="fa fa-star"></i>
                <i class="fa fa-star"></i><i class="fa fa-star"></i>
                <i class="fa fa-star-half-alt"></i>
                <span class="small text-muted">(4.5)</span>
              </div>

              <p class="text-muted small">
                Compagnie reconnue pour son confort,
                ses départs réguliers et sa ponctualité.
              </p>

              <ul class="company-info list-unstyled">
                <li><i class="fa fa-bus"></i> Bus climatisés</li>
                <li><i class="fa fa-clock"></i> Départs quotidiens</li>
                <li><i class="fa fa-shield"></i> Sécurité garantie</li>
              </ul>

              <template v-if="user">
                <a href="#"
                   class="btn btn-orange btn-sm w-100 mt-3 shadow"
                   data-bs-toggle="modal"
                   data-bs-target="#reservationModal"
                   @click.prevent="prepareModal(comp)">
                  Voir les trajets
                </a>
              </template>

              <template v-else>
                <a class="btn btn-orange btn-sm w-100 mt-3 shadow"
                   @click.prevent="redirectToLogin">
                  Voir les trajets
                </a>
              </template>
            </div>
          </div>

        </div>
      </div>

      <!-- PAGINATION -->
      <nav>
       <ul class="pagination pagination-green justify-content-center">
          <li class="page-item" :class="{ disabled: currentPage === 1 }">
            <button class="page-link"
                    @click="changePage(currentPage - 1)">
              Précédent
            </button>
          </li>

          <li class="page-item"
              v-for="page in totalPages"
              :key="page"
              :class="{ active: page === currentPage }">
            <button class="page-link"
                    @click="changePage(page)">
              {{ page }}
            </button>
          </li>

          <li class="page-item"
              :class="{ disabled: currentPage === totalPages }">
            <button class="page-link"
                    @click="changePage(currentPage + 1)">
              Suivant
            </button>
          </li>
        </ul>
      </nav>

    </div>
  </section>


        <Footercli/> 

  <!-- RESERVATION MODAL -->
 <div class="modal fade"
     id="reservationModal"
     tabindex="-1"
     aria-labelledby="reservationModalLabel"
     aria-hidden="true"
     data-bs-backdrop="static"
     data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="reservationModalLabel">
            Réserver un trajet pour :
            <strong>{{ selectedCompany ? selectedCompany.nom_comp : '' }}</strong>
          </h5>
          <button type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"
                  aria-label="Fermer">
          </button>
        </div>

<!-- Modal Body -->
<div class="modal-body">
  <div class="row g-3">

    <!-- CARD 1 : Trajets -->
    <div class="col-12 col-md-4">
      <div class="card h-100 shadow-sm">
        <div class="card-header fw-bold bg-success text-white">
          Trajets disponibles
        </div>
          <div class="card-body">

            <!-- Trajet -->
            <div class="mb-4">
              <label class="form-label fw-semibold">
                <i class="fas fa-route me-2 text-success"></i>
                Trajet
              </label>
              <multiselect
                v-model="selectedTrajetInModal"
                :options="companyTrajets"
                :custom-label="t => `${t.depart_trajet} → ${t.arrive_trajet} (${t.distance} km)`"
                track-by="id_trajet"
                placeholder="Sélectionner un trajet"
                @blur="v$.selectedTrajetInModal.$touch()"
              />
                <div v-if="this.v$.selectedTrajetInModal.$error">
                          <span v-if="this.v$.selectedTrajetInModal.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
                </div>
            </div>

            <!-- Localité -->
            <div class="mb-3"  v-if="selectedTrajetInModal">
              <label class="form-label fw-semibold">
                <i class="fas fa-map-marker-alt me-2 text-success"></i>
                Localité
              </label>

                <multiselect
                  v-model="selectedHorLoc"
                  :options="filteredLocalites"
                  :custom-label="l => `${l.localite.nom_loc} (${l.distance} km)`"
                  track-by="id_hor_loc"
                  placeholder="Sélectionner une localité"
                  :disabled="!selectedTrajetInModal"
                  @select="onSelectHorLoc"
                  @blur="v$.selectedHorLoc.$touch()"
                />

              <!-- Aide UX -->
                <div v-if="this.v$.selectedHorLoc.$error">
                    <span v-if="this.v$.selectedHorLoc.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
                </div>
            </div>

            <div class="mb-3"   v-if="heuresPourLocalite && heuresPourLocalite.length">
              <label class="form-label fw-semibold"> <i class="fas fa-stopwatch me-2 text-success"></i> Heure</label>
              <!-- Multiselect Heure -->
        
          <multiselect
            v-model="selectedHoraire"
            :options="heuresPourLocalite"
            :custom-label="h => h.heure"
            track-by="id_hor"
            placeholder="Sélectionner une heure"
          />

            <div v-if="this.v$.selectedHoraire.$error">
                    <span v-if="this.v$.selectedHoraire.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
                </div>
          </div>

          <!-- Multiselect Type de voyage -->
          <div class="mb-3" v-if="selectedHoraire">
            <label class="form-label fw-semibold">
              <i class="fas fa-exchange-alt me-2 text-success"></i> Type de voyage
            </label>

            <multiselect
              v-model="selectedTypeVoyage"
              :options="typesVoyage"
              label="label"
              track-by="value"
              placeholder="Aller ou Aller-Retour"
              @blur="v$.selectedTypeVoyage.$touch()"
            />
              <div v-if="this.v$.selectedTypeVoyage.$error">
                    <span v-if="this.v$.selectedTypeVoyage.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
                </div>
          </div>


          <!-- Affichage du prix -->
        
          <div class="mb-3" v-if="prixSelectionne !== null">
            <label class="form-label fw-semibold">
              <i class="fas fa-money-bill-wave me-2 text-success"></i> Prix
            </label>

            <input
              type="text"
              class="form-control"
              :value="prixSelectionne + ' FCFA'"
              @blur="v$.prixSelectionne.$touch()"
              readonly
            />
            <div v-if="this.v$.prixSelectionne.$error">
                    <span v-if="this.v$.prixSelectionne.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
              </div>
          </div>

            

          </div>

      </div>
    </div>

    <!-- CARD 2 : Localité -->
    <div class="col-12 col-md-4" v-if="prixSelectionne">
      <div class="card h-100 shadow-sm">
        <div class="card-header fw-bold bg-success text-white">
          Information date et passager
        </div>
        <div class="card-body">

           <div class="mb-4" >
            <label class="form-label fw-semibold"> <i class="fas fa-calendar me-2 text-success"></i> Date du voyage</label>
            <input type="date" v-model="selectedDate" class="form-control" @blur="v$.selectedDate.$touch()"   @change="verifierDate" />
              <!-- Message d’erreur côté client -->
           <div v-if="dateError" :class="['mt-1', 'small', dateErrorClass]">
              <i :class="dateErrorIcon"></i>
              {{ dateError }}
            </div>

             <div v-if="this.v$.selectedDate.$error">
          <span v-if="this.v$.selectedDate.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
      </div>


           </div>

          <!-- Multiselect type passager -->
          <div class="mb-3" v-if="selectedDate">
            <label class="form-label fw-semibold">
              <i class="fas fa-user me-2 text-success"></i> Le passager
            </label>

            <multiselect
              v-model="selectedTypePassager"
              :options="typePassagerOptions"
              label="label"
              track-by="value"
              placeholder="Moi ou Autre"
              @blur="v$.selectedTypePassager.$touch()"
            />

            <div v-if="this.v$.selectedTypePassager.$error">
                <span v-if="this.v$.selectedTypePassager.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
            </div>

            
          </div>

                    <!-- Infos passager (AUTRE) -->
          <div v-if="selectedTypePassager?.value === 'autre'">

            <div class="mb-3">
              <label class="form-label">Nom du passager</label>
              <input
                type="text"
                class="form-control"
                v-model="nom_pass"
                placeholder="Nom du passager"
                @blur="v$.nom_pass.$touch()"
              />
              
            <div v-if="this.v$.nom_pass.$error">
                <span v-if="this.v$.nom_pass.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
            </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Prénom</label>
              <input
                type="text"
                class="form-control"
                v-model="prenom_pass"
                placeholder="Prénom du passager"
                @blur="v$.prenom_pass.$touch()"
              />
              
            <div v-if="this.v$.prenom_pass.$error">
                <span v-if="this.v$.prenom_pass.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
            </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Téléphone</label>
              <input
                type="tel"
                class="form-control"
                v-model="tel_pass"
                placeholder="Numéro de téléphone"
                @blur="v$.tel_pass.$touch()"
              />
              
            <div v-if="this.v$.tel_pass.$error">
                <span v-if="this.v$.tel_pass.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
            </div>
            </div>

          </div>


        </div>
      </div>
    </div>

<!-- CARD 3 : Mode de paiement -->
<div class="col-12 col-md-4" v-if="selectedTypePassager">
  <div class="card h-100 shadow-sm">
    <div class="card-header fw-bold bg-success text-white">
      Mode de paiement
    </div>

    <div class="card-body">

      <!-- Sélection du mode de paiement -->
<div class="mb-3">
  <label class="form-label fw-semibold">
    <i class="fas fa-wallet me-2 text-success"></i> Moyen de paiement
  </label>

 <multiselect
  v-model="selectedModePaiement"
  :options="modesPaiement"
  track-by="value"
  label="label"
  placeholder="Choisir un moyen de paiement"
  @blur="v$.selectedModePaiement.$touch()"
>

  <!-- Option dans la liste -->
  <template #option="{ option }">
    <div class="d-flex align-items-center">
      <img
        :src="option.logo"
        alt=""
        class="me-2"
        style="width:32px;height:32px;object-fit:contain"
      />
      <span>{{ option.label }}</span>
    </div>
  </template>

  <!-- Valeur sélectionnée -->
  <template #singleLabel="{ option }">
    <div class="d-flex align-items-center">
      <img
        :src="option.logo"
        alt=""
        class="me-2"
        style="width:24px;height:24px;object-fit:contain"
      />
      <span>{{ option.label }}</span>
    </div>
  </template>

</multiselect>

            <div v-if="this.v$.selectedModePaiement.$error">
                <span v-if="this.v$.selectedModePaiement.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
            </div>

</div>

<div v-if="selectedModePaiement && prixSelectionne !== null" 
     class="mt-3 text-center p-2 rounded fw-bold text-white" 
     :style="{ backgroundColor: selectedModePaiement.color }">
  Composer le : {{ selectedModePaiement.ussd }}{{ prixSelectionne }}
</div>



      <!-- Champs affichés après sélection -->
      <div v-if="selectedModePaiement">

        <div class="mb-3">
          <label class="form-label fw-semibold">
            Numéro de transfert
          </label>
          <input
            type="tel"
            class="form-control"
            v-model="numeroTransfert"
            placeholder="Ex: 0700000000"
            @blur="v$.numeroTransfert.$touch()"
          />
            <div v-if="this.v$.numeroTransfert.$error">
                <span v-if="this.v$.numeroTransfert.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
            </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">
            Code OTP
          </label>
          <input
            type="text"
            class="form-control"
            v-model="codeOtp"
            placeholder="Code OTP"
            @blur="v$.codeOtp.$touch()"
          />
          <div v-if="this.v$.codeOtp.$error">
                <span v-if="this.v$.codeOtp.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
          </div>
          
        </div>

      </div>

    </div>
  </div>
</div>


  </div>
</div>






        <!-- Modal Footer -->
        <div class="modal-footer bg-success">
          <button type="button"
                  class="btn btn-danger"
                  data-bs-dismiss="modal">
            <i class="fas fa-times"></i> Fermer
          </button>
      <button
  type="button"
  class="btn btn-primary"
  :disabled="!selectedModePaiement || !numeroTransfert || !codeOtp || loadingReservation"
  @click="enregistrerReservation"
>
  <i class="fas fa-ticket-alt"></i> Réserver
</button>

        </div>

      </div>
    </div>
  </div>

</template>

<script>
import Navbarcli from './templatecli/Navbarcli.vue';
import Footercli from './templatecli/Footercli.vue';
import Multiselect from 'vue-multiselect';
import axios from 'axios';
import { toast } from 'vue3-toastify';
import {required}   from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';
import moment from 'moment';
import { jsPDF } from 'jspdf'
import { autoTable } from 'jspdf-autotable';

// import 'vue3-toastify/dist/index.css';

export default {
   setup () {
    return {
      v$: useVuelidate()
    }
  },
  components: { Navbarcli, Footercli, Multiselect },
  data() {
    return {
      moment:moment,
      compagnies: [],
      companyTrajets: [],
      loadingReservation: false,  // <-- déclarer ici
      horlocs: [],
      selectedCompany: null,
      selectedTrajetInModal: null,
      selectedHorLoc: null,
      selectedHoraire: null,
      heuresPourLocalite: [],
      selectedDate: null,
      passagerNom: '',
      searchQuery: '',
      currentPage: 1,
      itemsPerPage: 6,
      user: null,
      loadingTrajets: false,
      heuresEtCompagnies: [], // OK, initialisé
      typesVoyage: [
        { value: 'aller', label: 'Aller' },
        { value: 'aller_retour', label: 'Aller - Retour' }
      ],
      selectedTypeVoyage: null,
      selectedHorLocComplet: null, 
      typePassagerOptions: [
        { value: 'moi', label: 'Moi' },
        { value: 'autre', label: 'Autre' }
      ],
      selectedTypePassager: null,

      // Infos passager (si "Autre")
      nom_pass: '',
      prenom_pass: '',
      tel_pass: '',
      modesPaiement: [
      { value: 'orange', label: 'Orange Money', logo:'bootstrap/img/orange.png', color:'#FF7900',ussd:'*144*4*6*montant#' },
      { value: 'moov', label: 'Moov Money' , logo:'bootstrap/img/moov.png', color: '#0072BC',ussd:'*555*4*1*montant#' },
      { value: 'sank', label: 'Sank Money', logo:'bootstrap/img/sank.png', color:'#6f2da8',ussd:'*100*1*9*montant#'  },
      { value: 'coris', label: 'Coris Money' , logo:'bootstrap/img/coris.png', color: '#0B9444',ussd:'*2020*8*3*montant#' }
    ],
    selectedModePaiement: null,

    // Infos paiement
    numeroTransfert: '',
    codeOtp: '',
    dateError: "",  // 🟡 message d’erreur lié à la date
    dateErrorType: "", // "success" | "warning" | "error"

    };
  },
  computed: {
    filteredCompagnies() {
      const q = this.searchQuery.toLowerCase().trim();
      if (!q) return this.compagnies;
      return this.compagnies.filter(comp => comp.nom_comp.toLowerCase().includes(q));
    },
    paginatedCompagnies() {
      const start = (this.currentPage - 1) * this.itemsPerPage;
      const end = start + this.itemsPerPage;
      return this.filteredCompagnies.slice(start, end);
    },
    totalPages() {
      return Math.ceil(this.filteredCompagnies.length / this.itemsPerPage);
    },
    filteredLocalites() {
      return this.horlocs || [];
    },
   prixSelectionne() {
      if (!this.selectedHorLocComplet || !this.selectedTypeVoyage) return null;

      return this.selectedTypeVoyage.value === 'aller'
        ? this.selectedHorLocComplet.prix_aller
        : this.selectedHorLocComplet.prix_aller_retour;
    },
  dateErrorClass() {
    return {
      "text-success": this.dateErrorType === "success",
      "text-warning": this.dateErrorType === "warning",
      "text-danger": this.dateErrorType === "error",
    };
  },

  dateErrorIcon() {
    if (this.dateErrorType === "success") return "fas fa-check-circle me-1";
    if (this.dateErrorType === "warning") return "fas fa-exclamation-triangle me-1";
    if (this.dateErrorType === "error") return "fas fa-times-circle me-1";
    return "";
  }


  },
  watch: {
    selectedTrajetInModal(newTrajet) {
      if (!newTrajet) {
        this.horlocs = [];
        this.selectedHorLoc = null;
        this.heuresPourLocalite = [];
        this.selectedHoraire = null;
        return;
      }
      axios.get(`/horloc/by-trajet/${newTrajet.id_trajet}`)
        .then(res => { this.horlocs = res.data || []; })
        .catch(() => { this.horlocs = []; });

      this.selectedHorLoc = null;
      this.heuresPourLocalite = [];
      this.selectedHoraire = null;
    },
    selectedHoraire(newVal) {
  if (!newVal) {
    this.selectedHorLocComplet = null;
    this.selectedTypeVoyage = null;
    this.dateError = "";
    this.dateErrorType = "";
    return;
  }

  this.selectedHorLocComplet = newVal;
},
  selectedDate(newVal) {
    if (!newVal) {
      this.selectedTypePassager = null;
      this.nom_pass = '';
      this.prenom_pass = '';
      this.tel_pass = '';
    }
  },
  selectedTypePassager(newVal) {
    if (!newVal || newVal.value !== 'autre') {
      this.nom_pass = '';
      this.prenom_pass = '';
      this.tel_pass = '';
    }
  },
   selectedModePaiement(newVal) {
    if (!newVal) {
      this.numeroTransfert = '';
      this.codeOtp = '';
    }
  }

  },
    validations(){
    return{

        selectedTrajetInModal:{required},
        selectedHorLoc:{required},
        selectedHoraire:{required},
        selectedTypeVoyage:{required},
        prixSelectionne:{required},
        selectedDate:{required},
        selectedTypePassager:{required},
        nom_pass:{required},
        prenom_pass:{required},
        tel_pass:{required},
        selectedModePaiement:{required},
        numeroTransfert:{required},
        codeOtp:{required}

    }
  },
  methods: {
    changePage(page) {
      if (page < 1 || page > this.totalPages) return;
      this.currentPage = page;
    },
    prepareModal(comp) {
      this.selectedCompany = comp;
      this.companyTrajets = [];
      this.loadingTrajets = true;
      axios.get(`compagnies/${comp.id_comp}/trajets`)
        .then(res => { this.companyTrajets = res.data; })
        .catch(err => { console.error(err); this.companyTrajets = []; })
        .finally(() => { this.loadingTrajets = false; });
    },
    redirectToLogin() { window.location.href = "/auths/login"; },



async onSelectHorLoc(horLoc) {
  if (!horLoc || !this.selectedCompany || !this.selectedTrajetInModal) {
    console.warn('Paramètres manquants', horLoc);
    return;
  }

  this.selectedHoraire = null;
  this.heuresPourLocalite = [];

  // ✅ récupération sûre de id_loc
  const idLoc = horLoc.id_loc || horLoc.localite?.id_loc;

  if (!idLoc) {
    console.error("id_loc introuvable dans horLoc :", horLoc);
    return;
  }

  try {
    const res = await axios.get('/heures-par-localite', {
      params: {
        id_loc: idLoc,                                // ✅ GARANTI
        id_comp: this.selectedCompany.id_comp,
        id_trajet: this.selectedTrajetInModal.id_trajet
      }
    });

    console.log('Heures reçues:', res.data);
    this.heuresPourLocalite = res.data || [];

  } catch (e) {
    console.error('Erreur chargement heures:', e.response?.data || e);
    this.heuresPourLocalite = [];
  }
}


,

async verifierDate() {
  if (!this.selectedHoraire) {
    this.dateError = "Veuillez d’abord sélectionner une heure";
    this.dateErrorType = "warning";
    return;
  }

  if (!this.selectedDate) {
    this.dateError = "Veuillez sélectionner une date";
    this.dateErrorType = "warning";
    return;
  }

  try {
    const response = await axios.post("/check-disponibilite", {
      id_hor: this.selectedHoraire.id_hor,
      date_reserv: this.selectedDate,
      heure: this.selectedHoraire.heure,
    });

    this.dateError = "Place disponible ✔";
    this.dateErrorType = "success";

  } catch (error) {
    this.dateError =
      error.response?.data?.message ||
      "Erreur lors de la vérification";
    this.dateErrorType = "error";
  }
},

 formatHeure(heure) {
    if (!heure) return "";
    return heure.substring(0, 5);
 },

async enregistrerReservation() {
  if (this.loadingReservation) return;

  // 1️⃣ Vérification des champs obligatoires
  if (!this.selectedCompany || !this.selectedTrajetInModal || !this.selectedHorLoc || !this.selectedHoraire) {
    toast.warning("Veuillez compléter tous les champs nécessaires.");
    return;
  }

  this.loadingReservation = true;

  try {
    // 2️⃣ Vérification de disponibilité
    await axios.post("/check-disponibilite", {
      id_hor: this.selectedHoraire.id_hor,
      date_reserv: this.selectedDate,
      heure: this.selectedHoraire.heure,
    });

    // 3️⃣ Préparer le payload
   const payload = {
  id_comp: this.selectedCompany.id_comp,
  id_trajet: this.selectedTrajetInModal.id_trajet,
  id_hor_loc: this.selectedHorLoc.id_hor_loc,
  id_hor: this.selectedHoraire.id_hor,
  id_loc: this.selectedHorLoc.id_loc || this.selectedHorLoc.localite?.id_loc, // ✅ AJOUT
  heure: this.selectedHoraire.heure,
  date_reserv: this.selectedDate,
  passager_nom: this.selectedTypePassager?.value === "autre" ? this.nom_pass : "Moi",
  passager_prenom: this.selectedTypePassager?.value === "autre" ? this.prenom_pass : "",
  passager_tel: this.selectedTypePassager?.value === "autre" ? this.tel_pass : "",
  passenger_type: this.selectedTypePassager?.value === "autre" ? "autre" : "moi",
  type_voyage: this.selectedTypeVoyage?.value || "aller",
  mode_paiement: this.selectedModePaiement?.value,
  numero_transfert: this.numeroTransfert,
  code_otp: this.codeOtp,
  prix: this.prixSelectionne || 0,
  billet: this.selectedTypeVoyage?.value || "aller",
};


    // 4️⃣ Appel API pour enregistrer la réservation
    const res = await axios.post("/reservationclientss", payload);

    // 🔹 Debug de la réponse backend
    // console.log("Réponse backend:", res.data);

    if (!res.data || !res.data.id_reserv) {
      toast.error("Impossible de récupérer l'identifiant de réservation pour l'impression.");
      return;
    }

    const id_reserv = res.data.id_reserv;
    toast.success(res.data.message || "Réservation enregistrée avec succès !");

    // 🔹 Appel direct à l'impression
    await this.imprimer(id_reserv);

  } catch (err) {
    console.error("Erreur réservation:", err);
    toast.error(err.response?.data?.message || "Erreur lors de la réservation.");
  } finally {
    this.loadingReservation = false;
  }
},

async imprimer(id_reserv) {
  const loadImageToBase64 = url =>
    new Promise((resolve, reject) => {
      const img = new Image();
      img.crossOrigin = "Anonymous";
      img.onload = () => {
        const canvas = document.createElement("canvas");
        canvas.width = img.width;
        canvas.height = img.height;
        canvas.getContext("2d").drawImage(img, 0, 0);
        resolve(canvas.toDataURL("image/png"));
      };
      img.onerror = () => reject(new Error("Impossible de charger l'image: " + url));
      img.src = url;
    });

  try {
    // 🔹 Récupération infos réservation
    const response = await this.callapi('get', '/listerreservationcomps/'+id_reserv);
    if (!response || response.status !== 200 || !response.data) {
      alert("Erreur lors de la récupération de la réservation.");
      return;
    }

    const res = response.data;
    console.log("Réservation pour PDF:", res);

    const dateReserv = res.date_reserv ? this.moment(res.date_reserv).format("DD/MM/YYYY") : "";
    const datePaiement = res.paiement?.date_paie ? this.moment(res.paiement.date_paie).format("DD/MM/YYYY") : "";
    const heure = res.horaire?.heure ? this.formatHeure(res.horaire.heure) : "";

    // 🔹 Initialisation PDF
    const doc = new jsPDF({ orientation: "portrait", unit: "mm", format: [80, 180] });
    const pageWidth = doc.internal.pageSize.getWidth();
    let z = 5;

    // — Logo
    try {
      const logoBase64 = await loadImageToBase64('/bootstrap/img/logo.jpg');
      const imgWidth = 25;
      const imgHeight = 25;
      const xCenter = (pageWidth - imgWidth) / 2;
      doc.addImage(logoBase64, "JPEG", xCenter, z, imgWidth, imgHeight);
      z += imgHeight + 6;
    } catch (e) {
      console.warn("Logo non chargé:", e);
    }

    // — Titre
    doc.setFontSize(12);
    doc.setTextColor(0, 0, 0);
    doc.text("TICKET DE RÉSERVATION", pageWidth / 2, z, { align: "center" });
    z += 8;
    doc.setFontSize(8); // taille légèrement plus petite
    doc.text("!!!--Veuillez vous rendre 1 h à la gare avant le départ--!!!", pageWidth/2, z, { align: "center" });
    z += 8; // remonte pour le contenu suivant

    // — Informations passager
    // — Passager
    doc.setFontSize(10);
    doc.rect(4, z, pageWidth - 8, 20, 'D');
    doc.text("PASSAGER", 6, z + 5);
    doc.setFontSize(9);
    doc.text(`Nom: ${res.passager?.nom_pass || ""}`, 6, z + 10);
    doc.text(`Prénom: ${res.passager?.prenom_pass || ""}`, 6, z + 14);
    doc.text(`Tel: ${res.passager?.telephone_pass || ""}`, 6, z + 18);
    doc.text(`N°: ${res.facture?.num_fact || ""}`, pageWidth - 6, z + 18, { align: "right" });
    z += 24;

    // — Informations réservation
     doc.setFontSize(10);
    doc.rect(4, z, pageWidth - 8, 26, 'D');
    doc.text("RÉSERVATION ET COMPAGNIE", 6, z + 5);
    doc.setFontSize(9);
    doc.text(`Date: ${dateReserv}`, 6, z + 10);
    doc.text(`Heure: ${res.horaire.heure}`, 45, z + 10);
    doc.text(`Trajet: ${res.horaire?.trajet?.depart_trajet || ""} - ${res.horaire?.trajet?.arrive_trajet || ""}`, 6, z + 14);
    doc.text(`Localité: ${res.local?.nom_loc || ""}`, 45, z + 14);
    doc.text(`Compagnie: ${res.horaire?.bus?.compagnie?.nom_comp || ""}`, 6, z + 18);
    doc.text(`Bus: ${res.horaire?.bus?.numero_bus || ""}`, 45, z + 18);
    doc.text(`Billet: ${res.billet || ""}`, 6, z + 22);
    doc.text(`Statut: ${res.statut || ""}`, 45, z + 22);
    z += 30;

    // — Informations paiement
    doc.setFontSize(10);
    doc.rect(4, z, pageWidth - 8, 18, 'D');
    doc.text("PAIEMENT", 6, z + 5);
    doc.setFontSize(9);
    doc.text(`Montant: ${res.paiement?.montant_paie || ""} XOF`, 6, z + 10);
    doc.text(`Date: ${datePaiement}`, 45, z + 10);
    doc.text(`Mode: ${res.paiement?.mode_paie || ""}`, 6, z + 14);
    z += 22;

    // — QR Code (si disponible)
       let qrBase64 = null;
    if (res.qr_code_base64) {
      qrBase64 = res.qr_code_base64;
    } else if (res.qr_code) {
      const qrUrl = res.qr_code.startsWith('ionic_')
        ? `http://localhost/projet/ionic/traitcli/images/${res.qr_code}`
        : `/bootstrap/img/png/${res.qr_code}`;
      try {
        qrBase64 = await loadImageToBase64(qrUrl);
      } catch {
        console.warn("QR code distant non chargé :", qrUrl);
      }
    }

      if (qrBase64) {
      const qrWidth = 45;
      const xQr = (pageWidth - qrWidth) / 2;
      doc.addImage(qrBase64, "PNG", xQr, z, qrWidth, qrWidth);
      z += qrWidth + 2;
    } else {
      doc.setFontSize(9);
      doc.text("QR Code non disponible", pageWidth/2, z, { align: "center" });
      z += 10;
    }

    // — Message final
   // — Message final
    doc.setFontSize(9);
    doc.text("!!!- - -Merci de votre confiance- - -!!!!", pageWidth/2, z, { align: "center" });

    // — Sauvegarde PDF
    doc.save(`Reservation_${id_reserv}.pdf`);

  } catch (error) {
    console.error("Erreur lors de l'impression:", error);
    alert("Erreur lors de l'impression.");
  }
}


,

async validateDateAvailability() {
    this.dateError = "";
    this.dateErrorType = "";

    if (!this.selectedDate) {
      this.dateError = "⚠️ Veuillez choisir une date.";
      this.dateErrorType = "warning";
      return;
    }

    const today = new Date();
    const chosen = new Date(this.selectedDate);

    // ❌ Date déjà passée
    if (chosen < new Date(today.setHours(0, 0, 0, 0))) {
      this.dateError = "⛔ La date sélectionnée est déjà passée.";
      this.dateErrorType = "error";
      return;
    }

    // Vérifier disponibilité via API
    try {
      const res = await axios.post("/check-disponibilite", {
        id_hor: this.selectedHoraire?.id_hor,
        date_reserv: this.selectedDate,
        heure: this.selectedHoraire?.heure,
      });

      // 🟢 Si OK → places disponibles
      if (res.data.places_restantes !== undefined) {
        this.dateError = `🟢 Places restantes : ${res.data.places_restantes}`;
      } else {
        this.dateError = "🟢 Date et heure valides, places disponibles.";
      }
      this.dateErrorType = "success";

    } catch (err) {
      const msg = err.response?.data?.message || "";

      // ⚠️ Heure dépassée ?
      if (msg.toLowerCase().includes("heure")) {
        this.dateError = "⚠️ " + msg;
        this.dateErrorType = "warning";
      }
      // ❌ Limite atteinte ?
      else if (msg.toLowerCase().includes("places")) {
        this.dateError = "❌ " + msg;
        this.dateErrorType = "error";
      }
      // ❌ Autre erreur
      else {
        this.dateError = "❌ " + msg;
        this.dateErrorType = "error";
      }
    }
  },







  },
  mounted() {
    axios.get('/listercompagniesclients').then(res => { this.compagnies = res.data; }).catch(() => {});
    axios.get("/user").then(res => { this.user = res.data || null; }).catch(() => { this.user = null; });
  }
};
</script>

<style>
 /* Couleur verte pour les liens de pagination */
.pagination .page-link {
  color: #28a745;            /* vert Bootstrap */
  border-color: #28a745;
}

/* Hover */
.pagination .page-link:hover {
  background-color: #28a745;
  color: #fff;
}

/* Page active */
.pagination .page-item.active .page-link {
  background-color: #28a745;
  border-color: #28a745;
  color: #fff;
}

/* Désactivé */
.pagination .page-item.disabled .page-link {
  color: #9ccc9c;
  border-color: #9ccc9c;
}

.company-logo-box {
  width: 100%;
  height: 150px;
  overflow: hidden;
  background: none !important;   /* enlève le gris */
}

.company-logo-box img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;                /* supprime les espaces inline */
}


.trajet-col {
  border-right: 2px solid #dee2e6; /* ligne verticale gris clair */
  padding-right: 1rem;             /* espace entre le contenu et la bordure */
}

.ussd-glow {
  animation: glow 1.5s infinite alternate;
}
@keyframes glow {
  0% { box-shadow: 0 0 5px rgba(255,255,255,0.2);}
  100% { box-shadow: 0 0 15px rgba(255,255,255,0.6);}
}




</style>
<style  src="vue-multiselect/dist/vue-multiselect.css"></style>
