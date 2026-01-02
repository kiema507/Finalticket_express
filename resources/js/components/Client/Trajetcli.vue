<template>
  <Navbarcli/>

  <section class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-4">Nos Trajets Populaires</h2>

<div class="row g-4 justify-content-center">
  <!-- CARD TRAJET -->
  <div class="col-lg-4 col-md-6"
       v-for="(tra, indexTra) in paginatedTrajets"
       :key="`trajet-${tra.trajet.id_trajet}-${indexTra}`">
    <div class="card h-100">
      <div class="badge">⭐ Populaire</div>

      <!-- Section Route -->
      <div class="route-container d-flex justify-content-between align-items-center p-3">
        <div class="location text-center">
          <span class="label d-block">Départ</span>
          <span class="city fw-bold">{{ tra.trajet.depart_trajet }}</span>
        </div>

        <div class="arrow fs-3">→</div>

        <div class="location text-center">
          <span class="label d-block">Arrivée</span>
          <span class="city fw-bold">{{ tra.trajet.arrive_trajet }}</span>
        </div>

        <div class="arrow fs-3">→</div>

        <div class="location text-center">
          <span class="label d-block">Distance</span>
          <span class="city fw-bold">{{ tra.trajet.distance }} Km</span>
        </div>
      </div>

      <!-- Localités -->
      <div class="details p-3">
        <strong>🕒 Destination :</strong>
        <span v-for="(loc, indexLoc) in tra.localites" 
              :key="`loc-${loc.id_hor_loc}-${indexLoc}`" 
              class="tag-loc">
          {{ loc.nom_loc }}
        </span>
      </div>

      <!-- Footer avec prix et bouton -->
      <div class="footer p-3" v-if="!loadingUser">
        <template v-if="user">
          <a href="#"
             class="btn btn-orange w-100 mt-3 shadow"
             data-bs-toggle="modal"
             data-bs-target="#reservationtrajetmodal"
             @click.prevent="prepareModal(tra)">
            Réserver
          </a>
        </template>

        <template v-else>
          <a class="btn btn-reserve w-100 mt-3"
             @click.prevent="redirectToLogin">
            Réserver
          </a>
        </template>
      </div>

    </div>
  </div>
</div>


      <!-- Pagination -->
      <nav class="mt-4">
        <ul class="pagination justify-content-center">
          <li class="page-item" :class="{ disabled: currentPage === 1 }">
            <button class="page-link" @click.prevent="changePage(currentPage - 1)">←</button>
          </li>
          <li class="page-item"
              v-for="page in visiblePages"
              :key="page"
              :class="{ active: page === currentPage }">
            <button class="page-link" @click.prevent="changePage(page)">{{ page }}</button>
          </li>
          <li class="page-item" :class="{ disabled: currentPage === totalPagesTrajets }">
            <button class="page-link" @click.prevent="changePage(currentPage + 1)">→</button>
          </li>
        </ul>
      </nav>

    </div>
  </section>

  <Footercli/>


<!-- Modal -->
<div class="modal fade" id="reservationtrajetmodal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">

      <div class="modal-header bg-success">
        <h5 class="modal-title text-white">
          Réserver — {{ formattedTrajet }}
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">
          <div class="col-12 col-md-4">
            <div class="card h-100 shadow-sm">
              <div class="card-header fw-bold bg-success text-white">
                Trajets disponibles
              </div>

              <div class="card-body">
                <!-- Trajet -->
                <div class="mb-3">
                  <label class="form-label fw-semibold">Trajet</label>
                 <input
  type="text"
  class="form-control"
  :value="formattedTrajet"
  readonly
