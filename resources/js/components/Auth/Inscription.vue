<template>
  <div class="container py-4">
    <div class="card shadow-lg p-4 mx-auto" style="max-width: 650px;">
      
      <!-- En-tête avec logo -->
      <div class="text-center mb-4">
        <img src="/public/bootstrap/img/logo.jpg" alt="Logo" class="rounded-circle border mb-3" width="80" height="80">
        <h5 class="fw-bold primary mb-0">Formulaire d’inscription</h5>
        <small class="text-muted">Veuillez renseigner les informations ci-dessous</small>
      </div>

      <!-- Formulaire en deux colonnes -->
      <form>
        <div class="row">
          <!-- Nom -->
          <div class="col-md-6 mb-3">
            <label class="form-label text-muted small">Nom de famille</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="fa-solid fa-user"></i></span>
              <input v-model="ajouerins.nom_util" @blur="v$.ajouerins.nom_util.$touch()" type="text" class="form-control" placeholder="Votre nom">
            </div>
             <div v-if="v$.ajouerins.nom_util.$error" class="text-danger small mt‑1">
              <span v-if="v$.ajouerins.nom_util.required.$invalid">Le nom est requis.</span>
            </div>
          </div>

          <!-- Prénom -->
          <div class="col-md-6 mb-3">
            <label class="form-label text-muted small">Prénom</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="fa-solid fa-user"></i></span>
              <input @blur="v$.ajouerins.prenom_util.$touch()" v-model="ajouerins.prenom_util" type="text" class="form-control" placeholder="Votre prénom">
            </div>
             <div v-if="v$.ajouerins.prenom_util.$error" class="text-danger small mt‑1">
              <span v-if="v$.ajouerins.prenom_util.required.$invalid">Le prénom est requis.</span>
            </div>
          </div>

          <!-- CNIB -->
          <div class="col-md-6 mb-3">
            <label class="form-label text-muted small">Numéro CNIB</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="fa-solid fa-id-card"></i></span>
              <input  @input="formatCNIB"  @blur="v$.ajouerins.num_cnib.$touch()" v-model="ajouerins.num_cnib" type="text" class="form-control" maxlength="9" placeholder="Ex: B1234567">
            </div>
              <div v-if="v$.ajouerins.num_cnib.$error" class="text-danger small mt-1">
                   <span v-if="v$.ajouerins.num_cnib.required.$invalid">Le numéro CNIB est requis.</span>
              <span v-if="v$.ajouerins.num_cnib.matchesB8.$invalid">Format invalide : B + 8 chiffres.</span>
              </div>
          </div>

          <!-- Téléphone -->
          <div class="col-md-6 mb-3">
            <label class="form-label text-muted small">Téléphone</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="fa-solid fa-phone"></i></span>
              <input v-model="ajouerins.tel_util" @blur="v$.ajouerins.tel_util.$touch()" type="text" class="form-control" maxlength="8" placeholder="Numéro de téléphone">
            </div>
            <div v-if="v$.ajouerins.tel_util.$error" class="text-danger small mt‑1">
              <span v-if="v$.ajouerins.tel_util.required.$invalid">Le téléphone est requis.</span>
              <span v-if="v$.ajouerins.tel_util.regex8.$invalid">Le téléphone doit contenir 8 chiffres.</span>
            </div>
          </div>

          <!-- Email -->
          <div class="col-7 mb-3">
            <label class="form-label text-muted small">Adresse Email</label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="fa-solid fa-envelope"></i></span>
              <input @blur="v$.ajouerins.email_util.$touch()" v-model="ajouerins.email_util" type="email" class="form-control" placeholder="exemple@domaine.com">
            </div>
            <div v-if="v$.ajouerins.email_util.$error" class="text-danger small mt‑1">
              <span v-if="v$.ajouerins.email_util.required.$invalid">L’email est requis.</span>
              <span v-if="v$.ajouerins.email_util.email.$invalid">Format d’email invalide.</span>
            </div>
          </div>

          <div class="col-5 mb-3">
  <label class="form-label text-muted small">Mot de passe</label>
  <div class="input-group">
    <span class="input-group-text bg-light"><i class="fa-solid fa-lock"></i></span>
    <input
      @blur="v$.ajouerins.mdp_util.$touch()"
      v-model="ajouerins.mdp_util"
      type="password"
      class="form-control"
      placeholder="Votre mot de passe"
    />
  </div>
  <div v-if="v$.ajouerins.mdp_util.$error" class="text-danger small mt‑1">
    <span v-if="v$.ajouerins.mdp_util.required.$invalid">Le mot de passe est requis.</span>
    <span v-if="v$.ajouerins.mdp_util.minLength.$invalid">Le mot de passe doit contenir au moins 6 caractères.</span>
  </div>
