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
                <h2 class="fw-bold mb-0">Page Liste de reservation</h2>
                <p class="text-muted mb-0">Liste de toutes les reservations</p>
            </div>
            </div>
              <!-- 🟦 ESPACE (entre header et la carte) -->
            <div class="mb-3"></div>

                  <div class="card shadow rounded-3">
        <div class="card-header py-3 bg-success text-white">
          <h4 class="mb-0">
            <i class="fas fa-ticket-alt me-2"></i> Réservations enregistrées
          </h4>
        </div>
        <div class="card-body">
          <div class="table-responsive">
<table
      class="table table-bordered table-hover table-striped align-middle"
      id="dataTable"
    >
      <thead class="table-success">
        <tr>
          <th v-for="col in columns" :key="col.key">{{ col.label }}</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(res, index) in reservations" :key="res.id">
          <td v-for="col in columns" :key="col.key">
            <span v-if="col.key === 'num'">{{ index + 1 }}</span>

           <template v-else-if="col.key === 'qr_code'">
  <img 
    v-if="res.qr_code" 
    :src="getQrCodeSrc(res.qr_code)" 
    alt="QR Code" 
    class="img-thumbnail" 
    style="max-width: 80px; cursor: pointer" 
    @click="showQrCode(res)"
  />
</template>

            <span v-else-if="col.key === 'horaire'">{{ formatHeure(res.horaire?.heure) }}</span>
            <span v-else-if="col.key === 'capacite'">{{ res.horaire?.bus?.capacite }}</span>
            <span v-else-if="col.key === 'localite'">{{ res.local?.nom_loc }}</span>
            <span v-else-if="col.key === 'trajet'">
              <span class="text-dark fw-semibold">
                {{ res.horaire?.trajet?.depart_trajet }}
                <i class="fas fa-arrow-right mx-2 text-secondary"></i>
                {{ res.horaire?.trajet?.arrive_trajet }}
              </span>
            </span>
            <span v-else-if="col.key === 'compagnie'">{{ res.horaire?.bus?.compagnie?.nom_comp }}</span>
            <span v-else-if="col.key === 'type_billet'">{{ res.billet }}</span>
            <span v-else-if="col.key === 'prix'">
              <span class="badge bg-success">{{ formatMontantXOF(res.paiement?.montant_paie) }}</span>
            </span>
            <span v-else-if="col.key === 'date_depart'">{{ moment(res.date_reserv).format("DD/MM/YYYY") }}</span>
            <span v-else-if="col.key === 'detail'">
              <button class="btn btn-info rounded-pill btn-lg" @click="detail(res)">
                <i class="fas fa-eye"></i>
              </button>
            </span>
          </td>
        </tr>

        <tr v-if="!reservations.length">
          <td :colspan="columns.length" class="text-center text-muted">Aucune réservation enregistrée.</td>
        </tr>
      </tbody>
    </table>
          </div>
        </div>
      </div>

            </div>
        <!-- End dashboard -->
      </div>
    </div>
  </div>
<!---------Nommmmm-->

<!-- Modal -->
<!-- Modal -->
<div 
  class="modal fade" 
  id="staticBackdrop" 
  tabindex="-1" 
  aria-labelledby="staticBackdropLabel" 
  data-bs-backdrop="static" 
  data-bs-keyboard="false" 
  aria-hidden="true"