/>

                </div>

                <!-- Localités -->
                <div class="mb-3">
                  <label class="form-label fw-semibold">
                    <i class="fas fa-route me-2 text-success"></i> Localités
                  </label>
                  <multiselect
                    v-model="selectedLocalites"
                    :options="selectedTrajet?.localites || []"
                    track-by="id_hor_loc"
                    :custom-label="loc => loc.nom_loc"
                    placeholder="Choisir les localités"
                    @select="onLocalitesChange"
                    :multiple="false"
                    @blur="v$.selectedLocalites.$touch()"
                  />
                  <div v-if="this.v$.selectedLocalites.$error">
                      <span v-if="this.v$.selectedLocalites.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
                  </div>
                </div>

                <!-- Compagnies -->
                <div class="mb-3" v-if="selectedLocalites">
                  <label class="form-label fw-semibold">
                    <i class="fas fa-bus me-2 text-success"></i> Compagnies
                  </label>
                  <multiselect
                    v-model="selectedCompagnies"
                    :options="compagnies"
                    track-by="id_comp"
                    :custom-label="comp => comp.nom_comp"
                    placeholder="Choisir les compagnies"
                    :multiple="false"
                    @select="onCompagnieChange"
                    @blur="v$.selectedCompagnies.$touch()"
                  />
                   <div v-if="this.v$.selectedCompagnies.$error">
                      <span v-if="this.v$.selectedCompagnies.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
                  </div>
                </div>

                <!-- Horaires -->
                <div class="mb-3" v-if="horaires.length > 0">
                  <label class="form-label fw-semibold">
                    <i class="fas fa-clock me-2 text-success"></i> Horaires
                  </label>
                  <multiselect
                    v-model="selectedHoraire"
                    :options="horaires"
                    track-by="id_hor"
                    :custom-label="h => h.heure"
                    placeholder="Choisir l'heure"
                    :multiple="false"
                     @select="onHoraireSelect"
                    @blur="v$.selectedHoraire.$touch()"
                  />
                    <div v-if="this.v$.selectedHoraire.$error">
                      <span v-if="this.v$.selectedHoraire.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
                  </div>
                </div>

                <!-- Type de billet -->
                <div class="mb-3" v-if="selectedHoraire">
                  <label class="form-label fw-semibold">
                    <i class="fas fa-ticket-alt me-2 text-success"></i> Type de billet
                  </label>
                  <multiselect
                    v-model="selectedVoyageType"
                    :options="voyageTypes"
                    track-by="id"
                    :custom-label="type => type.label"
                    placeholder="Choisir type de billet"
                    :multiple="false"
                     @select="onTypeBilletSelect"
                     @blur="v$.selectedVoyageType.$touch()"
                  />
                  <div v-if="this.v$.selectedVoyageType.$error">
                      <span v-if="this.v$.selectedVoyageType.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
                  </div>
                </div>

                <!-- Prix -->
               <div class="mb-3" v-if="selectedVoyageType">
  <label class="form-label fw-semibold">
    <i class="fas fa-money-bill me-2 text-success"></i> Prix
  </label>
  <input
    v-model="selectedPrixOption"
    type="text"
    class="form-control"
    readonly
  />
</div>

              </div>
            </div>
          </div>

          <!-- Information passager -->
          <div class="col-12 col-md-4" v-if="selectedVoyageType">
            <div class="card h-100 shadow-sm">

              <div class="card-header fw-bold bg-success text-white">
                Information passager
              </div>

              <div class="card-body">

                <!-- Date -->
                <div class="mb-3">
                  <label class="form-label fw-semibold"> <i class="fas fa-calendar text-success"></i> Date</label>
                  <input @blur="v$.date.$touch()" type="date" v-model="date" class="form-control" @change="verifierDatetrajet"  />
                   <div v-if="dateError" :class="['mt-1', 'small', dateErrorClass]">
                      <i :class="dateErrorIcon"></i>
                      {{ dateError }}
                    </div>
                     <div v-if="this.v$.date.$error">
          <span v-if="this.v$.date.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
      </div>
                </div>

                <!-- Type de passager -->
                <div class="mb-3" v-if="date">
                  <label class="form-label fw-semibold"> <i class="fas fa-usera text-success"></i> Type de passager</label>
                  <multiselect
                    v-model="choix"
                    :options="[
                      { label: 'Moi-même', value: 'moi' },
                      { label: 'Autre personne', value: 'autre' }
                    ]"
                    label="label"
                    track-by="value"
                    placeholder="Sélectionner le type de passager"
                    :multiple="false"

                  />
                </div>

                <!-- Infos autre passager -->
                <div v-if="choix && choix.value === 'autre'">
                  <div class="row g-3">

                    <div class="col-12">
                      <label class="form-label fw-semibold">Nom du passager</label>
                      <input
                        class="form-control"
                        v-model="nom"
                        placeholder="Nom"
                      />
                    </div>

                    <div class="col-12">
                      <label class="form-label fw-semibold"> <i class="fas fa-user text-success"></i> Prénom du passager</label>
                      <input
                        class="form-control"
                        v-model="prenom"
                        placeholder="Prénom"
                      />
                    </div>


                    <div class="col-12">
                      <label class="form-label fw-semibold"> <i class="fas fa-phone text-success"></i> Telephone du passager</label>
                      <input
                        class="form-control"
                        v-model="tel"
                        placeholder="Prénom"
                      />
                    </div>

                    

                   


                  </div>
                </div>

              </div>
            </div>
          </div>

