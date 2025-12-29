

<template>
  <div class="container ">
    <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
      <div class="text-center mb-4">
        <img src="/public/bootstrap/img/logo.jpg" alt="Logo" class="rounded-circle border mb-3 shadow-sm" width="80" height="80">
        <h4 class="fw-bold ">Mot de passe oublié</h4>
        <!-- <p class="text-muted small">Entrez votre adresse email pour recevoir un lien de réinitialisation.</p> -->
      </div>

      <form>
     <div v-if="step === 1">
    <div class="mb-3">
      <label for="email" class="form-label">Adresse Email</label>
      <div class="input-group input-group-lg">
        <span class="input-group-text bg-white">
          <i class="fa-solid fa-envelope primary"></i>
        </span>
        <input
          v-model="verifier.email_util"
          type="email"
          class="form-control"
          id="email"
          placeholder="votre adresse email ici"
          @blur="v$.verifier.email_util.$touch()"
        />
      </div>
      <div v-if="v$.verifier.email_util.$error">
        <span v-if="v$.verifier.email_util.required.$invalid" class="text-danger">Ce champ est obligatoire</span>
        <span v-else-if="v$.verifier.email_util.email.$invalid" class="text-danger">Format d'email invalide</span>
      </div>
    </div>

    <button type="button" @click="envoye" class="btn btn-login w-100 mb-3">  Envoyer </button>
  </div>


        <div v-if="step === 2">
            <div class="mb-3">
            <label  for="token" class="form-label">Token reçu par email</label>
             <div class="input-group input-group-lg">
              <span class="input-group-text bg-white">
                 <i class="fa-solid fa-key primary"></i>
              </span>
            <input
              type="text"
              class="form-control form-control-lg"
              v-model="verifier.token"
              @blur="v$.verifier.token.$touch()"
              placeholder="Coller le token reçu par email ici"
            /></div>
            <div v-if="v$.verifier.token.$error">
              <span class="text-danger">Le token est requis</span>
            </div>
          </div>
  
          <button type="button"   class="btn btn-login btn-lg w-100" @click="verifiertoken">
            Vérifier
          </button>
        </div>

<div v-if="step === 3">
  <!-- Nouveau mot de passe -->
  <div class="mb-3">
    <label for="password" class="form-label">Nouveau mot de passe</label>
    <div class="input-group input-group-lg">
      <span class="input-group-text bg-white">
        <i class="fa-solid fa-lock primary"></i>
      </span>
      <input
        type="password"
        class="form-control form-control-lg"
        v-model="verifier.password"
        @blur="v$.verifier.password.$touch()"
        placeholder="Mot de passe"
      />
    </div>
    <div v-if="v$.verifier.password.$error">
      <span v-if="v$.verifier.password.required.$invalid" class="text-danger">Le mot de passe est requis</span>
    </div>
  </div>

  <!-- Confirmation -->
  <div class="mb-3">
    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
    <div class="input-group input-group-lg">
      <span class="input-group-text bg-white">
        <i class="fa-solid fa-lock primary"></i>
      </span>
      <input
        type="password"
        class="form-control form-control-lg"
        v-model="verifier.password_confirmation"
        @blur="v$.verifier.password_confirmation.$touch()"
        placeholder="Confirmer"
      />
    </div>
    <div v-if="v$.verifier.password_confirmation.$error">
      <span v-if="v$.verifier.password_confirmation.required.$invalid" class="text-danger">La confirmation est requise</span>
      <span v-if="v$.verifier.password_confirmation.sameAsPassword.$invalid" class="text-danger">Les mots de passe ne correspondent pas</span>
    </div>
  </div>

  <!-- Bouton -->
  <button
    type="button"

    class="btn btn-login btn-lg w-100"
    @click="reinitialiser"
  >
    Réinitialiser
  </button>
</div>



        <router-link :to="{ name: 'login.index' }" class="d-block text-center small text-decoration-none primary">
          <i class="fa-solid fa-arrow-left "></i> Retour au login
        </router-link>
      </form>
    </div>
  </div>
</template>

<script>
import useVuelidate from '@vuelidate/core';
import { required, email} from '@vuelidate/validators';
  
  export default {
    setup() {
      return { v$: useVuelidate() };
    },
    data() {
      return {
        step: 1,
        verifier: {
          email_util: '',
          token: '',
          password: '',
          password_confirmation: '',
        },
      };
    },
    validations() {
      return {
        verifier: {
          email_util: { required, email },
          token: { required },
          password: { required },
          password_confirmation: { required },
        },
      };
    },
    methods: {
      async envoye() {
        this.v$.verifier.email_util.$touch();
        if (!this.v$.verifier.email_util.$error) {
          const response = await this.callapi('post', '/motpasseoublier', this.verifier);
          if (response.status === 200) {
            this.$swal.fire({ icon: 'success', title: response.data.message,showConfirmButton: false, timer: 2000 });
            this.step = 2;
          } else {
            this.$swal.fire({ icon: 'error', title: response.data.error,showConfirmButton: false, timer: 2000 });
          }
        }
      },
  
      async verifiertoken() {
        this.v$.verifier.token.$touch();
        if (!this.v$.verifier.token.$error) {
          const response = await this.callapi('post', '/verifier_token', this.verifier);
          if (response.status === 200) {
            this.$swal.fire({ icon: 'success', title: response.data.message,showConfirmButton: false, timer: 2000 });
            this.step = 3;
          } else {
            this.$swal.fire({ icon: 'error', title: response.data.error,showConfirmButton: false, timer: 2000 });
          }
        }
      },
  
async reinitialiser() {
  this.v$.verifier.password.$touch();
  this.v$.verifier.password_confirmation.$touch();

  if (!this.v$.verifier.password.$error && !this.v$.verifier.password_confirmation.$error) {
    if (this.verifier.password !== this.verifier.password_confirmation) {
      return this.$swal.fire({
        icon: 'error',
        title: 'Les mots de passe ne correspondent pas.'
      });
    }

    try {
      const response = await this.callapi('post', '/reinitialiser', this.verifier);

      this.$swal.fire({
        icon: 'success',
        title: response.data.message,
        showConfirmButton: false,
        timer: 2000
      });
      this.step = 1;

    } catch (error) {
      // 💥 Capture les erreurs du backend
      const status = error.response?.status;
      const message = error.response?.data?.error || 'Une erreur inconnue est survenue';

      if (status === 403) {
        this.$swal.fire({
          icon: 'warning',
          title: 'Lien expiré',
          text: message
        });
        this.step = 1; // ✅ Revenir à l’étape 1 pour redemander le lien
      } else if (status === 404) {
        this.$swal.fire({
          icon: 'error',
          title: 'Erreur',
          text: message
        });
      } else {
        this.$swal.fire({
          icon: 'error',
          title: 'Erreur inconnue',
          text: message
        });
      }
    }
  }
}


    },
  };
  </script>