</div>
        </div>

        <!-- Bouton -->
        <button type="button" class="btn btn-primary w-100 mt-2" @click="enregistrer">
          <i class="fa-solid fa-user-plus me-2"></i>S'inscrire
        </button>

        <!-- Lien vers login -->
        <div class="text-center mt-3">
          <router-link :to="{ name: 'login.index' }" class="text-decoration-none small text-muted">
            Déjà un compte ? Se connecter
          </router-link>
        </div>
      </form>

    </div>
  </div>
</template>


<script>
import $ from 'jquery';
import { required, email, helpers,minLength } from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';
import moment from 'moment';


export default {
    setup(){
        return{
            v$: useVuelidate()
        }
    },
    data(){
        return{
            ajouerins: {
                num_cnib: 'B' ,   // Champ initialisé avec 'B'
                nom_util:'',
                prenom_util:'',
                tel_util:'',
                email_util:'',
                mdp_util:''
            }
        }
    },
    validations(){
        return{
            ajouerins: {
      num_cnib: {
        required,
        matchesB8: helpers.regex(/^B\d{8}$/)
      },
      tel_util: {
        required,
        regex8: helpers.regex(/^\d{8}$/)
      },
      email_util: {
        required,
        email
      },
      nom_util: { required },
      prenom_util: { required },
      mdp_util: {
        required,
       minLength: minLength(6)
      }
    }
  }
        
    },
    methods:{
     formatCNIB(event) {
      let raw = event.target.value.toUpperCase();     // met tout en majuscule
      // enlever la lettre B au début si l’utilisateur en saisit une autre
      raw = raw.replace(/^B+/g, '');                   // supprime toutes les B répétées en début
      // garder uniquement les chiffres
      raw = raw.replace(/\D/g, '');                     // supprime tout ce qui n’est pas chiffre
      // limiter à 8 chiffres
      raw = raw.substring(0, 8);
      // remettre la lettre B devant
      this.ajouerins.num_cnib = 'B' + raw;
    },
async enregistrer() {
  this.v$.$touch();
  if (this.v$.$invalid) return;

  try {
    const response = await this.callapi('post', '/inscription', this.ajouerins);

    // cas succès
    await this.$swal.fire({
      icon: 'success',
      title: response.data.message
    });

    // redirection vers la page de login après succès
    this.$router.push('/login');

  } catch (error) {
    const status  = error.response?.status;
    const data    = error.response?.data;
    const msg     = data?.message || 'Erreur serveur';

    if (status === 422) {
      // cas validation
      const firstField = Object.keys(data.details || [])[0];
      const firstMsg   = data.details ? data.details[firstField][0] : msg;

      this.$swal.fire({
        icon: 'error',
        title: 'Erreur de validation',
        text: firstMsg
      });
    } else {
      // autres erreurs
      this.$swal.fire({
        icon: 'error',
        title: 'Erreur',
        text: msg
      });
    }
  }
}



    },
}
</script>
<style scoped>
.input-group-text {
  border-right: none;
  color: #2e7d32;
}

.input-group .form-control {
  border-left: none;
}

.form-control:focus {
  box-shadow: 0 0 0 0.1rem rgba(76, 247, 54, 0.25);
  border-color: #2e7d32;
}

.btn-primary {
  background-color: #2e7d32;
  border-color: #2e7d32;
}

.btn-primary:hover {
  background-color: #1b5e20;
  border-color: #1b5e20;
}

    .primary{

       color: #2e7d32;
    }
</style>