>
  <div class="modal-dialog modal-xl">
    <div class="modal-content rounded-3 shadow-lg">
      <!-- Header -->
      <div class="modal-header bg-success text-white ">
        <h3 class="modal-title d-flex align-items-center gap-2" id="staticBackdropLabel">
          <i class="fas fa-info-circle"></i>
          {{ isEditing ? 'Modifier la réservation' : 'Détail de la réservation' }}
        </h3>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      
      <!-- Body -->
      <div class="modal-body bg-light" v-if="detailRes">
        <div class="container-fluid">
          <div class="row g-3">
            <!-- Passager -->
            <div class="col-md-4">
              <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                  <h5 class="card-title text-primary border-bottom pb-2">
                    <i class="fas fa-user"></i> Passager, Bus et Compagnie
                  </h5>

                   <div class="mb-2">
                    <label v-if="isEditing" class="form-label">Nom</label>
                    <input
                      v-if="isEditing"
                      v-model="formModif.passager.nom_pass"
                      type="text"
                      class="form-control"
                    />
                    <p v-else><strong>Nom :</strong> {{ detailRes.passager.nom_pass }}</p>
                  </div>

                    <!-- Prénom -->
                  <div class="mb-2">
                    <label  v-if="isEditing" class="form-label">Prénom</label>
                    <input
                      v-if="isEditing"
                      v-model="formModif.passager.prenom_pass"
                      type="text"
                      class="form-control"
                    />
                    <p v-else><strong>Prénom :</strong> {{ detailRes.passager.prenom_pass }}</p>
                  </div>

                  <div class="mb-2">
                    <label  v-if="isEditing" class="form-label">Téléphone</label>
                    <input
                      v-if="isEditing"
                      v-model="formModif.passager.telephone_pass"
                      type="text"
                      class="form-control"
                    />
                    <p v-else><strong>Téléphone :</strong> {{ detailRes.passager.telephone_pass }}<br/>
                       <strong>Trajet :</strong> 
  {{ detailRes.horaire.trajet.depart_trajet }} - 
  {{ detailRes.horaire.trajet.arrive_trajet }}<br/>
                    </p>
                  </div>

                  <!-- <p><strong>Nom :</strong> {{ detailRes.passager.nom_pass }}</p>
                  <p><strong>Prénom :</strong> {{ detailRes.passager.prenom_pass }}&nbsp;&nbsp;&nbsp;<strong>Capacité :</strong> {{ detailRes.horaire.bus.capacite }}</p>
                  <p><strong>Telephone :</strong> {{ detailRes.passager.telephone_pass }}</p>
                  <p><strong>Compagnie :</strong> {{ detailRes.horaire.bus.compagnie.nom_comp }}&nbsp;&nbsp;&nbsp;<strong>Num :</strong> {{ detailRes.horaire.bus.numero_bus }}</p> -->
              
                </div>
              </div>
            </div>
            
            <!-- Réservation -->
            <div class="col-md-4">
              <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                  <h5 class="card-title text-primary border-bottom pb-2">
                    <i class="fas fa-calendar-alt"></i> Réservation
                  </h5>
          <div class="mb-2">
  <label v-if="isEditing" class="form-label">Date réservation</label>
  <!-- <input
    v-if="isEditing"
    v-model="formModif.date_reserv"
    type="date"
    class="form-control"
  /> -->
      <input
      v-if="isEditing"
      v-model="formModif.date_reserv"
      type="date"
      class="form-control"
    />
  <p v-else><strong>Date :</strong> {{ moment(detailRes.date_reserv).format("DD/MM/YYYY") }}&nbsp;&nbsp;&nbsp;<strong>Place :</strong> {{ detailRes.numero_place }}</p>
</div>

  <!-- 🕒 Heure (Multiselect) -->
  <div class="mb-2" v-if="isEditing">
    <label class="form-label">Heure</label>
    <multiselect
      v-model="formModif.horaire"
      :options="horairesOptions"
      placeholder="Choisir une heure"
      label="heure"
      track-by="id_horaire"
    ></multiselect>
  </div>

  <p v-else>
    <strong>Heure :</strong> {{ formatHeure(detailRes.horaire.heure) }}
  </p>

<div class="mb-2">
  <label v-if="isEditing" class="form-label">Numéro de place</label>
  <input
    v-if="isEditing"
    v-model="formModif.numero_place"
    type="text"
    class="form-control"
  />

</div>

<!-- <div class="mb-2">
  <label v-if="isEditing" class="form-label">Type de billet</label>
  <input
    v-if="isEditing"
    v-model="formModif.billet"
    type="text"
    class="form-control"
  />
  <p v-else><strong>Billet :</strong> {{ detailRes.billet }}</p>
  <p  v-else><strong>Statut :</strong> {{ detailRes.statut }}</p>