<div class="col-12 col-md-4" v-if="choix">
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

      </div>

      <!-- Exemple de USSD après choix du paiement -->
      <div
        v-if="selectedModePaiement && prixSelectionne !== null"
        class="mt-3 text-center p-2 rounded fw-bold text-white"
        :style="{ backgroundColor: selectedModePaiement.color }"
      >
        Composer le : {{ selectedModePaiement.ussd.replace('montant', prixSelectionne) }}
      </div>

      <!-- Champs Numéro & OTP -->
      <div v-if="selectedModePaiement">

        <div class="mb-3">
          <label class="form-label fw-semibold">Numéro de transfert</label>
          <input
            type="tel"
            class="form-control"
            v-model="numeroTransfert"
            placeholder="Ex: 0700000000"
          />
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Code OTP</label>
          <input
            type="text"
            class="form-control"
            v-model="codeOtp"
            placeholder="Code OTP"
          />
        </div>

      </div>

    </div>

  </div>
</div>



          

  
        </div>
      </div>


      <div class="modal-footer bg-success">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> <i class="fas fa-close"></i> Annuler</button>
        <button type="button" class="btn btn-primary btn-" @click="enregistrerReservation">
         <i class="fas fa-ticket"></i> Valider
        </button>
      </div>

    </div>
  </div>
</div>

</template>

<script>
import Navbarcli from './templatecli/Navbarcli.vue';
import Footercli from './templatecli/Footercli.vue';
import axios from 'axios';
import Multiselect from 'vue-multiselect';
import {required}   from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';
import { toast } from 'vue3-toastify';
import { jsPDF } from 'jspdf'
import { autoTable } from 'jspdf-autotable';
import moment from 'moment';

