<template>
  <div class="container-fluid">
    <div class="row flex-nowrap">
      <!-- Sidebar -->
      <Navbaradm />

      <!-- Main content -->
      <div class="col p-0">
        <!-- Header -->
        <Headeradm />

        <!-- Contenu de la page -->
        <div class="p-4">
          <!-- Titre -->
          <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
              <h2 class="fw-bold mb-0">Mon Profil</h2>
              <p class="text-muted mb-0">Informations personnelles et paramètres du compte</p>
            </div>
          </div>

          <!-- Carte du profil -->
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <div class="row">
                <div class="col-md-4 text-center">
                  <img
                    src="/public/bootstrap/img/user.jpg" 
                    alt="Photo de profil"
                    class="img-fluid rounded-circle mb-3"
                    width="120"
                    height="120"
                  />
                  <h5 class="fw-bold">{{ utilisateurs.nom_util }} {{ utilisateurs.prenom_util }}</h5>
                  <p class="text-muted mb-0">{{ utilisateurs.role.role }}</p>
                </div>
<div class="col-md-8">
  <div class="px-3 py-2">
    <div class="row">
      <!-- Nom complet -->
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Nom complet</label>
        <input
          type="text"
          class="form-control"
          v-model="utilisateurs.nom_util"
          @blur="v$.utilisateurs.nom_util.$touch()"
        />
        <div v-if="v$.utilisateurs.nom_util.$error" class="text-danger small">
          Le nom est requis.
        </div>
      </div>

      <!-- Prénom -->
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Prénom</label>
        <input
          type="text"
          class="form-control"
          v-model="utilisateurs.prenom_util"
          @blur="v$.utilisateurs.prenom_util.$touch()"
        />
        <div v-if="v$.utilisateurs.prenom_util.$error" class="text-danger small">
          Le prénom est requis.
        </div>
      </div>

      <!-- CNIB -->
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Numéro CNIB</label>
        <input
          type="text"
          class="form-control"
          v-model="utilisateurs.num_cnib"
          @blur="v$.utilisateurs.num_cnib.$touch()"
          placeholder="Ex : B1234567"
        />
        <div v-if="v$.utilisateurs.num_cnib.$error" class="text-danger small">
          Le numéro CNIB est requis.
        </div>
      </div>

      <!-- Téléphone -->
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Téléphone</label>
        <input
          type="text"
          class="form-control"
          v-model="utilisateurs.tel_util"
          @blur="v$.utilisateurs.tel_util.$touch()"
        />
        <div v-if="v$.utilisateurs.tel_util.$error" class="text-danger small">
          Le téléphone est requis.
        </div>
      </div>

      <!-- Email -->
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Adresse email</label>
        <input
          type="email"
          class="form-control"
          v-model="utilisateurs.email_util"
          @blur="v$.utilisateurs.email_util.$touch()"
        />
        <div v-if="v$.utilisateurs.email_util.$error" class="text-danger small">
          Email invalide.
        </div>
      </div>

            <!-- mot de passe -->
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Mot de passe </label>
        <input
          type="password"
          class="form-control"
          v-model="utilisateurs.mdp_util"
          @blur="v$.utilisateurs.mdp_util.$touch()"
        />
        <div v-if="v$.utilisateurs.mdp_util.$error" class="text-danger small">
          Le mot de passe est requis.
        </div>
      </div>
    </div>

    <!-- Bouton -->
    <div class="d-flex justify-content-end mt-3">
      <button type="button" class="btn btn-warning btn-lg" @click="mettreAJourProfil">
        <i class="fas fa-sync-alt me-2"></i> Modifier
      </button>
    </div>
  </div>
</div>


              </div>
            </div>
          </div>

        </div> <!-- /contenu -->
      </div>
    </div>
  </div>
</template>

<script>
import Navbaradm from './Templateadm/Navbaradm.vue'
import Headeradm from './Templateadm/Headeradm.vue'
import useVuelidate from '@vuelidate/core'
import { required, email } from '@vuelidate/validators'
import axios from 'axios'

export default {
  name: 'Profile',
  components: {
    Navbaradm,
    Headeradm
  },
  setup() {
    return {
      v$: useVuelidate()
    }
  },
  data() {
    return {
      utilisateurs: {
        nom_util: '',
        tel_util: '',
        email_util: '',
        num_cnib:'',
        prenom_util:'',
        mdp_util:'',
        role: {
          role: '' // pour éviter l’erreur utilisateurs.role.role
        },
        avatar: null
      },
 
    }
  },
  validations() {
    return {
      utilisateurs: {
        nom_util: { required },
        tel_util: { required },
        prenom_util: { required },
        num_cnib: { required },
        mdp_util:{required},
        email_util: { required, email }
      }
    }
  },
  methods: {
    loadUtilisateurs() {
      axios.get('/utilisateur') // ← adapte ce endpoint
        .then(response => {
          this.utilisateurs = response.data
        })
        .catch(error => {
          console.error('Erreur lors du chargement du profil', error)
        });
    },

mettreAJourProfil() {
  this.v$.$touch()
  if (this.v$.$error) {
    this.$swal.fire('Erreur', 'Veuillez corriger les erreurs dans le formulaire.', 'error')
    return
  }

  this.$swal.fire({
    title: 'Êtes-vous sûr ?',
    text: "Cliquez sur OK pour enregistrer les modifications.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Oui, modifier',
    cancelButtonText: 'Annuler',
    reverseButtons: true
  }).then((result) => {
    if (result.isConfirmed) {
      axios.put('/utilisateur-profil', this.utilisateurs)
        .then((response) => {
         this.$swal.fire({
  title: 'Succès',
  text: response.data.message,
  icon: 'success',
  showConfirmButton: false,
  timer: 1000
})
            .then(() => {
              // ✅ Vérifie si logout est demandé
              if (response.data.logout) {
                // Redirige vers la page de login (ajuste selon ton router)
              window.location.href = '/auths/login';
              }
            })
        })
        .catch(() => {
          this.$swal.fire('Erreur', 'Une erreur est survenue.', 'error')
        })
    } else {
      this.$swal.fire('Annulé', 'Les modifications n’ont pas été enregistrées.', 'info')
    }
  })
}


  },
  mounted() {
    this.loadUtilisateurs();
  }
}
</script>


<style scoped>
.card {
  transition: box-shadow 0.3s ease;
}
.card:hover {
  box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
</style>