</div> -->

  <!-- 🎟️ Type billet (Multiselect) -->
  <div class="mb-2" v-if="isEditing">
    <label class="form-label">Type de billet</label>
    <multiselect
      v-model="formModif.billet"
      :options="['Aller', 'Aller-retour']"
      placeholder="Choisir un type"
    ></multiselect>
  </div>

  <p v-else>
    <strong>Billet :</strong> {{ detailRes.billet }} <br>
    <strong>Statut :</strong> {{ detailRes.statut }}<br>
   
  
  </p>


                  <!-- <p><strong>Date :</strong> {{ moment(detailRes.date_reserv).format("DD/MM/YYYY") }}&nbsp;&nbsp;&nbsp;<strong>Place :</strong> {{ detailRes.numero_place }}</p> -->
                  <!-- <p><strong>Trajet :</strong> {{ detailRes.horaire.trajet.depart_trajet }}-{{ detailRes.horaire.trajet.arrive_trajet }}&nbsp;&nbsp;&nbsp;<strong>Localite :</strong> {{ detailRes.local.nom_loc }}</p>
                  <p><strong>Statut :</strong> {{ detailRes.statut }}&nbsp;&nbsp;&nbsp;<strong>Heure :</strong> {{ formatHeure(detailRes.horaire.heure) }}</p>
                  <p><strong>Billet :</strong> {{ detailRes.billet }}&nbsp;&nbsp;&nbsp;<strong>Duré :</strong> {{ "30 Jours" }}</p> -->
                </div>
              </div>
            </div>
            
            <!-- Paiement / Facture -->
            <div class="col-md-4">
              <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                  <h5 class="card-title text-primary border-bottom pb-2">
                    <i class="fas fa-file-invoice-dollar"></i> Paiement et Facture
                  </h5>
                  <div class="mb-2">
  <label v-if="isEditing" class="form-label">Montant</label>
  <input
    v-if="isEditing"
    v-model="formModif.paiement.montant_paie"
    type="number"
    class="form-control"
  />
  <p v-else><strong>Montant :</strong> {{ detailRes.paiement.montant_paie }} XOF</p>
</div>

<div class="mb-2">
  <label v-if="isEditing" class="form-label">Mode</label>
  <input
    v-if="isEditing"
    v-model="formModif.paiement.mode_paie"
    type="text"
    class="form-control"
  />
  <p v-else><strong>Mode :</strong> {{ detailRes.paiement.mode_paie }}</p>
</div>

<div class="mb-2">
  <label v-if="isEditing" class="form-label">Date Paiement</label>
  <input
    v-if="isEditing"
    v-model="formModif.paiement.date_paie"
    type="date"
    class="form-control"
  />
  <p v-else><strong>Date Paiement :</strong> {{ moment(detailRes.paiement.date_paie).format("DD/MM/YYYY") }}<br/>
  <strong>Localité :</strong> 
  {{ detailRes.local.nom_loc }}</p>
</div>



                  <!-- <p><strong>Montant :</strong> {{ detailRes.paiement.montant_paie }} XOF</p>
                  <p><strong>Mode :</strong> {{ detailRes.paiement.mode_paie }}</p>
                  <p><strong>Date Paiement :</strong> {{ moment(detailRes.paiement.date_paie).format("DD/MM/YYYY") }}</p>
                  <hr>
                  <p><strong>Num_Ticket :</strong> {{ detailRes.facture.num_fact }}</p> -->
                </div>
              </div>
            </div>
          </div>
<hr>
          <div class="row">
                 <!-- QR Code -->
           <div class="col-md-4">
<div class="card border-0 shadow-sm h-100 rounded-3 ">
  <div class="card-body text-center">
    <h5 class="text-primary border-bottom pb-2 mb-3">
      <i class="fas fa-qrcode"></i> QR Code
    </h5>
    <img 
      :src="getQrCodeSrc(detailRes.qr_code)"
      alt="QR Code de la réservation"
      class="img-thumbnail shadow-sm mt-2"
      style="max-width:100px;"
    />
  </div>
</div>

</div>
          </div>

     
        </div>
      </div>

      <!-- Footer -->
      <div class="modal-footer bg-success">
        <button
          v-if="!isEditing"
          class="btn btn-warning btn-lg"
          @click="enableEdit"
        ><i class="fas fa-edit me-1"></i> Modifier</button>

         <button
          v-if="isEditing"
          class="btn btn-dark btn-lg"
          @click="saveModif"
        ><i class="fas fa-sync-alt me-1"></i> Modifier</button>

        <button class="btn btn-info btn-lg d-flex align-items-center gap-2" @click="imprimer(detailRes.id_reserv)">
          <i class="fas fa-print me-1"></i> Imprimer
        </button>
 
        <button class="btn btn-danger btn-lg d-flex align-items-center gap-2" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i> Fermer
        </button>
      </div>
    </div>
  </div>
</div>




