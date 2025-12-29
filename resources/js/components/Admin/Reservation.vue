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
                <h2 class="fw-bold mb-0">Page Reservation</h2>
                <p class="text-muted mb-0">Reservation en toute quiétude</p>
            </div>
            <!-- <button class="btn btn-lg btn-primary" data-bs-toggle="modal" data-bs-target="#modalNouveauRole">
            <i class="fas fa-plus"></i> Nouveau
            </button> -->
            </div>
              <!-- 🟦 ESPACE (entre header et la carte) -->
            <div class="mb-3"></div>



<section class="reservation-section py-5 bg-light">
  <div class="container">
    <div class="card shadow-sm rounded p-4">
      <h3 class="mb-4 textes d-flex align-items-center">
  <i class="fas fa-ticket-alt me-2"></i> Réservez votre trajet
</h3>

    <div class="progress mb-4" style="height: 6px;">
        <div class="progress-bar bg-primary" role="progressbar"
             :style="{ width: progress + '%' }"></div>
      </div>

      <div class="card shadow p-4 rounded-3">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">
  <i class="fas fa-clock me-1 textes"></i> Horaires
</label>
            <select
              v-model="selectedHoraire"
              @change="onHoraireChange"
              class="form-select form-select-lg"
              required
            >
              <option disabled value="">-- Choisir un horaire --</option>
              <option v-for="hor in horaires" :key="hor.id_hor" :value="hor.id_hor">
                {{ formatHeure(hor.heure) }}
              </option>
            </select>
          </div>

          <div v-if="localites.length > 0" class="col-md-3">
            <label class="form-label">Localités</label>
            <select
              v-model="selectedLocalite"
              @change="onLocaliteChange"
              class="form-select form-select-lg"
            >
              <option disabled value="">-- Choisir une localité --</option>
              <option v-for="loc in localites" :key="loc.id_loc" :value="loc.id_loc">
                {{ loc.nom_loc }} : {{ loc.distance }} Km
              </option>
            </select>
          </div>

          <div v-if="trajets.length > 0" class="col-md-3">
            <label class="form-label">Trajets</label>
            <select
              v-model="form.trajet"
              @change="onTrajetChange"
              class="form-select form-select-lg"
              required
            >
              <option disabled value="">-- Choisir un trajet --</option>
              <option v-for="t in trajets" :key="t.id_trajet" :value="t.id_trajet">
                {{ t.depart }} - {{ t.arrive }} : {{ t.distance }} Km
              </option>
            </select>
            </div>

          <div  v-if="compagnies.length > 0"  class="col-md-3">
            <label class="form-label">Compagnies</label>
            <select v-model="form.compagnie" @change="onCompagnieChange" class="form-select form-select-lg">
              <option disabled value="">Sélectionnez une compagnie</option>
              <option v-for="c in compagnies" :key="c.id_comp" :value="c.id_comp">
                {{ c.nom_comp }}
              </option>
            </select>
            </div>


            <!-- Billets -->
<div v-if="form.compagnie" class="col-md-3">
  <label class="form-label">Type de billet</label>
  <select  v-model="form.billet"  @change="onBilletChange" class="form-select form-select-lg" required>
    <option disabled value="">-- Choisir un type --</option>
    <option value="aller">Aller simple</option>
    <option value="aller_retour">Aller-retour</option>
  </select>
</div>

<div v-if="form.billet" class="col-md-3">
  <label class="form-label">Prix</label>
  <input  v-model="form.prix"  class="form-control form-control-lg"  readonly  />
