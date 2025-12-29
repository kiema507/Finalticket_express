<template>
  <Navbarcli />

 <section class="promotion-hero text-white text-center py-5">
    <div class="container">
      <h1 class="fw-bold">Réservation de tickets</h1>
      <p class="lead">Réservez maintenant et économisez jusqu’à 30%</p>
    </div>
  </section>

  <section class="py-5 bg-light">
    <div class="container-fluid px-4">

      <!-- Étapes / Progress bar -->
            <!-- Progress bar -->
      <div class="card shadow-sm mb-4 w-100">
        <div class="card-body">
          <div class="row text-center">
            <div class="col">
              <span class="badge rounded-pill"
                    :class="ajouterreserv.id_trajet ? 'bg-primary' : 'bg-secondary'">1</span>
              <div class="small mt-1">Trajet</div>
            </div>
            <div class="col">
              <span class="badge"
                    :class="choix ? 'bg-primary' : 'bg-secondary'">2</span>
              <div class="small mt-1">Passager</div>
            </div>
            <div class="col">
              <span class="badge"
                    :class="payment_mode ? 'bg-primary' : 'bg-secondary'">3</span>
              <div class="small mt-1">Paiement</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Étape 1 : Trajet -->
      <div class="card mb-4 shadow-sm w-100">
        <div class="card-header bg-success text-white">
          <i class="fas fa-route me-2"></i> Informations du trajet
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-3">
              <label class="form-label">Tajet</label>
              <multiselect
                v-model="ajouterreserv.id_trajet"
                :options="trajets"
                :custom-label="trajet => `${trajet.depart_trajet} ↔ ${trajet.arrive_trajet} : ${trajet.distance} Km`"
                :searchable="true"
                :close-on-select="true"
                :show-labels="true"
                placeholder="Choisissez le trajet ici"
                class="mb-3"
               @select="onTrajetSelected"
              />
            </div>


            <!-- Multiselect Localité dépendante -->
            <div class="col-12 col-md-6 col-lg-3" v-if="localitesFiltered.length">
              <label class="form-label">Destination</label>
             <multiselect
                v-model="ajouterreserv.id_loc"
                :options="localitesFiltered"
                :custom-label="loc => `${loc.nom_loc} : ${loc.distance} Km `"
                :searchable="true"
                :close-on-select="true"
                placeholder="Choisissez la localité"
                 @select="onLocaliteSelected"
              />
            </div>


            <!-- Multiselect Compagnie dépendante -->
          <div class="col-12 col-md-6 col-lg-3" v-if="compagnies.length">
          <label class="form-label">Compagnie</label>
          <multiselect
            v-model="ajouterreserv.id_comp"
            :options="compagnies"
            label="nom_comp"
            track-by="id_comp"
            placeholder="Choisissez la compagnie"
             @select="onCompagnieSelected"
          />
        </div>


         <!-- Multiselect Compagnie dépendante -->
          <div class="col-12 col-md-6 col-lg-3" v-if="horaires.length">
          <label class="form-label">Horaires</label>
          <multiselect

            v-model="ajouterreserv.id_hor"
            :options="horaires"
            label="heure"
            track-by="id_hor"
            placeholder="Choisissez l'heure"
            @select="onHoraireSelected"
          
          />
        </div>


<div class="col-12 col-md-6 col-lg-4" v-if="horaires.length">
  <label class="form-label">Date de départ</label>
  <input
  v-model="ajouterreserv.date_depart"
    type="date"
    class="form-control "
    placeholder="Choisir une date"

  />
</div>

<!-- Multiselect type de billet -->
<div class="col-12 col-md-6 col-lg-4" v-if="typesBillet.length > 0">

  <label class="form-label">Type de billet</label>
  <multiselect
    v-model="ajouterreserv.type_billet"
    :options="typesBillet"
    label="label"
    track-by="value"
    placeholder="Choisissez le type de billet"
    @select="onTypeBilletSelected"
  />
</div>

<div class="col-12 col-md-6 col-lg-4" v-if="ajouterreserv.prix !== null">
  <label class="form-label">Prix</label>
  <input class="form-control" :value="ajouterreserv.prix + ' FCFA'" readonly />
</div>




          </div>
        </div>
      </div>

      <!-- Étape 2 : Passager -->
      <div class="card mb-4 shadow-sm w-100" v-if="ajouterreserv.prix">
        <div class="card-header bg-info text-white">
          <i class="fas fa-user me-2"></i> Passager
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-12 col-md-3">
                  <label class="form-label">Type de passager</label>
                <multiselect
                  v-model="choix"
                  :options="[
                    { label: 'Moi-même', value: 'moi' },
                    { label: 'Autre personne', value: 'autre' }
                  ]"
                  label="label"
                  track-by="value"
                  placeholder="Sélectionner le type de passager"
                />

            </div>


          <template v-if="choix?.value === 'autre'">
  <div class="col-12 col-md-3">
    <label class="form-label">Nom du passager</label>
    <input class="form-control" v-model="nom" placeholder="Nom">
  </div>

  <div class="col-12 col-md-3">
    <label class="form-label">Prénom du passager</label>
    <input class="form-control" v-model="prenom" placeholder="Prénom">
  </div>

  <div class="col-12 col-md-3">
    <label class="form-label">Téléphone du passager</label>
    <input class="form-control" v-model="tel" placeholder="Numéro téléphone">
  </div>
</template>
          </div>
        </div>
      </div>

      <!-- Étape 3 : Paiement -->