</template>
<script>
import axios from 'axios';
import $ from 'jquery';
import Navbaradm from './Templateadm/Navbaradm.vue';
import Headeradm from './Templateadm/Headeradm.vue';
import { Chart, registerables } from 'chart.js';
import Multiselect from 'vue-multiselect';
import {required}   from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';
import moment from 'moment';
import { jsPDF } from 'jspdf'
import { autoTable } from 'jspdf-autotable';



export default {
name: 'Liste', // tu peux changer le nom
  components:{
    Navbaradm,
    Headeradm,
    Multiselect 
  },

  data() {
    return {
    reservations: [],
    horairesOptions: [], // à remplir dynamiquement ou manuellement
    moment:moment,
    detailRes: null,
    isEditing: false,
    formModif: {
      passager: {
        nom_pass: '',
        prenom_pass: '',
        telephone_pass: '',
      },
      date_reserv: '',
      numero_place: '',
      statut: '',
      billet: '',
      paiement: {
        montant_paie: '',
        mode_paie: '',
        date_paie: '',
      }
    },
      columns: [
        { key: 'num', label: 'Num' },
        { key: 'qr_code', label: 'QR Code' },
        { key: 'horaire', label: 'Horaire' },
        { key: 'capacite', label: 'Capacité' },
        { key: 'localite', label: 'Localité' },
        { key: 'trajet', label: 'Trajet' },
        { key: 'compagnie', label: 'Compagnie' },
        { key: 'type_billet', label: 'Type_Billet' },
        { key: 'prix', label: 'Prix' },
        { key: 'date_depart', label: 'Date_Départ' },
        { key: 'detail', label: 'Detail' }
      ]
    };
  },
  methods: {
    tables() {
      this.$nextTick(() => {
        $("#dataTable").DataTable();
      });
    },
    formatMontantXOF(montant) {
      if (montant == null) return "";
      return new Intl.NumberFormat("fr-FR", {
        minimumFractionDigits: 0,
      }).format(montant) + " F CFA";
    },
    async fetchReservations() {
      try {
        const response = await axios.get("/listerreservation");
        this.reservations = response.data;
        this.tables();
      } catch (error) {
        console.error("Erreur chargement réservations:", error);
      }
    },
formatHeure(heure) {
  if (!heure) return "";
  const [h, m] = heure.split(":");
  return `${h}h${m}`;
},
  // 
  getQrCodeSrc(filename) {
  if (!filename) return ''; // pas de QR code

  // Si le fichier vient du site principal
  if (filename.startsWith('site_')) {
    return `/bootstrap/site/images/png/${filename}`;
  } 
  // Si le fichier vient de Laravel
  else if (filename.startsWith('laravel_')) {
    return `/bootstrap/img/png/${filename}`;
  } 
  // Sinon, on suppose que c’est un QR code Ionic
  else {
    return `http://localhost/projet/ionic/traitcli/images/${filename}`;
  }
},

    // showQrCode(res) {
    //   this.$swal.fire({
    //     title: "Cliquer sur OK pour fermer",
    //     imageUrl: "/bootstrap/img/png/" + res.qr_code,
    //     imageWidth: 300,
    //     imageAlt: "QR Code",
    //     showCloseButton: true,
    //   });
    // },
    showQrCode(res) {
  const qrSrc = this.getQrCodeSrc(res.qr_code); // chemin dynamique vers site, Laravel ou Ionic
  if (!qrSrc) return; // pas de QR code disponible

  this.$swal.fire({
    title: "Cliquer sur OK pour fermer",
    imageUrl: qrSrc,
    imageWidth: 300,
    imageAlt: "QR Code",
    showCloseButton: true,
  });
},

  detail(res) {
  this.detailRes = res;
  this.isEditing = false;
  this.formModif = {
    passager: {
      nom_pass: res.passager?.nom_pass || "",
      prenom_pass: res.passager?.prenom_pass || "",
      telephone_pass: res.passager?.telephone_pass || "",
    },
    date_reserv: res.date_reserv || "",
    numero_place: res.numero_place || "",
    statut: res.statut || "",
    billet: res.billet || "",
    paiement: {
      montant_paie: res.paiement?.montant_paie || "",
      mode_paie: res.paiement?.mode_paie || "",
      date_paie: res.paiement?.date_paie || "",
    }
  };

  const modalEl = document.getElementById('staticBackdrop');
  new bootstrap.Modal(modalEl).show();
},

    enableEdit() {
      this.isEditing = true;
    },
async saveModif() {
  try {
    await axios.put(`/reservations/${this.detailRes.id_reserv}`, this.formModif);

    // Mets à jour la réservation affichée
    this.detailRes = {
      ...this.detailRes,
      ...this.formModif,
      passager: { ...this.formModif.passager },
      paiement: { ...this.formModif.paiement }
    };

    this.isEditing = false;
    this.$swal.fire('Succès', 'Les données ont été enregistrées.', 'success');
  } catch (e) {
    this.$swal.fire('Erreur', 'Impossible de sauvegarder', 'error');
  }
}
,

async imprimer(id_reserv) {
  this.id_reserv = id_reserv;

  const loadImageToBase64 = url => new Promise((resolve, reject) => {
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
    const response = await this.callapi('get', '/listerreser/' + this.id_reserv);
    if (!response || response.status !== 200 || !response.data) {
      alert("Erreur lors de la récupération de la réservation.");
      return;
    }
    const res = response.data;

    const dateReserv = res.date_reserv ? this.moment(res.date_reserv).format("DD/MM/YYYY") : "";
    const datePaiement = res.paiement?.date_paie ? this.moment(res.paiement?.date_paie).format("DD/MM/YYYY") : "";
    const heure = res.horaire?.heure ? this.formatHeure(res.horaire?.heure) : "";

    const doc = new jsPDF({ orientation: "portrait", unit: "mm", format: [80, 180] });
    const pageWidth = doc.internal.pageSize.getWidth();
    let z = 5;

    // — Logo
    try {
      const logoBase64 = await loadImageToBase64('/bootstrap/img/logo.jpg');
      const imgWidth = 25;
      const imgHeight = imgWidth;
      const xCenter = (pageWidth - imgWidth) / 2;
      doc.addImage(logoBase64, "JPEG", xCenter, z, imgWidth, imgHeight);
      z += imgHeight + 6;
    } catch {
      console.warn("Logo non chargé");
    }

    // — Titre
    doc.setFontSize(12);
    doc.setTextColor(0,0,0);
    doc.text("TICKET DE RÉSERVATION", pageWidth/2, z, { align: "center" });
    z += 8;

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

    // — Réservation
    doc.setFontSize(10);
    doc.rect(4, z, pageWidth - 8, 26, 'D');
    doc.text("RÉSERVATION ET COMPAGNIE", 6, z + 5);
    doc.setFontSize(9);
    doc.text(`Date: ${dateReserv}`, 6, z + 10);
    doc.text(`Heure: ${res.heure}`, 45, z + 10);
    doc.text(`Trajet: ${res.horaire?.trajet?.depart_trajet || ""} - ${res.horaire?.trajet?.arrive_trajet || ""}`, 6, z + 14);
    doc.text(`Localité: ${res.local?.nom_loc || ""}`, 45, z + 14);
    doc.text(`Compagnie: ${res.horaire?.bus?.compagnie?.nom_comp || ""}`, 6, z + 18);
    doc.text(`Bus: ${res.horaire?.bus?.numero_bus || ""}`, 45, z + 18);
    doc.text(`Billet: ${res.billet || ""}`, 6, z + 22);
    doc.text(`Statut: ${res.statut || ""}`, 45, z + 22);
    z += 30;

    // — Paiement
    doc.setFontSize(10);
    doc.rect(4, z, pageWidth - 8, 18, 'D');
    doc.text("PAIEMENT", 6, z + 5);
    doc.setFontSize(9);
    doc.text(`Montant: ${res.paiement?.montant_paie || ""} XOF`, 6, z + 10);
    doc.text(`Date: ${datePaiement}`, 45, z + 10);
    doc.text(`Mode: ${res.paiement?.mode_paie || ""}`, 6, z + 14);
    z += 22;

    // — QR Code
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
    doc.setFontSize(9);
    doc.text("!!!- - -Merci de votre confiance- - -!!!!", pageWidth/2, z, { align: "center" });

    doc.save("Reservation.pdf");
  } catch (error) {
    console.error("Erreur lors de l'impression:", error);
    alert("Erreur lors de l'impression.");
  }
},



async loadHoraires() {
  try {
    const res = await axios.get('/listerhoraires');
    this.horairesOptions = res.data;
  } catch (error) {
    console.error("Erreur lors du chargement des horaires", error);
  }
},
  },
  mounted() {
    this.fetchReservations();
    this.loadHoraires();
  },
    
};
</script>