</div>

          <div class="col-md-3">
            <label class="form-label">Date de départ</label>
            <input v-model="form.date_depart" type="date" @change="verifierDate" class="form-control form-control-lg" required/>
            <div v-if="dateError" class="invalid-feedback d-block">{{ dateError }}</div>
          </div>

          <div class="col-md-3">
            <label class="form-label">Type de passager</label>
            <select
              v-model="form.passenger_type"
              class="form-select form-select-lg"
              required
            >
              <option disabled value="">-- Choisir un type --</option>
              <option value="Moi meme">Moi meme</option>
              <option value="child">Autres</option>
            </select>
          </div>

          <div v-if="form.passenger_type === 'child'" class="col-md-4">
            <label class="form-label">Nom</label>
            <input v-model="form.children" @input="toUppercase(form, 'children')" type="text"   class="form-control form-control-lg" placeholder="Saisir le nom ici" required/>
          </div>

          <div v-if="form.passenger_type === 'child'" class="col-md-4">
            <label class="form-label">Prenom</label>
            <input v-model="form.prenom" type="text"  @input="capitalizeWords(form, 'prenom')" class="form-control form-control-lg" placeholder="Saisir le prenom ici" required/>
          </div>

          <div v-if="form.passenger_type === 'child'" class="col-md-4">
            <label class="form-label">Telephone</label>
            <input v-model="form.tel"  type="text"   @input="format('tel')" class="form-control form-control-lg" placeholder="Numero de telephone ici" required/>
          </div>
        </div>

        <div class="mt-4">
          <label class="form-label d-block">Mode de paiement</label>
          <div class="row g-3">
            <div
              v-for="mode in paymentModes"
              :key="mode.value"
              class="col-12 col-md-6 col-lg-3"
            >
              <div
                class="payment-option border rounded p-2 d-flex align-items-center h-100"
                :class="{ 'border-primary': form.payment_mode === mode.value }"
                style="cursor: pointer"
                @click="form.payment_mode = mode.value"
              >
                <img :src="mode.logo" alt="" width="40" class="me-2" />
                <span>{{ mode.label }}</span>
                <i
                  v-if="form.payment_mode === mode.value"
                  class="fas fa-check ms-auto text-primary"
                ></i>
              </div>
            </div>
          </div>
          </div>

<div v-if="form.payment_mode === 'Orange Money'" class="mt-3 row">
    <!-- Ton message explicatif -->
  <div class="mt-2 col-12">
    <div class="alert alert-danger">
      Pour effectuer le paiement via Orange Money, composez <strong>*144*6*montant#</strong> sur votre téléphone.
    </div>
  </div>

  <div class="mb-3 col-md-6">
    <label class="form-label">Numéro Orange Money</label>
    <input @input="formatPhone('orange_phone')" v-model="form.orange_phone" maxlength="11" type="tel" class="form-control form-control-lg" placeholder="Le numéro Orange utilisé pour le transfert" />
  </div>
  <div class="mb-3 col-md-6">
    <label class="form-label">Code de confirmation</label>
    <input v-model="form.orange_code" type="password" class="form-control form-control-lg" placeholder="Veuillez saisir le code OTP du transfert" />
  </div>


</div>

        <div v-if="form.payment_mode === 'Moov Money'" class="mt-3 row">
              <!-- Ton message explicatif -->
  <div class="mt-2 col-12">
    <div class="alert alert-info">
      Pour effectuer le paiement via Moov Money, composez <strong>*555*4*montant#</strong> sur votre téléphone.
    </div>
  </div>
          <div class="mb-3 col-md-6">
            <label class="form-label">Numéro Moov Money</label>
            <input @input="formatPhon('moov_phone')" v-model="form.moov_phone" type="tel" class="form-control form-control-lg" placeholder="Le numéro Moov utilisé pour le transfert" />
          </div>
          <div class="mb-3 col-md-6">
            <label class="form-label">Code PIN Moov</label>
            <input v-model="form.moov_code" type="password" class="form-control form-control-lg" placeholder="Veuillez entrer le code de transfert ici." />
          </div>
        </div>

        <div v-if="form.payment_mode === 'Sank Pay'" class="mt-3 row">
            <div class="mt-2 col-12">
    <div class="alert alert-success">
      Pour effectuer le paiement via Sank Pay, composez <strong>*555*4*montant#</strong> sur votre téléphone.
    </div>
  </div>
          <div class="mb-3 col-md-6">
            <label class="form-label">Identifiant Sank Pay</label>
            <input @input="formatPho('sank_id')" v-model="form.sank_id" type="text" class="form-control form-control-lg" placeholder="Le numéro pour le transfert" />
          </div>
          <div class="mb-3 col-md-6">
            <label class="form-label">Code de sécurité</label>
            <input v-model="form.sank_code" type="password" class="form-control form-control-lg" placeholder="Veuillez entrer le code OTP de transfert ici." />
          </div>
        </div>

        <div v-if="form.payment_mode === 'Coris Money'" class="mt-3 row">
                        <!-- Ton message explicatif -->
  <div class="mt-2 col-12">
    <div class="alert alert-warning">
      Pour effectuer le paiement via Coris Money, composez <strong>*555*4*montant#</strong> sur votre téléphone.
    </div>
  </div>
          <div class="mb-3 col-md-6">
            <label class="form-label">Numéro Coris Money</label>
            <input v-model="form.coris_phone" type="tel" class="form-control form-control-lg" placeholder="Le numéro pour le transfert." />
          </div>
          <div class="mb-3 col-md-6">
            <label class="form-label">Référence transaction</label>
            <input v-model="form.coris_reference" type="text" class="form-control form-control-lg" placeholder="Veuillez entrer le code OTP de transfert ici." />
          </div>
        </div>

        <div class="d-grid mt-4">
          <button @click="submitReservation" :disabled="!form.payment_mode || !isPaymentValid()" class="btn btn-success btn-lg">Réserver</button>

        </div>
      </div>

    </div>
  </div>