<!-- Paiement -->
<div class="card mb-4 shadow-sm w-100" v-if="choix">
  <div class="card-header bg-success text-white">
    <i class="fas fa-credit-card me-2"></i> Paiement
  </div>
  <div class="card-body">
    <div class="row g-3">
      <div v-for="mode in paymentModes" :key="mode.value" class="col-12 col-md-6 col-lg-3">
        <div
          class="border rounded p-3 text-center h-100"
          :class="payment_mode === mode.value ? 'border-success' : ''"
          @click="selectPaymentMode(mode.value)"
          style="cursor:pointer"
        >
          <img :src="mode.logo" width="40" class="mb-2">
          <div class="fw-bold">{{ mode.label }}</div>
          <i v-if="payment_mode === mode.value" class="fas fa-check text-success mt-2"></i>
        </div>
      </div>

      <!-- 📍 Instructions dynamiques pour chaque mode -->
      <div class="col-12">
        <div v-if="payment_mode" class="mt-3">
  <!-- Orange Money (alert-warning ou orange) -->
  <div v-if="payment_mode === 'orange_money'" class="alert alert-warning" role="alert">
    📲 Pour Orange Money : composez <strong>{{ formattedUSSD }}</strong> sur votre téléphone pour générer le code OTP puis suivez les instructions.
  </div>

  <!-- Moov Money (alert-info ou bleu) -->
  <div v-else-if="payment_mode === 'moov_money'" class="alert alert-info" role="alert">
    📲 Pour Moov Money : composez <strong>*555*6#</strong> sur votre téléphone puis suivez les instructions du menu pour initier le paiement et obtenir votre code de confirmation.
  </div>

  <!-- Sank Pay (alert-danger ou rouge) -->
  <div v-else-if="payment_mode === 'sank_pay'" class="alert alert-danger" role="alert">
    📲 Pour Sank Pay : utilisez l’application Sank Pay ou suivez les instructions de votre prestataire pour finaliser la transaction et générer l’OTP.
  </div>

  <!-- Coris Money (alert-warning ou jaune) -->
  <div v-else-if="payment_mode === 'coris_money'" class="alert alert-warning" role="alert">
    📲 Pour Coris Money : suivez les instructions de Coris Money depuis votre application ou votre espace client pour initier le paiement et recevoir votre code.
  </div>
</div>


      </div>
<div v-if="payment_mode" class="row mt-3">
  <h6 class="text-secondary mb-3">Entrer les détails de paiement</h6>

  <!-- Orange Money -->
  <template v-if="payment_mode === 'orange_money'">
      <!-- Instruction mobile selon mode -->

    <div class="col-12 col-md-6 mb-3">
      <label class="form-label">Numéro Orange</label>
      <input
        type="text"
        class="form-control"
        v-model="paymentDetails.numero"
        placeholder="Entrez votre numéro OM"
         @input="validateNumero()"
      />
       <div v-if="validationErrors.numero" class="text-danger small">
    {{ validationErrors.numero }}
  </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
      <label class="form-label">Code OTP Orange</label>
      <input
        type="text"
        class="form-control"
        v-model="paymentDetails.code_otp"
        placeholder="Entrez le code OTP OM"
         @input="validateOTP()"
      /><div v-if="validationErrors.code_otp" class="text-danger small">
    {{ validationErrors.code_otp }}
  </div>
    </div>
  </template>

  <!-- Moov Money -->
  <template v-else-if="payment_mode === 'moov_money'">
    <div class="col-12 col-md-6 mb-3">
      <label class="form-label">Numéro Moov</label>
      <input
        type="text"
        class="form-control"
        v-model="paymentDetails.numero"
        placeholder="Entrez votre numéro Moov"
         @input="validateNumero()"
      /> <div v-if="validationErrors.numero" class="text-danger small">
    {{ validationErrors.numero }}
  </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
      <label class="form-label">Code OTP Moov</label>
      <input
        type="text"
        class="form-control"
        v-model="paymentDetails.code_otp"
        placeholder="Entrez le code OTP Moov"
         @input="validateOTP()"
      />
      <div v-if="validationErrors.code_otp" class="text-danger small">
    {{ validationErrors.code_otp }}
  </div>
    </div>
  </template>

  <!-- Sank Pay -->
  <template v-else-if="payment_mode === 'sank_pay'">
    <div class="col-12 col-md-6 mb-3">
      <label class="form-label">Identifiant Sank Pay</label>
      <input
        type="text"
        class="form-control"
        v-model="paymentDetails.numero"
        placeholder="Entrez votre ID Sank Pay"
         @input="validateNumero()"
      />
       <div v-if="validationErrors.numero" class="text-danger small">
    {{ validationErrors.numero }}
  </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
      <label class="form-label">Code OTP Sank Pay</label>
      <input
        type="text"
        class="form-control"
        v-model="paymentDetails.code_otp"
        placeholder="Entrez le code OTP Sank Pay"
         @input="validateOTP()"
      /><div v-if="validationErrors.code_otp" class="text-danger small">
    {{ validationErrors.code_otp }}
  </div>
    </div>
  </template>



  <!-- Coris Money -->
  <template v-else-if="payment_mode === 'coris_money'">
    <div class="col-12 col-md-6 mb-3">
      <label class="form-label">Numéro Coris</label>
      <input
        type="text"
        class="form-control"
        v-model="paymentDetails.numero"
        placeholder="Entrez votre numéro Coris"
         @input="validateNumero()"
      />
    <div v-if="validationErrors.numero" class="text-danger small">
    {{ validationErrors.numero }}
  </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
      <label class="form-label">Code OTP Coris</label>
      <input
        type="text"
        class="form-control"
        v-model="paymentDetails.code_otp"
        placeholder="Entrez le code OTP Coris"
         @input="validateOTP()"
      />
      <div v-if="validationErrors.code_otp" class="text-danger small">
    {{ validationErrors.code_otp }}
  </div>
    </div>
  </template>
</div>

    </div>
  </div>
</div>






      <!-- Récapitulatif -->
<div v-if="payment_mode && ajouterreserv.id_trajet" class="row g-3 mb-4">
  <!-- Carte Trajet -->
  <div class="col-12 col-md-4">
    <div class="card border-success h-100">
      <div class="card-header text-success">
        <i class="fas fa-route me-2"></i> Trajet
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">
          <strong>Trajet :</strong> {{ ajouterreserv.id_trajet.depart_trajet }}  → {{ ajouterreserv.id_trajet.arrive_trajet }} : {{ ajouterreserv.id_trajet.distance+" "+"Km" }}

        </li>

      <li
  class="list-group-item"
  v-if="ajouterreserv.id_loc"