export default {
setup() {
  return {
    v$: useVuelidate()
  }
},
  components: { Navbarcli, Footercli, Multiselect },

  data() {
    return {
      moment:moment,
      trajets: [],
      currentPage: 1,
      itemsPerPage: 6,
      user: null,
      loadingUser: true,
      selectedTrajet: null,
      selectedLocalites: null,
      selectedCompagnies: null,
      selectedHoraire: null,
      selectedVoyageType: null,
      selectedPrixOption: null,
      compagnies: [],
      horaires: [],
      horloc: null,
      prixOptions: [],
      voyageTypes: [
        { id: 'aller', label: 'Aller' },
        { id: 'aller_retour', label: 'Aller‑Retour' }
      ],
       choix: null,
      nom: "",
      prenom: "",
      tel:"",
      date:'',
      modesPaiement: [
      { value: 'orange', label: 'Orange Money', logo:'bootstrap/img/orange.png', color:'#FF7900',ussd:'*144*4*6*montant#' },
      { value: 'moov', label: 'Moov Money' , logo:'bootstrap/img/moov.png', color: '#0072BC',ussd:'*555*4*1*montant#' },
      { value: 'sank', label: 'Sank Money', logo:'bootstrap/img/sank.png', color:'#6f2da8',ussd:'*100*1*9*montant#'  },
      { value: 'coris', label: 'Coris Money' , logo:'bootstrap/img/coris.png', color: '#0B9444',ussd:'*2020*8*3*montant#' }
    ],
    selectedModePaiement: null,
    numeroTransfert: '',
    codeOtp: '',
    loadingPrix: false,
    prixSelectionne: null,
    dateError: "",  // 🟡 message d’erreur lié à la date
    dateErrorType: "", // "success" | "warning" | "error"


    }
  },

  computed: {
    paginatedTrajets() {
      const start = (this.currentPage - 1) * this.itemsPerPage;
      return this.trajets.slice(start, start + this.itemsPerPage);
    },

    totalPagesTrajets() {
      return Math.ceil(this.trajets.length / this.itemsPerPage);
    },

    visiblePages() {
      const total = this.totalPagesTrajets;
      const maxVisible = 5;
      let start = Math.max(this.currentPage - Math.floor(maxVisible / 2), 1);
      let end = start + maxVisible - 1;
      if (end > total) {
        end = total;
        start = Math.max(end - maxVisible + 1, 1);
      }
      return Array.from({ length: end - start + 1 }, (_, i) => start + i);
    },

    formattedTrajet() {
      if (!this.selectedTrajet) return "";
      return `${this.selectedTrajet.trajet.depart_trajet} → ${this.selectedTrajet.trajet.arrive_trajet}`;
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

  validations(){
    return{
      selectedLocalites:{required},
      selectedCompagnies:{required},
      selectedHoraire:{required},
      selectedVoyageType:{required},
      date:{required}
    }
  },


  methods: {
   async affichertrajetsclients() {
  try {
    // Assurez-vous que 'callapi' est bien défini ou utilisez axios directement
    const response = await axios.get('/listertrajetsclients'); 
    
    // On vérifie si response existe AVANT d'accéder à status
    if (response && response.status === 200) {
      this.trajets = response.data;
    }
  } catch (error) {
    console.error("Erreur lors de la récupération des trajets:", error);
    // Optionnel : afficher un message à l'utilisateur
  }
},



    changePage(page) {
      if (page >= 1 && page <= this.totalPagesTrajets) this.currentPage = page;
    },

    redirectToLogin() {
      window.location.href = "/auths/login";
    },

    prepareModal(trajet) {
      this.selectedTrajet = trajet;
    this.selectedLocalites = null;      // selection unique
    this.selectedCompagnies = null;
    this.compagnies = [];
    },

 onLocalitesChange() {
      if (!this.selectedLocalites) {
        this.compagnies = [];
        this.selectedCompagnies = null;
        return;
      }

      const depart = this.selectedLocalites.nom_loc;

      // Appel API Laravel pour récupérer les compagnies selon le départ
      fetch(`/compagnietrajets?depart=${encodeURIComponent(depart)}`)
  .then(res => res.text()) // ⚠ lire en texte d’abord
  .then(text => {
    console.log('Réponse brute:', text); 
    try {
      const data = JSON.parse(text); // essaie de parser manuellement
      this.compagnies = data.data || data;
    } catch(e) {
      console.error("Erreur JSON:", e);
    }
  })
        .catch(err => {
          console.error('Erreur fetch compagnies:', err);
          this.compagnies = [];
          this.selectedCompagnies = null;
        });
    },

    resetSelections() {
      this.selectedLocalites = null;
      this.selectedCompagnies = null;
      this.compagnies = [];
    },

  

    async fetchUser() {
      try {
        const res = await axios.get("/user");
        this.user = res.data || null;
      } catch {
        this.user = null;
      } finally {
        this.loadingUser = false;
      }
    },
     formatHeure(heure) {
      if (!heure) return '';
      const parts = heure.split(':');
      return `${parts[0]}h${parts[1]}`;
    },
    // Quand une compagnie est sélectionnée
  onCompagnieChange(compagnie) {
    if (!compagnie || !this.selectedTrajet) {
      this.horaires = [];
      this.selectedHoraire = null;
      return;
    }

    // Appel API pour récupérer les horaires disponibles pour ce trajet + compagnie
    fetch(`/horairetrajets?trajet=${this.selectedTrajet.trajet.id_trajet}&compagnie=${compagnie.id_comp}`)
      .then(res => res.json())
      .then(data => {
        this.horaires = data;
        this.selectedHoraire = null; // reset selection
      });
  },

async onHoraireSelect(horaire) {
  if (!horaire || !this.selectedLocalites) return

  this.selectedVoyageType = null
  this.selectedPrixOption = null
  this.prixSelectionne = null
  this.horloc = null

  try {
    const res = await axios.get('/horlocclients', {
      params: {
        id_hor: horaire.id_hor,
        id_loc: this.selectedLocalites.id_hor_loc
      }
    })

    this.horloc = res.data
    console.log('HORLOC OK:', this.horloc)
  } catch (e) {
    console.error('Erreur horloc', e)
  }
}

,

onTypeBilletSelect(type) {
  if (!this.horloc) return;

  this.selectedVoyageType = type;

  this.prixSelectionne = type.id === 'aller'
    ? this.horloc.prix_aller
    : this.horloc.prix_aller_retour;

  this.selectedPrixOption = this.prixSelectionne + ' FCFA';
}, 

async enregistrerReservation() {
  // Lancer la validation async
  const isValid = await this.v$.$validate();

  if (!isValid) {
    toast.error("Veuillez remplir tous les champs obligatoires");
    return;
  }

  try {
    const response = await axios.post("/check-disponibilitetrajet", {
      id_hor: this.selectedHoraire.id_hor,
      date_reserv: this.date,
      heure: this.selectedHoraire.heure,
    });

    const payload = {
      id_trajet: this.selectedTrajet.trajet.id_trajet,
      id_loc: this.selectedLocalites.id_hor_loc,
      id_comp: this.selectedCompagnies.id_comp,
      id_hor: this.selectedHoraire.id_hor,
      type_billet: this.selectedVoyageType.id,
      prix: this.prixSelectionne,
      date_voyage: this.date,
      type_passager: this.choix.value,
      nom: this.choix.value === 'autre' ? this.nom : null,
      prenom: this.choix.value === 'autre' ? this.prenom : null,
      tel: this.choix.value === 'autre' ? this.tel : null,
      heure: this.selectedHoraire.heure,
      mode_paiement: this.selectedModePaiement.value,
      numero_transfert: this.numeroTransfert ?? null,
      code_otp: this.codeOtp ?? null,
    };

    const res = await axios.post('/reservationtrajetscliensts', payload);

    if (!res.data?.id_reserv) {
      toast.error("Impossible de récupérer l'identifiant de réservation pour l'impression.");
      return;
    }

    const id_reserv = res.data.id_reserv;
    toast.success(res.data.message || "Réservation enregistrée avec succès !");

    // 🔹 Fermer le modal de manière sûre
    const modalEl = document.getElementById('reservationtrajetmodal');
    if (modalEl) {
      const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      modalEl.addEventListener('hidden.bs.modal', async () => {
        await this.imprimer(id_reserv);
      }, { once: true });
      modal.hide();
    } else {
      await this.imprimer(id_reserv);
    }

  } catch (error) {
  console.error(error.response?.data || error);
  toast.error(error.response?.data?.message || "Erreur lors de la réservation! ❌");

  // 🔹 Fermer le modal même en cas d'erreur
  const modalEl = document.getElementById('reservationtrajetmodal');
  if (modalEl) {
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.hide();
  }
}

}
,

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
    const response = await this.callapi('get', '/listerreservatrajet/'+id_reserv);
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
    doc.text(`Heure: ${res.horaire.heure}`, 45, z + 10);;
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
},
async verifierDatetrajet() {
  // Reset message
  this.dateError = "";
  this.dateErrorType = "";

  if (!this.selectedHoraire) {
    this.dateError = "Veuillez d’abord sélectionner une heure";
    this.dateErrorType = "warning";
    return;
  }

  if (!this.date) {
    this.dateError = "Veuillez sélectionner une date";
    this.dateErrorType = "warning";
    return;
  }

  try {
    const response = await axios.post("/check-disponibilitetrajet", {
      id_hor: this.selectedHoraire.id_hor,
      date_reserv: this.date,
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
}
,
  
  },


  mounted() {
    this.affichertrajetsclients();
    this.fetchUser();
  }
}
</script>

<style scoped>
/* Card Style */
.card {
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  transition: transform 0.3s, box-shadow 0.3s;
  position: relative;
  overflow: hidden;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Badge */
.badge {
  position: absolute;
  top: 10px;
  right: 10px;
  background-color: #28a745;
  color: #fff;
  font-weight: bold;
  padding: 0.4rem 0.8rem;
  border-radius: 50px;
}

/* Route Section */
.route-container {
  background-color: #f7f7f7;
  border-radius: 10px;
  margin-bottom: 1rem;
}
.location .label {
  font-size: 0.85rem;
  color: #888;
}
.location .city {
  font-size: 1.1rem;
  color: #333;
}
.arrow {
  color: #28a745;
}

/* Localités */
.tag-loc {
  display: inline-block;
  background-color: #e0f7fa;
  color: #00796b;
  border-radius: 12px;
  padding: 2px 8px;
  margin-right: 4px;
  font-size: 0.85rem;
}

/* Footer */
.btn-reserve {
  background: linear-gradient(90deg, #28a745, #022e0b);
  color: white;
  border: none;
  border-radius: 25px;
  padding: 0.5rem 1.5rem;
  transition: transform 0.2s;
}
.btn-reserve:hover {
  transform: scale(1.05);
  cursor: pointer;
}

/* Pagination */
.pagination .page-item .page-link {
  border-radius: 50%;
  margin: 0 2px;
  width: 38px;
  height: 38px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.pagination .page-item.active .page-link {
  background-color: #28a745;
  border-color: #28a745;
  color: #fff;
}
</style>