</section>

            


            </div>
        <!-- End dashboard -->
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
      form: {
        id_hor:'',
        trajet: '',
        compagnie: '',
        date_depart: '',
        passenger_type: '',
        children: '',
        payment_mode: '',
        orange_phone: '',
        orange_code: '',
        moov_phone: '',
        moov_code: '',
        sank_id: '',
        sank_code: '',
        coris_phone: '',
        coris_reference: '',
        billet: '', // <--- NOUVEAU
        prix: '',   // <--- AJOUTE CECI
        prenom:'',
        tel:'',
        id_loc:'',
        nom_util: '',
        depart_trajet: '',
        arrive_trajet: '',
        heure: '',
      },
      dateError: null, // <= IMPORTANT
      message: '',
      horaires: [],
      localites: [],
      selectedHoraire: '', // Holds the selected horaire ID
      selectedLocalite: '', // Holds the selected localite ID
      trajets: [],
      compagnies: [],
      horloc: {
        prix_aller: '',
        prix_aller_retour: '',
      },
       recentReservations: [], // ← CETTE LIGNE EST INDISPENSABLE
       notificationCount: 0,
      paymentModes: [
        {
          value: 'Orange Money',
          label: 'Orange Money',
          logo: '/bootstrap/img/orange.png',
        },
        {
          value: 'Moov Money',
          label: 'Moov Money',
          logo: '/bootstrap/img/moov.png',
        },
        {
          value: 'Sank Pay',
          label: 'Sank Pay',
          logo: '/bootstrap/img/sank.png',
        },
        {
          value: 'Coris Money',
          label: 'Coris Money',
          logo: '/bootstrap/img/coris.png',
        },
      ],
    };
  },
  methods: {
    capitalizeWords(obj, key) {
            if (obj[key]) {
                obj[key] = obj[key]
                .toLowerCase()
                .replace(/\b\w/g, char => char.toUpperCase());
            }
        },
    async afficherhoraires() {
      try {
        const response = await axios.get('/listerhoraireuniques');
        if (response.status === 200) {
          this.horaires = response.data;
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
    async submitReservation() {
      try {
        const response = await axios.post('/reservations', this.form);
        //this.message = response.data.success;
        this.$swal.fire({
          position: 'center',
          icon: 'success',
          title: 'Réservation réussie',
                           text: response.data.message || 'Votre réservation a été enregistrée.',
                            showConfirmButton: false,
                            timer: 2000
        });
        this.resetForm();
        this.resetDropdowns(); // Also reset dependent dropdowns
        this.notificationCount += 1;
        this.recentReservations.unshift({
          nom: this.form.nom_util,
          depart: this.form.depart_trajet,
          arrivee: this.form.arrive_trajet,
          heure: this.form.heure
        });

        // 🟢 Notifie les autres composants
        window.dispatchEvent(new CustomEvent('nouvelle-notification'));

      } catch (error) {
        let errorMessage = 'Une erreur est survenue lors de la réservation.';

        if (error.response && error.response.data.errors) {
          // Regroupe tous les messages d'erreur en une seule chaîne
          errorMessage = Object.values(error.response.data.errors).flat().join(' ');
        } else if (error.response && error.response.data.message) {
          errorMessage = error.response.data.message;
        }

        this.$swal.fire({
      icon: 'error',
      title: 'Erreur',
      text: errorMessage,
      confirmButtonText: 'OK'
    });
        console.error('Erreur réservation:', error);
      }
    },
    async fetchLocalites() {
      try {
        if (!this.selectedHoraire) {
          this.localites = [];
          return;
        }
        const res = await axios.get(`/horaires/${this.selectedHoraire}/localites`);
        this.localites = res.data;
      } catch (err) {
        console.error('Erreur chargement localités:', err);
        this.localites = []; // Clear in case of error
      }
    },
    async fetchTrajets() {
      try {
        if (!this.selectedLocalite) {
          this.trajets = [];
          return;
        }
        const response = await axios.get(`/localites/${this.selectedLocalite}/trajets`);
        this.trajets = response.data;
      } catch (error) {
        console.error('Erreur chargement trajets:', error);
        this.trajets = []; // Clear in case of error
      }
    },
    async fetchCompagnies() {
     try {
    if (!this.form.trajet) {
      this.compagnies = [];
      return;
    }

    const res = await axios.get(`/trajets/${this.form.trajet}/compagnies`);
    console.log('Réponse API compagnies:', res.data);

    if (Array.isArray(res.data)) {
      this.compagnies = res.data;
    } else if (res.data && Array.isArray(res.data.compagnies)) {
      this.compagnies = res.data.compagnies;
    } else {
      // console.warn('Format inattendu:', res.data);
      this.compagnies = [];
    }
  } catch (err) {
    console.error('Erreur chargement compagnies:', err);
    this.compagnies = [];
  }
    },

    async fetchHorloc() {
  try {
    if (!this.selectedHoraire || !this.selectedLocalite) {
      this.horloc = { prix_aller: '', prix_aller_retour: '' };
      return;
    }
    const res = await axios.get(`/horloc/${this.selectedHoraire}/${this.selectedLocalite}`);
    console.log('Réponse horloc:', res.data);
    if (res.data) {
      this.horloc = res.data;
    } else {
      this.horloc = { prix_aller: '', prix_aller_retour: '' };
    }
  } catch (err) {
    console.error('Erreur chargement horloc:', err);
    this.horloc = { prix_aller: '', prix_aller_retour: '' };
  }
},
            toUppercase(obj, key) {
            if (obj[key]) {
            obj[key] = obj[key].toUpperCase();
            }
        },
        verifierDate() {
    this.dateError = null;

    if (!this.form.date_depart || !this.form.id_hor) {
      return;
    }

    axios.post('/verifier_date', {
      id_hor: this.form.id_hor,
      date_depart: this.form.date_depart,
    })
    .then(response => {
      // Pas d'erreur, OK
      this.dateError = null;
    })
    .catch(error => {
      if (error.response && error.response.data && error.response.data.message) {
        this.dateError = error.response.data.message;
      }
    });
  },
    // --- Handlers for select change events to manage cascading resets ---
    onHoraireChange() {
      this.fetchLocalites();
      // Reset subsequent dropdowns
      this.selectedLocalite = '';
      this.trajets = [];
      this.form.trajet = '';
      this.compagnies = [];
      this.form.compagnie = '';
      this.form.id_hor = this.selectedHoraire;
   
    },
    
formatPhone(field) {
  let val = this.form[field].replace(/\D/g, ''); // Supprimer tout sauf chiffres

  // Appliquer le préfixe si besoin
  if (val.length === 8) {
    val = '226' + val;
  }

  // Tronquer à 11 chiffres max (226 + 8 chiffres)
  val = val.slice(0, 11);

  // Formater en +226 XX XX XX XX
  if (val.length === 11) {
    const formatted = `+${val.slice(0, 3)} ${val.slice(3, 5)} ${val.slice(5, 7)} ${val.slice(7, 9)} ${val.slice(9, 11)}`;
    this.form[field] = formatted;
  } else {
    this.form[field] = '+' + val; // Format partiel au fur et à mesure
  }
}
,
formatPhon(field) {
  let val = this.form[field].replace(/\D/g, ''); // Supprimer tout sauf chiffres

  // Appliquer le préfixe si besoin
  if (val.length === 8) {
    val = '226' + val;
  }

  // Tronquer à 11 chiffres max (226 + 8 chiffres)
  val = val.slice(0, 11);

  // Formater en +226 XX XX XX XX
  if (val.length === 11) {
    const formatted = `+${val.slice(0, 3)} ${val.slice(3, 5)} ${val.slice(5, 7)} ${val.slice(7, 9)} ${val.slice(9, 11)}`;
    this.form[field] = formatted;
  } else {
    this.form[field] = '+' + val; // Format partiel au fur et à mesure
  }
},
formatPho(field) {
  let val = this.form[field].replace(/\D/g, ''); // Supprimer tout sauf chiffres

  // Appliquer le préfixe si besoin
  if (val.length === 8) {
    val = '226' + val;
  }

  // Tronquer à 11 chiffres max (226 + 8 chiffres)
  val = val.slice(0, 11);

  // Formater en +226 XX XX XX XX
  if (val.length === 11) {
    const formatted = `+${val.slice(0, 3)} ${val.slice(3, 5)} ${val.slice(5, 7)} ${val.slice(7, 9)} ${val.slice(9, 11)}`;
    this.form[field] = formatted;
  } else {
    this.form[field] = '+' + val; // Format partiel au fur et à mesure
  }
},format(field) {
  let val = this.form[field].replace(/\D/g, ''); // Supprimer tout sauf chiffres

  // Appliquer le préfixe si besoin
  if (val.length === 8) {
    val = '226' + val;
  }

  // Tronquer à 11 chiffres max (226 + 8 chiffres)
  val = val.slice(0, 11);

  // Formater en +226 XX XX XX XX
  if (val.length === 11) {
    const formatted = `+${val.slice(0, 3)} ${val.slice(3, 5)} ${val.slice(5, 7)} ${val.slice(7, 9)} ${val.slice(9, 11)}`;
    this.form[field] = formatted;
  } else {
    this.form[field] = '+' + val; // Format partiel au fur et à mesure
  }
}
,
    onLocaliteChange() {
      this.fetchTrajets();
      this.fetchHorloc(); // <--- c'est ici que tu charges les prix
      // Reset dropdowns
      this.form.trajet = '';
      this.compagnies = [];
      this.form.compagnie = '';
      this.form.billet = '';
      this.form.prix = '';
        // 👇 Mettre à jour id_loc dans le formulaire
       this.form.id_loc = this.selectedLocalite;
    },
    onTrajetChange() {
    this.fetchCompagnies();
    this.form.compagnie = '';
    },
    // --- Utility methods for resetting ---
    resetForm() {
      this.form = {
        trajet: '',
        compagnie: '',
        date_depart: '',
        passenger_type: '',
        children: '',
        payment_mode: '',
        orange_phone: '',
        orange_code: '',
        moov_phone: '',
        moov_code: '',
        sank_id: '',
        sank_code: '',
        coris_phone: '',
        coris_reference: '',
      };
    },
    resetDropdowns() {
      this.selectedHoraire = '';
      this.localites = [];
      this.selectedLocalite = '';
      this.trajets = [];
      this.form.trajet = '';
      this.compagnies = [];
      this.form.compagnie = '';
    },
    onCompagnieChange() {
      this.form.billet = ''; // Réinitialise le billet si on change de compagnie
    },
onBilletChange() {
  if (this.form.billet === 'aller') {
    this.form.prix = this.horloc.prix_aller;
    this.form.billet=this.form.billet;
    
  } else if (this.form.billet === 'aller_retour') {
    this.form.prix = this.horloc.prix_aller_retour;
    this.form.billet=this.form.billet;
  } else {
    this.form.prix = '';
  }
},
  isPaymentValid() {
    switch (this.form.payment_mode) {
      case 'Orange Money':
        return this.form.orange_phone && this.form.orange_code;
      case 'Moov Money':
        return this.form.moov_phone && this.form.moov_code;
      case 'Sank Pay':
        return this.form.sank_id && this.form.sank_code;
      case 'Coris Money':
        return this.form.coris_phone && this.form.coris_reference;
      default:
        return false;
    }
  },

  },
  mounted() {
    this.afficherhoraires();
  },
};
</script>
<style scoped>
/* Add any specific styles here if needed */
.payment-option.border-primary {
  border-width: 2px !important; /* Make border thicker when selected */
}
</style>