>
  <strong>Destination :</strong>
  {{ ajouterreserv.id_loc.nom_loc }} : {{ ajouterreserv.id_loc.distance + ' Km' }}
</li>


        <li class="list-group-item">
          <strong>Date :</strong> {{ moment(ajouterreserv.date_depart).format('DD/MM/YYYY') }}
        </li>


<li class="list-group-item" v-if="ajouterreserv.id_hor && ajouterreserv.id_hor.heure">
  <strong>Heure :</strong>
  {{ moment(ajouterreserv.id_hor.heure, 'HH:mm').format('HH:mm') }}
</li>


 <li
  class="list-group-item"
  v-if="ajouterreserv.id_comp"
>
  <strong>Compagnie :</strong>
  {{ ajouterreserv.id_comp.nom_comp }} 
</li>



      </ul>
    </div>
  </div>

  <!-- Carte Passager -->
  <div class="col-12 col-md-4">
    <div class="card border-info h-100">
      <div class="card-header text-info">
        <i class="fas fa-user me-2"></i> Passager
      </div>
      <ul class="list-group list-group-flush">
       <li class="list-group-item">
  <strong>Nom :</strong>
  {{ choix === 'moi' ? '' : nom }}
</li>
<li class="list-group-item">
  <strong>Prénom :</strong>
  {{ choix === 'moi' ? 'Moi‑même' : prenom }}
</li>

<li class="list-group-item">
  <strong>Prénom :</strong>
  {{ choix === 'moi' ? 'Moi‑même' : tel }}
</li>

      </ul>
    </div>
  </div>

  <!-- Carte Paiement -->
  <div class="col-12 col-md-4">
    <div class="card border-warning h-100">
      <div class="card-header text-warning">
        <i class="fas fa-credit-card me-2"></i> Paiement
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">
          <strong>Montant :</strong> {{ ajouterreserv.prix }} FCFA
        </li>
        <li class="list-group-item">
          <strong>Mode :</strong> {{ payment_mode }}
        </li>
      </ul>
    </div>
  </div>
</div>



      <button class="btn btn-lg btn-success w-100 shadow"  :disabled="!paymentDetails.numero || !paymentDetails.code_otp" @click="enregistrer">
        <i class="fas fa-ticket-alt me-2"></i> Payer et réserver le ticket
      </button>


      <!-- TABLEAU RÉSERVATIONS UTILISATEUR -->
<div class="card mt-5 shadow-sm w-100" v-if="reservationsUser.length">
  <div class="card-header bg-success text-white">
    <i class="fas fa-list me-2"></i> Mes Réservations
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-striped table-bordered mb-0  text-center align-middle" id="dataTable">
        <thead class="table-success">
          <tr>
            <th>#</th>
            <th>Trajet</th>
            <th>Date départ</th>
            <th>Passager</th>
            <th>Place</th>
            <th>Montant</th>
            <th>Paiement</th>
            <th>Statut</th>
            <th>Action</th> <!-- ← Nouvelle colonne -->

          </tr>
        </thead>
        <tbody>
          <tr v-for="(res, index) in reservationsUser" :key="res.id_res">
            <td>{{ index + 1 }}</td>
            <td>{{ res.horaire.trajet.depart_trajet }} → {{ res.horaire.trajet.arrive_trajet }}</td>
            <td>{{ moment(res.date_reserv).format('DD/MM/YYYY ') }}</td>
            <td>{{ res.passager.nom_pass }} {{ res.passager.prenom_pass }}</td>
            <td>{{ res.numero_place }}</td>
            <td>{{ res.paiement.montant_paie }} FCFA</td>
            <td>{{ res.paiement.mode_paie }}</td>
            <td>
              <span 
                class="badge"
                :class="res.statut === 'En attente' ? 'bg-warning' : 'bg-success'">
                {{ res.statut }}
              </span>
            </td>
               <td>
  <button class="btn btn-sm btn-primary" @click="voirDetails(res)">
    <i class="fas fa-eye"></i>
  </button>
</td>

          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div v-else class="text-center text-secondary mt-4">
  <em>Aucune réservation trouvée pour le moment.</em>
</div>


    </div>
  </section>

  <Footercli />


<!-- MODAL DÉTAIL RÉSERVATION -->
<div
  class="modal fade show"
  tabindex="-1"
  v-if="showDetailsModal"
  style="display: block; background-color: rgba(0,0,0,0.4);"
