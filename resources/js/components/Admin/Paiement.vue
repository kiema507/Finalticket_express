<template>
  <div class="container-fluid">
    <div class="row flex-nowrap">
      <!-- Sidebar -->
      <Navbaradm />

      <!-- Contenu principal -->
      <div class="col p-0">
        <Headeradm />

        <!-- Contenu -->
        <div class="p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h2 class="fw-bold mb-0">Liste des réservations</h2>
              <p class="text-muted">Vue d’ensemble de toutes les réservations</p>
            </div>
            <button class="btn btn-outline-primary d-flex align-items-center gap-2">
              <i class="fas fa-file-export"></i> Exporter
            </button>
          </div>

          <!-- Table des réservations -->
          <div class="card shadow rounded-3">
            <transition name="fade">
              <div v-if="reservations.length > 0" class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-success text-white py-3">
                  <h5 class="mb-0">
                    <i class="fas fa-ticket-alt me-2"></i> Réservations enregistrées
                  </h5>
                </div>

                <table class="table table-hover table-bordered table-striped align-middle shadow-sm" id="dataTable">
                  <thead class="table-success text-center">
                    <tr>
                      <th>#</th>
                      <th>Nom</th>
                      <th>Prénom</th>
                      <th>QR</th>
                      <th>Horaire</th>
                      <th>Capacité</th>
                      <th>Localité</th>
                      <th>Trajet</th>
                      <th>Compagnie</th>
                      <th>Billet</th>
                      <th>Prix</th>
                      <th>Mode</th>
                      <th>Date_Paiement</th>
                      <th>Date_reservation</th>
                    </tr>
                  </thead>

                  <tbody>
                    <tr v-for="(res, index) in reservations" :key="res.id">
                      <td>{{ index + 1 }}</td>
                      <td>{{ res.passager.nom_pass }}</td>
                      <td>{{ res.passager.prenom_pass }}</td>
                      <td>
                        <img
                          :src="`/bootstrap/img/png/${res.qr_code}`"
                          alt="QR Code"
                          class="img-thumbnail"
                          style="max-width: 80px; cursor: pointer;"
                          @click="showQrCode(res)"
                        />
                      </td>
                      <td>{{ formatHeure(res.horaire?.heure) }}</td>
                      <td>{{ res.horaire.bus.capacite }}</td>
                      <td>{{ res.local.nom_loc }}</td>
                      <td>
                        {{ res.horaire.trajet.depart_trajet }} <i class="fas fa-arrow-right text-secondary mx-2"></i> {{ res.horaire.trajet.arrive_trajet }}
                      </td>
                      <td>{{ res.horaire.bus.compagnie.nom_comp }}</td>
                      <td>
                        <span :class="{
                          'badge bg-info': res.billet === 'aller',
                          'badge bg-warning': res.billet === 'aller_retour',
                        }">
                          {{ res.billet }}
                        </span>
                      </td>
                      <td><span class="badge bg-success">{{ formatMontantXOF(res.paiement.montant_paie) }}</span></td>
                      <td>{{ res.paiement.mode_paie }}</td>
                      <td>{{ moment(res.paiement.date_paie).format('DD/MM/YYYY') }}</td>
                      <td>{{ moment(res.date_reserv).format('DD/MM/YYYY') }}</td>
                    </tr>

                    <tr v-if="!reservations.length">
                      <td colspan="15" class="text-center text-muted">
                        Aucune réservation enregistrée.
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </transition>
          </div>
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
    }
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
    showQrCode(res) {
      this.$swal.fire({
        title: "Cliquer sur OK pour fermer",
        imageUrl: "/bootstrap/img/png/" + res.qr_code,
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
imprimerReceipt() {
    const res = this.detailRes;
    if (!res) return;

    const dateReserv = this.moment(res.date_reserv).format("DD/MM/YYYY");
    const datePaiement = this.moment(res.paiement.date_paie).format("DD/MM/YYYY");

    const html = `
      <html>
      <head>
        <title>Ticket de caisse</title>
        <style>
          body {
            font-family: monospace;
            font-size: 12px;
            padding: 10px;
            margin:0;
          }
          .header {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
          }
          .line {
            border-top: 1px dashed #000;
            margin: 6px 0;
          }
          img {
            display: block;
            margin: 5px auto;
            max-width: 100px;
          }
        </style>
      </head>
      <body>
      <div class="line"></div>
        <div>
          Ticket N°: ${res.facture.num_fact}<br>
          Trajet: ${res.horaire.trajet.depart_trajet} - ${res.horaire.trajet.arrive_trajet}<br>
          Localité: ${res.local.nom_loc}<br>
          Montant: ${res.paiement.montant_paie} XOF<br>
          Mode: ${res.paiement.mode_paie}<br>
          Date Paiement: ${datePaiement}<br> 
        </div>
        <div class="line"></div>
        <div class="line"></div>
        <div class="header">TICKET DE RSERVATION</div>
        <div class="line"></div>
        <div>
          Nom: ${res.passager.nom_pass}<br>
          Prénom: ${res.passager.prenom_pass}<br>
          Capacité: ${res.horaire.bus.capacite}-places<br>
          Compagnie: ${res.horaire.bus.compagnie.nom_comp}<br>
          Bus N°: ${res.horaire.bus.numero_bus}
        </div>
        <div class="line"></div>
        <div>
          Date: ${dateReserv}<br>
          Place: ${res.numero_place}<br>
          Trajet: ${res.horaire.trajet.depart_trajet} - ${res.horaire.trajet.arrive_trajet}<br>
          Localité: ${res.local.nom_loc}<br>
          Heure: ${this.formatHeure(res.horaire.heure)}
        </div>
        <div class="line"></div>
<div style="
  display: flex;
  justify-content: space-between;
  align-items: center;
  border: 1px solid #333;            /* bordure extérieure */
  padding: 10px;
">
  <div style="flex:1; padding-right:10px; border-right: 1px solid #ccc;">
    Montant: ${res.paiement.montant_paie} XOF<br>
    Mode: ${res.paiement.mode_paie}<br>
    Date Paiement: ${datePaiement}<br>
    Ticket N°: ${res.facture.num_fact}
  </div>
  <div style="flex:0; padding-left:10px; text-align:right;">
    <img src="/bootstrap/img/png/${res.qr_code}" alt="QR Code" style="max-width:80px;" />
  </div>
</div>
</div>
        <div class="line"></div>
        <div style="text-align:center;font-size:11px;">
          Merci de votre confiance !
        </div>
      </body>
      </html>
    `;

    // Ouvre une nouvelle fenêtre
    const win = window.open('', '', 'width=300,height=600');
    win.document.write(html);
    win.document.close();
    win.focus();
    // Lance impression
    win.print();
    win.close();
  },
async imprimer(id_reserv) {
  this.id_reserv = id_reserv;

  try {
    const response = await this.callapi('get', '/listerreser/' + this.id_reserv);

    if (response.status !== 200) {
      alert("Erreur lors de la récupération de la réservation.");
      return;
    }

    const res = response.data;
    if (!res) {
      alert("Réservation introuvable.");
      return;
    }

    const dateReserv = res.date_reserv ? this.moment(res.date_reserv).format("DD/MM/YYYY") : "";
    const datePaiement = res.paiement?.date_paie ? this.moment(res.paiement.date_paie).format("DD/MM/YYYY") : "";
    const heure = res.horaire?.heure ? this.formatHeure(res.horaire.heure) : "";

    const doc = new jsPDF({
      orientation: "portrait",
      unit: "mm",
      format: [80, 180]
    });

    const image = new Image();
    image.src = '/bootstrap/img/logo.jpg';

    image.onload = () => {
      const pageWidth = doc.internal.pageSize.getWidth();
      const pageHeight = doc.internal.pageSize.getHeight();
      const sectionSpacing = 5;

      // LOGO centré
      const imgWidth = 25;
      const ratio = image.height / image.width;
      const imgHeight = imgWidth * ratio;
      const xCenter = (pageWidth - imgWidth) / 2;
      const yStart = 5;
      doc.addImage(image, "JPEG", xCenter, yStart, imgWidth, imgHeight);

      // Titre principal
      doc.setFontSize(12);
      doc.setTextColor(0, 0, 0);
      doc.text("TICKET DE RÉSERVATION", pageWidth / 2, yStart + imgHeight + 6, { align: "center" });

      let z = yStart + imgHeight + 12;

      // --- PASSAGER ---
      doc.setFontSize(10);
      doc.setTextColor(0, 0, 0);
      doc.rect(4, z, pageWidth - 8, 20, 'D'); // contour seul
      doc.text("PASSAGER", 6, z + 5);
      doc.setFontSize(9);
      doc.text(`Nom: ${res.passager?.nom_pass || ""}`, 6, z + 10);
      doc.text(`Prénom: ${res.passager?.prenom_pass || ""}`, 6, z + 14);
      doc.text(`Tel: ${res.passager?.telephone_pass || ""}`, 6, z + 18);
      doc.text(`N°: ${res.facture?.num_fact || ""}`, pageWidth - 6, z + 18, { align: "right" });

      z += 20 + sectionSpacing;

      // --- RÉSERVATION ---
      doc.setFontSize(10);
      doc.rect(4, z, pageWidth - 8, 26, 'D'); // contour seul
      doc.text("RÉSERVATION ET COMPAGNIE", 6, z + 5);
      doc.setFontSize(9);
      doc.text(`Date: ${dateReserv}`, 6, z + 10);
      doc.text(`Heure: ${heure}`, 45, z + 10);
      doc.text(`Trajet: ${(res.horaire?.trajet?.depart_trajet || "")} - ${(res.horaire?.trajet?.arrive_trajet || "")}`, 6, z + 14);
      doc.text(`Localité: ${res.local?.nom_loc || ""}`, 45, z + 14);
      doc.text(`Compagnie: ${(res.horaire.bus.compagnie.nom_comp || "")}`, 6, z + 18);
      doc.text(`Bus: ${res.horaire.bus?.numero_bus || ""}`, 45, z + 18);
      doc.text(`Billet: ${(res.billet || "")}`, 6, z + 22);
      doc.text(`Statut: ${(res.statut || "")}`, 45, z + 22);

      z += 26 + sectionSpacing;

      // --- PAIEMENT ---
      doc.setFontSize(10);
      doc.rect(4, z, pageWidth - 8, 18, 'D'); // contour seul
      doc.text("PAIEMENT", 6, z + 5);
      doc.setFontSize(9);
      doc.text(`Montant: ${res.paiement?.montant_paie || ""} XOF`, 6, z + 10);
      doc.text(`Date: ${moment(res.paiement?.date_paie).format("DD/MM/YYYY") || ""}`, 45, z + 10);
      doc.text(`Mode: ${res.paiement?.mode_paie || ""}`, 6, z + 14);

      z += 18 + sectionSpacing;

      // --- QR CODE ---
      const qrImage = new Image();
      qrImage.src = `/bootstrap/img/png/${res.qr_code}`;
      qrImage.onload = () => {
        const qrWidth = 45;
        const qrHeight = qrWidth;
        const xQr = (pageWidth - qrWidth) / 2;
        doc.addImage(qrImage, "PNG", xQr, z, qrWidth, qrHeight);

        z += qrHeight + 2; 

        // --- MESSAGE ---
        doc.setFontSize(9);
        doc.setTextColor(0, 0, 0);
        doc.text("!!!- - -Merci de votre confiance- - -!!!!", pageWidth / 2, z, { align: "center" });

        doc.save("Reservation.pdf");
      };

    };
  } catch (error) {
    console.error("Erreur lors de l'impression:", error);
    alert("Erreur lors de l'impression.");
  }
}

,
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