>
  <div class="modal-dialog modal-xl">
    <div class="modal-content">

      <!-- HEADER -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">
          Détails de la réservation n° {{ selectedReservation?.id_reserv }}
        </h5>
        <button class="btn-close" @click="fermerModal"></button>
      </div>

      <!-- BODY -->
      <div class="modal-body" v-if="selectedReservation">

        <div class="row g-3">

          <!-- 🚍 CARD TRAJET -->
          <div class="col-md-4">
            <div class="card h-100 shadow-sm">
              <div class="card-header bg-primary text-white">
                <i class="fas fa-route me-2"></i> Trajet
              </div>
              <div class="card-body">

                <!-- Affichage des textes -->
                <template v-if="!editMode">
                  <p><strong>Départ :</strong> {{ selectedReservation.horaire.trajet.depart_trajet }}</p>
                  <p><strong>Arrivée :</strong> {{ selectedReservation.horaire.trajet.arrive_trajet }}</p>
                  <p><strong>Distance :</strong> {{ selectedReservation.horaire.trajet.distance }} km</p>
                  <p><strong>Date :</strong> {{ moment(selectedReservation.date_reserv).format('DD/MM/YYYY') }}</p>
                  <p><strong>Heure :</strong> {{ selectedReservation.horaire.heure }}</p>
                  <p><strong>Billet :</strong> {{ selectedReservation.billet }}</p>
                  <p><strong>Compagnie :</strong> {{ selectedReservation.horaire.bus.compagnie.nom_comp }}</p>
                  <p><strong>Bus :</strong> {{ selectedReservation.horaire.bus.marque }}</p>
                </template>

                <!-- Champs éditables -->
                <template v-if="editMode">
                  <div class="mb-3">
                    <label class="form-label"><strong>Date :</strong></label>
                    <input
                      type="date"
                      class="form-control"
                      v-model="form.date_reserv"
                    />
                  </div>

                  <div class="mb-3">
                    <label class="form-label"><strong>Heure :</strong></label>
                    <input
                      type="time"
                      class="form-control"
                      v-model="form.heure"
                    />
                  </div>
                </template>

              </div>
            </div>
          </div>

          <!-- 👤 CARD PASSAGER -->
          <div class="col-md-4">
            <div class="card h-100 shadow-sm">
              <div class="card-header bg-info text-white">
                <i class="fas fa-user me-2"></i> Passager
              </div>
              <div class="card-body">
                <p><strong>Nom :</strong> {{ selectedReservation.passager.nom_pass }}</p>
                <p><strong>Prénom :</strong> {{ selectedReservation.passager.prenom_pass }}</p>
                <p><strong>Téléphone :</strong> {{ selectedReservation.passager.telephone_pass || 'N/A' }}</p>
                <p>
                  <strong>Statut :</strong>
                  <span class="badge"
                    :class="selectedReservation.statut === 'confirmé' ? 'bg-success' : 'bg-warning'">
                    {{ selectedReservation.statut }}
                  </span>
                </p>
              </div>
            </div>
          </div>

          <!-- 💳 CARD PAIEMENT -->
          <div class="col-md-4">
            <div class="card h-100 shadow-sm">
              <div class="card-header bg-success text-white">
                <i class="fas fa-credit-card me-2"></i> Paiement
              </div>
              <div class="card-body">
                <p><strong>Montant :</strong> {{ selectedReservation.paiement.montant_paie }} FCFA</p>
                <p><strong>Mode :</strong> {{ selectedReservation.paiement.mode_paie }}</p>
                <p><strong>Numéro :</strong> {{ selectedReservation.paiement.num_paie }}</p>
                <p><strong>Date :</strong>
                  {{ moment(selectedReservation.paiement.date_paie).format('DD/MM/YYYY') }}
                </p>

                <!-- En mode édition exemple si tu veux modifier quelque chose ici -->
                <template v-if="editMode">
                  <!-- champs si requis -->
                </template>

                <p>
                  <strong>Statut :</strong>
                  <span class="badge bg-success">Payé</span>
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- FOOTER -->
      <div class="modal-footer bg-success">

        <!-- Voir / Modifier -->
        <button
          v-if="!editMode"
          class="btn btn-warning"
          @click="modifierReservation"
        >
          <i class="fas fa-edit me-1"></i> Modifier
        </button>

        <!-- Enregistrer / Annuler -->
        <template v-if="editMode">
          <button class="btn btn-warning" @click="enregistrerModifications">
            <i class="fas fa-sync-alt me-1"></i> Modifier
          </button>
          <button class="btn btn-secondary" @click="annulerEdition">
            Annuler
          </button>
        </template>

        <!-- Toujours -->
        <button
          v-if="!editMode"
          class="btn btn-info text-white"
          @click="imprimerReservation(selectedReservation.id_reserv)"
        >
          <i class="fas fa-print me-1"></i> Imprimer
        </button>

        <button class="btn btn-secondary" @click="fermerModal">
          Fermer
        </button>

      </div>

    </div>
  </div>
</div>


</template>



<script>
import axios from 'axios';
import Navbarcli from './templatecli/Navbarcli.vue';
import Footercli from './templatecli/Footercli.vue';
import $ from 'jquery';
import moment from 'moment';
import { jsPDF } from 'jspdf'
import { autoTable } from 'jspdf-autotable';
import Multiselect from 'vue-multiselect';
import { toast } from 'vue3-toastify';


export default {
    components:{
        Navbarcli,
        Footercli,
        Multiselect
    },
data() {
  return {
    moment:moment,
    trajets: [],
    localites: [],
    horloc: [],
    horaires: [],
    bus: [],
    compagnies: [],
    reservationsUser: [],
    localitesFiltered: [],   // ← INITIALISE
    compagniesFiltered: [],   // ← INITIALISE aussi
    typesBillet: [],

    showDetailsModal: false,
    ajouterreserv: {
      id_trajet: null,
      id_loc: null,
      id_comp: null,
      id_hor:null,
      date_depart: null,
      type_billet: null,
      prix: null,
     
    },
    selectedTrajetObj: null,
    choix: null,
    nom: "",
    prenom: "",
    tel:"",
    payment_mode: null,   // initialisé nul
    paymentModes: [
      { value: "orange_money", label: "Orange Money", logo: "bootstrap/img/orange.png" },
      { value: "moov_money", label: "Moov Money", logo: "bootstrap/img/moov.png" },
      { value: "sank_pay",     label: "Sank Pay",     logo: "bootstrap/img/sank.png" },
      { value: "coris_money",  label: "Coris Money",  logo: "bootstrap/img/coris.png" }
      // … autres modes
    ],
    paymentDetails: {  // pour stocker les inputs
      numero: "",
      code_otp: ""
    },
    paymentLines: {
      orange_money: "*144*4*6*<MONTANT>#", // code modèle Orange Money
      moov_money: "*555*6*montant#",
      sank_pay: "*144*4*6*<MONTANT>#",
      coris_money: "*144*4*6*<MONTANT>#"
    },
     validationErrors: {
      numero: "",
      code_otp: ""
    },

    reservations:[],
    showDetailsModal: false,
    selectedReservation: null,
    editMode: false,
    form: {}   
  }
},
computed: {
  formattedUSSD() {
    if (!this.payment_mode) return ""
    let code = this.paymentLines[this.payment_mode] || ""
    // si Orange et un montant est défini :
    if (this.payment_mode === "orange_money" && this.ajouterreserv.prix) {
      code = code.replace("<MONTANT>", this.ajouterreserv.prix)
    }
    return code
  }
}
,

  methods: {
  tables(){
     this.$nextTick(()=>{$("#dataTable").DataTable();})
  },
// onTrajetSelected(trajet) {
//   this.selectedTrajetObj = trajet;

//   if (!trajet) {
//     this.localitesFiltered = [];
//     this.ajouterreserv.id_loc = null;
//     return;
//   }

//   const trajetId = Number(trajet.id_trajet);
//   console.log("TRAJET ID pour filtre:", trajetId);
//   console.log("HORLOC total:", this.horloc);

//   // Cas où le trajet contient déjà des localités
//   if (trajet.localites && trajet.localites.length) {
//     this.localitesFiltered = trajet.localites.map(loc => {
//       const locId = Number(loc.id_loc);

//       // Chercher dans horloc la distance correspondante
//       const horLoc = this.horloc.find(
//         h => Number(h.id_trajet) === trajetId && Number(h.id_loc) === locId
//       );

//       return {
//         ...loc,
//         nom_loc: loc.nom_loc,
//         distance: horLoc?.distance ?? 0,
//         prix_aller: horLoc?.prix_aller ?? 0,
//         prix_aller_retour: horLoc?.prix_aller_retour ?? 0
//       };
//     });
//   } else {
//     // Sinon filtrer à partir de horloc
//     const locIds = this.horloc
//       .filter(h => Number(h.id_trajet) === trajetId)
//       .map(h => Number(h.id_loc));

//     this.localitesFiltered = this.localites
//       .filter(loc => locIds.includes(Number(loc.id_loc)))
//       .map(loc => {
//         const horLoc = this.horloc.find(
//           h => Number(h.id_trajet) === trajetId && Number(h.id_loc) === Number(loc.id_loc)
//         );

//         return {
//           ...loc,
//           nom_loc: loc.nom_loc,
//           distance: horLoc?.distance ?? 0,
//           prix_aller: horLoc?.prix_aller ?? 0,
//           prix_aller_retour: horLoc?.prix_aller_retour ?? 0
//         };
//       });
//   }

//   // Réinitialiser la localité sélectionnée si ce n’est plus valide
//   if (!this.localitesFiltered.find(l => l.id_loc === this.ajouterreserv.id_loc)) {
//     this.ajouterreserv.id_loc = null;
//   }
// }
async onTrajetSelected(trajet) {
  if (!trajet || !trajet.id_trajet) {
    this.localitesFiltered = [];
    this.ajouterreserv.id_loc = null;
    return;
  }

  try {
    const response = await axios.get(`/trajet/${trajet.id_trajet}/localites`);
    const list = Array.isArray(response.data) ? response.data : [];

    this.localitesFiltered = list.map(item => ({
      id_loc: item.id_loc,
      nom_loc: item.nom_loc,
      distance: item.distance,
      prix_aller: item.prix_aller,
      prix_aller_retour: item.prix_aller_retour
    }));

    // réinitialiser si ce n'est plus valide
    if (!this.localitesFiltered.find(l => l.id_loc === this.ajouterreserv.id_loc)) {
      this.ajouterreserv.id_loc = null;
    }
  } catch (err) {
    console.error("Erreur chargement localités :", err);
    this.localitesFiltered = [];
  }
}

,
selectPaymentMode(modeValue) {
  this.payment_mode = modeValue
},


 async fetchReservationsUser() {
    try {
      const response = await this.callapi('get', '/mesresevations'); 
      // Exemple d’endpoint backend — à adapter selon ton API
      if (response.status === 200) {
        this.reservationsUser = response.data;
        this.tables();
      }
    } catch (err) {
      console.error('Erreur en chargeant les réservations :', err);
    }
  },


validateNumero() {
    // Vérifier que le numéro contient exactement 8 chiffres
    const regexPhone = /^\d{8}$/
    if (!this.paymentDetails.numero) {
      this.validationErrors.numero = "Le numéro est requis."
    } else if (!regexPhone.test(this.paymentDetails.numero)) {
      this.validationErrors.numero = "Numéro invalide. Il doit contenir 8 chiffres."
    } else {
      this.validationErrors.numero = ""
    }
  },
  resetForm() {
    this.ajouterreserv = {
      id_trajet: null,
      id_loc: null,
      id_comp: null,
      id_hor: null,
      date_depart: null,
      type_billet: null,
      prix: null,
    };

    this.choix = null;
    this.nom = "";
    this.prenom = "";
    this.tel = "";

    this.payment_mode = null;
    this.paymentDetails = {
      numero: "",
      code_otp: ""
    };
  },

  validateOTP() {
    // Vérifier que le code OTP contient 4 à 8 chiffres
    const regexOTP = /^\d{4,8}$/
    if (!this.paymentDetails.code_otp) {
      this.validationErrors.code_otp = "Le code OTP est requis."
    } else if (!regexOTP.test(this.paymentDetails.code_otp)) {
      this.validationErrors.code_otp = "Code OTP invalide."
    } else {
      this.validationErrors.code_otp = ""
    }
  },

onLocaliteSelected(localite) {
    this.ajouterreserv.id_comp = null

    axios.get(`/compagnies-by-localite/${localite.id_loc}`)
      .then(res => {
        this.compagnies = res.data
      })
  }
,
 onCompagnieSelected(compagnie) {
    this.ajouterreserv.id_hor = null
    this.horaires = []
    this.typesBillet = []
   this.ajouterreserv.type_billet = null

    axios.get(
      `/horaires-by-localite-compagnie/${this.ajouterreserv.id_loc.id_loc}/${compagnie.id_comp}`
    ).then(res => {
      this.horaires = res.data
    })
  },
  onHoraireSelected(horaire) {
  this.ajouterreserv.type_billet = null
  this.ajouterreserv.prix = null
  this.typesBillet = [
  { value: 'aller', label: 'Aller simple' },
  { value: 'aller_retour', label: 'Aller – Retour' }
]

 if (!horaire || !this.ajouterreserv.id_loc) return

  const horlocData = this.horloc.find(
    h => Number(h.id_hor) === Number(horaire.id_hor) &&
         Number(h.id_loc) === Number(this.ajouterreserv.id_loc.id_loc)
  )

  console.log("horlocData trouvé:", horlocData)

  if (horlocData) {
    this.typesBillet = [
      { value: 'aller', label: `Aller — ${horlocData.prix_aller} FCFA`, prix: horlocData.prix_aller },
      { value: 'aller_retour', label: `Aller/Retour — ${horlocData.prix_aller_retour} FCFA`, prix: horlocData.prix_aller_retour }
    ]
  }

  console.log("typesBillet après assignation:", this.typesBillet)

},
onTypeBilletSelected(type) {
  this.ajouterreserv.type_billet = type;

  // Mettre à jour automatiquement le prix
  if (type.value === "aller") {
    this.ajouterreserv.prix = this.ajouterreserv.id_loc.prix_aller ?? null;
  } else if (type.value === "aller_retour") {
    this.ajouterreserv.prix = this.ajouterreserv.id_loc.prix_aller_retour ?? null;
  }
}
,

  modifierReservation() {
    this.editMode = true;

    // on copie ce qu’on souhaite modifier
    this.form = {
      date_reserv: this.selectedReservation.date_reserv,
      heure: this.selectedReservation.horaire.heure
    };
  }
,

  annulerModification() {
    this.editMode = false; // Retour au mode détails sans sauvegarder
  },
  enregistrerModifications() {
    // ici ton logic d'enregistrement (API ou mutation)
    this.selectedReservation.horaire.heure = this.form.heure;
    this.selectedReservation.date_reserv = this.form.date_reserv;

    this.editMode = false;
  },
fermerModal() {
    this.editMode = false;
    this.showDetailsModal = false;
  },

    async affichertrajetclientres() {
      try {
        const response = await axios.get('/listertrajets_clients');
        if (response.status === 200) {
          this.trajets = response.data;
        }
      } catch (error) {
        console.error('Erreur chargement horaires:', error);
      }
    },
    formatHeure(heure) {
      if (!heure) return '';
      const parts = heure.split(':');
      return `${parts[0]}h${parts[1]}`;
    },

    async onTypeBilletChange() {
      this.prix = null;

      if (!this.selectedHoraire || !this.selectedLocalite || !this.selectedTypeBillet) return;

      try {
        const res = await axios.get(`/horlocs/${this.selectedHoraire}/${this.selectedLocalite}`);
        const data = res.data;

        if (this.selectedTypeBillet === 'aller') {
          this.prix = data.prix_aller;
        } else if (this.selectedTypeBillet === 'aller_retour') {
          this.prix = data.prix_aller_retour;
        }
      } catch (err) {
        console.error('Erreur chargement du prix hor_loc:', err);
        this.prix = 0;
      }
    },
    verifierDateutil() {
      this.dateError = null;

      if (!this.date_depart || !this.selectedHoraire) {
        return;
      }

      axios.post('/verifier_dateutil', {
        id_hor: this.selectedHoraire,
        date_depart: this.date_depart,
      })
        .then(() => {
          this.dateError = null;
        })
        .catch(error => {
          if (error.response && error.response.data && error.response.data.message) {
            this.dateError = error.response.data.message;
          }
        });
    },
async enregistrer() {
  try {
    // Vérifier les champs essentiels avant envoi
    if (
      !this.ajouterreserv.id_trajet ||
      !this.ajouterreserv.id_loc ||
      !this.ajouterreserv.id_comp ||
      !this.ajouterreserv.id_hor ||
      !this.ajouterreserv.date_depart ||
      !this.ajouterreserv.type_billet ||
      !this.ajouterreserv.prix ||
      !this.payment_mode ||
      !this.paymentDetails.numero ||
      !this.paymentDetails.code_otp
    ) {
      alert("Veuillez remplir tous les champs obligatoires !");
      return;
    }

    // Préparer les données à envoyer (payload)
    const payload = {
      trajet_id: this.ajouterreserv.id_trajet.id_trajet || this.ajouterreserv.id_trajet,
      localite_id: this.ajouterreserv.id_loc.id_loc || this.ajouterreserv.id_loc,
      compagnie_id: this.ajouterreserv.id_comp.id_comp || this.ajouterreserv.id_comp,
      horaire_id: this.ajouterreserv.id_hor.id_hor || this.ajouterreserv.id_hor,
      date_depart: this.ajouterreserv.date_depart,
      type_billet: this.ajouterreserv.type_billet.value || this.ajouterreserv.type_billet,
      prix: this.ajouterreserv.prix,
     passager: this.choix?.value === "moi"
  ? { type: "moi" }
  : {
      type: "autre",
      nom: this.nom,
      prenom: this.prenom,
      tel: this.tel
    },

      paiement: {
        mode: this.payment_mode,
        numero: this.paymentDetails.numero,
        code_otp: this.paymentDetails.code_otp,
      },
    };

    // Appel API pour enregistrer la réservation
    const res = await axios.post("/reservclientsseul", payload);

    if (res.status === 200 || res.status === 201) {
      // S’assurer qu’on a un id_reserv
      if (!res.data || !res.data.id_reserv) {
        toast.error("Impossible de récupérer l'identifiant de réservation pour l'impression.");
        return;
      }

      const id_reserv = res.data.id_reserv;
      toast.success(res.data.message );

      // Appel direct à l'impression
      await this.imprimer(id_reserv);
  // ✅ RESET FORMULAIRE
  this.resetForm();

  // 🔄 Rafraîchir la liste (sans reload page)
  this.fetchReservationsUser();
    }
  } catch (err) {
  if (err.response) {

    // —— 💥 ERREUR DE VALIDATION LARAVEL — Code 422
    if (err.response.status === 422) {
      const serverData = err.response.data;

      // Message global (ex : "The given data was invalid.")
      const globalMessage = serverData.message || "Données invalides";
      alert("Erreur de validation : " + globalMessage);

      // Si Laravel renvoie des erreurs détaillées par champ
      if (serverData.errors) {
        console.group("Détails des erreurs de validation");
        Object.keys(serverData.errors).forEach(field => {
          const messages = serverData.errors[field];
          console.warn(`${field}: ${messages.join(", ")}`);
        });
        console.groupEnd();
      } else {
        console.warn("Aucune structure 'errors' trouvée dans la réponse.");
        console.log("Réponse Laravel :", serverData);
      }
      return; // On arrête ici, car on a affiché les erreurs.
    }

    // —— ERREURS SERVEUR NON‑VALIDATION
    console.error("Erreur serveur :", err.response.data);
    alert("Erreur serveur : " + (err.response.data.message || "Une erreur est survenue"));

  } else if (err.request) {
    // Pas de réponse reçue du serveur (problème réseau)
    console.error("Aucune réponse reçue :", err.request);
    alert("Aucune réponse du serveur.");

  } else {
    // Erreur interne JS avant envoi
    console.error("Erreur :", err.message);
    alert("Erreur : " + err.message);
  }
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
    const response = await this.callapi("get", "/listerreservationcompreservs/" + id_reserv);

    if (!response || response.status !== 200 || !response.data) {
      alert("Erreur lors de la récupération de la réservation.");
      return;
    }

    const res = response.data;

    // — Formatage des dates / heures
    const dateReserv = res.date_reserv
      ? this.moment(res.date_reserv).format("DD/MM/YYYY")
      : "";
    const datePaiement = res.paiement?.date_paie
      ? this.moment(res.paiement.date_paie).format("DD/MM/YYYY")
      : "";

    // Format heure en HH:mm si possible
    const heureTrajet =
      res.horaire?.heure && typeof res.horaire.heure === "string"
        ? this.moment(res.horaire.heure, ["HH:mm", "HH:mm:ss", moment.ISO_8601]).format("HH:mm")
        : "";

    // — Initialisation PDF
    const doc = new jsPDF({ orientation: "portrait", unit: "mm", format: [80, 180] });
    const pageWidth = doc.internal.pageSize.getWidth();
    let z = 5;

    // — Logo
    try {
      const logoBase64 = await loadImageToBase64("/bootstrap/img/logo.jpg");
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
    doc.text("TICKET DE RÉSERVATION", pageWidth / 2, z, { align: "center" });
    z += 8;
    doc.setFontSize(8); // taille légèrement plus petite
    doc.text("!!!--Veuillez vous rendre 1 h à la gare avant le départ--!!!", pageWidth/2, z, { align: "center" });
    z += 8; // remonte pour le contenu suivant

    // — Informations passager
    doc.setFontSize(10);
    doc.rect(4, z, pageWidth - 8, 20, "D");
    doc.text("PASSAGER", 6, z + 5);
    doc.setFontSize(9);
    doc.text(`Nom: ${res.passager?.nom_pass || ""}`, 6, z + 10);
    doc.text(`Prénom: ${res.passager?.prenom_pass || ""}`, 6, z + 14);
    doc.text(`Tel: ${res.passager?.telephone_pass || ""}`, 6, z + 18);
    doc.text(`${res.facture?.num_fact || ""}`, pageWidth - 6, z + 18, { align: "right" });
    z += 24;

    // — Infos Réservation
    doc.setFontSize(10);
    doc.rect(4, z, pageWidth - 8, 26, "D");
    doc.text("RÉSERVATION", 6, z + 5);
    doc.setFontSize(9);
    doc.text(`Date: ${dateReserv}`, 6, z + 10);
    doc.text(`Heure: ${heureTrajet}`, 45, z + 10);
    doc.text(
      `Trajet: ${res.horaire?.trajet?.depart_trajet || ""} - ${res.horaire?.trajet?.arrive_trajet || ""}`,
      6,
      z + 14
    );
    doc.text(`Localité: ${res.local?.nom_loc || ""}`, 45, z + 14);
    doc.text(`Compagnie: ${res.horaire?.bus?.compagnie?.nom_comp || ""}`, 6, z + 18);
    doc.text(`Bus: ${res.horaire?.bus?.numero_bus || ""}`, 45, z + 18);
    doc.text(`Billet: ${res.billet || ""}`, 6, z + 22);
    doc.text(`Statut: ${res.statut || ""}`, 45, z + 22);
    z += 30;

    // — Paiement
    doc.setFontSize(10);
    doc.rect(4, z, pageWidth - 8, 18, "D");
    doc.text("PAIEMENT", 6, z + 5);
    doc.setFontSize(9);
    doc.text(`Montant: ${res.paiement?.montant_paie || ""} XOF`, 6, z + 10);
    doc.text(`Date: ${res.paiement.date_paie}`, 45, z + 10);
    doc.text(`Mode: ${res.paiement?.mode_paie || ""}`, 6, z + 14);
    z += 22;

    // — QR Code
    let qrBase64 = null;
    if (res.qr_code_base64) {
      qrBase64 = res.qr_code_base64;
    } else if (res.qr_code) {
      const qrUrl = res.qr_code.startsWith("ionic_")
        ? `http://localhost/projet/ionic/traitcli/images/${res.qr_code}`
        : `/bootstrap/img/png/${res.qr_code}`;
      try {
        qrBase64 = await loadImageToBase64(qrUrl);
      } catch {
        console.warn("QR code non chargé:", qrUrl);
      }
    }

    if (qrBase64) {
      const qrWidth = 45;
      const xQr = (pageWidth - qrWidth) / 2;
      doc.addImage(qrBase64, "PNG", xQr, z, qrWidth, qrWidth);
      z += qrWidth + 2;
    } else {
      doc.setFontSize(9);
      doc.text("QR Code non disponible", pageWidth / 2, z, { align: "center" });
      z += 10;
    }

    // — Message final
    doc.setFontSize(9);
    doc.text("!!!- - -Merci de votre confiance- - -!!!!", pageWidth / 2, z, { align: "center" });

    // — Enregistrer le PDF
    doc.save(`Reservation_${id_reserv}.pdf`);
  } catch (error) {
    console.error("Erreur lors de l'impression:", error);
    alert("Erreur lors de l'impression.");
  }
}

,

      voirDetails(res) {
    this.selectedReservation = res;
    this.showDetailsModal = true;
  },

  fermerModal() {
    this.showDetailsModal = false;
  },



async imprimerReservation(id_reserv) {
  // Vérifier qu’on a bien un ID
  if (!id_reserv) {
    alert("Aucun identifiant de réservation fourni !");
    return;
  }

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
    const response = await this.callapi("get", '/listerreserindiv/' + id_reserv);

    if (!response || response.status !== 200 || !response.data) {
      alert("Erreur lors de la récupération de la réservation.");
      return;
    }
    const res = response.data;

    // Format des dates
    const dateReserv = res.date_reserv
      ? this.moment(res.date_reserv).format("DD/MM/YYYY")
      : "";
  const datePaiement = res.paiement?.date_paie || "";

const dateFormatee = datePaiement
  ? moment(datePaiement).format("DD/MM/YYYY")
  : "";

    const heure = res.horaire?.heure
      ? this.formatHeure(res.horaire.heure)
      : "";

    // Accès sécurisé aux données imbriquées
    const depart = res.horaire?.trajet?.depart_trajet ?? "";
    const arrive = res.horaire?.trajet?.arrive_trajet ?? "";
    const localnom = res.local?.nom_loc ?? "";
    const busNum = res.horaire?.bus?.numero_bus ?? "";
    const compNom = res.horaire?.bus?.compagnie?.nom_comp ?? "";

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

    // ➤ Ajouter ton message d’instruction
    doc.setFontSize(8); // taille légèrement plus petite
    doc.text("!!!--Veuillez vous rendre 1 h à la gare avant le départ--!!!", pageWidth/2, z, { align: "center" });
    z += 8; // remonte pour le contenu suivant

    // — Infos Passager
    doc.setFontSize(10);
    doc.rect(4, z, pageWidth - 8, 20, 'D');
    doc.text("PASSAGER", 6, z + 5);
    doc.setFontSize(9);
    doc.text(`Nom: ${res.passager?.nom_pass || ""}`, 6, z + 10);
    doc.text(`Prénom: ${res.passager?.prenom_pass || ""}`, 6, z + 14);
    doc.text(`Tel: ${res.passager?.telephone_pass || ""}`, 6, z + 18);
    doc.text(`N°: ${res.facture?.num_fact || ""}`, pageWidth - 6, z + 18, { align: "right" });
    z += 24;
    // doc.text(`Nom: ${res.passager?.nom_pass ?? ""}`, 6, y);
    // doc.text(`Prénom: ${res.passager?.prenom_pass ?? ""}`, 6, y + 5);
    // doc.text(`Tel: ${res.passager?.telephone_pass ?? ""}`, 6, y + 10);
    // y += 16;

    // — Détails
    doc.setFontSize(10);
    doc.rect(4, z, pageWidth - 8, 26, 'D');
    doc.text("RÉSERVATION ET COMPAGNIE", 6, z + 5);
    doc.setFontSize(9);
    doc.text(`Date: ${dateReserv}`, 6, z + 10);
    doc.text(`Heure: ${heure}`, 45, z + 10);
    doc.text(`Trajet: ${depart || ""} - ${arrive || ""}`, 6, z + 14);
    doc.text(`Localité: ${localnom || ""}`, 45, z + 14);
    doc.text(`Compagnie: ${compNom || ""}`, 6, z + 18);
    doc.text(`Bus: ${busNum || ""}`, 45, z + 18);
    doc.text(`Billet: ${res.billet || ""}`, 6, z + 22);
    doc.text(`Statut: ${res.statut || ""}`, 45, z + 22);
    z += 30;
    // doc.text(`Trajet: ${depart} → ${arrive}`, 6, y);
    // doc.text(`Localité: ${localnom}`, 6, y + 5);
    // doc.text(`Compagnie: ${compNom}`, 6, y + 10);
    // doc.text(`Bus: ${busNum}`, 6, y + 15);
    // doc.text(`Date: ${dateReserv}`, 6, y + 20);
    // doc.text(`Heure: ${heure}`, 6, y + 25);
    // y += 30;

    // — Paiement
    doc.setFontSize(10);
    doc.rect(4, z, pageWidth - 8, 18, 'D');
    doc.text("PAIEMENT", 6, z + 5);
    doc.setFontSize(9);
    doc.text(`Montant: ${res.paiement?.montant_paie || ""} XOF`, 6, z + 10);
    doc.text(`Date: ${dateFormatee}`, 45, z + 10);
    doc.text(`Mode: ${res.paiement?.mode_paie || ""}`, 6, z + 14);
    z += 22;
    // doc.text(`Montant: ${res.paiement?.montant_paie ?? ""} XOF`, 6, y);
    // doc.text(`Mode: ${res.paiement?.mode_paie ?? ""}`, 6, y + 5);
    // doc.text(`Date Paiement: ${datePaiement}`, 6, y + 10);
    // y += 18;

    // — QR Code si disponible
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
    doc.text("!!!- - -Merci de votre confiance- - -!!!", pageWidth/2, z, { align: "center" });

    doc.save("Reservation.pdf");
  } catch (error) {
    console.error("Erreur lors de l'impression:", error);
    alert("Erreur lors de l'impression.");
  }
}



,
      
  tables(){
     this.$nextTick(()=>{$("#dataTable").DataTable();})
  },
  






  },
  mounted() {
    this.affichertrajetclientres();
    this.fetchReservationsUser();
     

  }
};
</script>
<style scoped>
  .promotion-hero {
  background: linear-gradient(135deg, #198754, #28a745);
}
</style>
<style  src="vue-multiselect/dist/vue-multiselect.css"></style>